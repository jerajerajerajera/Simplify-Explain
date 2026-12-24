# Bugregister Simplify Explain

> Elke gefikste bug staat hier, met de test die hem bewaakt (WR-11). Een terugkerende bug is een regressie: zoek
> eerst uit waarom de test hem niet ving. Een rij weghalen mag niet, de test weghalen ook niet. Nieuwe nummers geeft de
> repo-thread zelf met het prefix van deze repo (WR-8); Startvulling 2-11 (V35): de
> bugs die twee keer of vaker terugkwamen, uit CHANGELOG en projectnotities. "Nog geen test" is een open punt voor
> de repo-thread.

| Nr | Datum | Wat zag de gebruiker | Oorzaak | Fix (versie) | Regressietest | Teruggekomen | Regel |
|---|---|---|---|---|---|---|---|
| B9 | 1.0.5 | Instellingspagina scrolt als geheel met Simplify 1.5 | Formulier zonder `s-fit` | 1.0.5 | `tests/panel/smoke.php`: "the settings page fits the content card and does not scroll the page" (rood op 1.0.4, groen vanaf 1.0.5) | 0× (patroon met andere add-ons) | P-7 |
| EX-B1 | 21-11 | Een wachtwoord in een adres in de log (`mysql://gebruiker:wachtwoord@localhost`) ging mee naar de AI-dienst | `LogCheck::sanitize()` kende alleen `password=`-vormen, e-mailadressen, IP's en lange tokens; het deel vóór de `@` in een adres bleef staan zodra de host geen domeinnaam was | Unreleased | `tests/logcheck.php`: "password in an address hidden" en de vier checks eronder (rood op cb960c4) | 0× | P-36 |
| EX-B2 | 21-11 | (Audit vóór stable.) Een mislukte Test bij Ollama heet "The key does not work", terwijl Ollama geen sleutel heeft maar een adres | Eén titel voor elke mislukte Test | Unreleased: bij een eigen server "The test failed" (32 talen); de uitleg eronder zegt wat er mis is | `tests/panel/smoke.php`: "Ollama on the admin's own server explains the console without a key" (regels over de titel van Test; rood op 77226a2) | 0× | P-35 |
| EX-B3 | 2026-12-23 | (Keuring Opus 5.6.) Sommige wachtwoorden en sleutels gingen leesbaar naar de AI-dienst: `DB_PASSWORD=`, `RCON_PASSWORD:`, JSON (`"password":"x"`), `--password x`, `+rcon_password x`, `CF_API_KEY=`, `-Dtoken=`, de sleutel na `Authorization: Bearer`, Discord-webhooks en ingekorte IPv6-adressen | `LogCheck::sanitize()` zocht hele woorden (`\bpassword\b`), dus niet met een voorvoegsel of een aanhalingsteken ertussen, en verborg na `Authorization:` alleen het woord "Bearer" | Unreleased: de naam telt ook als deel van een langere naam, de waarde mag tussen aanhalingstekens staan of na een spatie op de opdrachtregel; `Class::method`, `TokenMismatchException` en `:::25565` blijven leesbaar | `tests/logcheck.php`: "hidden (EX-B3)" en "stays (EX-B3)" (22 rood op de oude code) | 0× | P-36 |
| EX-B4 | 2026-12-24 | Het Explain-venster had geen kruisje, en op de telefoon lag de onderbalk over de knop Close | Een lege `modalHeading` laat Filament de kop met het kruisje weglaten; het venster van Filament (z-index 40) ligt onder de onderbalk van Simplify | Unreleased: eigen kruisje in de kop van het venster, ook tijdens het lezen en na een fout; het venster ligt boven de onderbalk en alleen het midden scrolt | `tests/panel/smoke.php`: "the Explain window has its own close button, also while it reads and after an error" | 0× | P-31 |

## Patronen

Bugs met dezelfde oorzaak, en de regel of check die het hele patroon voorkomt.
- **Pagina scrolt** (B9: kern 6×, Toolkit, Server Maker, Explain, Hosting): P-7. Elke instellingspagina van een add-on
  heeft `s-fit` en een smoke-stap die dat controleert; elk kernscherm een audit `scroll-*`.
- **Updatepad** (B11, kern 1.4.4 en 1.5.1): P-28. Upgradetest met echte 0.7.0-instellingen in `checks.yml`.
- **Testpaneel lijkt niet op het echte paneel** (B15 Egg Updates 1.1.3/1.1.4, kern-audit): P-31. Smoke en audit bootsen
  het echte paneel na (volle nodes, echte eggs, 20+ servers, nep-plugin).
