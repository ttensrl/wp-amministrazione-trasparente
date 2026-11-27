<?php
/**
 * Testi fissi dell'interfaccia (bozze da approvare con l'ASL).
 *
 * @package Amministrazione_Trasparente
 */

defined( 'ABSPATH' ) || exit;

return array(
	'landing_intro' => 'In questa sezione sono pubblicati gli atti e i documenti relativi agli affidamenti dell\'Azienda, organizzati come previsto dalla delibera ANAC n. 264/2023 (Allegato 1, come modificato dalla delibera n. 601/2023).',
	'landing_nota'  => 'Per ogni procedura è indicato il collegamento diretto ai dati sulla Banca dati nazionale dei contratti pubblici (BDNCP). In ciascuna sezione sono elencate le procedure per cui sono stati pubblicati atti.',
	// Sezione "Amministrazione trasparente" (indice e sotto-sezioni): bozze da approvare con l'ASL.
	'ts_intro'      => 'Le informazioni e i documenti sono organizzati nelle sotto-sezioni previste dall\'Allegato 1 della delibera ANAC n. 1310/2016.',
	'ts_vuota'      => 'Nessun contenuto pubblicato in questa sezione.',
	// Pagine pre-esistenti mostrate come "Archivio" (slug => etichetta e descrizione).
	'archivio'      => array(
		'gestione-bandi' => array(
			'label' => 'Gestione bandi (archivio)',
			'desc'  => 'Elenco storico di tutti i bandi pubblicati, con le schede complete di ciascuna procedura.',
		),
	),
);
