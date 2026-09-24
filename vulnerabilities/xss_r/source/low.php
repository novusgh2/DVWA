<?php

require_once DVWA_WEB_PAGE_TO_ROOT . 'dvwa/includes/pendoTrack.inc.php';

header ("X-XSS-Protection: 0");

// Is there any input?
if( array_key_exists( "name", $_GET ) && $_GET[ 'name' ] != NULL ) {
	// Track reflected XSS input submission
	pendoTrackEvent( 'xss_reflected_input_submitted', dvwaCurrentUser(), 'dvwa', array(
		'input_length'            => strlen( $_GET[ 'name' ] ),
		'contains_script_tags'    => ( stripos( $_GET[ 'name' ], '<script' ) !== false ),
		'contains_event_handlers' => ( preg_match( '/\bon\w+\s*=/i', $_GET[ 'name' ] ) === 1 ),
		'security_level'          => dvwaSecurityLevelGet()
	) );

	// Feedback for end user
	$html .= '<pre>Hello ' . $_GET[ 'name' ] . '</pre>';
}

?>
