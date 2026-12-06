# Alin Bughiuș — masaj la domiciliu

## Reverificare SEO și performanță — 6 decembrie 2026

- Auditul live al celor nouă URL-uri canonice a confirmat titluri și descrieri distincte, un singur H1, JSON-LD parseabil, tarife consecvente, ancore interne existente și 45 de resurse publice accesibile înaintea optimizării. Testul oficial Google Rich Results pentru pagina masajului terapeutic a accesat pagina pe 6 decembrie și a raportat trei elemente valide: https://search.google.com/test/rich-results/result?id=XDLd5hLfN_DPAhN2zqM2dg. Validitatea nu garantează afișarea sau poziția în rezultate.
- Corectat un duplicat real: `/servicii/masaj-terapeutic/index.php/extra` returna pagina cu HTTP 200. Variantele PHP PATH_INFO primesc acum 404, inclusiv în șablonul PHP pentru toate serviciile. Variantele HTTP/www/index.php și directoarele serviciilor fără slash sunt redirecționate direct, cu 301, la URL-ul canonic final; parametrii de campanie sunt păstrați.
- Paginile publice încarcă un singur bundle CSS, în loc de 11 solicitări pentru homepage și 7 pentru servicii. `tools/build-public-css.php` păstrează ordinea cascadei și generează `home.bundle.css`, `service.bundle.css` și manifestul privat cu versiune din hashul conținutului. Rulează generatorul după orice editare a surselor CSS incluse.
- Cele patru fonturi publice folosesc WOFF2, cu aceleași caractere și metrici ca TTF-urile originale. Fișierele scad de la 235.220 la 97.688 bytes; față de cei 125.631 bytes comprimați transferați anterior în testul browserului, economia este de aproximativ 22%. Originalele și licențele OFL sunt păstrate. Regenerare: `python tools/build-fonts.py`, cu dependența de build `fonttools[woff]`.
- Imaginea hero corespunzătoare ecranului și fonturile principale sunt preîncărcate. Fonturile au cache de un an, imaginile WebP de o lună. Loaderul Google folosește prioritate de rețea redusă, fără amânarea înregistrării evenimentelor sau schimbarea destinațiilor Ads. GA4 păstrează acum titlul public distinct al fiecărei pagini, fără parametri ori date din formular.
- Datele structurate leagă pagina de autorul identificat, de breadcrumbs și de adresa serviciului concret. Textele alternative pentru previzualizările sociale descriu imaginea reală.
- QA browser: mobil 390×844 și laptop 1280×720, fără overflow sau erori în consolă; hero-ul încape în viewportul laptopului. „Vezi serviciile” dezvăluie opt carduri, legătura deschide pagina corectă, iar formularul de programare și disponibilitatea se încarcă. Nu s-au trimis rezervări sau conversii Ads de test.
- Măsurare de laborator live: conexiune simulată 1,6 Mbps/150 ms, CPU ×4, cache dezactivat, viewport mobil 390×844: LCP 2.764 ms, CLS aproximativ 0,0064. Acesta nu este un raport Core Web Vitals din traficul real și nu măsoară INP reprezentativ. API-ul PageSpeed a răspuns 429, deci nu se raportează un scor Lighthouse sau o îmbunătățire procentuală a LCP fără bază comparabilă.
- Accesul Search Console a fost reverificat: conturile disponibile Alexie Popescu și Cab IT Expert nu pot accesa proprietatea domeniului. Nu s-a creat alt proprietar sau alt cod DNS. Indexarea efectivă, interogările, pozițiile și Core Web Vitals din trafic necesită acces în contul deținătorului.
- Googlebot, bingbot, OAI-SearchBot, ChatGPT-User, Claude-SearchBot și PerplexityBot au primit HTTP 200 în verificarea User-Agent. Blocarea serverului pentru `ClaudeBot` rămâne HTTP 403 și necesită intervenția găzduirii; nu a fost dezactivată protecția globală.
- Verificări trecute local și live: `node tests/seo-test.mjs`, `node tests/measurement-test.mjs`, PHP lint, verificarea sintaxei JavaScript, `python tools/check-live.py` și `git diff --check`. Sitemapul păstrează data de 5 decembrie: această intervenție este tehnică, fără rescriere substanțială a conținutului serviciilor.

## Actualizare SEO și măsurare — 5 decembrie 2026

- Cele opt servicii au pagini canonice în `/servicii/<slug>/`, redate pe server cu H1, descriere și metadate distincte, legături interne și acces la același formular de programare. Textele primite pe 4 decembrie sunt în `app/service-copy.php` și actualizează și cardurile din homepage.
- Butonul „Vezi serviciile” din hero duce la lista de servicii și dezvăluie toate cele opt carduri.
- `app/seo.php` generează JSON-LD `Organization`, `Person`, `WebSite`, `WebPage`, `OfferCatalog`, `Service`, `FAQPage` și, pe paginile serviciilor, `BreadcrumbList`. Nu se inventează o adresă fizică și nu se adaugă markup de recenzii proprii.
- `robots.txt` permite tuturor crawlerelor, inclusiv AI, accesul la conținutul public. API, admin, confirmări și directoare private rămân excluse; răspunsurile private au și `X-Robots-Tag: noindex`.
- `sitemap.xml`, `llms.txt` și ghidul public `agents.md` se generează din catalog cu `php tools/generate-discovery.php YYYY-MM-DD`, folosind data modificării reale. Ghidul pentru dezvoltare este separat, în `AGENTS.md` la rădăcina repository-ului. Fișierele Markdown nu sunt în general publice; doar `public/agents.md` are excepția explicită.
- GA4 folosește un singur loader cu ID-ul `G-E0L7GVF1B2`. Clicurile sunt trimise ca `phone_click`, `whatsapp_click` și `booking_click`, pe homepage și pe cele opt pagini ale serviciilor. `booking_click` înseamnă deschiderea formularului, nu o rezervare finalizată. Destinațiile Ads existente rămân distincte de aceste evenimente.
- `?measurement_debug=1` activează evenimentele GA4 de diagnostic, suprimă conversiile Ads și împiedică deschiderea apelului/WhatsApp pentru QA. Originea externă a traficului este păstrată fără query sau cale privată; nu se trimit date de formular ori tokenuri.
- Diagnosticul live a identificat blocarea CSP a colectorului `region1.analytics.google.com`, care nu este subdomeniu al `google-analytics.com`. Au fost permise `analytics.google.com` și `*.analytics.google.com` numai pentru colectarea de pe paginile publice; protecția paginilor private și restricțiile pentru scripturi sunt păstrate.
- Fluxul GA4 a fost verificat în interfața contului: proprietate `AlinBughius.ro` (`558691925`), flux `16118232616`, ID `G-E0L7GVF1B2`.
- După corectarea CSP, testul din 5 decembrie a fost confirmat în DebugView: `booking_click`, `phone_click` și `whatsapp_click`, câte un eveniment pentru fiecare clic, plus `page_view` și cele două evenimente combinate `contact_click`. Colectorul regional a răspuns HTTP 204 pentru toate cele trei evenimente cerute. Testul nu a deschis apeluri/WhatsApp și nu a trimis conversii Ads. La cererea proprietarului, toate trei au fost marcate ca evenimente cheie în proprietatea `AlinBughius.ro` pe 5 decembrie 2026, cu numărare o dată pe eveniment și fără valoare monetară prestabilită. Starea a fost verificată după reîncărcarea paginii GA4.
- Înregistrarea TXT Search Console furnizată de proprietar a fost adăugată cu confirmarea sa și verificată în DNS autoritativ. Confirmarea din Search Console se face în contul care a emis codul; proprietatea nu apare în conturile Search Console disponibile în sesiunea de lucru.
- Verificare SEO fără executarea scripturilor: `node tests/seo-test.mjs`. Pentru verificarea live: setează `SEO_TEST_ORIGIN=https://alinbughius.ro`.
- Verificarea HTTP live a confirmat accesul pentru Googlebot, bingbot, OAI-SearchBot, GPTBot, ChatGPT-User, Claude-SearchBot, Claude-User, PerplexityBot, Perplexity-User și Google-Extended. `ClaudeBot` primește separat HTTP 403 de la LiteSpeed, inclusiv cu format complet de User-Agent. Blocarea nu provine din robots.txt; în cPanel nu există excepție individuală disponibilă. Este necesară intervenția furnizorului de găzduire, fără dezactivarea generală a protecției serverului. Aceste verificări simulează User-Agent-urile, nu certifică IP-urile reale ale crawlerelor.

Informațiile publice și accesul crawlerelor sprijină descoperirea conținutului; nu garantează o poziție Google sau o recomandare AI. `llms.txt` și `agents.md` sunt ghiduri suplimentare, nu mecanisme de clasare Google.

Site PHP 8.2+ fără framework, cu design responsive, fotografiile clientului, trei videoclipuri Instagram găzduite local, calendar de programări în timp real și CRM privat.

## Pornire locală

În PowerShell, din rădăcina proiectului:

```powershell
./tools/run-local.ps1
```

Deschide `http://127.0.0.1:8077/`. Scriptul activează OpenSSL pentru PHP și folosește un certificat CA pentru conexiunile SMTP. Serverul de dezvoltare ascultă doar pe calculatorul local; nu este server de producție.

## Publicare pe găzduire

1. PHP 8.2 sau mai nou, extensie OpenSSL, HTTPS și conexiuni SMTP externe pe portul 465. PHPMailer este inclus în `vendor/`.
2. Directorul public al domeniului trebuie să fie **doar `public/`**. Păstrează directoarele `app/`, `config/`, `storage/`, `vendor/` și `tools/` în afara lui. Pe un cont cPanel cu `public_html`, copiază conținutul `public/` în `public_html/`, iar directoarele private ca directoare-surori.
3. Copiază `config/example.php` în `config/local.php` și completează parola SMTP pe server. Configurația locală existentă este privată, ignorată de Git și exclusă din pachetul de livrare. Nu o muta în directorul public și nu o include în JavaScript.
4. Directorul `storage/` trebuie să fie inscriptibil de PHP, fără acces public. Recomandare: 0700 pentru director și 0600 pentru fișierele private, dacă găzduirea permite.
5. În `site_url` configurează adresa HTTPS reală, fără slash final. Implicit: `https://alinbughius.ro`.
6. Configurează o sarcină cron la 5 minute pentru `php /cale/privata/tools/retry-mail.php`. Aceasta reîncearcă livrările nereușite în primele 24 de ore și curăță înregistrările la 90 de zile după data programării sau a cererii, oricare este mai recentă. Cronul trebuie monitorizat de administrator.
7. Verifică autentificarea fără a trimite e-mailuri: `php tools/check-smtp.php`. Apoi efectuează o programare de test controlată după publicare, inclusiv confirmarea ei. Autentificarea SMTP nu garantează livrarea în Inbox; verifică SPF/DKIM/DMARC la furnizor.
8. Verifică răspunsul 403/404 pentru `/config/local.php`, `/storage/`, `/app/` și orice arhive/fișiere private. Nu publica arhiva veche, mesajele vocale sau `.runtime/`.

## Fluxul programării și CRM

- Vizitatorul alege serviciul și numărul de sesiuni consecutive permis pentru acel serviciu, apoi numai una dintre zilele și orele libere calculate în timp real. Completează nume, telefon, **e-mail obligatoriu**, zonă și informarea de contact.
- Prețul este recalculat pe server ca tarif per sesiune × număr de sesiuni, iar deplasarea se adaugă o singură dată atunci când zona o cere. Timpul blocat este `durată × sesiuni + pauză între sesiuni × (sesiuni - 1) + pauză finală`.
- În momentul trimiterii, serverul verifică din nou calendarul sub blocare exclusivă și reține intervalul. Două cereri nu pot ocupa aceeași oră, chiar dacă sunt trimise simultan.
- Alin primește solicitarea pe `bughius_alin@yahoo.com`, de la `contact@alinbughius.ro`. Vizitatorul primește dovada înregistrării, apoi confirmarea finală.
- Mesajul lui Alin conține un link privat de confirmare. Deschiderea linkului nu confirmă nimic; Alin apasă explicit butonul, apoi clientul primește confirmarea pe e-mail. Linkul este valabil 30 de zile și nu trebuie distribuit.
- `/admin/` oferă dashboard, CRM cu programări, căutare, stări, reprogramare și notițe interne, program săptămânal, excepții/concedii, durată, pauză între sesiuni, pauză finală și limită de sesiuni pe serviciu, servicii personalizate și schimbarea parolei.
- Contul inițial este `admin` / `admin`; parola poate fi schimbată oricând din secțiunea Securitate, fără blocarea accesului la CRM. Autentificarea are limitare de încercări, sesiune separată, cookie `HttpOnly`/`SameSite=Strict`, regenerarea sesiunii și CSRF.
- Calendarul, contul și programările sunt fișiere JSON private, scrise atomic și protejate cu lock-uri exclusive. Soluția este potrivită volumului actual; pentru echipă, mai multe locații sau trafic mare se recomandă migrare la o bază de date relațională.
- Solicitările au protecție CSRF, limitare de frecvență și deduplicare. Nu există plată online.
- Eșecurile de livrare sunt înregistrate separat pe destinatar; repetarea unei cereri nu retrimite canalele deja livrate. Dacă SMTP e indisponibil, formularul afișează situația, fără a pretinde că mesajele au ajuns.

## Design și conținut

Hero cu fotografia lui Alin, recenzii cu logo-ul Google original, secțiune cu trei Reel-uri, servicii și abonamente, beneficiile masajului acasă, prezentare și diplome, pașii programării, voucher, ghidul primei ședințe, FAQ și footer cu contact.

Animațiile respectă `prefers-reduced-motion`. Videoclipurile pornesc fără sunet numai când intră în ecran, se opresc în afara ecranului sau când fila este ascunsă, au buton de pauză și nu pornesc automat în modul de economisire a datelor. Niciun player Instagram nu este încărcat în pagină. Recenziile permit drag cu mouse-ul, swipe nativ pe telefon și navigare cu tastatura, săgeți și indicatori.

## Măsurare Google Ads și Analytics

- Google Ads: `AW-18478963280`, cu eticheta veche `AW-11103141014` păstrată temporar pentru conversiile existente.
- Conversia principală din contul actual pentru clic pe butoanele de telefon este `AW-18478963280/4uWiCIHdobcdENC0uutE` (`Apel din site – clic pe telefon`). Conversia veche pentru clic pe telefon/WhatsApp, `AW-11103141014/sLiECKP109YZEJb5sa4p`, este păstrată temporar pentru continuitatea istoricului.
- GA4: `G-E0L7GVF1B2`, adăugat la cererea utilizatorului pe 13 octombrie 2026. Folosește aceeași încărcare `gtag.js` ca Ads, fără page views duplicate. Nu modifică destinația conversiilor Ads existente și nu marchează automat programările drept conversii GA4.
- Clicurile reale pe telefon și WhatsApp trimit evenimentul GA4 `contact_click`, cu `contact_method=phone` sau `whatsapp`, plus evenimentele separate `phone_click` și `whatsapp_click`. Butoanele de deschidere a formularului trimit `booking_click`. Numai clicurile pe telefon trimit conversia principală către contul Ads actual. Evenimentele nu includ numărul, textul mesajului ori date de formular. Strategia de licitare și bugetul campaniei nu au fost modificate.
- Politica CSP permite colectorii HTTPS `*.google-analytics.com`, `analytics.google.com` și `*.analytics.google.com` numai pe paginile publice de prezentare, în directivele `connect-src` și `img-src`. Paginile private nu permit etichete terțe; nu s-au adăugat `unsafe-inline` sau `unsafe-eval`.
- La cererea explicită a utilizatorului, eticheta funcționează standard, fără banner și fără modul permanent denied. Nu fabricăm un acord printr-un apel consent/granted. Această configurație trebuie validată juridic; informarea nu înlocuiește consimțământul cerut de politica Google pentru UE: https://www.google.com/about/company/user-consent-policy/.
- Nu trimitem datele formularului sau tokenuri private; conversiile îmbunătățite nu au fost implementate. Eticheta se încarcă pe homepage și pe paginile dedicate serviciilor de pe domeniul live, nu pe localhost, API sau confirmarea privată. Personalizarea reclamelor nu este activată de codul nou.
- Teste fără trafic Google: `node tests/measurement-test.mjs`.
- Verificare GA4 în browser pe 13 octombrie: tagul real pregătea `page_view` și ambele variante `contact_click` către proprietatea furnizată. Cererile de colectare au fost interceptate înainte de trimitere, fără conversii în cont. La acea dată, primirea datelor în rapoarte nu a fost verificată. Primirea efectivă în DebugView a fost confirmată pe 5 decembrie, conform actualizării de mai sus.

## Publicare efectuată — 20 septembrie 2026

- URL: `https://alinbughius.ro/`; redirecționări 301 de la HTTP și www, cu păstrarea căii și parametrilor.
- Director FTP public: `/alinbughius.ro`; director privat dedicat: `/alinbughius-private`, separat de document root. Calea fizică a contului este `/home/cabitro`.
- FTPS cu verificarea completă a certificatului: `d108.dataserver.ro:21`. Acesta prezintă același certificat ca endpointul furnizat `ftp.cab-it.ro`; nu a fost dezactivată verificarea TLS pentru autentificare/transfer.
- Backup anterior în `.runtime/deploy-backup-20260920-205948/alinbughius.ro/`. Nu au fost modificate alte domenii din cont.
- PHP live 8.2.33, OpenSSL activ, stocare privată inscriptibilă, autentificare SMTP cu TLS verificat reușită. Nu s-au trimis mesaje reale către client pentru test.
- Teste automate live: `python tools/check-live.py` (redirecturi, acces privat blocat, API, video range). Fluxul complet de e-mailuri este verificat local cu captură, fără destinatari reali.
- **De configurat în panoul găzduirii:** cron la 5 minute, cu PHP CLI 8.2+, pentru `/home/cabitro/alinbughius-private/tools/retry-mail.php`. FTP nu configurează cron. Acesta gestionează reîncercările de e-mail și ștergerea la termen; trimiterea imediată a programărilor nu depinde de cron.

Surse autorizate: arhiva veche furnizată de client și profilul `@terapeut.alinbughius`. Cele trei clipuri sunt convertite în MP4/H.264 fără pistă audio; fiecare are link la Reel-ul original. Muzica de pe Instagram nu este redistribuită.

- `https://www.instagram.com/terapeut.alinbughius/reel/DfsdUrGoYck/` — primul clip, înlocuit la cerere pe 26 noiembrie 2026.
- `https://www.instagram.com/terapeut.alinbughius/reel/DbKlX-MIN6v/`
- `https://www.instagram.com/terapeut.alinbughius/reel/DaiuYXLq-uV/`

Fotografiile serviciilor și textele recenziilor provin din arhiva furnizată. Nu au fost inventate recenzii, număr de clienți sau rezultate terapeutice. Identitatea juridică a operatorului și informarea de confidențialitate trebuie validate de proprietar înainte de publicare.

Sigla WhatsApp din bara mobilă este activul vectorial original WhatsApp, preluat din resursa atribuită WhatsApp și documentată de Meta: https://commons.wikimedia.org/wiki/File:WhatsApp_Logo_green.svg.

## Teste

```powershell
php tests/booking-test.php
php tests/scheduler-test.php
node --check public/assets/site.js
node --check public/assets/video.js
```

Suita PHP capturează e-mailurile în `.runtime/` și nu trimite mesaje reale. Pentru testul HTTP folosește **un server separat**, cu `APP_MAIL_CAPTURE=1` și `APP_STORAGE_DIR` setat la `.runtime/test-http`, pe portul 8078, apoi rulează `node tests/http-test.mjs`. Nu activa captura pe site-ul live.

Testele verifică validarea, sesiunile consecutive, calculul prețului și al pauzelor, deplasarea, livrarea către ambele adrese, scenariile de eroare, deduplicarea, calendarul și suprapunerile, excepțiile, serviciile personalizate, protecția linkului privat, confirmarea și accesul CRM.
