# Fresh Core – administration and export review

## One configuration
- One admin renderer. Old advanced URL opens the same screen with advanced settings expanded.
- Manifest controls and connection permissions appear once. Advanced settings only configure SEO provider, update server, and update policy; saving them does not overwrite connector switches.
- REST, write, accounting and invoice keys and token-bearing URLs are revealed individually through the existing capability/nonce-protected AJAX endpoint.
- Diagnostics aggregate only when requested on the Core screen. Poll export status only during active jobs; no full export during page rendering.

## Loading lifecycle
| Trigger | Work |
| --- | --- |
| plugins_loaded | Includes and registers hooks for REST, content/SEO, accounting, CRM, Eda events, telemetry, scheduler and updater; admin registration only in admin. |
| Frontend | SEO filters/rendering where the chosen provider permits; telemetry samples 1/50 requests and slow/high-memory/fatal requests; scheduler existence check. |
| Post/term/menu/plugin changes | Mark snapshot dirty; near refresh only if automatic full export enabled. |
| Admin dashboard | Cached local SEO summary; console has separate telemetry/module summaries. |
| Core settings | Read options and current job; no full export; credentials fetched on request. |
| Manual export | Plan snapshot, schedule one batch at a time; last step verifies file sizes/hashes and atomically publishes manifest. |
| Every 15 minutes | Recovery heartbeat; full snapshot only when automatic full export is enabled and dirty. |
| REST requests | Existing route, permission and key contracts unchanged. |
| WooCommerce events | Existing dirty marker, invoice links and Eda notifications; no change in this PR. |
| Plugin update checks | Existing updater filters and central package hash validation. |

## Fixes and scope
First export must include the same metadata contract as later exports, including read_only, capabilities, privacy, commerce and updates. Commerce feed URL points to the actual published snapshot. Incremental SEO JSON uses persisted byte offset, not append-mode ftell; retry truncates uncommitted bytes. Resume waiting scheduler jobs instead of replacing their state. Protect newly created token parent and token directories against directory listings. Existing REST URLs, keys/options, route permissions, CRM, WooCommerce and SEO provider storage are not migrated or renamed.

## Deployment gate (staging first)
1. Finish any currently active export before upgrade; old in-flight SEO indexes may already contain malformed JSON and should be rebuilt if invalid.
2. Run PHP lint, CRM smoke and batch export smoke; use a staging WordPress with Elementor + AIOSEO and separately WooCommerce.
3. Check clean install first export and upgrade with existing manifest; open same configuration from old advanced URL; verify advanced save does not alter connector switches.
4. Test no raw keys in initial HTML, reveal/copy for each credential; rotate exposed credentials explicitly, not as part of upgrade.
5. Check every manifest file against SHA-256 and JSON validity, verify no directory listing, HTTP 200 from Boban host and fresh read sync. Test scheduler disabled/manual recovery.
6. Verify Boban SEO write on approved test field, Linda content read/preview/write, Eda accounting and invoice link, Ema CRM contacts, Karel read and update checks. No production changes until confirmed.
7. Monitor frontend timings, PHP errors and cron queue. Large catalog snapshot memory, accumulated historical snapshots, and stale-job recovery across interrupted PHP processes require separate load testing; do not enable automatic full exports globally.

No automatic credential rotation, release publication, production installation or provider migration in this change.
