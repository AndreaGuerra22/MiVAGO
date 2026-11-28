# Analisi dei Requisiti — MiVAGO

# 1\. Scopo del Sito e Modello del Bar

MiVAGO (*Travel Log & Itinerary Hub*) è una piattaforma web *community-driven* progettata per consentire ai viaggiatori di condividere itinerari strutturati, recensioni di alloggi ed escursioni e consigli pratici verificati, offrendo al contempo uno strumento rapido e affidabile per chi cerca ispirazione per organizzare una vacanza.

Secondo il **Modello del Bar** adottato nelle linee guida di progettazione del corso, l'ecosistema di MiVAGO si articola in quattro componenti fondamentali:

1. **Contenuti, messaggi e interazioni possibili**: Racconti di viaggio suddivisi in tappe logiche, valutazioni sugli alloggi, stima dei costi sostenuti, consigli pratici su trasporti e prenotazioni (tramite campi di testo libero), filtraggio multi-criterio degli itinerari e moderazione editoriale tramite attribuzione dello stato «Verificato».  
2. **Strumenti tecnici di accesso**: Applicazione web sviluppata per l'ambiente di produzione dipartimentale (**Debian 13, PHP 8.4.27, MariaDB 11.8.6**) mediante **HTML5 serializzato con sintassi XML rigorosa** (tag e attributi minuscoli, tag vuoti chiusi *\<br /\>*, valori tra doppie virgolette e attributi booleani espliciti come *required="required"*), **CSS3 puro** con approccio *\<span lang="en"\>Mobile-First\</span\>* e **JavaScript puro** (senza framework o librerie esterne). L'architettura garantisce la netta separazione tra struttura, presentazione e comportamento: lato server la logica PHP (connessa a MariaDB su *localhost* tramite **MySQLi** con codifica *utf8mb4* e sessioni *\$\_SESSION*) popola template HTML puri tramite f*ile\_get\_contents()*, applicando il principio di sicurezza *\<span lang="en"\>filter input, escape output\</span\>* contro *\<span lang="en"\>SQL Injection\</span\> e \<abbr title="Cross-Site Scripting"\>XSS\</abbr\>*; lato client gli script operano in modalità non intrusiva (*\<span lang="en"\>unobtrusive JavaScript\</span\>* e *\<span lang="en"\>feature detection\</span\>*, senza gestori eventi inline nell'HTML). Il sistema utilizza esclusivamente **percorsi e link relativi**, applica la **doppia validazione degli input** (client JavaScript e server PHP) e assicura una trasformazione elegante (piena navigabilità e fruibilità delle funzioni principali anche con CSS o JavaScript disabilitati e tramite *\<span lang="en"\>screen reader\</span\>* NVDA e VoiceOver).  
3. **Gestori**: Il gruppo di sviluppo e gli amministratori della piattaforma, responsabili della manutenzione tecnica, della sicurezza dei dati e della verifica qualitativa dei diari pubblicati dagli utenti al fine di prevenire *spam* o contenuti non conformi.  
4. **Frequentatori**: Viaggiatori italofoni con differenti abitudini di spesa, composizione del nucleo di viaggio ed esigenze di accessibilità, che consultano o alimentano l'archivio della *community*.

# 2\. Audience, Convenzioni e Strategia di Localizzazione

Il portale si rivolge a un'audience locale composta da utenti di lingua italiana che viaggiano sia sul territorio nazionale sia all'estero. Si adotta pertanto una strategia di **localizzazione italiana** coerente su tutta l'applicazione, rispettando le convenzioni esterne ed interne del web:

* **Lingua primaria del documento**: Elemento radice *\<html\>* impostato con *lang="it"* (e *xml:lang="it"* per la serializzazione XML). Poiché il sito è localizzato per un pubblico italofono, si evita l'uso improprio di bandiere nazionali per indicare lingue.  
* **Formati locali**: Valuta espressa in Euro (*€*) con importi interi semplificati, unità di misura metriche e date nel formato italiano *GG/MM/AAAA*.  
* **Marcatura dei termini stranieri e delle sigle**: Poiché il dominio tratta destinazioni internazionali e terminologia turistica globale, ogni parola straniera, forestierismo non adattato o nome proprio estero viene marcato con l'attributo *lang* appropriato (es. *\<span lang="en"\>low budget\</span\>, \<span lang="en"\>check-in\</span\>*, *\<span lang="ja"\>Shinkansen\</span\>*) per garantire la corretta pronuncia da parte dei sintetizzatori vocali, affiancando il tag *\<abbr title="..."\>* per sigle e acronimi.

# 3\. Modellazione del Dominio e Struttura dell'Informazione

Per garantire sia l'usabilità nella compilazione dei moduli sia la normalizzazione della base di dati in **Terza Forma Normale (3NF)**, la struttura informativa non vincola il diario a singole schede giornaliere ripetitive, bensì adotta un modello gerarchico a **Macro-Tappe** ordinabili geograficamente e temporalmente:

* **Viaggio (Itinerario)**: Entità principale che raccoglie i metadati generali e il riepilogo complessivo dell'esperienza.  
* **Tappa (da 1 a N per viaggio)**: Frazione logica o base geografica dell'itinerario (una città o un'area visitata per uno o più giorni consecutivi), associata all'alloggio di riferimento e a un diario testuale libero con consigli logistici.

## Scelta di perimetro funzionale (Assenza di commenti di terzi)

Per mantenere focalizzata l'architettura informativa ed evitare ridondanza di valutazioni e complessità non necessarie nei moduli, il sistema non prevede recensioni o commenti lasciati da altri utenti sotto gli itinerari pubblicati. L'affidabilità dei contenuti è garantita esclusivamente dalle valutazioni strutturate dell'autore del viaggio e dal processo di revisione editoriale dell'Amministratore.

## Esempio applicativo di modellazione (Itinerario di 14 giorni)

1. **Testata del Viaggio (Riepilogo generale)**:  
   * **Titolo del viaggio**: Giappone tra tradizione e futuro: da Tokyo a Osaka  
   * **Destinazione / Area Geografica**: Asia — Giappone  
   * **Durata complessiva**: 14 giorni  
   * **Budget complessivo speso (a persona)**: 2400 € (fascia: Media)  
   * **Tipologia / Stile di viaggio**: Culturale / Zaino in spalla  
   * **Sintesi iniziale (*Debrief* breve — campo di testo libero)**: Riassunto introduttivo di massimo 3 righe pensato per una lettura rapida nel *feed* e per l'ottimizzazione dei meta tag SEO (Search Engine Optimization).  
   * **Stato di moderazione**: *In attesa di verifica* oppure *Verificato* (gestito esclusivamente dall'Amministratore).  
2. **Suddivisione in Tappe (Sequenza ordinata 1..N)**:  
   * **Tappa 1 — Tokyo (Giorni 1-5)**:  
     * *Città / Luogo*: Tokyo  
     * *Alloggio*: Sakura Hostel Asakusa — *Voto*: 4 su 5 — *Costo medio a notte*: 45 €  
     * *Escursioni, attività e consigli pratici (campo di testo libero)*: Resoconto delle visite (quartieri di Shibuya e Asakusa, escursione a Nikko) e consigli operativi (es. attivazione dell'abbonamento ferroviario in stazione all'arrivo; visita al tempio Senso-ji prima delle 08:00).  
   * **Tappa 2 — Kyoto e Nara (Giorni 6-10)**:  
     * *Città / Luogo*: Kyoto (con escursione a Nara)  
     * *Alloggio*: Ryokan Gion — *Voto*: 5 su 5 — *Costo medio a notte*: 90 €  
     * *Escursioni, attività e consigli pratici (campo di testo libero)*: Resoconto della visita al Fushimi Inari e gita a Nara (es. prenotazione anticipata del posto lato Monte Fuji sullo *Shinkansen*; arrivo al parco di Nara entro le 08:00).  
   * **Tappa 3 — Osaka e Hiroshima (Giorni 11-14)**:  
     * *Città / Luogo*: Osaka  
     * *Alloggio*: Business Hotel Namba — *Voto*: 4 su 5 — *Costo medio a notte*: 60 €  
     * *Escursioni, attività e consigli pratici (campo di testo libero)*: Visita al castello di Osaka ed escursione giornaliera a Hiroshima e Miyajima.

# 4\. Categorie di Utenti e Gruppi Omogenei

## 4.1 Classi di Utenza Funzionali e Operazioni CRUD

* **Visitatore (Utente non autenticato — Solo lettura)**:  
  * *Obiettivi*: Esplorare il catalogo degli itinerari, applicare filtri di ricerca (area geografica, fascia di budget, durata, tipologia di viaggio) e consultare nel dettaglio riepiloghi, tappe, voti agli alloggi e consigli pratici.  
* **Utente Registrato (Utente autenticato — CRUD completo sui propri contenuti)**:  
  * *Obiettivi*: Documentare e condividere i propri itinerari di viaggio contribuendo all'archivio della *community*.  
  * *Operazioni CRUD*:  
    * **Create**: Crea un nuovo itinerario inserendo la testata riepilogativa e aggiungendo progressivamente le relative tappe (alloggio, valutazione, costo e campo di testo libero per attività e consigli).  
    * **Read**: Consulta tutti gli itinerari pubblici sul portale e accede alla propria area personale («I miei viaggi») per monitorare lo stato di moderazione dei propri contenuti (*In attesa di verifica* o *Verificato*).  
    * **Update**: Modifica in qualsiasi momento i dati generali, i testi liberi delle tappe, i costi o i voti di un proprio itinerario, nonché aggiunge, riordina o rimuove singole tappe dal viaggio.  
    * **Delete**: Elimina definitivamente un proprio itinerario (e tutte le tappe ad esso associate) dal portale.  
* **Amministratore (Gestore autenticato — CRUD di moderazione)**:  
  * *Obiettivi*: Garantire l'affidabilità, la correttezza formale e la qualità editoriale dei contenuti pubblicati.  
  * *Operazioni CRUD*:  
    * **Read**: Accede al pannello di moderazione con la coda completa degli itinerari pubblicati, filtrabili per stato di verifica.  
    * **Update**: Approva un itinerario attribuendogli lo stato e il distintivo «Verificato» (oppure ne revoca la verifica), conferendogli priorità di ordinamento nel *feed* e nei risultati di ricerca.  
    * **Delete**: Rimuove definitivamente dal database qualsiasi itinerario che violi le linee guida della piattaforma o contenga *spam*.

## 4.2 Profili Tipo (Gruppi Omogenei di Viaggiatori) e Intenti di Ricerca

Per progettare un'architettura informativa efficace evitando stereotipi arbitrari, l'utenza di MiVAGO è segmentata in tre **gruppi omogenei** definiti in base agli obiettivi informativi, alle modalità di pianificazione e alle **ricerche tipiche sui motori di ricerca**:

1. **Viaggiatore Indipendente / *Low-Budget***:  
   * *Caratteristiche*: Organizza viaggi itineranti o di lunga durata (es. zaino in spalla, *interrail*, escursioni naturalistiche) con forte attenzione al contenimento dei costi.  
   * *Esigenze informative*: Utilizza intensamente i filtri per fascia di budget e tipologia di attività; cerca nei testi liberi indicazioni logistiche su ostelli, trasporti pubblici e orari di affluenza; in fase di pubblicazione redige tappe ricche di dettagli pratici.  
   * *Ricerche tipiche sui motori di ricerca*: «itinerario Giappone 14 giorni fai da te budget», «quanto costa un viaggio zaino in spalla in Giappone», «consigli trasporti e ostelli Tokyo Kyoto».  
2. **Nucleo Familiare o Gruppo Organizzato**:  
   * *Caratteristiche*: Pianifica vacanze per 3 o più partecipanti privilegiando comfort, sicurezza e ritmi di spostamento sostenibili.  
   * *Esigenze informative*: Consulta prioritariamente il riepilogo iniziale per valutare la fattibilità complessiva dell'itinerario; attribuisce elevata rilevanza al voto degli alloggi (scala da 1 a 5\) e alla chiarezza della suddivisione in tappe.  
   * *Ricerche tipiche sui motori di ricerca*: «vacanza famiglia Londra 2 settimane itinerario», «itinerari sicuri con bambini capitale europea», «migliori zone dove dormire a Londra con famiglia».  
3. **Coppia o Turista Culturale / Esperienziale**:  
   * *Caratteristiche*: Ricerca mete mirate (città d'arte, capitali europee, itinerari enogastronomici) con durata predefinita (fine settimana lungo o settimana).  
   * *Esigenze informative*: Naviga la *homepage* lasciandosi guidare dagli itinerari contrassegnati dal distintivo «Verificato» e filtra i risultati per destinazione e durata.  
   * *Ricerche tipiche sui motori di ricerca*: «itinerario culturale 5 giorni Kyoto e Nara», «giro enogastronomico weekend lungo», «cosa vedere a Tokyo in 5 giorni itinerario».

## 4.3 Requisito Trasversale: *Universal Design*

Trasversalmente a tutti i gruppi omogenei descritti, l'utenza comprende persone con disabilità motorie, sensoriali (visive o uditive) o cognitive, oltre ad utenti in condizioni situazionali di mobilità. Sia l'interfaccia web di MiVAGO (conforme alle linee guida WCAG 2.2 AA e navigabile integralmente via tastiera e *screen reader*) sia la struttura testuale delle tappe sono progettate affinché l'accesso alle informazioni logistiche risulti pieno e privo di barriere per ogni categoria di utente.

