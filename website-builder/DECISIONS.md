# Decisions

- Laravel 12 + Blade keeps the requested Laravel/MySQL product in one service without a separate frontend build.
- Gemini Developer API is called through Laravel's HTTP client. The Gemini key is server-side configuration only. Search grounding is retained; Laravel validates JSON shape after generation.
- Source text and files are treated as untrusted input. The prompt tells Gemini not to follow embedded instructions, and to ask about name collisions and conflicting facts.
- Draft and live snapshots are distinct; regenerating or editing does not silently update a published site.
- Uploads are private at rest. Photos are exposed only through a published site's media route.

## Cut

Custom domains, themes, analytics, billing, teams, verified email, reset mail, queues, and scrape proxies. The app uses synchronous generation and a single site template. The demo video link was not recorded or uploaded in this workspace.

## Next

Install PHP/Composer, run migrations, and verify against MySQL. Add a dedicated answer-resolution UI, SSRF DNS pinning/rebinding protection, queue and usage limits, then record and host the five-minute demo for two real businesses with owner/source review.
