# SkyndaFynda – Prisvakt
SkyndaFynda är en second hand-butik som säljer kläder på kommission, ungefär som Sellpy fast för en mindre butik. Kunder lämnar in plagg, butiken säljer dem och säljaren får en del av priset. Varje plagg har ett lägsta pris som säljaren har godkänt.

## Problemet
Plagg som inte säljs blir liggande. Idag måste butiken sänka priser en produkt i taget, och det tar tid.

## Lösningen
SkyndaFynda Admin är ett WordPress-plugin som visar hur länge varje plagg har legat ute. Admin kan välja flera produkter och sänka priset på alla samtidigt, men aldrig under säljarens lägsta pris. Allt som pluginet gör loggas.

## Varför Shopify
Vi gick igenom Shopify, WooCommerce och BigCommerce i kursen. Jag valde WooCommerce för att lära mig något nytt. Eftersom WooCommerce körs i WordPress kan jag bygga funktionen som ett eget plugin direkt i butikens admin, och använda hooks för att lägga till egna fält på produkterna.

Nackdelen är att jag själv ansvarar för server och drift, vilket Shopify hade skött åt mig.

## Teknik
WordPress, WooCommerce, PHP, MariaDB, Docker.

## Kom igång lokalt
    1. Starta Docker Desktop
    2. docker compose up -d
    3. Öppna http://localhost:8080

## Struktur
plugin/ – SkyndaFynda Admin (pluginet)
theme/ – butikens eget tema