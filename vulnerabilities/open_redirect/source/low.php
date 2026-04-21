<?php

require_once DVWA_WEB_PAGE_TO_ROOT . 'dvwa/includes/pendoTrack.inc.php';

if (array_key_exists ("redirect", $_GET) && $_GET['redirect'] != "") {
	$redirect_target = $_GET['redirect'];
	pendoTrackEvent( 'open_redirect_executed', dvwaCurrentUser(), 'dvwa', array(
		'redirect_target' => substr( $redirect_target, 0, 200 ),
		'is_external_url' => ( strpos( $redirect_target, 'http://' ) === 0 || strpos( $redirect_target, 'https://' ) === 0 ),
		'security_level'  => dvwaSecurityLevelGet()
	) );
	header ("location: " . $redirect_target);
	exit;
}

http_response_code (500);
?>
<p>Missing redirect target.</p>
<?php
exit;
?>
