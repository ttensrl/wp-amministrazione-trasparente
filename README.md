# Amministrazione Trasparente

Plugin WordPress per la sezione Amministrazione trasparente, **indipendente da Elementor e da qualsiasi page builder**.
Primo modulo: **Bandi di gara e contratti** (griglia OIV, da "Atti e documenti di carattere generale" a "Finanza di progetto").

Requisiti: WordPress 6.0+, PHP 7.4+. Il tipo di contenuto `bandi` deve già esistere (oggi lo registra CPT UI).

## Cosa fa
- Tassonomia gerarchica **Sezione trasparenza** (`sezione_trasparenza`) agganciata a `bandi`, senza URL pubblici. Albero in `config/sezioni-bandi.php`, unica fonte.
- Meta opzionali sui bandi: `at_cig`, `at_cup`, `at_link_bdncp` (metabox "Dati bando").
- **Elenco bandi** per pagina, con filtro per anno di pubblicazione (GET `?at_anno_<istanza>=2025`, senza JavaScript), paginazione, template sovrascrivibili.
- **Non** ri-registra il CPT `bandi`, non cambia slug/rewrite/supports, non tocca i bandi esistenti, non assegna termini.

## Uso
1. **Da una pagina (metabox "Elenco bandi")**: spuntare "Mostra l'elenco", scegliere le sezioni (nessuna = tutti i bandi), anno predefinito, posizione, colonne. L'elenco viene aggiunto al contenuto, con qualsiasi tema o editor.
2. **Da un tema (template tag)**:
   ```php
   do_action( 'at_bandi_elenco', array( 'sezioni' => array( 'documenti-di-gara' ), 'per_page' => 20 ) );
   // oppure: echo at_bandi_render( array( ... ) );
   ```
   Argomenti: `sezioni`, `children`, `anno_default` (`tutti|corrente|YYYY`), `filtro_anno`, `per_page`, `colonne` (`cig,data,bdncp`), `vuoto`, `instance`, `caption`, `order`.
3. **Template** (sovrascrivibili in `<tema>/amministrazione-trasparente/`): `bandi-elenco.php` (filtro, tabella/card mobile, paginazione), `pagina-sezione.php` (breadcrumb, menu laterale, intestazione, nota), `indice.php` (pagina indice a card). Testi fissi in `config/testi.php`; colori con le variabili CSS `--at-*`.
4. **Pagine di sezione** (create con `wp at bandi pages`): il plugin stesso disegna titolo, riferimento normativo, aggiornamento e menu laterale dalla config. Sulla pagina radice, `wp at bandi tree <id> --position=prima` mostra l'indice a card prima del contenuto esistente.

## Integrazione con il tema

Il plugin non dipende dal tema; un tema (o child theme) lo adatta con questi punti:

| Cosa | Come |
|---|---|
| Nome del CPT dei bandi (default `bandi`) | `add_filter( 'at_bandi_post_type', fn() => 'bando' );` |
| Breadcrumb, menu laterale e titolo H1 del plugin | `add_filter( 'at_bandi_layout', fn( $l ) => array_merge( $l, array( 'breadcrumb' => false, 'sidebar' => false, 'title' => false ) ) );` |
| CSS del plugin | `add_filter( 'at_bandi_enqueue_css', '__return_false' );` |
| Markup | copiare `templates/*.php` in `<tema>/amministrazione-trasparente/` (vale anche per i child theme) |
| Albero, testi, opzioni elenco | filtri `at_bandi_sezioni`, `at_bandi_testi`, `at_bandi_render_args` |
| Elenco in un template del tema | `do_action( 'at_bandi_elenco', array( 'sezioni' => array( 'documenti-di-gara' ) ) );` |

I filtri vanno registrati nel tema (`functions.php`) o in un plugin: sono letti a `init` e dopo, quindi il tema e' gia' caricato.

## Amministrazione trasparente (struttura ANAC)

Il modulo `trasparenza` crea le pagine delle sotto-sezioni di primo e secondo livello dell'Allegato 1 della delibera ANAC 1310/2016 (aggiornato), definite in `config/sezioni-trasparenza.php` (filtro `at_trasparenza_sezioni`). La sezione "Bandi di gara e contratti" resta gestita dal modulo Bandi: se la pagina esiste viene solo collegata.

- WP-CLI: `wp at trasparenza pages --parent=<ID della pagina "Amministrazione trasparente"> [--status=publish] [--dry-run]`
- Admin: Strumenti → Amministrazione trasparente → "Crea le pagine mancanti".
- Idempotente e additivo: le pagine esistenti non vengono modificate né duplicate; chi esiste allo stesso percorso viene collegata (meta `_at_ts_key`).
- La pagina radice e le sotto-sezioni mostrano, dopo il loro contenuto, l'indice delle sotto-sezioni (template `trasparenza-indice.php`, sovrascrivibile dal tema).
- Le denominazioni vanno verificate con l'ASL e con il testo vigente dell'Allegato 1 (vedi il commento nel file di configurazione).

## WP-CLI (idempotente, solo additivo)
```
wp at bandi seed [--dry-run]                        # crea i termini mancanti
wp at bandi pages [--parent=<id|percorso>] [--status=draft] [--template=<file>] [--dry-run]   # crea le pagine (una per obbligo)
wp at bandi tree <pagina> [--position=prima|dopo] [--off]                # albero delle pagine figlie su una pagina esistente
wp at bandi status                                  # chiavi, termini, pagine
```
Su questo sito le pagine usano il template `elementor_header_footer`: creare con `--template=elementor_header_footer`. Le pagine nascono in **bozza**; i testi vengono solo dalla config. Le diciture "non ricorre" NON sono precompilate: vanno inserite (campo "Testo se non ci sono bandi") solo dopo conferma dell'ASL.

## Come annullare
- Disattivare il plugin: nessun dato si perde, il sito torna come prima.
- Pagine create: hanno il meta `_at_section_key`; `wp post delete $(wp post list --post_type=page --meta_key=_at_section_key --format=ids) --force`.
- Termini: `wp term list sezione_trasparenza` poi `wp term delete`.

## Note
- `at_bandi_cig_dal_titolo` (filtro, default `true`): se il bando non ha il meta CIG, il CIG mostrato è estratto dal titolo (solo lettura). Mettere `false` per disattivare.
- Passaggio di consegne del CPT da CPT UI al plugin: fase successiva, da concordare.
