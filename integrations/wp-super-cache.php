<?php
/**
 * WP Super Cache integration. Install in wp-content/plugins/wp-super-cache-plugins/.
 * Markdown uses a separate PHP cache entry, including its response headers.
 */
if ( ! defined( 'ABSPATH' ) ) {
	return;
}

if ( ! defined( 'WPSC_VARY_HEADER' ) ) {
	define( 'WPSC_VARY_HEADER', 'Accept-Encoding, Cookie, Accept' );
}

// Keep this decision aligned with html-to-md.php.
$html_to_md_cache_request = 1 === preg_match( '~^text/(?:x-)?markdown(?:[,;]|$)~', $_SERVER['HTTP_ACCEPT'] ?? '' )
	|| in_array( $_GET['output_format'] ?? '', array( 'md', 'markdown' ), true )
	|| isset( $_GET['md'] ) || isset( $_GET['markdown'] );

if ( $html_to_md_cache_request ) {
	// Never read or write the anonymous static HTML cache for this request.
	$GLOBALS['super_cache_enabled'] = false;
	$GLOBALS['wpsc_save_headers']   = true;

	// Registered before phase 1 computes the key; also used when saving it.
	add_cacheaction( 'wp_cache_key', static function ( $key ) {
		return $key . '-html-to-md-markdown-v1';
	} );

	// WordPress filters become available during phase 2.
	add_cacheaction( 'add_cacheaction', static function () {
		add_filter( 'wp_cache_eof_tags', static function ( $pattern ) {
			// Markdown has no closing HTML tag. Require the converter's content type
			// before replacing WP Super Cache's HTML completeness check.
			foreach ( headers_list() as $header ) {
				if ( preg_match( '~^Content-Type:\s*text/markdown(?:;|$)~i', $header ) ) {
					return '/\S/';
				}
			}
			return $pattern;
		} );
	} );
}
unset( $html_to_md_cache_request );
