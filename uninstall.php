<?php
/**
 * Disinstallazione: non cancella termini, pagine, meta o bandi (i dati restano).
 * Rimuove solo la cache.
 *
 * @package Amministrazione_Trasparente
 */

defined( 'WP_UNINSTALL_PLUGIN' ) || exit;

delete_option( 'at_bandi_cache_v' );
