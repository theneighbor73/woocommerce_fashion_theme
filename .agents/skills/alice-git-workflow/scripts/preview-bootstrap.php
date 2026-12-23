<?php
/**
 * Local Docker preview bootstrap. Loaded through PHP auto_prepend_file only.
 * This file is not loaded by the Alice theme or the shared WordPress server.
 */

$alice_preview_url = getenv( 'ALICE_PREVIEW_URL' );
$alice_preview_id  = getenv( 'ALICE_PREVIEW_ID' );
if ( ! $alice_preview_url || ! preg_match( '/^[a-f0-9]{16}$/', (string) $alice_preview_id ) ) {
	http_response_code( 503 );
	exit( 'Preview configuration unavailable.' );
}

// These settings apply only to the dedicated preview PHP process.
// The shared pattern transient can describe a different Alice checkout.
// Theme development mode makes WordPress discover this preview's files.
foreach ( array(
	'COOKIEHASH'           => $alice_preview_id,
	'DISABLE_WP_CRON'      => true,
	'WP_REDIS_DISABLED'    => true,
	'WP_DEVELOPMENT_MODE'  => 'theme',
	'WP_CACHE_KEY_SALT'    => 'alice-preview-' . $alice_preview_id,
	'DISALLOW_FILE_MODS'   => '1' !== getenv( 'ALICE_PREVIEW_ISOLATED' ),
	'WP_AUTO_UPDATE_CORE'  => false,
) as $alice_preview_constant => $alice_preview_value ) {
	if ( ! defined( $alice_preview_constant ) ) {
		define( $alice_preview_constant, $alice_preview_value );
	}
}
ini_set( 'session.name', 'ALICEPREVIEW' . $alice_preview_id );

// WordPress normalizes these preinitialized hooks during bootstrap. Using option
// filters also takes precedence over fixed URLs in the existing wp-config.php.
foreach ( array( 'home', 'siteurl' ) as $alice_preview_option ) {
	$GLOBALS['wp_filter'][ 'pre_option_' . $alice_preview_option ][ PHP_INT_MAX ][] = array(
		'function'      => static function () use ( $alice_preview_url ) {
			return $alice_preview_url;
		},
		'accepted_args' => 0,
	);
}
foreach ( array( 'enable_loading_object_cache_dropin', 'enable_loading_advanced_cache_dropin' ) as $alice_preview_hook ) {
	$GLOBALS['wp_filter'][ $alice_preview_hook ][ PHP_INT_MAX ][] = array(
		'function'      => static function () {
			return false;
		},
		'accepted_args' => 0,
	);
}

// Saved content can contain absolute local URLs. Rebase only the known source
// origin in HTML/JSON responses (including JSON-escaped URLs), never in storage.
$alice_preview_source = getenv( 'ALICE_PREVIEW_SOURCE_URL' );
if ( $alice_preview_source && $alice_preview_source !== $alice_preview_url ) {
	ob_start( static function ( $body ) use ( $alice_preview_source, $alice_preview_url ) {
		$content_type = '';
		foreach ( headers_list() as $header ) {
			if ( 0 === stripos( $header, 'Content-Type:' ) ) {
				$content_type = $header;
			}
		}
		if ( ! preg_match( '~(?:text/html|application/(?:[^; ]+\+)?json)~i', $content_type ) ) {
			return $body;
		}
		foreach ( array( false, true ) as $escaped ) {
			$source = $escaped ? str_replace( '/', '\\/', $alice_preview_source ) : $alice_preview_source;
			$target = $escaped ? str_replace( '/', '\\/', $alice_preview_url ) : $alice_preview_url;
			$body   = preg_replace_callback(
				'~' . preg_quote( $source, '~' ) . '(?=[/\\\\?\#\s"\x27<]|$)~',
				static function () use ( $target ) { return $target; },
				$body
			);
		}
		// Rewriting can change the byte count of cached or plugin-generated output.
		header_remove( 'Content-Length' );
		return $body;
	} );
}
