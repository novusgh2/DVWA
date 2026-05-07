<?php

require_once DVWA_WEB_PAGE_TO_ROOT . 'dvwa/includes/pendoTrack.inc.php';

header ("X-XSS-Protection: 0");

// Is there any input?
if( array_key_exists( "name", $_GET ) && $_GET[ 'name' ] != NULL ) {
	$name = $_GET[ 'name' ];

	pendoTrackEvent( 'reflected_xss_submitted', dvwaCurrentUser(), 'dvwa', array(
		'input_value'             => substr( $name, 0, 100 ),
		'contains_script_tags'    => ( stripos( $name, '<script' ) !== false ),
		'contains_event_handlers' => ( preg_match( '/\bon\w+\s*=/i', $name ) === 1 ),
		'security_level'          => dvwaSecurityLevelGet(),
		'input_length'            => strlen( $name )
	) );

	// Feedback for end user
	$html .= '<pre>Hello ' . $name . '</pre>';
}

?>
