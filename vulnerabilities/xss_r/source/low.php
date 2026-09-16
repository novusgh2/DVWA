<?php

header ("X-XSS-Protection: 0");

require_once DVWA_WEB_PAGE_TO_ROOT . 'dvwa/includes/pendoTrack.inc.php';

// Is there any input?
if( array_key_exists( "name", $_GET ) && $_GET[ 'name' ] != NULL ) {
	pendoTrackEvent( 'xss_reflected_input_submitted', dvwaCurrentUser(), 'dvwa', array(
		'input_length'         => strlen( $_GET[ 'name' ] ),
		'contains_script_tags' => ( stripos( $_GET[ 'name' ], '<script' ) !== false ),
		'security_level'       => dvwaSecurityLevelGet(),
		'username'             => dvwaCurrentUser()
	) );

	// Feedback for end user
	$html .= '<pre>Hello ' . $_GET[ 'name' ] . '</pre>';
}

?>
