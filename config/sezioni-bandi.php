<?php
/**
 * Albero delle sezioni "Bandi di gara e contratti" (griglia OIV, perimetro da p. 4 a p. 5, fino a "Finanza di progetto").
 *
 * Unica fonte per termini della tassonomia e pagine. Le denominazioni sono quelle della griglia;
 * i riferimenti normativi sono quelli ANAC (delibera 264/2023, Allegato 1, come modificata dalla 601/2023),
 * NON la colonna "Riferimento normativo" della griglia, che e' corrotta.
 *
 * Campi: key (stabile, non cambiare), parent (key|null), titolo, contenuto, rif, agg, nota, bdncp (bool).
 *
 * DA VERIFICARE con l'ASL: la denominazione esatta dei due contenitori di primo livello
 * ('generali', 'procedure') e dei contenitori di fase.
 *
 * @package Amministrazione_Trasparente
 */

defined( 'ABSPATH' ) || exit;

return array(
	'generali'                     => array(
		'parent' => null,
		'titolo' => 'Atti e documenti di carattere generale riferiti a tutte le procedure',
		'breve'  => 'Atti e documenti di carattere generale',
		'sotto'  => 'Riferiti a tutte le procedure.',
	),
	'automatizzazione'             => array(
		'parent'    => 'generali',
		'titolo'    => 'Automatizzazione delle procedure',
		'contenuto' => 'Elenco delle soluzioni tecnologiche adottate per automatizzare le attività.',
		'rif'       => 'art. 30 d.lgs. 36/2023',
		'agg'       => 'Una tantum e tempestivo',
	),
	'opere-incompiute'             => array(
		'parent'    => 'generali',
		'titolo'    => 'Acquisizione interesse realizzazione opere incompiute',
		'contenuto' => 'Avviso per manifestazioni di interesse sul completamento di opere incompiute.',
		'rif'       => 'All. I.5 art. 4 c. 3',
		'agg'       => 'Tempestivo',
	),
	'mancata-programmazione'       => array(
		'parent'    => 'generali',
		'titolo'    => 'Mancata redazione programmazione',
		'contenuto' => 'Comunicazione di mancata redazione del programma triennale dei lavori e degli acquisti.',
		'rif'       => 'All. I.5 art. 5 c. 8, art. 7 c. 4',
		'agg'       => 'Tempestivo',
	),
	'sistema-qualificazione'       => array(
		'parent'    => 'generali',
		'titolo'    => 'Documenti sul sistema di qualificazione',
		'contenuto' => 'Atti sul funzionamento del sistema di qualificazione.',
		'rif'       => 'art. 168',
		'agg'       => 'Tempestivo',
	),
	'gravi-illeciti'               => array(
		'parent'    => 'generali',
		'titolo'    => 'Gravi illeciti professionali',
		'contenuto' => 'Elenco delle condotte (imprese pubbliche e titolari di diritti speciali).',
		'rif'       => 'art. 169',
		'agg'       => 'Tempestivo',
	),
	'progetti-investimento'        => array(
		'parent'    => 'generali',
		'titolo'    => 'Progetti di investimento pubblico',
		'contenuto' => 'Elenco annuale dei progetti finanziati, con CUP, importo, fonti di finanziamento, data di avvio e stato di attuazione.',
		'rif'       => 'art. 11 c. 2-quater L. 3/2003',
		'agg'       => 'Annuale',
	),

	'procedure'                    => array(
		'parent' => null,
		'titolo' => 'Per ogni singola procedura di affidamento',
		'breve'  => 'Per ogni singola procedura',
		'sotto'  => 'Atti e documenti pubblicati per fase della procedura.',
		'nota'   => 'Per ogni singola procedura di affidamento va inserito il collegamento alla Banca dati nazionale dei contratti pubblici (BDNCP) per il relativo CIG, con accesso immediato e diretto ai dati dello specifico contratto (delibera ANAC 264/2023, art. 3 c. 3). Un collegamento alla home della piattaforma non è conforme.',
		'bdncp'  => true,
	),

	'pubblicazione'                => array(
		'parent' => 'procedure',
		'titolo' => 'Pubblicazione',
	),
	'dibattito-pubblico'           => array(
		'parent'    => 'pubblicazione',
		'titolo'    => 'Dibattito pubblico',
		'contenuto' => 'Relazione sul progetto, relazione conclusiva, documento conclusivo.',
		'rif'       => 'art. 40 c. 3 e 5, All. I.6',
		'agg'       => 'Tempestivo',
	),
	'documenti-di-gara'            => array(
		'parent'    => 'pubblicazione',
		'titolo'    => 'Documenti di gara',
		'contenuto' => 'Delibera a contrarre, bando, avviso o lettera di invito, disciplinare, capitolato, condizioni contrattuali.',
		'rif'       => 'artt. 82 e 85 c. 4',
		'agg'       => 'Tempestivo',
		'bdncp'     => true,
		'nota'      => 'Per ogni procedura è indicato il collegamento diretto ai dati sulla Banca dati nazionale dei contratti pubblici (BDNCP).',
	),
	'commissioni-giudicatrici'     => array(
		'parent'    => 'pubblicazione',
		'titolo'    => 'Commissioni giudicatrici',
		'contenuto' => 'Composizione e curricula dei componenti.',
		'rif'       => 'art. 28',
		'agg'       => 'Tempestivo',
	),

	'affidamento'                  => array(
		'parent' => 'procedure',
		'titolo' => 'Affidamento',
	),
	'pari-opportunita-affidamento' => array(
		'parent'    => 'affidamento',
		'titolo'    => 'Pari opportunità e inclusione lavorativa',
		'contenuto' => 'Copia dell\'ultimo rapporto sul personale dell\'operatore economico, da pubblicare dopo l\'avviso sugli esiti.',
		'rif'       => 'art. 47 c. 2 e 9 DL 77/2021; DPCM 20/06/2023',
		'agg'       => 'Dopo l\'avviso sugli esiti',
		'nota'      => 'Si applica ai contratti PNRR/PNC e ai contratti riservati.',
	),
	'spl'                          => array(
		'parent'    => 'affidamento',
		'titolo'    => 'Affidamenti Servizi pubblici locali (SPL)',
		'contenuto' => 'Deliberazioni e relazioni sui servizi pubblici locali.',
		'rif'       => 'd.lgs. 201/2022',
		'agg'       => 'Tempestivo',
	),

	'esecutiva'                    => array(
		'parent' => 'procedure',
		'titolo' => 'Esecutiva',
	),
	'cct'                          => array(
		'parent'    => 'esecutiva',
		'titolo'    => 'Collegio Consultivo Tecnico (CCT)',
		'contenuto' => 'Nominativi e curricula dei componenti.',
		'rif'       => 'art. 215 e ss., All. V.2',
		'agg'       => 'Tempestivo',
	),
	'pari-opportunita-esecutiva'   => array(
		'parent'    => 'esecutiva',
		'titolo'    => 'Pari opportunità e inclusione lavorativa',
		'contenuto' => 'Relazione di genere e certificazione L. 68/99, entro sei mesi dalla conclusione del contratto.',
		'rif'       => 'art. 47 c. 3, 3-bis e 9 DL 77/2021',
		'agg'       => 'Tempestivo',
	),

	'sponsorizzazioni'             => array(
		'parent' => 'procedure',
		'titolo' => 'Sponsorizzazioni',
	),
	'contratti-sponsorizzazione'   => array(
		'parent'    => 'sponsorizzazioni',
		'titolo'    => 'Contratti di sponsorizzazione',
		'contenuto' => 'Avviso di ricerca sponsor per importi superiori a 40.000 euro.',
		'rif'       => 'art. 134 c. 4',
		'agg'       => 'Tempestivo',
	),

	'somma-urgenza-gruppo'         => array(
		'parent' => 'procedure',
		'titolo' => 'Procedure di somma urgenza e di protezione civile',
	),
	'somma-urgenza'                => array(
		'parent'    => 'somma-urgenza-gruppo',
		'titolo'    => 'Procedure di somma urgenza',
		'contenuto' => 'Verbale, perizia, elenco prezzi, verbale di consegna, contratto.',
		'rif'       => 'art. 140',
		'agg'       => 'Tempestivo',
	),

	'finanza-di-progetto'          => array(
		'parent'    => 'procedure',
		'titolo'    => 'Finanza di progetto',
		'contenuto' => 'Provvedimento conclusivo della valutazione della proposta del promotore.',
		'rif'       => 'art. 193',
		'agg'       => 'Tempestivo',
	),
);
