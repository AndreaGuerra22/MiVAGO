# Analisi dei Requisiti — MiVago

# 1. Scopo del Sito e Modello del Bar

MiVago (*Travel Log & Itinerary Hub*) è una piattaforma web *community-driven* progettata per consentire ai viaggiatori di condividere diari di viaggio strutturati giorno per giorno, con valutazioni e costi di alloggi, visite e locali e consigli pratici verificati, offrendo al contempo uno strumento rapido e affidabile per chi cerca ispirazione per organizzare una vacanza.

Secondo il **Modello del Bar** adottato nelle linee guida di progettazione del corso, l'ecosistema di MiVago si articola in quattro componenti fondamentali:

1. **Contenuti, messaggi e interazioni possibili**: Racconti di viaggio suddivisi in giorni e tappe (alloggi, visite ed escursioni, ristorazione), valutazione da 1 a 5 e costo di ogni tappa, budget totale del viaggio, consigli pratici su visite, trasporti e prenotazioni (tramite campi di testo libero), filtraggio multi-criterio degli itinerari e moderazione editoriale tramite attribuzione dello stato «Verificato».
2. **Strumenti tecnici di accesso**: Applicazione web sviluppata per l'ambiente di produzione dipartimentale (**Debian 13, PHP 8.4.27, MariaDB 11.8.6**) mediante **HTML5 serializzato con sintassi XML rigorosa** (tag e attributi minuscoli, tag vuoti chiusi *&lt;br /&gt;*, valori tra doppie virgolette e attributi booleani espliciti come *required="required"*), **CSS3 puro** con approccio *&lt;span lang="en"&gt;Mobile-First&lt;/span&gt;* e **JavaScript puro** (senza framework o librerie esterne). L'architettura garantisce la netta separazione tra struttura, presentazione e comportamento: lato server la logica PHP (connessa a MariaDB su *localhost* tramite **MySQLi** con codifica *utf8mb4* e sessioni `$_SESSION`) popola template HTML puri tramite `file_get_contents()`, applicando il principio di sicurezza *&lt;span lang="en"&gt;filter input, escape output&lt;/span&gt;* contro *&lt;span lang="en"&gt;SQL Injection&lt;/span&gt;* e *&lt;abbr title="Cross-Site Scripting"&gt;XSS&lt;/abbr&gt;*; le password sono salvate solo come hash. Lato client gli script operano in modalità non intrusiva (*&lt;span lang="en"&gt;unobtrusive JavaScript&lt;/span&gt;* e *&lt;span lang="en"&gt;feature detection&lt;/span&gt;*, senza gestori eventi inline nell'HTML). Il sistema utilizza esclusivamente **percorsi e link relativi**, applica la **doppia validazione degli input** (client JavaScript e server PHP) e assicura una trasformazione elegante (piena navigabilità e fruibilità delle funzioni principali anche con CSS o JavaScript disabilitati e tramite *&lt;span lang="en"&gt;screen reader&lt;/span&gt;* NVDA e VoiceOver).
3. **Gestori**: Il gruppo di sviluppo e gli amministratori della piattaforma, responsabili della manutenzione tecnica, della sicurezza dei dati e della verifica qualitativa dei diari pubblicati dagli utenti al fine di prevenire *spam* o contenuti non conformi.
4. **Frequentatori**: Viaggiatori italofoni con differenti abitudini di spesa, composizione del nucleo di viaggio ed esigenze di accessibilità, che consultano o alimentano l'archivio della *community*.

# 2. Audience, Convenzioni e Strategia di Localizzazione

Il portale si rivolge a un'audience locale composta da utenti di lingua italiana che viaggiano sia sul territorio nazionale sia all'estero. Si adotta pertanto una strategia di **localizzazione italiana** coerente su tutta l'applicazione, rispettando le convenzioni esterne ed interne del web:

* **Lingua primaria del documento**: Elemento radice *&lt;html&gt;* impostato con *lang="it"* (e *xml:lang="it"* per la serializzazione XML). Poiché il sito è localizzato per un pubblico italofono, si evita l'uso improprio di bandiere nazionali per indicare lingue.
* **Formati locali**: Valuta espressa in Euro (*€*) e mostrata con importi interi (il database conserva i decimali, l'arrotondamento avviene in PHP al momento della visualizzazione), unità di misura metriche e date nel formato italiano *GG/MM/AAAA*.
* **Marcatura dei termini stranieri e delle sigle**: Poiché il dominio tratta destinazioni internazionali e terminologia turistica globale, ogni parola straniera, forestierismo non adattato o nome proprio estero viene marcato con l'attributo *lang* appropriato (es. *&lt;span lang="en"&gt;low budget&lt;/span&gt;*, *&lt;span lang="en"&gt;check-in&lt;/span&gt;*, *&lt;span lang="ja-Latn"&gt;Shinkansen&lt;/span&gt;*) per garantire la corretta pronuncia da parte dei sintetizzatori vocali, affiancando il tag *&lt;abbr title="..."&gt;* per sigle e acronimi.

# 3. Modellazione del Dominio e Struttura dell'Informazione

Per garantire sia l'usabilità nella compilazione dei moduli sia la normalizzazione della base di dati in **Terza Forma Normale (3NF)**, il diario adotta un modello gerarchico **Viaggio → Giorni → Tappe**, ordinato temporalmente:

* **Viaggio (Itinerario)**: Entità principale che raccoglie i metadati generali e il racconto complessivo dell'esperienza. Ha un autore, un paese di destinazione principale (che appartiene a un continente), una sola tipologia di viaggio scelta da un elenco predefinito (Avventura, Relax, Culturale, Gastronomico, Romantico, Road Trip, Famiglia), le date di inizio e fine, il budget totale e lo stato di moderazione.
* **Giorno**: Non è un'entità a sé, ma il numero del giorno del viaggio (1, 2, 3...) a cui ogni tappa è associata.
* **Tappa (da 1 a N per viaggio)**: Singolo elemento di un giorno, collocato in un ordine preciso all'interno del giorno stesso. Ogni tappa appartiene a uno di tre **ambiti**:
  * **Alloggio** (es. albergo, B&B, campeggio): al massimo uno per giorno;
  * **Visita / Escursione** (es. mare, montagna, lago, città, attrazione): con in più la durata in ore e un consiglio pratico;
  * **Ristorazione** (es. ristorante, baracchino, *&lt;span lang="en"&gt;fast food&lt;/span&gt;*).

  Ogni tappa ha una tipologia coerente con il proprio ambito, un nome, una località (città o zona), una descrizione libera, un **voto da 1 a 5** e un **costo**.

## Scelta di perimetro funzionale (Assenza di commenti di terzi)

Per mantenere focalizzata l'architettura informativa ed evitare ridondanza di valutazioni e complessità non necessarie nei moduli, il sistema non prevede recensioni o commenti lasciati da altri utenti sotto gli itinerari pubblicati. L'affidabilità dei contenuti è garantita esclusivamente dalle valutazioni strutturate dell'autore del viaggio e dal processo di revisione editoriale dell'Amministratore.

## Esempio applicativo di modellazione (Itinerario di 14 giorni)

1. **Testata del Viaggio (Riepilogo generale)**:
   * **Titolo del viaggio**: Giappone tra tradizione e futuro: da Tokyo a Osaka
   * **Destinazione**: Giappone (continente: Asia)
   * **Date**: dal 01/04/2026 al 14/04/2026 (la durata di 14 giorni è calcolata dalle date, non inserita a mano)
   * **Budget totale**: 2400 €
   * **Tipologia di viaggio**: Culturale
   * **Sintesi (campo di testo libero)**: Riassunto introduttivo di massimo 3 righe pensato per una lettura rapida nel *feed* e per la *meta description* SEO (Search Engine Optimization).
   * **Racconto (campo di testo libero)**: Resoconto complessivo dell'esperienza e consigli generali (es. attivazione dell'abbonamento ferroviario all'arrivo).
   * **Stato di moderazione**: *In attesa di verifica* oppure *Verificato* (gestito esclusivamente dall'Amministratore, che viene registrato insieme alla data di verifica).
2. **Suddivisione in Giorni e Tappe (sequenza ordinata)**:
   * **Giorno 1 — Tokyo**:
     * *Tappa 1 — Alloggio (albergo)*: Sakura Hostel Asakusa, Tokyo — *Voto*: 4 su 5 — *Costo*: 45 € — *Descrizione*: ostello pulito vicino alla metropolitana.
     * *Tappa 2 — Visita (attrazione)*: Tempio Senso-ji, Tokyo — *Voto*: 5 su 5 — *Costo*: 0 € — *Durata*: 2 ore — *Consiglio pratico*: arrivare prima delle 08:00 per evitare la folla.
     * *Tappa 3 — Ristorazione (ristorante)*: locale di *ramen* ad Asakusa — *Voto*: 4 su 5 — *Costo*: 12 €.
   * **Giorno 6 — Kyoto**:
     * *Tappa 1 — Alloggio (albergo)*: Ryokan Gion, Kyoto — *Voto*: 5 su 5 — *Costo*: 90 €.
     * *Tappa 2 — Visita (attrazione)*: Fushimi Inari, Kyoto — *Voto*: 5 su 5 — *Costo*: 0 € — *Durata*: 3 ore — *Consiglio pratico*: prenotare in anticipo il posto lato Monte Fuji sullo *Shinkansen*.
   * **Giorno 11 — Osaka**:
     * *Tappa 1 — Alloggio (albergo)*: Business Hotel Namba, Osaka — *Voto*: 4 su 5 — *Costo*: 60 €.
     * *Tappa 2 — Visita (città)*: escursione giornaliera a Hiroshima e Miyajima — *Voto*: 5 su 5 — *Costo*: 40 € — *Durata*: 9 ore.

# 4. Categorie di Utenti e Gruppi Omogenei

## 4.1 Classi di Utenza Funzionali e Operazioni CRUD

Utenti registrati e amministratori sono distinti dal ruolo associato al proprio account; l'accesso avviene tramite un'unica pagina di *&lt;span lang="en"&gt;login&lt;/span&gt;*. Per la correzione sono previste le credenziali *admin* / *admin* (amministratore) e *user* / *user* (utente registrato).

* **Visitatore (Utente non autenticato — Solo lettura)**:
  * *Obiettivi*: Esplorare il catalogo degli itinerari, applicare filtri di ricerca e consultare nel dettaglio riepiloghi, giorni, tappe, voti, costi e consigli pratici.
  * *Filtri disponibili*: area geografica (paese o continente), fascia di budget (intervalli sul budget totale), durata (calcolata dalle date), tipologia. Il filtro per tipologia mostra prima i viaggi le cui tappe sono tutte della tipologia scelta e poi quelli che ne contengono almeno una.
* **Utente Registrato (Utente autenticato — CRUD completo sui propri contenuti)**:
  * *Obiettivi*: Documentare e condividere i propri itinerari di viaggio contribuendo all'archivio della *community*.
  * *Operazioni CRUD*:
    * **Create**: Crea un nuovo itinerario inserendo la testata (titolo, destinazione, tipologia, date, budget, sintesi e racconto) e aggiungendo progressivamente le tappe di ogni giorno (ambito, tipologia, nome, località, descrizione, voto, costo; per le visite anche durata e consiglio pratico).
    * **Read**: Consulta tutti gli itinerari pubblici sul portale e accede alla propria area personale («I miei viaggi») per monitorare lo stato di moderazione dei propri contenuti (*In attesa di verifica* o *Verificato*).
    * **Update**: Modifica i dati generali, i testi liberi, i costi o i voti di un proprio itinerario, aggiunge o rimuove singole tappe e ne cambia l'ordine (giorno e posizione nel giorno). La modifica di un itinerario già verificato lo riporta allo stato *In attesa di verifica*, così l'Amministratore può rileggere il nuovo contenuto.
    * **Delete**: Elimina definitivamente un proprio itinerario (e tutte le tappe ad esso associate) dal portale.
* **Amministratore (Gestore autenticato — CRUD di moderazione)**:
  * *Obiettivi*: Garantire l'affidabilità, la correttezza formale e la qualità editoriale dei contenuti pubblicati.
  * *Operazioni CRUD*:
    * **Read**: Accede al pannello di moderazione con la coda completa degli itinerari pubblicati, filtrabili per stato di verifica.
    * **Update**: Approva un itinerario attribuendogli lo stato e il distintivo «Verificato» (oppure ne revoca la verifica), conferendogli priorità di ordinamento nel *feed* e nei risultati di ricerca.
    * **Delete**: Rimuove definitivamente dal database qualsiasi itinerario che violi le linee guida della piattaforma o contenga *spam*.

## 4.2 Profili Tipo (Gruppi Omogenei di Viaggiatori) e Intenti di Ricerca

Per progettare un'architettura informativa efficace evitando stereotipi arbitrari, l'utenza di MiVago è segmentata in tre **gruppi omogenei** definiti in base agli obiettivi informativi, alle modalità di pianificazione e alle **ricerche tipiche sui motori di ricerca**:

1. **Viaggiatore Indipendente / *Low-Budget***:
   * *Caratteristiche*: Organizza viaggi itineranti o di lunga durata (es. zaino in spalla, *interrail*, escursioni naturalistiche) con forte attenzione al contenimento dei costi.
   * *Esigenze informative*: Utilizza intensamente i filtri per fascia di budget e tipologia; consulta il costo di ogni tappa e cerca nei testi liberi indicazioni logistiche su alloggi economici, trasporti pubblici e orari di affluenza; in fase di pubblicazione redige tappe ricche di dettagli pratici.
   * *Ricerche tipiche sui motori di ricerca*: «itinerario Giappone 14 giorni fai da te budget», «quanto costa un viaggio zaino in spalla in Giappone», «consigli trasporti e ostelli Tokyo Kyoto».
2. **Nucleo Familiare o Gruppo Organizzato**:
   * *Caratteristiche*: Pianifica vacanze per 3 o più partecipanti privilegiando comfort, sicurezza e ritmi di spostamento sostenibili.
   * *Esigenze informative*: Consulta prioritariamente il riepilogo iniziale per valutare la fattibilità complessiva dell'itinerario; attribuisce elevata rilevanza al voto delle tappe (alloggi, visite e ristoranti, su scala da 1 a 5) e alla chiarezza della suddivisione in giorni.
   * *Ricerche tipiche sui motori di ricerca*: «vacanza famiglia Londra 2 settimane itinerario», «itinerari sicuri con bambini capitale europea», «migliori zone dove dormire a Londra con famiglia».
3. **Coppia o Turista Culturale / Esperienziale**:
   * *Caratteristiche*: Ricerca mete mirate (città d'arte, capitali europee, itinerari enogastronomici) con durata predefinita (fine settimana lungo o settimana).
   * *Esigenze informative*: Naviga la *homepage* lasciandosi guidare dagli itinerari contrassegnati dal distintivo «Verificato» e filtra i risultati per destinazione, tipologia (es. Culturale, Romantico, Gastronomico) e durata.
   * *Ricerche tipiche sui motori di ricerca*: «itinerario culturale 5 giorni Kyoto e Nara», «giro enogastronomico weekend lungo», «cosa vedere a Tokyo in 5 giorni itinerario».

## 4.3 Requisito Trasversale: *Universal Design*

Trasversalmente a tutti i gruppi omogenei descritti, l'utenza comprende persone con disabilità motorie, sensoriali (visive o uditive) o cognitive, oltre ad utenti in condizioni situazionali di mobilità. Sia l'interfaccia web di MiVago (conforme alle linee guida WCAG 2.2 AA e navigabile integralmente via tastiera e *screen reader*) sia la struttura testuale dei giorni e delle tappe sono progettate affinché l'accesso alle informazioni logistiche risulti pieno e privo di barriere per ogni categoria di utente.
