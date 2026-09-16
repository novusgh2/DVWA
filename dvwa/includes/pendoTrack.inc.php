<?php

/**
 * Pendo server-side Track Event helper.
 * Sends track events to the Pendo data API via HTTP POST.
 */
function pendoTrackEvent( $eventName, $visitorId = 'system', $accountId = 'system', $properties = array() ) {
	$url = 'https://' . ( getenv( 'PENDO_DATA_HOST' ) ?: 'data.pendo-dev.pendo-dev.com' ) . '/data/track';
	$integrationKey = getenv( 'PENDO_INTEGRATION_KEY' ) ?: '';

	$payload = json_encode( array(
		'type'       => 'track',
		'event'      => $eventName,
		'visitorId'  => $visitorId,
		'accountId'  => $accountId,
		'timestamp'  => round( microtime( true ) * 1000 ),
		'properties' => $properties
	) );

	$options = array(
		'http' => array(
			'header'  => "Content-Type: application/json\r\nx-pendo-integration-key: " . $integrationKey . "\r\n",
			'method'  => 'POST',
			'content' => $payload,
			'timeout' => 5,
			'ignore_errors' => true
		)
	);

	$context = stream_context_create( $options );

	try {
		@file_get_contents( $url, false, $context );
	} catch ( Exception $e ) {
		// Silently fail - tracking should not break application flow
	}
}

?>
