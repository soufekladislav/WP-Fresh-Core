# Distribuce Fresh Core

Pro standardní aktualizátor Fresh Core na webu Fresh Crackers nahraj do adresáře `wp-content/uploads/fresh-crackers/fresh-core/`:

- `download/fresh-core.zip`
- `download/public/update.json` jako `update.json`

Oba soubory musejí pocházet ze stejné verze. Public manifest odkazuje na ZIP na www.freshcrackers.cz. GitHub manifest `download/update.json` je určen pouze pro klienty, jejichž nastavená URL manifestu je přímo na raw.githubusercontent.com. Nepoužívej jej při publikování na Fresh Crackers.

Aktualizátor vyžaduje stejnou HTTPS doménu a adresář manifestu a ZIPu, plus správný SHA-256. Neměň bezpečnostní kontrolu. Po publikování vymaž případnou CDN/cache pro obě URL a v administraci Fresh Core zvol Zkontrolovat aktualizaci. Při chybě zkontroluj zobrazenou zprávu Update server. Instalace stávajícího pluginu přes WordPress ZIP s potvrzením nahrazení je alternativou; neodinstalovávej plugin.
