# MiVago DB

Documentazione del database `MiVagoDB` (MariaDB, `utf8mb4`, motore InnoDB), allineata allo script SQL di creazione.

---

## 1. Idee di base del progetto

Il database supporta tre tipi di utenza e il ciclo di vita di un viaggio: l'utente lo scrive, il visitatore lo cerca e lo legge, l'admin lo modera.

- **Visitatore**: non è registrato, quindi non ha una tabella. Legge solo i dati pubblici.
- **Utente e Admin**: stessa tabella `utente`, distinti dalla colonna `ruolo` (`user` / `admin`). Si evitano due tabelle quasi identiche e il login resta unico.
- **Viaggio e tappe**: un viaggio è composto da tappe. Ogni tappa ha un **ambito**: `alloggio`, `visita` oppure `ristorazione`.
- **Moderazione**: ogni viaggio ha uno `stato` (`in attesa` / `verificato`). Il feed mostra prima i verificati, poi gli altri. Il badge compare solo se `stato = 'verificato'`.
- **Testo libero**: `viaggio.racconto` (esperienza e consigli) e `tappa.descrizione` (feedback sulla tappa).
- **Filtri di ricerca**: area geografica (paese/continente), tipologia di viaggio, budget.
- **Password**: salvate solo come hash (`password_hash()` di PHP), anche per admin e user di prova.

---

## 2. Elenco delle tabelle

| Tabella | Descrizione |
|---|---|
| `utente` | Account registrati (utenti e admin) |
| `continente` | Continenti, per il filtro per area geografica |
| `paese` | Paesi, ognuno appartenente a un continente |
| `tipologia_viaggio` | Categorie di viaggio (Avventura, Relax, Culturale...) |
| `viaggio` | Il diario di vacanza pubblicato da un utente |
| `tappa` | Una tappa di un viaggio (alloggio, visita o ristorazione) |
| `visita` | Dati specifici di una tappa con ambito `visita` |

> Rispetto alla versione precedente del documento **non esiste più la tabella `alloggio`**: voto e costo sono ora colonne di `tappa`, comuni a tutti gli ambiti.

---

## 3. Schema relazionale

```
continente 1──N paese 1──N viaggio N──1 tipologia_viaggio
                             │  N──1 utente (autore)
                             │  N──0..1 utente (admin che verifica)
                             │
                             1──N tappa 1──0..1 visita
```

Le due relazioni tra `viaggio` e `utente` sono l'**autore** (`id_utente`) e l'**admin che verifica** (`id_admin_verifica`).

---

## 4. Descrizione dettagliata delle tabelle

Legenda: **PK** chiave primaria, **FK** chiave esterna, **UQ** valore unico, **NN** non nullo.

### 4.1 `utente`

Contiene tutti gli account. Il campo `ruolo` decide cosa può fare l'utente: `user` crea, modifica e cancella i propri viaggi; `admin` può approvare o cancellare qualsiasi viaggio.

| Colonna | Tipo | Vincoli | Note |
|---|---|---|---|
| `id_utente` | INT | PK, AUTO_INCREMENT | |
| `username` | VARCHAR(50) | UQ, NN | Login |
| `password_hash` | VARCHAR(255) | NN | Hash generato con `password_hash()`, mai la password in chiaro |
| `ruolo` | ENUM('user','admin') | NN, default `'user'` | |
| `data_registrazione` | DATE | NN | |

Credenziali di prova: `admin` / `admin` (admin), `user` / `user` (user), `alessandro_rasia_dal_polo` / `alessandro` (user).

### 4.2 `continente`

Tabella di decodifica. Esiste separata da `paese` perché il continente dipende dal paese e non dal viaggio: tenerlo dentro `paese` violerebbe la 3NF.

| Colonna | Tipo | Vincoli | Note |
|---|---|---|---|
| `id_continente` | SMALLINT | PK, AUTO_INCREMENT | |
| `nome` | VARCHAR(30) | UQ, NN | Es. Europa, Asia |

### 4.3 `paese`

| Colonna | Tipo | Vincoli | Note |
|---|---|---|---|
| `id_paese` | SMALLINT | PK, AUTO_INCREMENT | |
| `nome` | VARCHAR(60) | UQ, NN | Es. Giappone |
| `id_continente` | SMALLINT | FK → `continente`, **NULL** | Nessun `ON DELETE` definito |

### 4.4 `tipologia_viaggio`

Tabella di decodifica per il filtro «tipologia di viaggio». Gli admin o uno script iniziale la popolano; gli utenti scelgono dall'elenco.

| Colonna | Tipo | Vincoli | Note |
|---|---|---|---|
| `id_tipologia` | SMALLINT | PK, AUTO_INCREMENT | |
| `nome` | VARCHAR(40) | UQ, NN | Es. Avventura, Relax, Culturale, Gastronomico, Romantico, Road Trip, Famiglia |

### 4.5 `viaggio`

Tabella centrale: una riga è un diario di vacanza completo. La cancellazione di un utente elimina a cascata i suoi viaggi.

| Colonna | Tipo | Vincoli | Note |
|---|---|---|---|
| `id_viaggio` | INT | PK, AUTO_INCREMENT | |
| `id_utente` | INT | FK → `utente`, NN, **ON DELETE CASCADE** | Autore |
| `id_tipologia` | SMALLINT | FK → `tipologia_viaggio`, NN | |
| `id_paese` | SMALLINT | FK → `paese`, NN | Destinazione principale, usata per il filtro geografico |
| `titolo` | VARCHAR(100) | NN | |
| `sintesi` | TEXT | NN | Breve riassunto mostrato nel feed |
| `racconto` | TEXT | NN | Campo di testo libero: esperienza e consigli pratici |
| `data_inizio` | DATE | NN | |
| `data_fine` | DATE | NN | La durata si calcola, non si salva |
| `budget_totale` | DECIMAL(12,2) | NN | Il filtro per budget usa intervalli (`BETWEEN`) |
| `stato` | ENUM('in attesa','verificato') | NN, default `'in attesa'` | Decide ordinamento e badge |
| `data_pubblicazione` | DATE | NN | Nessun default: va valorizzata dall'applicazione |
| `data_modifica` | DATE | NULL | Nessun `ON UPDATE` automatico: va aggiornata da PHP |
| `id_admin_verifica` | INT | FK → `utente`, NULL, **ON DELETE SET NULL** | Admin che ha approvato |
| `data_verifica` | DATE | NULL | Valorizzata solo se `stato = 'verificato'` |

#### 4.5.1 Nota sulla modifica da parte dell'utente

Se l'utente modifica un viaggio già verificato, conviene riportare `stato` a `in attesa` e azzerare `id_admin_verifica` e `data_verifica`, così l'admin rilegge il nuovo testo. È una regola da decidere come gruppo e implementare in PHP.

### 4.6 `tappa`

Contiene i dati comuni a tutti i tipi di tappa. La colonna `ambito` è il discriminante: indica se la tappa è un alloggio, una visita o una ristorazione. Solo le tappe con ambito `visita` hanno una riga in `visita`.

| Colonna | Tipo | Vincoli | Note |
|---|---|---|---|
| `id_tappa` | INT | PK, AUTO_INCREMENT | |
| `id_viaggio` | INT | FK → `viaggio`, NN, **ON DELETE CASCADE** | |
| `numero_giorno` | SMALLINT | NN | Giorno del viaggio (1, 2, 3...) |
| `odg` | SMALLINT | NN, default 1 | Ordine delle tappe nello stesso giorno |
| `ambito` | ENUM('alloggio','visita','ristorazione') | NN | Discriminante |
| `tipologia` | ENUM (vedi sotto) | NN | Tipo specifico della tappa |
| `nome` | VARCHAR(100) | NN | Nome dell'hotel, del luogo o del locale |
| `località` | VARCHAR(100) | NN | Città o zona |
| `descrizione` | TEXT | NULL | Feedback dettagliato, testo libero |
| `voto` | SMALLINT | NN | Voto da 1 a 5 stelle (range non imposto dal DB) |
| `costo` | DECIMAL(12,2) | NN | Costo della tappa |

Valori ammessi per `tipologia`:

| Ambito | Tipologie coerenti |
|---|---|
| `alloggio` | `albergo`, `B&B`, `campeggio` |
| `visita` | `mare`, `montagna`, `lago`, `città`, `attrazione`, `extraplanetario` |
| `ristorazione` | `ristorante`, `baracchino`, `fast food` |

L'ENUM è unico: la coerenza tra `ambito` e `tipologia` **non è imposta dal DB** e va controllata in PHP.

### 4.7 `visita`

Estensione 1-a-1 di `tappa`, valida solo se `ambito = 'visita'`.

| Colonna | Tipo | Vincoli | Note |
|---|---|---|---|
| `id_tappa` | INT | PK, FK → `tappa`, **ON DELETE CASCADE** | |
| `durata_ore` | DOUBLE | NN | Tempo consigliato, in ore intere |
| `consiglio_pratico` | TEXT | NULL | Es. prenotare i biglietti in anticipo |

---

## 5. Cardinalità

La notazione è «minimo..massimo». Si legge nei due versi: ad esempio `utente 1..1 → 0..N viaggio` significa che un viaggio ha esattamente un autore e un utente può avere zero o molti viaggi.

| Relazione | Tipo | Lato A | Lato B | Significato |
|---|---|---|---|---|
| utente **scrive** viaggio | 1 a N | utente 1..1 | viaggio 0..N | Ogni viaggio ha un solo autore. Un utente può non aver ancora pubblicato nulla. |
| utente (admin) **verifica** viaggio | 1 a N | utente 0..1 | viaggio 0..N | Un viaggio è verificato da al più un admin; un admin può verificare molti viaggi. |
| continente **contiene** paese | 1 a N | continente 0..1 | paese 0..N | A livello di DB `id_continente` è NULL ammesso. Nell'uso previsto ogni paese ha un continente. |
| paese **è meta di** viaggio | 1 a N | paese 1..1 | viaggio 0..N | Ogni viaggio ha un paese principale; un paese può non avere ancora viaggi. |
| tipologia_viaggio **classifica** viaggio | 1 a N | tipologia 1..1 | viaggio 0..N | Ogni viaggio ha una sola tipologia. |
| viaggio **è composto da** tappa | 1 a N | viaggio 1..1 | tappa 0..N | Ogni tappa appartiene a un solo viaggio. Alla creazione il viaggio non ha ancora tappe, quindi il minimo è 0. |
| tappa **specializzata in** visita | 1 a 1 | tappa 1..1 | visita 0..1 | Solo le tappe con ambito `visita` hanno una riga in `visita`. |

**Vincoli non imposti dal database** (da gestire in PHP):

- La riga di `visita` deve esistere solo per tappe con `ambito = 'visita'`.
- Coerenza tra `ambito` e `tipologia` di una tappa.
- `data_fine >= data_inizio` e `voto` tra 1 e 5 (nello script non ci sono `CHECK`).
- Se si vuole la regola «al massimo un alloggio per giorno», oggi non è implementata nel DB (non c'è la colonna generata né l'indice UNIQUE descritti nella versione precedente): va controllata in PHP oppure aggiunta allo schema.

---

## 6. Come il database soddisfa i requisiti

| Requisito | Come viene soddisfatto |
|---|---|
| Almeno un campo di testo libero | `viaggio.racconto` e `tappa.descrizione` |
| CRUD dell'utente su dati salvati in DB | L'utente crea, legge, modifica (UPDATE) e cancella (DELETE con cascata su tappe e visite) i propri viaggi |
| Moderazione admin | Colonna `stato` e campi di verifica; l'admin fa UPDATE o DELETE su qualsiasi viaggio |
| Filtri del visitatore | Paese/continente (via `paese`), tipologia (via `tipologia_viaggio` e `tappa.tipologia`), budget (via `budget_totale`) |
| Verificati in cima al feed | `ORDER BY (stato = 'verificato') DESC, data_pubblicazione DESC` |
| Forma normale 3NF | Nessuna dipendenza transitiva: continente fuori da `paese`, dettagli della visita fuori da `tappa`, nessun dato derivato salvato (come la durata del viaggio) |
| Login admin/admin e user/user | Righe di `utente` con hash delle rispettive password |

---

## 7. Dati di esempio inclusi nello script

- **Continenti**: Europa, Asia, Africa, America del Nord, America del Sud, Oceania.
- **Paesi**: Italia, Francia (Europa), Giappone (Asia), Brasile (America del Sud).
- **Tipologie di viaggio**: Avventura, Relax, Culturale, Gastronomico, Romantico, Road Trip, Famiglia.
- **Utenti**: `admin`, `user`, `alessandro_rasia_dal_polo`.
- **Viaggi**: uno verificato (Cinque Terre, autore `user`, verificato da `admin`) e uno in attesa (Giappone, autore `alessandro_rasia_dal_polo`).
- **Tappe**: tre tappe a Verona per il viaggio 1 (albergo, Arena, trattoria) e un B&B a Tokyo per il viaggio 2.
- **Visite**: una riga per l'Arena di Verona (2 ore).

---

## 8. Discussione riunione 03-12-2026

Punti emersi e stato rispetto allo schema attuale:

1. **Filtro tipologia**: mostrare prima i viaggi con **solo** tappe della tipologia scelta, poi in fondo i viaggi che hanno **almeno una** tappa di quella tipologia (es. `mare`). Lo schema lo permette tramite `tappa.tipologia`; la logica è da scrivere in query/PHP.
2. **Decimali**: decidere se tenerli nel DB (`DECIMAL(12,2)`, come ora) e rimuoverli lato PHP in visualizzazione, oppure non salvarli. Scelta legata all'accessibilità.
3. **Cardinalità viaggio → tappa**: nello schema attuale è **0..N**, perché durante la creazione il viaggio non ha ancora tappe.

---

## 9. Differenze rispetto alla versione precedente del documento

| Argomento | Versione precedente | Schema SQL attuale |
|---|---|---|
| Tabella `alloggio` | Presente (voto, costo_notte) | Eliminata; `voto` e `costo` sono in `tappa` |
| Ambito tappa | `alloggio` / `visita` | `alloggio` / `visita` / `ristorazione` |
| Tipo della tappa | `id_tipologia` (non chiaro) | `tipologia` ENUM in `tappa` |
| Ordine nel giorno | `ordine_nel_giorno` TINYINT | `odg` SMALLINT |
| Testo della tappa | `recensione` / `descrizione` | `descrizione` |
| Località | `localita` | `località` |
| `viaggio` | solo `racconto` | `titolo`, `sintesi` e `racconto` |
| `visita.durata_ore` | DECIMAL(3,1), NULL | DOUBLE, NN |
| `visita.costo_ingresso` | Presente (poi segnato RIMOSSO) | Assente |
| `visita.consiglio_pratico` | VARCHAR(255) | TEXT |
| Stato viaggio | `'in_attesa'` | `'in attesa'` |
| Date | DATETIME con default `CURRENT_TIMESTAMP` | DATE senza default |
| Tipi interi | UNSIGNED, TINYINT per le decodifiche | Con segno, SMALLINT |
| `budget_totale` | DECIMAL(8,2) | DECIMAL(12,2) |
| `paese.id_continente` | NN | NULL ammesso |
| `CHECK` e indici | `CHECK` sulle date, UNIQUE per un alloggio al giorno | Non presenti |
| `username` | VARCHAR(30) | VARCHAR(50) |
