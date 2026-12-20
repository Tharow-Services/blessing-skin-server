import { DurableObject, env } from 'cloudflare:workers'

const PORT = 8000
const INACTIVITY_TIMEOUT_MS = 2 * 60 * 1000
const POOL_SIZE = 3

interface Environment {
  MY_CONTAINER: DurableObjectNamespace<LaravelAppContainer>
  ASSETS: Fetcher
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
    const url = new URL(request.url)
    // Share startup across concurrent requests, including after a failed attempt.
    this.starting ??= this.startAndWaitForPort().finally(() => {
      this.starting = undefined
    })
    await this.starting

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
          APP_DEBUG: env.APP_DEBUG,
          APP_ENV: env.APP_ENV,
          APP_URL: env.APP_URL,
          APP_NAME: env.APP_NAME,
          APP_KEY: env.APP_KEY,

          OCTANE_SERVER: env.OCTANE_SERVER,

          CLOUDFLARE_ACCOUNT_ID: env.CLOUDFLARE_ACCOUNT_ID,
          CLOUDFLARE_API_TOKEN: env.CLOUDFLARE_API_TOKEN,

          DB_CONNECTION: env.DB_CONNECTION,
          CF_D1_DATABASE_ID: env.CF_D1_DATABASE_ID,

          MAIL_MAILER: env.MAIL_MAILER,

          PWD_METHOD: env.PWD_METHOD,
          BCRYPT_ROUNDS: env.BCRYPT_ROUNDS,
          TEXTURES_DRIVER: env.TEXTURES_DRIVER,
          FILESYSTEM_DRIVER: env.FILESYSTEM_DRIVER,
          AWS_ACCESS_KEY_ID: env.AWS_ACCESS_KEY_ID,
          AWS_SECRET_ACCESS_KEY: env.AWS_SECRET_ACCESS_KEY,
          AWS_BUCKET: env.AWS_BUCKET,
          AWS_DEFAULT_REGION: env.AWS_DEFAULT_REGION,
          AWS_ENDPOINT: env.AWS_ENDPOINT,
          AWS_URL: env.AWS_URL,

          CLOUDFLARE_KV_NAMESPACE_ID: env.CLOUDFLARE_KV_NAMESPACE_ID,
          CLOUDFLARE_KV_PREFIX: env.CLOUDFLARE_KV_PREFIX,
          CACHE_STORE: env.CACHE_STORE,
          CACHE_DRIVER: env.CACHE_DRIVER,
          SESSION_DRIVER: env.SESSION_DRIVER,
          QUEUE_CONNECTION: env.QUEUE_CONNECTION,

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
    const url = new URL(request.url)
    if (url.pathname.startsWith('/app')) {
      return environment.ASSETS.fetch(request)
    }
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
