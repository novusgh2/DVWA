<?php

require_once DVWA_WEB_PAGE_TO_ROOT . 'dvwa/includes/pendoTrack.inc.php';

# No protections, anything goes

if( array_key_exists( "default", $_GET ) && $_GET[ 'default' ] != NULL ) {
	$default = $_GET[ 'default' ];
	$valid_languages = array( 'English', 'French', 'Spanish', 'German' );

	pendoTrackEvent( 'dom_xss_submitted', dvwaCurrentUser(), 'dvwa', array(
		'default_value'        => substr( $default, 0, 100 ),
		'contains_script_tags' => ( stripos( $default, '<script' ) !== false ),
		'is_valid_language'    => in_array( $default, $valid_languages ),
		'security_level'       => dvwaSecurityLevelGet(),
		'input_length'         => strlen( $default )
	) );
}

?>
