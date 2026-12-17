# Analisi SEO (*Search Engine Optimization*) — MiVago

# 1. Obiettivi Strategici, Analisi di Mercato e *Competitor*

L'ottimizzazione per i motori di ricerca di **MiVago** ha l'obiettivo di intercettare **traffico organico qualificato** (utenti interessati a pianificare o condividere un itinerario reale), privilegiando la pertinenza delle visite rispetto al volume generico.

* **Analisi dei *Competitor***:
  * *Portali generalisti di recensioni (es. TripAdvisor)*: offrono un volume enorme di schede singole (ristoranti, hotel), ma risultano dispersivi per chi cerca un itinerario logico completo con stima complessiva dei costi.
  * *Blog di viaggio personali e piattaforme di tracciamento (es. Turisti per Caso, Polarsteps)*: presentano spesso racconti narrativi non strutturati, privi di filtri omogenei su budget/durata o appesantiti da commenti non moderati.
* **Posizionamento Differenziante di MiVago**: il portale si colloca nella nicchia degli **itinerari strutturati giorno per giorno**, in cui ogni giorno è composto da tappe (alloggi, visite, ristorazione), combinando una sintesi iniziale, la trasparenza sui costi reali in Euro di ogni tappa e del viaggio, la valutazione da 1 a 5 di ogni tappa e la revisione editoriale tramite il distintivo «Verificato».

# 2. Analisi dell'Intento di Ricerca (Search Intent) e Keyword Research

In conformità alle linee guida del corso, le parole chiave sono state suddivise per **intento di ricerca** e **livello di specificità**:

* **Classificazione per Intento**:
  * *Navigazionale*: ricerche mirate al marchio o alle sezioni del portale (es. *MiVago itinerari, MiVago viaggi verificati*).
  * *Informazionale*: ricerche orientate alla pianificazione pratica di un viaggio (es. *itinerario Giappone 14 giorni fai da te, quanto costa viaggio Tokyo Kyoto Osaka, dove dormire a Londra con famiglia*).
  * *Partecipativa / Transazionale*: utenti pronti a registrarsi per pubblicare la propria esperienza (es. *condividere diario di viaggio online, pubblicare itinerario vacanza*).
* **Strategia *Short-Tail* vs *Long-Tail***:
  * *Parole chiave Short-Tail (1-2 termini)*: alto volume di ricerca ma elevata concorrenza (es. *itinerari di viaggio, diari di viaggio, vacanze fai da te*). Utilizzate principalmente nelle pagine di primo livello (*Homepage* ed *Esplora Itinerari*).
  * *Parole chiave Long-Tail (3+ termini)*: minor volume ma altissima pertinenza e tasso di conversione (es. *itinerario Giappone 14 giorni fai da te budget, vacanza famiglia Londra 2 settimane itinerario, itinerario culturale 5 giorni Kyoto e Nara*). Intercettate dinamicamente dalle singole schede itinerario, grazie al titolo del viaggio e alle località delle tappe.

## Matrice di Mappatura *Keyword* per Pagina

| Pagina del Sito | Tipologia *Keyword* | Query Target Principali | Obiettivo di Conversione |
| :---- | :---- | :---- | :---- |
| **Homepage** (*index.php*) | Navigazionale / *Short-Tail* | *MiVago, itinerari di viaggio verificati, diari di viaggio community* | Accesso agli itinerari in evidenza o al catalogo |
| **Esplora Itinerari** (*itinerari.php*) | Informazionale / Media coda | *cerca itinerari vacanza, itinerari low budget Europa Asia, viaggi organizzati fai da te* | Applicazione filtri e apertura scheda viaggio |
| **Scheda Itinerario** (*itinerari.php?id=…*) | Informazionale / *Long-Tail* | *itinerario [Paese] [N] giorni, costi e tappe [Città 1] [Città 2], dove dormire a [Città]* | Lettura completa di giorni, tappe e consigli pratici |
| **Chi Siamo** (*pagine-secondarie/chiSiamo.html*) | Navigazionale / Informazionale | *come pubblicare diario di viaggio, MiVago progetto* | Registrazione nuovo utente |

Nella scheda itinerario i segnaposto sono ricavati dai dati del viaggio: *[Paese]* dalla destinazione, *[N]* dalla durata calcolata tra data di inizio e data di fine, *[Città]* dalle località delle tappe (in particolare degli alloggi per le query «dove dormire»).

# 3. Ottimizzazione *SEO On-Page*

Ogni pagina di MiVago applica tecniche **White Hat** conformi agli standard W3C, evitando qualsiasi pratica penalizzante quali *keyword stuffing* (ripetizione innaturale di parole chiave) o *cloaking* / testo nascosto.

* **Meta Tag Dinamici e Univoci (*&lt;head&gt;*)**:
  * **Tag *&lt;title&gt;***: univoco per ogni pagina, lungo **50–60 caratteri**, con le parole chiave più rilevanti posizionate all'inizio e il nome del brand in coda (es. *&lt;title&gt;Giappone da Tokyo a Osaka in 14 giorni — Itinerario | MiVago&lt;/title&gt;*). Nelle schede itinerario è generato da PHP a partire dal **titolo del viaggio**.
  * **Tag *&lt;meta name="description" ... /&gt;***: univoco e persuasivo (**150–160 caratteri**) per massimizzare il CTR (Click-Through Rate) nei risultati di ricerca (SERP — Search Engine Results Page). Nelle schede itinerario viene popolato dinamicamente tramite PHP a partire dal campo **Sintesi**, troncato a 160 caratteri senza spezzare le parole.
  * **Tag *&lt;meta name="keywords" ... /&gt;***: pur essendo ignorato dai principali motori moderni per prevenire abusi, viene incluso in forma coerente e sobria (5–8 termini strettamente aderenti al contenuto reale della pagina) nel rispetto delle convenzioni didattiche del corso.
* **Struttura Semantica dei Contenuti e Intestazioni**:
  * **Gerarchia *&lt;h1–h6&gt;***: presenza di un solo *&lt;h1&gt;* per pagina coerente con il *&lt;title&gt;* (nella scheda dettaglio è il titolo del viaggio), seguito da *&lt;h2&gt;* per le sezioni principali (*Riepilogo*, *Racconto*, *Giorno 1*, *Giorno 2*...) e *&lt;h3&gt;* per ogni tappa del giorno (nome e località, es. *Tempio Senso-ji — Tokyo*), al cui interno trovano posto descrizione, voto, costo e, per le visite, durata e consiglio pratico.
  * **Enfasi semantica e leggibilità**: posizionamento dei concetti chiave nel primo paragrafo introduttivo, uso del tag semantico *&lt;strong&gt;* (anziché *&lt;b&gt;*) per evidenziare dati logistici rilevanti, marcatura *lang* sui toponimi/forestierismi e mantenimento dell'**Indice Gulpease > 60** per ridurre la frequenza di rimbalzo (*bounce rate*).
* **Ottimizzazione delle Immagini**:
  * Nomi file parlanti in minuscolo separati da trattino (es. *itinerario-giappone-tokyo-asakusa.jpg* anziché *IMG_0421.jpg*).
  * Compressione e ridimensionamento preventivo per contenere il peso della pagina e velocizzare il caricamento.
  * Specifica esplicita degli attributi *width* e *height* per prevenire slittamenti del layout (*Cumulative Layout Shift*) e attributo *alt* descrittivo del soggetto fotografato senza imbottitura artificiale di parole chiave.
* **Architettura dei Link Interni (*Internal Linking*)**:
  * Utilizzo esclusivo di ancore descrittive e parlanti: il titolo del viaggio è il testo del collegamento alla scheda, e i collegamenti brevi (es. *«Leggi tappe»*) sono completati da un testo nascosto con il titolo del viaggio; mai *«Clicca qui»*.
  * Collegamenti bidirezionali tra la *Homepage*, la pagina *Esplora Itinerari* (con filtri per area geografica, budget, durata e tipologia) e le singole schede itinerario, garantendo che nessuna pagina pubblica sia orfana e distribuendo efficacemente il *PageRank* interno.

# 4. Ottimizzazione *SEO* Tecnica e Architettura Server

L'infrastruttura lato server (**PHP 8.4.27 / MariaDB 11.8.6**) è progettata per agevolare la scansione (*crawling*) e l'indicizzazione (*indexing*):

* **URL Parlanti e Portabilità**: impiego di parametri leggibili e semantici (es. *itinerari.php?id=12&amp;titolo=giappone-tokyo-osaka*, dove il secondo parametro è ricavato dal titolo del viaggio e il viaggio viene individuato solo tramite *id*) combinato con percorsi esclusivamente relativi per garantire il corretto funzionamento sia in locale sia sul server dipartimentale.
* **Gestione dei Codici di Stato HTTP**: restituzione esplicita degli *header* HTTP corretti tramite PHP (*200 OK* per risorse valide, *301 Moved Permanently* per eventuali reindirizzamenti canonici e *404 Not Found* con pagina di errore personalizzata e navigabile quando viene richiesto un itinerario inesistente o eliminato, evitando falsi positivi *Soft 404*).
* **Controllo della Scansione** (*robots.txt* **e** *sitemap.xml*):
  * *robots.txt*: posizionato nella radice del sito per consentire l'accesso ai crawler sulle pagine informative e sul catalogo pubblico (*Allow: /index.php*, *Allow: /itinerari.php*, *Allow: /pagine-secondarie/*), bloccando invece le aree riservate, i flussi di autenticazione e la moderazione (*Disallow: /areaPersonale.php*, *Disallow: /nuovoViaggio.php*, *Disallow: /login.php*, oltre alle pagine di registrazione e del pannello di moderazione).
  * *sitemap.xml*: mappa XML aggiornata con l'elenco degli URL (Uniform Resource Locator) pubblici canonici e degli itinerari approvati con stato «Verificato», corredata dai tag *&lt;loc&gt;*, *&lt;lastmod&gt;* (ricavato dalla data di ultima modifica o di verifica del viaggio) e *&lt;priority&gt;*.
* **Gestione dei Contenuti Duplicati (*rel="canonical"*)**: inserimento del tag *&lt;link rel="canonical" ... /&gt;* in *itinerari.php*: per il catalogo punta all'URL senza parametri di filtro, per consolidare l'indicizzazione ed evitare la duplicazione causata dalle diverse combinazioni dei filtri (*?budget=...&amp;durata=...*); per la scheda di un viaggio punta all'URL con il solo identificativo del viaggio.
* **Dati Strutturati (*Schema.org*) e *Mobile-First Indexing***: predisposizione di metadati semantici JSON-LD (*TouristTrip / Article*) per favorire la generazione di *Rich Snippet* in SERP e sviluppo *Mobile-First* in CSS3/JavaScript puri per garantire tempi di risposta rapidi sui *Core Web Vitals*.

# 5. Strategia *SEO Off-Page* e Piano di Monitoraggio

* **Link Building Naturale (*White Hat*)**: promozione organica della qualità dei contenuti attraverso la condivisione degli itinerari «Verificati» verso blog di viaggiatori indipendenti, forum tematici e portali universitari, evitando rigorosamente tecniche sanzionate come l'acquisto di link o lo scambio reciproco massivo (*link farm*).
* **Monitoraggio Post-Rilascio**:
  * **Google Search Console**: verifica della proprietà del dominio, invio della *sitemap.xml*, controllo dello stato di indicizzazione delle pagine, individuazione di eventuali errori di scansione (404/500) e analisi delle query reali che generano impressioni e clic.
  * **Analisi del Traffico**: monitoraggio del tempo di permanenza sulle schede itinerario e del tasso di completamento della registrazione per affinare nel tempo le parole chiave *long-tail*, i titoli e le sintesi dei viaggi.
