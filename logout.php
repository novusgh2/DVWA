<?php

define( 'DVWA_WEB_PAGE_TO_ROOT', '' );
require_once DVWA_WEB_PAGE_TO_ROOT . 'dvwa/includes/dvwaPage.inc.php';
require_once DVWA_WEB_PAGE_TO_ROOT . 'dvwa/includes/pendoTrack.inc.php';

dvwaPageStartup( array( ) );

if( !dvwaIsLoggedIn() ) {	// The user shouldn't even be on this page
	// dvwaMessagePush( "You were not logged in" );
	dvwaRedirect( 'login.php' );
}

// Capture username before session is destroyed
$username = dvwaCurrentUser();

// Track user logout
pendoTrackEvent( 'user_logout', $username, 'dvwa', array(
	'username'         => $username,
	'session_duration' => isset( $_SESSION[ 'session_started' ] ) ? ( time() - $_SESSION[ 'session_started' ] ) : -1
) );

dvwaLogout();
dvwaMessagePush( "You have logged out" );
dvwaRedirect( 'login.php' );

?>
