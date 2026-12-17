# SkyndaFynda

SkyndaFynda är en secondhandbutik som säljer kläder på kommission, ungefär som Sellpy fast för en mindre butik. Kunder lämnar in plagg, butiken fotar, prissätter och säljer dem, och säljaren får en del av priset när plagget säljs. Varje plagg har ett lägsta pris som säljaren har godkänt.

**Live:** https://skyndafynda-admin-production.up.railway.app
Inloggning till admin finns i inlämningen. Sajten ligger på Railways provperiod som tar slut runt den 13 januari 2027.

## Problemet

Plagg som inte säljs blir hängande. För att få dem sålda behöver butiken sänka priset, men i WooCommerce görs det en produkt i taget. Butiken måste dessutom själv hålla koll på hur länge varje plagg har hängt och vilket lägsta pris säljaren gått med på.

## Lösningen

**SkyndaFynda Admin** är ett eget WordPress-plugin som:

- visar alla plagg till salu sorterade på hur länge de har hängt i butiken
- låter admin filtrera (kategori, minst X dagar) och välja flera plagg samtidigt
- sänker priset på alla valda plagg med procent eller kronor, men aldrig under säljarens lägsta pris
- visar en förhandsvisning innan något ändras
- loggar allt det gör och visar historiken på en egen sida
- kan ångra en hel prissänkning

I admin kallas batchfunktionen **prissänkning** och loggen **historik**, eftersom det är ord som en butiksanställd själv skulle använda.

## Kraven

| Krav | Var det finns |
|---|---|
| Valfri e-handelsplattform | WordPress + WooCommerce |
| Produkter administreras i plattformens admin | WooCommerce produkter, med två egna fält: *Inlämnad* och *Lägsta pris* |
| Eget tema | `theme/` – ett klassiskt tema byggt från grunden |
| Google Analytics via Google Tag Manager | `theme/inc/gtm.php` + en GTM-container med en GA4-tagg |
| Egen funktionalitet med kod | `plugin/` – SkyndaFynda Admin |
| Deployat | Railway, byggs från det här repot med `Dockerfile` |
| **VG:** loggning på egen URL | *WooCommerce → SkyndaFynda historik*, `/wp-admin/admin.php?page=skyndafynda-log` |
| **VG:** batchfunktion | *WooCommerce → SkyndaFynda*, `/wp-admin/admin.php?page=skyndafynda` |

## Så testar du

1. Logga in på `/wp-admin` med uppgifterna från inlämningen.
2. Gå till **WooCommerce → SkyndaFynda**. Plaggen är sorterade så att de som hängt längst kommer först.
3. Välj *Ullkappa*, *Kjol i skinnimitation*, *Vintage läderjacka* och *Ganni mössa*.
4. Skriv **20** och välj **procent** → **Förhandsgranska**. Här syns de fyra fallen som verktyget hanterar:
   - Ullkappan sänks från 899 till 719 kr
   - Kjolen skulle bli 239 kr men stannar på lägsta pris, 249 kr
   - Läderjackan ligger redan på lägsta pris och hoppas över
   - Mössan saknar lägsta pris och hoppas över
5. Klicka **Sänk pris**. Du hamnar i historiken för just den prissänkningen.
6. Klicka **Ångra den här prissänkningen**. Priserna går tillbaka och ångrandet loggas också.
7. Gå till butiken. Sänkta plagg visas med överstruket pris och etiketten *Sänkt!*, eller *Sista chansen* när plagget ligger på lägsta pris.

## Hur pluginet fungerar

Det nya priset sparas som **reapris** i WooCommerce. Ordinarie pris rörs aldrig, så butiken visar automatiskt det gamla priset överstruket, och det går att ångra.

Det här har jag byggt in för att det ska vara säkert att använda:

- **Behörighet och nonces** på alla formulär. Bara användare med `manage_woocommerce` ser sidorna.
- **Förhandsvisningen räknas om** när admin klickar på *Sänk pris*, eftersom ett pris kan ha ändrats under tiden.
- **Ingen dubbelkörning.** Varje prissänkning får ett ID redan i förhandsvisningen. Finns ID:t redan i loggen körs den inte igen, även om någon dubbelklickar eller laddar om sidan.
- **Ångra skriver inte över senare ändringar.** Har någon ändrat priset för hand efter prissänkningen hoppas det plagget över.
- **Lägsta pris kan inte vara högre än priset.** Försöket sparas inte, men det loggas.
- **SQL** går genom `$wpdb->prepare()` och allt som skrivs ut escapas.

### Struktur

```
plugin/
├── skyndafynda-admin.php        Startpunkt: laddar klasserna och kopplar in dem
├── includes/
│   ├── class-product-data.php   Läser inlämningsdatum och lägsta pris från en produkt
│   ├── class-product-fields.php Fälten Inlämnad och Lägsta pris på produktsidan
│   ├── class-price-rule.php     Räknar ut nytt pris (använder inte WordPress, så den går att testa)
│   ├── class-admin-page.php     Översikten och förhandsvisningen
│   ├── class-price-lowering.php Sänker priserna och loggar varje plagg
│   ├── class-price-undo.php     Ångrar en prissänkning
│   ├── class-logger.php         Skriver och läser loggen (tabellen wp_sf_log)
│   ├── class-log-page.php       Historiksidan
│   ├── class-installer.php      Skapar loggtabellen
│   └── class-assets.php         Laddar CSS och JS, bara på pluginets egna sidor
├── templates/                   HTML för översikt, förhandsvisning och historik
└── assets/                      admin.css och admin.js

theme/
├── front-page.php               Startsidan
├── woocommerce.php              Ramen runt butikens sidor
├── header.php, footer.php, index.php
├── inc/
│   ├── gtm.php                  Google Tag Manager
│   ├── woocommerce.php          Etiketter och "Har hängt här i X dagar"
│   ├── home-helpers.php         Hjälpfunktioner för startsidan
│   └── icons.php                SVG-ikoner
└── assets/                      CSS och bilder

seed/                            Produkter (CSV) och produktbilder
tests/                           Tester för prisuträkningen
```

Temat och pluginet är separata. Temat hämtar lägsta pris och inlämningsdatum från pluginet för att visa etiketterna, men kollar först att pluginet är aktivt så att butiken inte kraschar om det stängs av.

## Varför WooCommerce

Vi gick igenom Shopify, WooCommerce och BigCommerce i kursen. Jag valde WooCommerce för att lära mig något nytt. Eftersom WooCommerce körs i WordPress kunde jag bygga funktionen som ett plugin direkt i butikens admin och använda hooks för att lägga till egna fält på produkterna.

Nackdelen är att jag själv ansvarar för server och drift, vilket Shopify hade skött åt mig. Det märktes under deployen (se nedan).

## Kom igång lokalt

Kräver Docker Desktop.

```bash
docker compose up -d
```

1. Öppna http://localhost:8080 och installera WordPress.
2. Installera och aktivera **WooCommerce** under *Tillägg*.
3. Aktivera **SkyndaFynda Admin** under *Tillägg* och temat **SkyndaFynda** under *Utseende → Teman*.
4. Importera produkterna: *Produkter → Importera* → välj `seed/produkter.csv`. Kolla att kolumnerna `Meta: _sf_intake_date` och `Meta: _sf_floor_price` står som *Import as meta data*. Bilderna hämtas automatiskt från `seed/bilder/` på GitHub.
5. Skapa en meny under *Utseende → Menyer* och välj platsen *Huvudmeny*.

`plugin/` och `theme/` är kopplade direkt in i containern, så ändringar syns utan omstart.

## Tester

Prisuträkningen ligger i en egen klass som inte använder WordPress, så den kan testas direkt i terminalen:

```bash
php tests/price-rule-test.php
```

Testerna täcker vanlig sänkning, sänkning som stannar på lägsta pris, plagg som redan ligger på lägsta pris, plagg utan lägsta pris, sänkning i kronor och ogiltiga regler.

## Deploy

Sajten körs på Railway med en WordPress-tjänst och en MySQL-databas. Varje `git push` till `main` bygger om sajten.

`Dockerfile` utgår från WordPress officiella image, laddar ner WooCommerce och kopierar in pluginet och temat. Produktbilderna sparas på en volym (`wp-content/uploads`) så att de finns kvar mellan deployer.

### Problem jag stötte på

- **"More than one MPM loaded":** Apache kraschade direkt på Railway. WordPress-imagen stänger av en Apache-modul när den byggs, men på Railway är den påslagen igen när containern startar. Lösningen var att stänga av de extra modulerna i `CMD`, alltså vid varje start i stället för vid bygget.
- **Kunde inte ladda upp filer:** volymen för uppladdningar ägdes av root, så WordPress fick inte skriva där. Löst med `chown` när containern startar.
- **Tom `theme/`-mapp:** Git sparar inte tomma mappar, så `COPY theme/` misslyckades innan temat fanns.

## Begränsningar och nästa steg

- **Cookies och GDPR:** Google Analytics laddas utan samtycke. En riktig butik behöver en cookie-banner med samtycke, till exempel via Consent Mode i GTM. Typsnitten hämtas från Google Fonts och borde i en riktig butik ligga på egen server av samma anledning.
- **Automatisk prissänkning:** idag sänker admin priset själv. Ett naturligt nästa steg vore en regel som körs varje vecka, till exempel "sänk 10 % på allt som hängt mer än 30 dagar".
- **Säljarvy:** säljaren kan inte själv se hur det går för sina plagg. Historiken finns redan per plagg, så det vore en bra grund för en sådan vy.
- **Produktbilderna är små** (248 × 333 pixlar), så på produktsidan visas de i naturlig storlek för att inte bli suddiga.

## Teknik

WordPress, WooCommerce, PHP 8, MariaDB/MySQL, Docker, Railway, Google Tag Manager, Google Analytics 4.