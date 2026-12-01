<?php
/**
 * Load from WP Super Cache's plugins directory before cached responses are served.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

// Keep Super Cache's default variations and add HTML/Markdown negotiation.
if ( ! defined( 'WPSC_VARY_HEADER' ) ) {
	define( 'WPSC_VARY_HEADER', 'Accept-Encoding, Cookie, Accept' );
}
