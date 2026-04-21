<?php

require_once DVWA_WEB_PAGE_TO_ROOT . 'dvwa/includes/pendoTrack.inc.php';

if( isset( $_POST[ 'Submit' ]  ) ) {
	// Get input
	$target = $_REQUEST[ 'ip' ];

	// Determine OS and execute the ping command.
	if( stristr( php_uname( 's' ), 'Windows NT' ) ) {
		// Windows
		$cmd = shell_exec( 'ping  ' . $target );
	}
	else {
		// *nix
		$cmd = shell_exec( 'ping  -c 4 ' . $target );
	}

	pendoTrackEvent( 'command_injection_executed', dvwaCurrentUser(), 'dvwa', array(
		'target_input'     => substr( $target, 0, 100 ),
		'operating_system' => stristr( php_uname( 's' ), 'Windows NT' ) ? 'Windows' : 'Linux',
		'command_executed' => 'ping',
		'security_level'   => dvwaSecurityLevelGet()
	) );

	// Feedback for the end user
	$html .= "<pre>{$cmd}</pre>";
}

?>
