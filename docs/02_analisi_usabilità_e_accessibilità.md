# Analisi di Usabilità e Accessibilità — MiVago

# 1. Fondamenti Teorici e Quadro Normativo

* **Accessibilità e Usabilità**: MiVago assume come riferimento la definizione **ISO TS 16071** (*"usabilità di un prodotto, servizio, ambiente o strumento, per persone col più ampio raggio di capacità"*) e lo standard **ISO 9241** (*efficacia, efficienza, soddisfazione*), declinati attraverso i **6 requisiti di web-usability di M. Visciola** (*navigabilità, utilità attesa, completezza dei contenuti, comprensibilità delle informazioni, efficacia comunicativa, attrattività grafica*). In coerenza con il principio di Jakob Nielsen, l'accessibilità costituisce il prerequisito strutturale dell'usabilità.
* **Riferimenti Normativi**: La progettazione aderisce ai requisiti tecnici della **Legge Stanca (L. 4/2004)**, alle **Linee Guida AGID** sull'accessibilità degli strumenti informatici e all'**European Accessibility Act (Direttiva UE 2019/882)**, puntando alla piena conformità alle linee guida **WCAG 2.2 Livello AA** (con accorgimenti AAA ove applicabili).

# 2. Strategie di Browsing, Architettura dell'Informazione e Convenzioni

Poiché l'utente del web scansiona le pagine rapidamente, l'architettura informativa di MiVago riduce al minimo il numero di interazioni necessarie per trovare o pubblicare un itinerario, supportando tutte le strategie di browsing:

* **Ricerca mirata (*Depth-first*)**: Per l'utente con uno scopo preciso (es. *"Voglio un itinerario in Giappone di 14 giorni sotto i 2500 €"*), la pagina *Esplora Itinerari* espone immediatamente in testa un modulo di filtraggio rapido (Destinazione per paese o continente, Budget per fasce, Durata calcolata dalle date, Tipologia) che conduce in un solo clic alla scheda dettagliata del viaggio. In *homepage* l'indice per categoria porta direttamente alla sezione desiderata.
* **Esplorazione ampia (*Breadth-first* e *Random*)**: Per l'utente che cerca ispirazione, la *Homepage* mostra in primo piano le schede sintetiche (*card*) degli itinerari «Verificati», ciascuna con l'elenco ordinato delle tappe, favorendo una scansione visiva rapida prima dell'approfondimento.
* **Rispetto delle Convenzioni e Orientamento**:
  * **Struttura contestuale coerente**: intestazione *&lt;header&gt;* con logo in alto a sinistra collegato alla *Home*, menu principale *&lt;nav&gt;* uniforme in posizione e voci su tutte le pagine e piè di pagina *&lt;footer&gt;* informativo.
  * **Briciole di pane (*Breadcrumb*)**: presenti su tutte le pagine tramite *&lt;nav aria-label="percorso"&gt;* (es. *Ti trovi in: Home &gt; Esplora Itinerari &gt; Giappone tra tradizione e futuro: da Tokyo a Osaka*, dove l'ultimo livello è il titolo del viaggio).
  * **Collegamento rapido di salto (*Skip-link*)**: posizionato come primo elemento focusabile subito dopo l'apertura del *&lt;body&gt;* (*&lt;a href="#contenuto"&gt;Salta la navigazione&lt;/a&gt;*), nascosto visivamente spostandolo fuori dallo schermo o con *clip: rect(1px, 1px, 1px, 1px)* e riportato in vista quando riceve il focus (mai con *display: none* o *visibility: hidden*, che lo renderebbero inaccessibile a tastiera e *screen reader*), collegato a *&lt;main id="contenuto" tabindex="-1"&gt;* e affiancato dal collegamento *"Torna su"* a fine pagina.
  * **Link parlanti, non circolari e distinti per stato**: ancore autoesplicative (divieto assoluto di testi generici come *"Clicca qui"*; i collegamenti brevi come *"Leggi tappe"* sono completati da un testo nascosto con il titolo del viaggio), separazione tra link adiacenti, disattivazione del collegamento sulla pagina corrente (*&lt;span aria-current="page"&gt;* al posto di link circolari) e chiara distinzione cromatica tra *:link* e *:visited* (mantenendo il contrasto minimo richiesto) per evitare che l'utente riapra itinerari già consultati.

# 3. Universal Design: Disabilità Permanenti, Temporanee e Situazionali

In conformità con la matrice inclusiva (**Microsoft Inclusive Design**), MiVago affronta sia le disabilità permanenti/temporanee sia le condizioni situazionali tipiche di chi consulta il portale in mobilità durante il viaggio:

* **Condizioni Situazionali e Mobilità (L'utente "in viaggio")**:
  * *Uso con una sola mano (disabilità motoria situazionale)*: layout *Mobile-First* con pulsanti e aree cliccabili ampie e ben distanziate, di almeno 44 px (oltre il minimo di 24 px del criterio WCAG 2.5.8 sulla dimensione del target), per l'uso su smartphone in stazione o in treno.
  * *Luce solare diretta*: elevato rapporto di contrasto tra testo e sfondo per garantire leggibilità all'aperto senza riflessi penalizzanti.
  * *Connessione dati lenta o instabile (roaming / zone remote)*: pagine leggere (un solo foglio di stile per lo schermo, un solo font, nessuna libreria), immagini ottimizzate e piena fruibilità dei contenuti e dei moduli anche qualora CSS o JavaScript non vengano caricati completamente.
* **Disabilità Visive (Cecità, Ipovisione, Daltonismo)**:
  * *Utenti non vedenti*: navigabilità integrale da tastiera, indicatore di *:focus* sempre visibile e resa semantica testuale per gli *screen reader* (es. i voti delle tappe sono letti da NVDA come *"Voto: 4 su 5"* e non affidati a sole stelle grafiche).
  * *Ipovisione*: layout fluido costruito con unità relative (*rem*, *em*, *%*) e punti di rottura in *em* che supporta lo zoom fino al 200% senza perdita di informazioni o barre di scorrimento orizzontali (WCAG 1.4.10 Reflow).
  * *Daltonismo (Protanopia, Deuteranopia, Tritanopia)*: nessuna informazione è veicolata dal solo colore (WCAG 1.4.1); il distintivo «Verificato», gli stati di errore nei form e le valutazioni affiancano sempre al colore un'etichetta testuale esplicita e un'icona.
* **Neurodivergenza e Disabilità Cognitive (ASD, ADHD, Dislessia, Discalculia)**:
  * *Riepilogo strutturato per ADHD e Autismo*: apertura di ogni itinerario con il riquadro di sintesi (lista di definizione con Destinazione, Durata, Budget, Tipologia e numero di tappe) per ridurre il carico cognitivo e mnemonico; nessun popup o carosello, nessuna animazione in loop o lampeggiante, brevi transizioni solo se l'utente non ha richiesto la riduzione del movimento.
  * *Tipografia e impaginazione per la Dislessia*: font *sans-serif* ad alta leggibilità (**Lexend**, ospitato in locale, con Verdana come riserva), con distinzione netta tra glifi speculari come *b*/*d*, *p*/*q*, *I*/*l*/*1*, *rn*/*m*, interlinea *line-height: 1.5* (WCAG 1.4.12 AA), allineamento del testo a sinistra (mai giustificato), larghezza massima dei paragrafi contenuta tra 60 e 70 caratteri (*max-width: 65ch*) e assenza di sottolineature su testo non cliccabile.
  * *Numeri accessibili per la Discalculia*: prezzi mostrati come cifre intere senza decimali superflui (*50 €* e mai *50,00 €*; il database conserva i decimali e l'arrotondamento avviene in fase di visualizzazione), valutazioni espresse come rapporto semplice su base 5 (*4 su 5* evitando percentuali o frazioni complesse) e assenza di limiti temporali (timeout) nella compilazione dei moduli.

# 4. Conformità ai Principi WCAG 2.2 (Acronimo PURO)

* **Percepibile**:
  * *Alternative testuali (1.1.1 A)*: attributo *alt* descrittivo e contestuale per ogni immagine informativa (foto di tappe, mappe); *alt=""* per elementi decorativi o per immagini affiancate da un testo equivalente (es. il logo accanto al nome del sito); uso di *&lt;figure&gt;* e *&lt;figcaption&gt;* per didascalie complesse (escludendo l'attributo deprecato *longdesc*).
  * *Contrasto e Palette Cromatica (1.4.3 AA e 1.4.11 AA)*: rapporto di contrasto minimo **4.5:1** per il testo normale e **3:1** per testo grande e componenti UI. Per evitare abbagliamento visivo si escludono il nero e il bianco puri, adottando coppie calibrate ad alta leggibilità: sfondo scuro *#101014* con testo *#D0D1DB* (12,5:1) e card chiare *#E6E6E6* con testo scuro (15,2:1); le superfici con testo sono opache, così il contrasto non dipende dall'illustrazione di sfondo. In stampa si usa nero su bianco.
  * *Indipendenza da caratteristiche sensoriali (1.3.3 A)*: nessuna istruzione fa riferimento esclusivamente a forma, colore o posizione visiva dello schermo.
* **Utilizzabile (*Operable*)**:
  * *Accessibilità da tastiera e Focus visibile (2.1.1 A, 2.4.7 AA, 2.4.11 AA WCAG 2.2)*: assenza di trappole del focus, contorno di focus ben visibile su ogni sfondo e garanzia che nessun elemento fisso (header, footer o banner) oscuri l'elemento attivo durante la tabulazione.
  * *Controlli nativi e Alternative al Drag & Drop (2.5.7 AA WCAG 2.2)*: uso esclusivo di *&lt;button&gt;* e *&lt;input type="submit"&gt;* per le azioni sui dati; l'unica eccezione è il menu a comparsa su schermi piccoli, che per funzionare anche senza JavaScript usa una casella di controllo nativa con *&lt;label&gt;* (compromesso accettato: lo *screen reader* la annuncia come casella e non come pulsante); l'ordinamento delle tappe all'interno di un giorno avviene con pulsanti accessibili a singolo clic/tastiera (*Sposta su* / *Sposta giù*), mentre lo spostamento in un altro giorno avviene modificando il campo *Giorno* della tappa.
  * *Controllo del movimento (2.2.2 A e 2.3.3 AAA)*: effetti e transizioni attivi solo con *@media (prefers-reduced-motion: no-preference)*; nessun contenuto lampeggiante (2.3.1).
* **Comprensibile (*Understandable*)**:
  * *Marcatura linguistica (3.1.1 A e 3.1.2 AA)*: *lang="it"* sull'elemento radice *&lt;html&gt;*, *lang="..."* *inline* sui forestierismi e nomi propri stranieri, oltre a *&lt;abbr title="..."&gt;* per le sigle.
  * *Moduli accessibili, Prevenzione Errori e Autocomplete (3.3.1 A, 3.3.2 A, 3.3.7 A WCAG 2.2)*: associazione esplicita *&lt;label for="..."&gt;* per ogni campo, raggruppamento con *&lt;fieldset&gt;* e *&lt;legend&gt;* (es. un gruppo per la testata del viaggio e uno per ogni tappa), attributi *required="required"*, *aria-required="true"* e *autocomplete* standard per evitare reinserimenti ridondanti; i campi specifici delle visite (durata e consiglio pratico) compaiono solo per le tappe di tipo visita. I messaggi di errore sono testuali, collegati al campo tramite *aria-describedby* e annunciati con *role="alert"*, preservando sempre i dati già inseriti dall'utente.
  * *Autenticazione accessibile (3.3.8 AA WCAG 2.2)*: esclusione di CAPTCHA distorti o sfide cognitive complesse nei flussi di registrazione e accesso.
* **Robusto**:
  * *HTML5 con sintassi XML e Trasformazione Elegante*: separazione netta tra struttura (HTML5 semantico validato W3C), presentazione (CSS3 puro con **Flexbox** e **Grid**) e comportamento (JavaScript non intrusivo).
  * *Tabelle dati responsive*: eventuali tabelle riepilogative di costi e durate delle tappe impiegano *&lt;caption&gt;*, *aria-describedby*, *&lt;th scope="col/row"&gt;* e adattamento su schermi piccoli tramite attributi *data-title* e blocchi CSS.
  * *Regole WAI-ARIA*: priorità ai tag semantici HTML5 nativi (*&lt;header&gt;*, *&lt;nav&gt;*, *&lt;main&gt;*, *&lt;article&gt;*, *&lt;aside&gt;*, *&lt;footer&gt;*) prima di introdurre attributi *role*, garantendo sempre nome accessibile e gestibilità da tastiera.

# 5. Piano di Validazione e Test Multilivello

In conformità alla ripartizione metodologica del corso (**56% test manuali, 40% semiautomatici, 4% automatici**), la verifica di MiVago prevede quattro fasi sistematiche:

1. **Validazione Sintattica e Standard**: verifica assenza totale di errori su **W3C Markup Validation Service** (HTML5 con sintassi XML) e **W3C CSS Validator**.
2. **Audit Automatico e Semiautomatico**: analisi con **WAVE**, **Silktide** (simulazione disabilità visive e struttura delle intestazioni), **ARC Toolkit** e verifica della comprensibilità dei testi in italiano tramite **Indice Gulpease** (obiettivo > 60 per leggibilità agevole).
3. **Verifica Cromatica**: controllo dei rapporti di contrasto (testo, link, sfondo) con **Tanaguru Contrast Finder** / **Colour Contrast Analyzer (CCA)** e simulazione del daltonismo tramite **Color Oracle**.
4. **Test Manuale con Tecnologie Assistive e Degradazione**: navigazione integrale da tastiera, verifica di funzionamento con CSS e JavaScript disabilitati, e sessione di lettura con screen reader **NVDA** (navigazione lineare con frecce, tabulazione, tasti rapidi *H*, *L*, *F*, *B*, *K*, ispezione elenco elementi tramite *NVDA+F7* e controllo dell'output testuale sullo **Speech Viewer**).
