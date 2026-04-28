<?php

require_once DVWA_WEB_PAGE_TO_ROOT . 'dvwa/includes/pendoTrack.inc.php';

// The page we wish to display
$file = $_GET[ 'page' ];

pendoTrackEvent( 'file_inclusion_attempted', dvwaCurrentUser(), 'dvwa', array(
	'file_requested'  => substr( $file, 0, 200 ),
	'is_remote_url'   => ( strpos( $file, 'http://' ) === 0 || strpos( $file, 'https://' ) === 0 ),
	'security_level'  => dvwaSecurityLevelGet(),
	'include_success' => file_exists( $file )
) );

?>
