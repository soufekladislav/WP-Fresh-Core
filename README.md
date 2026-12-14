# WP-Fresh-Core

> **Společná architektura Fresh Crackers (9. 12. 2026):** [FRESH-ARCHITECTURE.md](FRESH-ARCHITECTURE.md) – cílový standard a role tohoto projektu; má přednost před historickými návrhy architektury. Starší dokumentace zůstává evidencí dosavadního stavu.

Fresh Core pro konektivitu digitální firmy s WP

## RSS obrázky (0.7.12)
Standardní `/feed/` a RSS2 feedy kategorií doplní `media:thumbnail` s URL a rozměry náhledového obrázku veřejného publikovaného článku. Bez nového endpointu, bez archivace, bez změny textu, enclosure či DB. Nezávislé na konfiguraci konektorů. Bez náhledového obrázku se element nevytváří. Volitelný vývojářský filtr `fresh_core_rss_featured_image_enabled` umožňuje vypnout funkci, pokud ji zajišťuje jiný plugin. Po aktualizaci vyprázdnit případnou cache feedu (LiteSpeed/CDN) a ověřit XML i náhledy v Fresh News (RAM cache do 10 minut).
