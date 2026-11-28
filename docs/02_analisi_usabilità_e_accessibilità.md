# Analisi di Usabilità e Accessibilità — MiVAGO

# 1\. Fondamenti Teorici e Quadro Normativo

* **Accessibilità e Usabilità**: MiVAGO assume come riferimento la definizione **ISO TS 16071** (*"usabilità di un prodotto, servizio, ambiente o strumento, per persone col più ampio raggio di capacità"*) e lo standard **ISO 9241** (*efficacia, efficienza, soddisfazione*), declinati attraverso i **6 requisiti di web-usability di M. Visciola** (*navigabilità, utilità attesa, completezza dei contenuti, comprensibilità delle informazioni, efficacia comunicativa, attrattività grafica*). In coerenza con il principio di Jakob Nielsen, l'accessibilità costituisce il prerequisito strutturale dell'usabilità.  
* **Riferimenti Normativi**: La progettazione aderisce ai requisiti tecnici della **Legge Stanca (L. 4/2004)**, alle **Linee Guida AGID** sull'accessibilità degli strumenti informatici e all'**European Accessibility Act (Direttiva UE 2019/882)**, puntando alla piena conformità alle linee guida **WCAG 2.2 Livello AA** (con accorgimenti AAA ove applicabili).

# 2\. Strategie di Browsing, Architettura dell'Informazione e Convenzioni

Poiché l'utente del web scansiona le pagine rapidamente, l'architettura informativa di MiVAGO riduce al minimo il numero di interazioni necessarie per trovare o pubblicare un itinerario, supportando tutte le strategie di browsing:

* **Ricerca mirata (*Depth-first*)**: Per l'utente con uno scopo preciso (es. *"Voglio un itinerario in Giappone di 14 giorni sotto i 2500 €"*), la pagina *Esplora Itinerari* espone immediatamente in testa un modulo di filtraggio rapido (Destinazione, Budget, Durata, Tipologia) che conduce in un solo clic alla scheda dettagliata del viaggio.  
* **Esplorazione ampia (*Breadth-first* e *Random*)**: Per l'utente che cerca ispirazione, la *Homepage* mostra in primo piano le schede sintetiche (*card*) degli itinerari «Verificati» e le tappe correlate, favorendo una scansione visiva rapida prima dell'approfondimento.  
* **Rispetto delle Convenzioni e Orientamento**:  
  * **Struttura contestuale coerente**: intestazione *\<header\>* con logo in alto a sinistra collegato alla *Home*, menu principale *\<nav\>* uniforme in posizione e voci su tutte le pagine e piè di pagina *\<footer\>* informativo.  
  * **Briciole di pane (*Breadcrumb*)**: presenti su tutte le pagine interne tramite *\<nav aria-label="percorso"\>* (es. *Ti trovi in: Home \> Esplora Itinerari \> Vacanza Famiglia Londra 2 settimane*).  
  * **Collegamento rapido di salto (*Skip-link*)**: posizionato come primo elemento focusabile subito dopo l'apertura del *\<body\>* (*\<a class="aiuti" href="\#contenuto"\>Salta la navigazione\</a\>*), nascosto visivamente tramite *clip: rect(1px, 1px, 1px, 1px)* (mai con *display: none* o *visibility: hidden*, che lo renderebbero invisibile agli *screen reader*) e collegato a *\<main id="contenuto" tabindex="-1"\>*, affiancato dal collegamento *"Torna su"* a fine pagina.  
  * **Link parlanti, non circolari e distinti per stato**: ancore autoesplicative (divieto assoluto di testi generici come *"Clicca qui"* o *"Leggi di più"*), separazione tra link adiacenti, disattivazione del collegamento sulla pagina corrente (*\<span lang="en"\>Home\</span\>* o *aria-current="page"* al posto di link circolari) e chiara distinzione cromatica tra *:link* e *:visited* (mantenendo il contrasto minimo richiesto) per evitare che l'utente riapra itinerari già consultati.

# 3\. Universal Design: Disabilità Permanenti, Temporanee e Situazionali

In conformità con la matrice inclusiva (**Microsoft Inclusive Design**), MiVAGO affronta sia le disabilità permanenti/temporanee sia le condizioni situazionali tipiche di chi consulta il portale in mobilità durante il viaggio:

* **Condizioni Situazionali e Mobilità (L'utente "in viaggio")**:  
  * *Uso con una sola mano (disabilità motoria situazionale)*: layout *Mobile-First* con pulsanti e aree cliccabili ampie e ben distanziate (criterio WCAG 2.2 sulla dimensione minima del target interattivo) per l'uso su smartphone in stazione o in treno.  
  * *Luce solare diretta*: elevato rapporto di contrasto tra testo e sfondo per garantire leggibilità all'aperto senza riflessi penalizzanti.  
  * *Connessione dati lenta o instabile (roaming / zone remote)*: pagine leggere, immagini ottimizzate e piena fruibilità dei contenuti e dei moduli anche qualora CSS o JavaScript non vengano caricati completamente.  
* **Disabilità Visive (Cecità, Ipovisione, Daltonismo)**:  
  * *Utenti non vedenti*: navigabilità integrale da tastiera, indicatore di *:focus* sempre visibile e resa semantica testuale per gli *screen reader* (es. i voti agli alloggi sono letti da NVDA come *"Voto: 4 su 5"* e non affidati a sole stelle grafiche).  
  * *Ipovisione*: layout fluido costruito con unità relative *(rem*, *em*, *%)* che supporta lo zoom fino al 200% senza perdita di informazioni o barre di scorrimento orizzontali (WCAG 1.4.10 Reflow).  
  * *Daltonismo (Protanopia, Deuteranopia, Tritanopia)*: nessuna informazione è veicolata dal solo colore (WCAG 1.4.1); il distintivo «Verificato», gli stati di errore nei form e le valutazioni affiancano sempre al colore un'etichetta testuale esplicita e un'icona.  
* **Neurodivergenza e Disabilità Cognitive (ASD, ADHD, Dislessia, Discalculia)**:  
  * *Riepilogo strutturato per ADHD e Autismo*: apertura di ogni itinerario con il riquadro di sintesi (*Debrief* a elenco puntato con Durata, Budget, Città e Tipologia) per ridurre il carico cognitivo e mnemonico; bando totale di popup, caroselli o animazioni in autoplay.  
  * *Tipografia e impaginazione per la Dislessia*: font *sans-serif* ad alta leggibilità (distinzione netta tra glifi speculari come *b*/*d*, *p*/*q*, *I*/*l/1*, *rn*/*m*), interlinea *line-height: 1.5* (WCAG 1.4.12 AA), allineamento del testo a sinistra (mai giustificato), larghezza massima dei paragrafi contenuta tra 60 e 70 caratteri (*max-width: 65ch*) e assenza di sottolineature su testo non cliccabile.  
  * *Numeri accessibili per la Discalculia*: prezzi espressi come cifre intere senza decimali superflui (*50 €* e mai *50,00 €*), valutazioni espresse come rapporto semplice su base 5 (*4 su 5* evitando percentuali o frazioni complesse) e assenza di limiti temporali (timeout) nella compilazione dei moduli.

# 4\. Conformità ai Principi WCAG 2.2 (Acronimo PURO)

* **Percepibile**:  
  * *Alternative testuali (1.1.1 A)*: attributo *alt* descrittivo e contestuale per ogni immagine informativa (foto di tappe, mappe); *alt=""* per elementi decorativi; uso di *\<figure\>* e *\<figcaption\>* per didascalie complesse (escludendo l'attributo deprecato *longdesc*).  
  * *Contrasto e Palette Cromatica (1.4.3 AA e 1.4.11 AA)*: rapporto di contrasto minimo **4.5:1** per il testo normale e **3:1** per testo grande e componenti UI. Per evitare abbagliamento visivo si esclude il nero puro *(\#000000*) su bianco puro (*\#FFFFFF*), adottando coppie calibrate ad alta leggibilità (es. testo *\#101212* / *\#030136* su sfondo neutro *\#F8F9FA* e *\#DFE0E2* su *\#101212* per sezioni scure), con overlay scuro semi-opaco sotto eventuali titoli sovrapposti a fotografie.  
  * *Indipendenza da caratteristiche sensoriali (1.3.3 A)*: nessuna istruzione fa riferimento esclusivamente a forma, colore o posizione visiva dello schermo.  
* **Utilizzabile (*Operable*)**:  
  * *Accessibilità da tastiera e Focus visibile (2.1.1 A, 2.4.7 AA, 2.4.11 AA WCAG 2.2)*: assenza di trappole del focus e garanzia che nessun elemento fisso (header, footer o banner) oscuri l'elemento attivo durante la tabulazione.  
  * *Controlli nativi e Alternative al Drag & Drop (2.5.7 AA WCAG 2.2)*: uso esclusivo di *\<button\>* e *\<input type="submit"\>* per le azioni interattive; l'ordinamento delle tappe di un itinerario prevede pulsanti accessibili a singolo clic/tastiera (*Sposta su* / *Sposta giù*).  
  * *Controllo del movimento (2.2.2 A e 2.3.3 AAA)*: disattivazione di transizioni ed effetti tramite *@media (prefers-reduced-motion: reduce)*.  
* **Comprensibile (*Understandable*)**:  
  * *Marcatura linguistica (3.1.1 A e 3.1.2 AA)*: *lang="it"* sull'elemento radice *\<html\>, lang="..."* *inline* sui forestierismi e nomi propri stranieri, oltre a *\<abbr title="..."\>* per le sigle.  
  * *Moduli accessibili, Prevenzione Errori e Autocomplete (3.3.1 A, 3.3.2 A, 3.3.7 A WCAG 2.2)*: associazione esplicita *\<label for="..."\>* per ogni campo, raggruppamento con *\<fieldset\>* e *\<legend\>*, attributi *required="required"*, *aria-required="true"* e *autocomplete* standard per evitare reinserimenti ridondanti. I messaggi di errore sono testuali, collegati al campo tramite *aria-describedby* e annunciati con *role="alert"*, preservando sempre i dati già inseriti dall'utente.  
  * *Autenticazione accessibile (3.3.8 AA WCAG 2.2)*: esclusione di CAPTCHA distorti o sfide cognitive complesse nei flussi di registrazione e accesso.  
* **Robusto**:  
  * *HTML5 con sintassi XML e Trasformazione Elegante*: separazione netta tra struttura (HTML5 semantico validato W3C), presentazione (CSS3 puro con **Flexbox** e **Grid**) e comportamento (JavaScript non intrusivo).  
  * *Tabelle dati responsive*: eventuali tabelle riepilogative di costi/tempi impiegano *\<caption\>, aria-describedby*, *\<th scope="col/row"\>* e adattamento su schermi piccoli tramite attributi *data-title* e blocchi CSS.  
  * *Regole WAI-ARIA*: priorità ai tag semantici HTML5 nativi (*\<header\>*, *\<nav\>*, *\<main\>*, *\<article\>, \<aside\>*, *\<footer\>*) prima di introdurre attributi *role*, garantendo sempre nome accessibile e gestibilità da tastiera.

# 5\. Piano di Validazione e Test Multilivello

In conformità alla ripartizione metodologica del corso (**56% test manuali, 40% semiautomatici, 4% automatici**), la verifica di MiVAGO prevede quattro fasi sistematiche:

1. **Validazione Sintattica e Standard**: verifica assenza totale di errori su **W3C Markup Validation Service** (HTML5 con sintassi XML) e **W3C CSS Validator**.  
2. **Audit Automatico e Semiautomatico**: analisi con **WAVE**, **Silktide** (simulazione disabilità visive e struttura delle intestazioni), **ARC Toolkit** e verifica della comprensibilità dei testi in italiano tramite **Indice Gulpease** (obiettivo \> 60 per leggibilità agevole).  
3. **Verifica Cromatica**: controllo dei rapporti di contrasto (testo, link, sfondo) con **Tanaguru Contrast Finder** / **Colour Contrast Analyzer (CCA)** e simulazione del daltonismo tramite **Color Oracle**.  
4. **Test Manuale con Tecnologie Assistive e Degradazione**: navigazione integrale da tastiera, verifica di funzionamento con CSS e JavaScript disabilitati, e sessione di lettura con screen reader **NVDA** (navigazione lineare con frecce, tabulazione, tasti rapidi *H*, *L*, *F*, *B*, *K*, ispezione elenco elementi tramite *NVDA+F7* e controllo dell'output testuale sullo **Speech Viewer**).

