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
        enableInternet: true,
        env: {
          APP_DEBUG: env.APP_DEBUG.get(),
          APP_ENV: env.APP_ENV.get(),
          APP_URL: env.APP_URL.get(),
          APP_NAME: env.APP_NAME.get(),
          APP_KEY: env.APP_KEY.get(),

          OCTANE_SERVER: env.OCTANE_SERVER.get(),

          CLOUDFLARE_ACCOUNT_ID: env.CLOUDFLARE_ACCOUNT_ID.get(),
          CLOUDFLARE_API_TOKEN: env.CLOUDFLARE_API_TOKEN.get(),

          DB_CONNECTION: env.DB_CONNECTION.get(),
          CF_D1_DATABASE_ID: env.CF_D1_DATABASE_ID.get(),

          MAIL_MAILER: env.MAIL_MAILER.get(),

          PWD_METHOD: env.PWD_METHOD.get(),
          BCRYPT_ROUNDS: env.BCRYPT_ROUNDS.get(),
          TEXTURES_DRIVER: env.TEXTURES_DRIVER.get(),
          FILESYSTEM_DRIVER: env.FILESYSTEM_DRIVER.get(),
          AWS_ACCESS_KEY_ID: env.AWS_ACCESS_KEY_ID.get(),
          AWS_SECRET_ACCESS_KEY: env.AWS_SECRET_ACCESS_KEY.get(),
          AWS_BUCKET: env.AWS_BUCKET.get(),
          AWS_DEFAULT_REGION: env.AWS_DEFAULT_REGION.get(),
          AWS_ENDPOINT: env.AWS_ENDPOINT.get(),
          AWS_URL: env.AWS_URL.get(),

          CLOUDFLARE_KV_NAMESPACE_ID: env.CLOUDFLARE_KV_NAMESPACE_ID.get(),
          CLOUDFLARE_KV_PREFIX: env.CLOUDFLARE_KV_PREFIX.get(),
          CACHE_STORE: env.CACHE_STORE.get(),
          CACHE_DRIVER: env.CACHE_DRIVER.get(),
          SESSION_DRIVER: env.SESSION_DRIVER.get(),
          QUEUE_CONNECTION: env.QUEUE_CONNECTION.get(),

          SESSION_SECURE_COOKIE: true,
        },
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
