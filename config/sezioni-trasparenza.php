<?php
/**
 * Struttura della sezione "Amministrazione trasparente" (sotto-sezioni di primo e secondo livello).
 *
 * Fonte: Allegato 1 della delibera ANAC n. 1310/2016 (elenco degli obblighi di pubblicazione),
 * come aggiornato (d.lgs. 97/2016, d.lgs. 36/2023 e delibere ANAC 264/2023, 601/2023, 495/2024).
 * Le denominazioni sono state riscontrate con l'applicazione dell'allegato da parte di una ASL
 * (Allegato 2 al PIAO 2024-2026 di ASL Oristano) e con la sezione "Amministrazione trasparente" di ANAC.
 *
 * DA VERIFICARE con l'ASL e con il testo vigente dell'Allegato 1 prima della pubblicazione:
 * quali sotto-sezioni si applicano all'ente e le eventuali modifiche successive dell'ANAC.
 *
 * Campi di ogni sotto-sezione di primo livello: key (stabile), titolo, figli (array di titoli di secondo livello),
 * modulo (opzionale: 'bandi' = contenuto gestito dal modulo Bandi, i figli non vengono creati qui).
 *
 * @package Amministrazione_Trasparente
 */

defined( 'ABSPATH' ) || exit;

return array(
	array(
		'key'    => 'disposizioni-generali',
		'titolo' => 'Disposizioni generali',
		'figli'  => array(
			'Piano triennale per la prevenzione della corruzione e della trasparenza',
			'Atti generali',
			'Oneri informativi per cittadini e imprese',
		),
	),
	array(
		'key'    => 'organizzazione',
		'titolo' => 'Organizzazione',
		'figli'  => array(
			'Titolari di incarichi politici, di amministrazione, di direzione o di governo',
			'Sanzioni per mancata comunicazione dei dati',
			'Rendiconti gruppi consiliari regionali/provinciali',
			'Articolazione degli uffici',
			'Telefono e posta elettronica',
		),
	),
	array(
		'key'    => 'consulenti-e-collaboratori',
		'titolo' => 'Consulenti e collaboratori',
		'figli'  => array(
			'Titolari di incarichi di collaborazione o consulenza',
		),
	),
	array(
		'key'    => 'personale',
		'titolo' => 'Personale',
		'figli'  => array(
			'Titolari di incarichi dirigenziali amministrativi di vertice',
			'Titolari di incarichi dirigenziali (dirigenti non generali)',
			'Sanzioni per mancata comunicazione dei dati',
			'Posizioni organizzative',
			'Dotazione organica',
			'Personale non a tempo indeterminato',
			'Tassi di assenza',
			'Incarichi conferiti e autorizzati ai dipendenti (dirigenti e non dirigenti)',
			'Contrattazione collettiva',
			'Contrattazione integrativa',
			'OIV',
		),
	),
	array(
		'key'    => 'bandi-di-concorso',
		'titolo' => 'Bandi di concorso',
		'figli'  => array(),
	),
	array(
		'key'    => 'performance',
		'titolo' => 'Performance',
		'figli'  => array(
			'Sistema di misurazione e valutazione della Performance',
			'Piano della Performance',
			'Relazione sulla Performance',
			'Ammontare complessivo dei premi',
			'Dati relativi ai premi',
		),
	),
	array(
		'key'    => 'enti-controllati',
		'titolo' => 'Enti controllati',
		'figli'  => array(
			'Enti pubblici vigilati',
			'Società partecipate',
			'Enti di diritto privato controllati',
			'Rappresentazione grafica',
		),
	),
	array(
		'key'    => 'attivita-e-procedimenti',
		'titolo' => 'Attività e procedimenti',
		'figli'  => array(
			'Tipologie di procedimento',
			'Dichiarazioni sostitutive e acquisizione d\'ufficio dei dati',
		),
	),
	array(
		'key'    => 'provvedimenti',
		'titolo' => 'Provvedimenti',
		'figli'  => array(
			'Provvedimenti organi indirizzo politico',
			'Provvedimenti dirigenti amministrativi',
		),
	),
	array(
		'key'    => 'controlli-sulle-imprese',
		'titolo' => 'Controlli sulle imprese',
		'figli'  => array(),
	),
	array(
		'key'    => 'bandi-di-gara-e-contratti',
		'titolo' => 'Bandi di gara e contratti',
		'figli'  => array(),
		'modulo' => 'bandi',
	),
	array(
		'key'    => 'sovvenzioni-contributi-sussidi-vantaggi-economici',
		'titolo' => 'Sovvenzioni, contributi, sussidi, vantaggi economici',
		'figli'  => array(
			'Criteri e modalità',
			'Atti di concessione',
		),
	),
	array(
		'key'    => 'bilanci',
		'titolo' => 'Bilanci',
		'figli'  => array(
			'Bilancio preventivo e consuntivo',
			'Piano degli indicatori e dei risultati attesi di bilancio',
		),
	),
	array(
		'key'    => 'beni-immobili-e-gestione-patrimonio',
		'titolo' => 'Beni immobili e gestione patrimonio',
		'figli'  => array(
			'Patrimonio immobiliare',
			'Canoni di locazione o affitto',
		),
	),
	array(
		'key'    => 'controlli-e-rilievi-sull-amministrazione',
		'titolo' => 'Controlli e rilievi sull\'amministrazione',
		'figli'  => array(
			'Organismi indipendenti di valutazione, nuclei di valutazione o altri organismi con funzioni analoghe',
			'Organi di revisione amministrativa e contabile',
			'Corte dei conti',
		),
	),
	array(
		'key'    => 'servizi-erogati',
		'titolo' => 'Servizi erogati',
		'figli'  => array(
			'Carta dei servizi e standard di qualità',
			'Class action',
			'Costi contabilizzati',
			'Liste di attesa',
			'Servizi in rete',
		),
	),
	array(
		'key'    => 'pagamenti-dell-amministrazione',
		'titolo' => 'Pagamenti dell\'amministrazione',
		'figli'  => array(
			'Dati sui pagamenti',
			'Dati sui pagamenti del servizio sanitario nazionale',
			'Indicatore di tempestività dei pagamenti',
			'IBAN e pagamenti informatici',
		),
	),
	array(
		'key'    => 'opere-pubbliche',
		'titolo' => 'Opere pubbliche',
		'figli'  => array(
			'Nuclei di valutazione e verifica degli investimenti pubblici',
			'Atti di programmazione delle opere pubbliche',
			'Tempi costi e indicatori di realizzazione delle opere pubbliche',
		),
	),
	array(
		'key'    => 'pianificazione-e-governo-del-territorio',
		'titolo' => 'Pianificazione e governo del territorio',
		'figli'  => array(),
	),
	array(
		'key'    => 'informazioni-ambientali',
		'titolo' => 'Informazioni ambientali',
		'figli'  => array(),
	),
	array(
		'key'    => 'strutture-sanitarie-private-accreditate',
		'titolo' => 'Strutture sanitarie private accreditate',
		'figli'  => array(),
	),
	array(
		'key'    => 'interventi-straordinari-e-di-emergenza',
		'titolo' => 'Interventi straordinari e di emergenza',
		'figli'  => array(),
	),
	array(
		'key'    => 'altri-contenuti',
		'titolo' => 'Altri contenuti',
		'figli'  => array(
			'Prevenzione della corruzione',
			'Accesso civico',
			'Accessibilità e Catalogo di dati, metadati e banche dati',
			'Dati ulteriori',
		),
	),
);
