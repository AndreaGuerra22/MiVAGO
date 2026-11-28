# Analisi SEO (*Search Engine Optimization*) — MiVAGO

# 1\. Obiettivi Strategici, Analisi di Mercato e *Competitor*

L'ottimizzazione per i motori di ricerca di **MiVAGO** ha l'obiettivo di intercettare **traffico organico qualificato** (utenti interessati a pianificare o condividere un itinerario reale), privilegiando la pertinenza delle visite rispetto al volume generico.

* **Analisi dei *Competitor***:  
  * *Portali generalisti di recensioni (es. TripAdvisor)*: offrono un volume enorme di schede singole (ristoranti, hotel), ma risultano dispersivi per chi cerca un itinerario logico completo con stima complessiva dei costi.  
  * *Blog di viaggio personali e piattaforme di tracciamento (es. Turisti per Caso, Polarsteps)*: presentano spesso racconti narrativi non strutturati, privi di filtri omogenei su budget/durata o appesantiti da commenti non moderati.  
* **Posizionamento Differenziante di MiVAGO**: il portale si colloca nella nicchia degli **itinerari strutturati a macro-tappe geo-temporali**, combinando sintesi iniziale (*Debrief*), trasparenza sui costi reali in Euro, valutazione degli alloggi e revisione editoriale tramite il distintivo «Verificato».

# 2\. Analisi dell'Intento di Ricerca (Search Intent) e Keyword Research

In conformità alle linee guida del corso, le parole chiave sono state suddivise per **intento di ricerca** e **livello di specificità**:

* **Classificazione per Intento**:  
  * *Navigazionale*: ricerche mirate al marchio o alle sezioni del portale (es. *MiVAGO itinerari, MiVAGO viaggi verificati*).  
  * *Informazionale*: ricerche orientate alla pianificazione pratica di un viaggio (es. *itinerario Giappone 14 giorni fai da te, quanto costa viaggio Tokyo Kyoto Osaka, dove dormire a Londra con famiglia*).  
  * *Partecipativa / Transazionale*: utenti pronti a registrarsi per pubblicare la propria esperienza (es. *condividere diario di viaggio online, pubblicare itinerario vacanza*).  
* **Strategia *Short-Tail* vs *Long-Tail***:  
  * *Parole chiave Short-Tail (1-2 termini)*: alto volume di ricerca ma elevata concorrenza (es. *itinerari di viaggio, diari di viaggio, vacanze fai da te*). Utilizzate principalmente nelle pagine di primo livello (*Homepage* ed *Esplora Itinerari*).  
  * *Parole chiave Long-Tail (3+ termini)*: minor volume ma altissima pertinenza e tasso di conversione (es. *itinerario Giappone 14 giorni fai da te budget, vacanza famiglia Londra 2 settimane itinerario, itinerario culturale 5 giorni Kyoto e Nara*). Intercettate dinamicamente dalle singole schede itinerario e dalle macro-tappe.

## Matrice di Mappatura *Keyword* per Pagina

| Pagina del Sito | Tipologia *Keyword* | Query Target Principali | Obiettivo di Conversione |
| :---- | :---- | :---- | :---- |
| **Homepage** (*index.php*) | Navigazionale / *Short-Tail* | *MiVAGO, itinerari di viaggio verificati, diari di viaggio community* | Accesso agli itinerari in evidenza o al catalogo |
| **Esplora Itinerari** (*esplora.php*) | Informazionale / Media coda | *cerca itinerari vacanza, itinerari low budget Europa Asia, viaggi organizzati fai da te* | Applicazione filtri e apertura scheda viaggio |
| **Scheda Itinerario** (*itinerario.php*) | Informazionale / *Long-Tail* | *itinerario* *\[Destinazione\] \[N\] giorni, costi e tappe \[Città 1\] \[Città 2\], dove dormire a \[Città\]* | Lettura completa delle tappe e dei consigli pratici |
| **Come Funziona / Chi Siamo** (*info.php*) | Navigazionale / Informazionale | *come pubblicare diario di viaggio, MiVAGO progetto* | Registrazione nuovo utente |

# 3\. Ottimizzazione *SEO On-Page*

Ogni pagina di MiVAGO applica tecniche **White Hat** conformi agli standard W3C, evitando qualsiasi pratica penalizzante quali *keyword stuffing* (ripetizione innaturale di parole chiave) o *cloaking* / testo nascosto.

* **Meta Tag Dinamici e Univoci (*\<head\>*)**:  
  * **Tag *\<title\>***: univoco per ogni pagina, lungo **50–60 caratteri**, con le parole chiave più rilevanti posizionate all'inizio e il nome del brand in coda (es. *\<title\>Giappone da Tokyo a Osaka in 14 giorni — Itinerario \| MiVAGO\</title\>*).  
  * **Tag** *\<**meta name="description" ... /\>*****:** univoco e persuasivo (**150–160 caratteri**) per massimizzare il CTR (Click-Through Rate) nei risultati di ricerca (SERP — Search Engine Results Page). Nelle schede itinerario viene popolato dinamicamente tramite PHP a partire dal campo *Sintesi iniziale (Debrief)*.  
  * **Tag *\<meta name="keywords" ... /\>****:* pur essendo ignorato dai principali motori moderni per prevenire abusi, viene incluso in forma coerente e sobria (5–8 termini strettamente aderenti al contenuto reale della pagina) nel rispetto delle convenzioni didattiche del corso.  
* **Struttura Semantica dei Contenuti e Intestazioni**:  
  * **Gerarchia *\<h1–h6\>***: presenza di un solo *\<h1\>* per pagina coerente con il *\<title\>* (titolo dell'itinerario nella scheda dettaglio), seguito da *\<h2\>* per le sezioni principali (*Riepilogo generale*, *Tappa 1 — Tokyo*, *Tappa 2 — Kyoto*) e *\<h3\>* per le sottosezioni (*Alloggio*, *Consigli pratici*).  
  * **Enfasi semantica e leggibilità**: posizionamento dei concetti chiave nel primo paragrafo introduttivo, uso del tag semantico *\<strong\>* (anziché *\<b\>)* per evidenziare dati logistici rilevanti, marcatura *lang* sui toponimi/forestierismi e mantenimento dell'**Indice Gulpease \> 60** per ridurre la frequenza di rimbalzo (*bounce rate*).  
* **Ottimizzazione delle Immagini**:  
  * Nomi file parlanti in minuscolo separati da trattino (es. *itinerario-giappone-tokyo-asakusa.jpg* anziché *IMG\_0421.jpg*).  
  * Compressione e ridimensionamento preventivo per contenere il peso della pagina e velocizzare il caricamento.  
  * Specifica esplicita degli attributi *width* e *height* per prevenire slittamenti del layout (*Cumulative Layout Shift*) e attributo *alt* descrittivo del soggetto fotografato senza imbottitura artificiale di parole chiave.  
* **Architettura dei Link Interni (*Internal Linking*)**:  
  * Utilizzo esclusivo di ancore descrittive e parlanti (es. *«Scopri l'itinerario di 14 giorni in Giappone»*, mai *«Clicca qui»*).  
  * Collegamenti bidirezionali tra la *Homepage*, la pagina *Esplora* (con filtri per area geografica e tipologia) e le singole schede itinerario, garantendo che nessuna pagina pubblica sia orfana e distribuendo efficacemente il *PageRank* interno.

4\. Ottimizzazione *SEO* Tecnica e Architettura Server

L'infrastruttura lato server (**PHP 8.4.27 / MariaDB 11.8.6**) è progettata per agevolare la scansione (*crawling*) e l'indicizzazione (*indexing*):

* **URL Parlanti e Portabilità**: impiego di parametri leggibili e semantici (es. *itinerario.php?id=12\&titolo=giappone-tokyo-osaka-14-giorni*) combinato con percorsi esclusivamente relativi per garantire il corretto funzionamento sia in locale sia sul server dipartimentale.  
* **Gestione dei Codici di Stato HTTP**: restituzione esplicita degli *header* HTTP corretti tramite PHP (*200 OK* per risorse valide, *301 Moved Permanently* per eventuali reindirizzamenti canonici e *404 Not Found* con pagina di errore personalizzata e navigabile quando viene richiesto un itinerario inesistente o eliminato, evitando falsi positivi *Soft 404*).  
* **Controllo della Scansione** *(robots.txt* **e** *sitemap.xml***)**:  
  * *robots.txt*: posizionato nella radice del sito per consentire l'accesso ai crawler sulle pagine informative e sul catalogo pubblico (*Allow: /index.php*, *Allow: /esplora.php, Allow: /itinerario.php*), bloccando invece le aree riservate, i flussi di autenticazione e la moderazione (*Disallow: /area-personale.php, Disallow: /admin/, Disallow: /login.php, Disallow: /registrazione.php*).  
  * *sitemap.xml*: mappa XML aggiornata con l'elenco degli URL (Uniform Resource Locator) pubblici canonici e degli itinerari approvati con stato «Verificato», corredata dai tag *\<loc\>, \<lastmod\> e \<priority\>*.  
* **Gestione dei Contenuti Duplicati (***rel="canonical"***)**: inserimento del tag *\<link* *rel="canonical" ... /\>* nella pagina *Esplora Itinerari* per consolidare l'indicizzazione sull'URL principale ed evitare la duplicazione causata dalle diverse combinazioni dei parametri di filtraggio (*?budget=...\&durata=...*).  
* **Dati Strutturati (*Schema.org*) e *Mobile-First Indexing***: predisposizione di metadati semantici JSON-LD (*TouristTrip / Article*) per favorire la generazione di *Rich Snippet* in SERP e sviluppo *Mobile-First* in CSS3/JavaScript puri per garantire tempi di risposta rapidi sui *Core Web Vitals*.

# 5\. Strategia *SEO Off-Page* e Piano di Monitoraggio

* **Link Building Naturale (*White Hat*)**: promozione organica della qualità dei contenuti attraverso la condivisione degli itinerari «Verificati» verso blog di viaggiatori indipendenti, forum tematici e portali universitari, evitando rigorosamente tecniche sanzionate come l'acquisto di link o lo scambio reciproco massivo (*link farm*).  
* **Monitoraggio Post-Rilascio**:  
  * **Google Search Console**: verifica della proprietà del dominio, invio della *sitemap.xml*, controllo dello stato di indicizzazione delle pagine, individuazione di eventuali errori di scansione (404/500) e analisi delle query reali che generano impressioni e clic.  
  * **Analisi del Traffico**: monitoraggio del tempo di permanenza sulle schede itinerario e del tasso di completamento della registrazione per affinare nel tempo le parole chiave *long-tail* e le sintesi *Debrief*.

