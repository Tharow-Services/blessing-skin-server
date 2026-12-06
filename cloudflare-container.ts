import { DurableObject, env } from 'cloudflare:workers'

const PORT = 8000
const INACTIVITY_TIMEOUT_MS = 2 * 60 * 1000
const POOL_SIZE = 3

interface Environment {
  MY_CONTAINER: DurableObjectNamespace<LaravelAppContainer>
}

export class LaravelAppContainer extends DurableObject<Environment> {
  private starting: Promise<void> | undefined
  private monitoring: Promise<void> | undefined

  constructor(ctx: DurableObjectState, env: Environment) {
    super(ctx, env)
    const container = ctx.container
    if (container?.running) {
      // Restore the timeout and exit monitoring after a DO restart.
      void ctx.blockConcurrencyWhile(() =>
        container.setInactivityTimeout(INACTIVITY_TIMEOUT_MS),
      )
      this.observeExit()
    }
  }

  async fetch(request: Request): Promise<Response> {
    // Share startup across concurrent requests, including after a failed attempt.
    this.starting ??= this.startAndWaitForPort().finally(() => {
      this.starting = undefined
    })
    await this.starting

    const url = new URL(request.url)
    url.protocol = 'http:'
    url.host = 'container'
    const forwarded = new Request(url, request)
    //forwarded.headers.delete('host')
    return this.ctx.container!.getTcpPort(PORT).fetch(forwarded)
  }

  private async startAndWaitForPort(): Promise<void> {
    const container = this.ctx.container!

    if (!container.running) {
      container.start({
        image: container.images.base,
        instance: 'lite',
        enableInternet: false,
        env: env,
      })
    }
    this.observeExit()
    await container.setInactivityTimeout(INACTIVITY_TIMEOUT_MS)

    // running means startup was requested, not that the HTTP server is ready.
    const port = container.getTcpPort(PORT)
    for (let attempt = 0; attempt < 100; attempt++) {
      try {
        const response = await port.fetch('http://container/api/healthcheck', {
          signal: AbortSignal.timeout(1000),
        })
        await response.body?.cancel()
        if (response.ok) return
      } catch {
        // The port may not be listening yet. Retry the readiness probe only.
      }
      await scheduler.wait(200)
    }
    throw new Error(`Container did not become ready on port ${PORT}`)
  }

  private observeExit(): void {
    if (this.monitoring) return
    this.monitoring = this.ctx
      .container!.monitor()
      .then(() => console.log('Container exited successfully'))
      .catch((error: unknown) => console.error('Container failed:', error))
      .finally(() => {
        this.monitoring = undefined
      })
    this.ctx.waitUntil(this.monitoring)
  }
}
export default {
  async fetch(request: Request, environment: Environment): Promise<Response> {
    const containerRequest = request.clone()
    const id = Math.floor(Math.random() * POOL_SIZE).toString()
    if (env.APP_ENV === 'production') {
      return environment.MY_CONTAINER.getByName(`pool-${id}`).fetch(
        containerRequest,
      )
    }
    return environment.MY_CONTAINER.getByName('preview').fetch(containerRequest)
  },
}
