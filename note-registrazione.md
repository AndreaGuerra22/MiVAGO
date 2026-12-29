### NOTE SULLA PAGINA DI REGISTRAZIONE

Scelte stilistiche



* Coerenza con il sito: la pagina riusa palette, font Lexend, raggi, pulsanti, header, footer e sfondo di mobile.css. In registrazione.css ci sono solo gli stili propri della pagina.
* Riquadri chiari e opachi: il contrasto del testo non dipende dall'illustrazione sullo sfondo. Il bordo arancione richiama il resto del sito, e il campo di testo usa #F7F7F9 invece del bianco puro.
* Layout: una colonna sui dispositivi piccoli, due colonne da 60em, con Grid per la pagina e Flex per il modulo.
* Riquadro fisso: "Crea il tuo account" usa position: sticky solo con due colonne e finestra alta almeno 35em.
* Modulo essenziale: tre campi, con istruzioni visibili prima di scrivere.



Regole WCAG considerate



* 1.3.1 e 1.3.5, struttura e scopo dei campi: ogni campo ha la sua label e il valore autocomplete adatto.
* 1.4.1, uso del colore: gli errori hanno testo, simbolo "!" e bordo più spesso, non solo il colore rosso.
* 1.4.3, contrasto: il testo rosso sul riquadro chiaro è circa 5,8:1, quello del pulsante circa 4,9:1 (minimo 4,5:1).
* 1.4.10, ricalcolo del flusso: con lo zoom la pagina passa a una sola colonna.
* 2.1.1 e 2.4.7, tastiera e focus: si usano controlli nativi con focus visibile.
* 2.4.1, salto di blocchi: il primo collegamento porta al contenuto principale.
* 2.4.11, focus non nascosto: il riquadro fisso resta nella sua colonna e non copre il modulo.
* 2.5.8, dimensione dei bersagli: campi, pulsante ed etichetta "Mostra le password" sono alti almeno 44px (il minimo è 24px).
* 3.1.1 e 3.1.2, lingua: la pagina è in italiano e i termini inglesi visibili sono marcati con lang="en".
* 3.3.1, 3.3.2 e 3.3.3, errori e istruzioni: ogni messaggio spiega come correggere ed è collegato al campo con aria-describedby. Il riepilogo usa role="alert".
* 3.3.8, autenticazione accessibile: niente CAPTCHA, si può incollare la password o usare un gestore di password.

