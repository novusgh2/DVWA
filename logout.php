<?php

define( 'DVWA_WEB_PAGE_TO_ROOT', '' );
require_once DVWA_WEB_PAGE_TO_ROOT . 'dvwa/includes/dvwaPage.inc.php';
require_once DVWA_WEB_PAGE_TO_ROOT . 'dvwa/includes/pendoTrack.inc.php';

dvwaPageStartup( array( ) );

if( !dvwaIsLoggedIn() ) {	// The user shouldn't even be on this page
	// dvwaMessagePush( "You were not logged in" );
	dvwaRedirect( 'login.php' );
}

// Capture user info before logout destroys session
$logoutUser = dvwaCurrentUser();
$sessionDuration = isset( $_SESSION[ 'session_started' ] ) ? round( microtime( true ) - $_SESSION[ 'session_started' ] ) : 0;
pendoTrackEvent( 'user_logged_out', $logoutUser, 'dvwa', array(
	'username'         => $logoutUser,
	'session_duration' => $sessionDuration
) );

dvwaLogout();
dvwaMessagePush( "You have logged out" );
dvwaRedirect( 'login.php' );

?>
