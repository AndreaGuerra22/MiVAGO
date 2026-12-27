# **Documentazione tecnica — MiVago**

Home page (`index.html`) e fogli di stile (`mobile.css`, `print.css`)

## **1\. Ambito e file**

Il documento spiega come è costruita la home page, collegando ogni scelta ai documenti del progetto: specifiche e lezioni di accessibilità, analisi dei requisiti, analisi di usabilità e accessibilità, analisi SEO. I fogli di stile sono condivisi con le altre pagine del sito.

* **`index.html`**: struttura e contenuto. Nessuno stile, nessun comportamento.  
* **`mobile.css`**: presentazione per lo schermo (`media="screen"`).  
* **`print.css`**: presentazione per la stampa (`media="print"`).  
* **`materiale/`**: `images/` (logo, icona, bollini di validazione), `images/parallax/` (le quattro illustrazioni dello sfondo) e `fonts/` (Lexend).

Le sette card della home sono contenuti statici. Il markup è pensato come template che PHP popola con gli itinerari «Verificato» presenti nel database.

## **2\. Standard e struttura del markup**

* **HTML5 con sintassi XML.** Sull’elemento radice ci sono `xmlns`, `lang="it"` e `xml:lang="it"`; tag e attributi sono minuscoli, i valori sempre tra virgolette, i tag vuoti chiusi (`<img ... />`, `<meta ... />`, `<link ... />`). *Perché:* la specifica del corso richiede HTML5 che rispetti la sintassi XML, e la violazione di una sola specifica rende il progetto insufficiente.  
* **Nessuna entità con nome.** Trattini, €, virgolette e lettere accentate sono caratteri UTF-8; lo spazio non divisibile è `&#160;`. *Perché:* `&mdash;` o `&euro;` non sono definite in XML senza DTD e un parser XML le rifiuterebbe.  
* **Tre livelli separati.** Nella home non ci sono attributi `style`, gestori di eventi inline né script. *Perché:* contenuto, presentazione e comportamento devono stare in file distinti.  
* **Un foglio per supporto.** `mobile.css` solo per lo schermo, `print.css` solo per la stampa. *Perché:* la stampa ha esigenze opposte a quelle dello schermo (vedi sezione 6).  
* **Link relativi.** Ogni `href` e `src` è relativo. *Perché:* il sito deve funzionare in qualsiasi cartella o server.  
* **Degradazione elegante.** L’ordine nel sorgente coincide con l’ordine di lettura: skip link, intestazione, percorso, contenuto, footer. Senza CSS la pagina resta un documento lineare di titoli, elenchi e link;   
* **Semantica prima di tutto.** `header`, `nav`, `main`, `section`, `article`, `footer`; un solo `h1` (hero), `h2` per le sezioni, `h3` per le card. *Perché:* è il primo passo dell’accessibilità indicato a lezione e aiuta anche i motori di ricerca.

## **3\. Come il codice risponde ai documenti**

### **Specifiche del progetto**

* **CSS puro, Flex e Grid.** Grid per card, specifiche e schede profilo; Flexbox per intestazione, menu, interno delle card e footer. Nessun framework.  
* **Parole inglesi in `lang="en"`.** Marcate tutte: Home, Login, Community, Budget, Weekend, Interrail, Low-Budget, Web. Dove esiste un equivalente italiano che non perde significato si è scelto quello (distintivo, redazione).  
* **Qualsiasi schermo e browser.** Mobile-first, punti di rottura in `em` (48em e 60em) così seguono anche la dimensione del testo scelta dall’utente; foglio di stampa dedicato.  
* **Contenuti facili da trovare.** Stessa intestazione, stesso menu e stesso footer in ogni pagina, percorso «Ti trovi in:», indice per categoria, sezioni con titoli, «Torna su».

### **Analisi dei requisiti**

* **Localizzazione italiana.** Euro in cifre intere («2400 €», mai «2400,00 €»), date GG/MM/AAAA con `<time datetime>`, lingue marcate: `vec` per lo slogan veneto (la traduzione italiana è nella barra del percorso), `ja-Latn` per Tokyo, Kyoto, Osaka, Nara e Hiroshima, `fr` per i toponimi di Parigi.  
* **Modello Viaggio → Tappe.** Ogni card riassume il viaggio (destinazione, durata, budget a persona, stile, numero di tappe) ed elenca le tappe in un `<ol>`, perché l’ordine fa parte dell’informazione.  
* **Moderazione.** La home mostra solo itinerari «Verificato», con il distintivo.  
* **Tre gruppi di utenti.** Le categorie dell’indice rispecchiano i gruppi: «Sotto i 50 euro» e lo stile *Low-Budget* per il viaggiatore indipendente; durata, budget e numero di tappe subito visibili per famiglie e gruppi; «Viaggi culturali», «Esperienze di coppia» e «Viaggi al mare» per coppie e turisti culturali.  
* **Visitatore e utente registrato.** Due azioni in evidenza («Esplora tutti gli itinerari», «Accedi per pubblicare il tuo diario») e un menu con Condividi Viaggio, I Miei Viaggi e Login.

### **Analisi di usabilità e accessibilità**

* **Convenzioni.** Logo in alto a sinistra, menu sempre nella stessa posizione, footer informativo, percorso, skip link come primo elemento, «Torna su» a fine pagina.  
* **Nessun link circolare.** In home il logo è un `<div>` e la voce Home un `<span aria-current="page">`.  
* **Due strategie di ricerca.** L’indice per categoria porta in un clic alla sezione voluta (ricerca mirata); le card in primo piano si scorrono a colpo d’occhio (esplorazione).  
* **Utente in viaggio.** Una mano sola: aree cliccabili da almeno 44 px. Sole: contrasti alti. Connessione lenta: un solo CSS, un solo font, icone disegnate in CSS, nessuna libreria.  
* **Neurodivergenza.** Dati logistici in lista di definizione («Durata», «Budget», «Stile», «Struttura») per ridurre il carico di lettura; niente popup, caroselli o animazioni in autoplay; testi brevi e semplici.  
* **Dislessia e discalculia.** Font, interlinea, righe corte e numeri semplici: vedi sezione 5\.

### **Analisi SEO (parte relativa alla home)**

* **`<title>` di 57 caratteri** (obiettivo 50–60): parole chiave in testa, brand in coda, coerente con l’`h1`.  
* **Description di 155 caratteri** (obiettivo 150–160), con le espressioni cercate dagli utenti: diari di viaggio, itinerari divisi in tappe, consigli pratici.  
* **Keywords: 6 termini**, nell’intervallo indicato dall’analisi (5–8) e aderenti al contenuto.  
* **Ancore parlanti.** I titoli delle card sono link con il titolo vero del viaggio; «Leggi tappe» è completato dal titolo in un testo per screen reader. Mai «clicca qui».  
* **Testo semplice.** Un indice Gulpease (quanto è facile o difficile leggere un testo) alto riduce l’abbandono immediato della pagina e rende meno pesante la lettura della stessa.  
* **Fuori da questa pagina:** `rel="canonical"`, dati strutturati JSON-LD, `robots.txt` e `sitemap.xml`, previsti dall’analisi SEO per catalogo, dettaglio e radice del sito.

## **4\. Accessibilità: scelte e motivi**

Riferimento: WCAG 2.2 livello AA, organizzata secondo i principi PURO.

### **Percepibile**

* **Alternative testuali (1.1.1).** Il logo ha `alt=""` perché è affiancato dal testo «MiVago»: un `alt` ripeterebbe il nome. I bollini di validazione hanno `alt` descrittivi che finiscono con il punto. Frecce e icone dei badge sono disegnate in CSS, quindi gli screen reader non leggono caratteri spuri.  
* **Non solo colore (1.4.1).** Il distintivo «Verificato» usa colore, etichetta e icona. La pagina corrente nel menu usa colore, grassetto, barra sotto la voce e `aria-current`. I link nel testo restano sempre sottolineati; le voci del menu si distinguono per bordo e sfondo.  
* **Contrasto (1.4.3, 1.4.11).** Vedi sezione 5\.  
* **Riflusso (1.4.10).** Griglia fluida e intestazione che va a capo: il layout è progettato per non creare scroll orizzontale a schermi stretti o con zoom alto.

### **Utilizzabile**

* **Tastiera (2.1.1).** Solo elementi nativi (link, `label`, casella di controllo): nessuna trappola del focus.  
* **Skip link (2.4.1).** Primo elemento della pagina, spostato fuori schermo e riportato in vista quando riceve il focus*.* Perchè no *`display: none`:* lo toglierebbe a tastiera e screen reader. Porta a `main` con `tabindex="-1"`, così il focus passa davvero al contenuto. L’analisi di usabilità cita la variante con `clip`; il codice usa lo spostamento fuori schermo, altra tecnica vista a lezione, con lo stesso effetto.  
* **Focus visibile (2.4.7, 2.4.11).** Contorno di 3 px a 2 px di distanza, con colore preso dal componente (`--focus-color`): chiaro sugli sfondi scuri, scuro sulle card chiare. Nel menu mobile la distanza è negativa perché la lista ha `overflow: hidden`. Nessun elemento fisso copre il focus: l’intestazione scorre con la pagina e lo sfondo sta dietro al contenuto.  
* **Dimensione dei target (2.5.8).** Pulsanti, voci di menu, chip delle categorie, «Leggi tappe» e «Torna su» hanno `min-height: 44px`, oltre il minimo di 24 px. I titoli delle card, che sono link dentro un testo, superano comunque i 24 px.  
* **Movimento (2.2.2, 2.3.3).** Il parallasse si muove solo con lo scorrimento, non parte da solo, e solo se l’utente non ha chiesto «riduci movimento» e il browser lo supporta. Altrimenti la scena resta ferma e completa. Anche le animazioni dei contenuti stanno dentro `prefers-reduced-motion: no-preference`. Non c'è nulla che lampeggi (2.3.1) né che vada in loop, e la durata è ben sotto i 5 secondi.   
* **Scopo del link (2.4.4).** Ogni «Leggi tappe» contiene un testo nascosto (`.sr-only`) con il titolo del viaggio: fuori contesto i link restano distinguibili.

### **Comprensibile**

* **Lingua (3.1.1, 3.1.2).** Lingua della pagina e delle singole parti, così la sintesi vocale pronuncia correttamente nomi stranieri, dialetto e anglicismi.  
* **Navigazione coerente (3.2.3).** Intestazione, menu e footer sono gli stessi in ogni pagina; la pagina corrente è indicata, non linkata.  
* **Titoli ed etichette (2.4.2, 2.4.6).** `title` univoco, gerarchia di titoli lineare, `aria-label` diversi per i tre `nav` (principale, percorso, categorie).

### **Robusto**

* **HTML nativo prima di ARIA.** ARIA solo dove l’HTML non basta: `aria-label` per distinguere i `nav`, `aria-labelledby` per collegare sezioni e titoli, `aria-current` per la pagina corrente.  
* **Menu senza JavaScript.** Una casella nascosta con `.sr-only` (resta raggiungibile da tastiera) più una `label` stilizzata come pulsante. A menu chiuso la lista è `display: none`, quindi fuori dalla tabulazione e dagli screen reader. *Limite:* lo screen reader annuncia una casella e non un pulsante a comparsa. È un compromesso accettato per far funzionare il menu anche senza JavaScript.  
* **Preferenze dell’utente.** `prefers-reduced-motion` ferma il movimento; `forced-colors: active` e `prefers-contrast: more` rimuovono le illustrazioni dietro al testo.

## **5\. Colori, contrasto e tipografia**

### **Palette e token**

* **Tre livelli.** Palette (colori grezzi e raggi), token per componente (`--header-bg`, `--card-bg`, `--specs-value`…), regole che usano solo i token. Unica eccezione: le icone SVG dei badge, perché un data-URI non può leggere le variabili CSS. *Perché:* ogni componente ha colori verificati contro il proprio sfondo e può cambiare senza effetti sul resto.  
* **Niente nero e bianco puri.** Sfondo `#101014`, testo `#D0D1DB`, card `#E6E6E6`. *Perché:* il contrasto estremo affatica e peggiora la lettura in caso di dislessia. In stampa si usa invece nero su bianco, per leggibilità e risparmio di toner.  
* **Superfici opache.** Hero, card, profili e citazioni non hanno trasparenza. *Perché:* con una superficie semitrasparente il contrasto dipenderebbe dalla parte di parallasse che sta dietro e non sarebbe garantibile. L’unica trasparenza è nel pannello delle intestazioni di sezione (89 % di opacità), il cui scopo è isolare il testo dall’illustrazione.

### **Rapporti di contrasto**

Calcolati con la formula WCAG sui valori dei token. Soglie AA: 4,5:1 per il testo normale, 3:1 per il testo grande.

* Testo corrente, chiaro su sfondo scuro: 12,5:1  
* Link già visitati su sfondo scuro: 9,9:1  
* Titoli, specifiche e link al passaggio del mouse, arancione su sfondo scuro: 4,9:1  
* Pulsanti arancioni con testo scuro: 4,9:1  
* Testo nelle card: 15,2:1; testo secondario: 8,6:1  
* Etichetta di destinazione e titolo dell’hero, rosso ruggine su grigio chiaro: 5,8:1  
* Distintivo «Verificato»: 5,9:1; «In attesa»: 6,4:1  
* Pannelli di sezione nel caso peggiore (sfondo bianco dietro): testo 9,5:1; titolo 3,8:1, che per un testo di circa 28 px supera la soglia di 3:1  
* Valore più basso per testo normale: 4,75:1 (link del percorso al passaggio del mouse)

### **Tipografia**

* **Font Lexend**, ospitato in locale (licenza SIL OFL), un solo file variabile, con Verdana come riserva. *Perché:* è progettato per migliorare la fluidità di lettura e un file solo pesa poco con connessione lenta.  
* **Dimensioni e spaziatura.** Base al 120 % con unità relative, interlinea 1,5 (1.4.12), testo allineato a sinistra e mai giustificato, righe di al massimo 65 caratteri (`max-width: 65ch`, dentro l’intervallo 60–70 dell’analisi).  
* **Numeri.** Cifre intere, valuta con spazio non divisibile, percentuali evitate. *Perché:* i numeri complessi sono un ostacolo per la discalculia.

### **Leggibilità dei testi**

L’analisi di usabilità fissa un indice Gulpease superiore a 60\. Con frasi brevi e parole semplici i testi della home risultano, nell’ordine: introduzione 73, ultimi itinerari 65, viaggi al mare 67, viaggi culturali 76, esperienze di coppia 68, sotto i 50 euro 82; il complesso è circa 71\. Valori calcolati con la formula standard, da riconfermare con lo strumento Farfalla indicato nelle risorse del corso.

## **6\. Layout e tecniche CSS**

* **Mobile-first.** Gli stili base sono per lo smartphone; a 48em cambiano margini e footer, a 60em il menu diventa orizzontale.  
* **Griglia fluida.** `repeat(auto-fill, minmax(min(100%, 17rem), 1fr))`: le card si affiancano da sole e diventano una colonna con schermi stretti o zoom alto, senza media query.  
* **Card.** `article` in colonna flessibile con il piede (`margin-top: auto`): autore, data e «Leggi tappe» restano allineati in basso qualunque sia la lunghezza del titolo.  
* **Intestazione e menu.** Sotto 60em il menu è un elenco a comparsa; sopra è una riga. Se non entra, va a capo invece di uscire dalla pagina.  
* **Sfondo parallasse.** Quattro livelli (cielo, montagne, skyline, bosco) disegnati con `html::before`, `html::after`, `body::before` e `body::after`, con `position: fixed`, `pointer-events: none` e `z-index` negativi. *Perché pseudo-elementi:* nessun markup decorativo nell’HTML, quindi niente rumore per screen reader e motori di ricerca; non intercettano clic e non coprono il testo. Il movimento è guidato dallo scorrimento (`animation-timeline: scroll()`) e dichiarato dentro `@supports`: dove non è disponibile la scena resta ferma. Si disattiva con `forced-colors` e `prefers-contrast: more`.  
* **Animazioni dei contenuti.** Solo CSS, senza librerie né JavaScript. L'hero ha una dissolvenza d'ingresso di 0,6 s (`@keyframes fade-in-up`), eseguita una volta sola. Intestazioni di sezione e card compaiono durante lo scorrimento con `animation-timeline: view()`, come miglioramento progressivo dentro `@supports`: dove non è supportato restano statiche e visibili. Si animano solo `opacity` e `transform`, quindi il layout non si sposta. Con `animation-fill-mode: backwards` a fine animazione l'elemento torna al suo stato normale, senza stili residui.   
* **Stampa (`print.css`).** Nero su bianco, senza sfondi né ombre; nascosti menu, skip link, pulsanti, indice categorie e immagini del footer; card senza interruzioni a metà pagina e titoli mai isolati in fondo; stampati l’indirizzo dei soli link esterni e l’espansione delle sigle (`abbr`). *Perché:* su carta i controlli interattivi non servono e i colori consumano toner.

## **7\. Punti ancora aperti**

* **Foto nelle card.** Non ancora inserite. Quando arriveranno: `alt` descrittivo, `width` e `height`, nomi file parlanti, come da analisi SEO.  
* **Dimensioni del logo.** Mancano `width` e `height` nell’HTML; l’analisi SEO li richiede per evitare slittamenti del layout.  
* **Form.** Gli stili dei moduli (login, nuovo viaggio) vanno aggiunti con gli stessi token: `label` sempre presenti, errori collegati con `aria-describedby` e annunciati con `role="alert"`, validazione sia in JavaScript sia in PHP.  
* **Contenuti statici.** Le card oggi sono scritte a mano; con PHP verranno generate dal database

