export default {
  async scheduled(controller, env, _ctx) {
    const targetUrl = env.TARGET_HEALTH_URL || "https://automate.hazeeq.my/up";
    const startedAt = Date.now();

    try {
      const response = await fetch(targetUrl, {
        method: "GET",
        headers: {
          "User-Agent": "AutoMate-Cloudflare-KeepWarm/1.0",
        },
        signal: AbortSignal.timeout(55_000),
      });

      // Release response stream cleanly without buffering unbounded body in memory
      await response.body?.cancel();

      console.log(
        JSON.stringify({
          event: "keep_warm_ping",
          cron: controller.cron,
          scheduledTime: new Date(controller.scheduledTime).toISOString(),
          url: targetUrl,
          status: response.status,
          ok: response.ok,
          durationMs: Date.now() - startedAt,
        }),
      );

      if (!response.ok) {
        throw new Error(`Health check returned HTTP ${response.status}`);
      }
    } catch (error) {
      console.error(
        JSON.stringify({
          event: "keep_warm_error",
          cron: controller.cron,
          url: targetUrl,
          durationMs: Date.now() - startedAt,
          error: error instanceof Error ? error.message : String(error),
        }),
      );
      throw error;
    }
  },
};
