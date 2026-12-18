<?php
/**
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */
/** @var array $_ */
/** @var OCP\IURLGenerator $urlGenerator */

use OC\Security\CSP\ContentSecurityPolicyNonceManager;

$urlGenerator = $_['urlGenerator'];
$version = $_['version'];
$nonce = \OCP\Server::get(ContentSecurityPolicyNonceManager::class)->getNonce();
$asset = fn (string $path) => $urlGenerator->linkTo('files_djvuviewer', $path) . '?v=' . $version;
?>
<!DOCTYPE html>
<html>
	<head>
		<meta charset="utf-8">
		<meta name="viewport" content="width=device-width, initial-scale=1">
		<title>DjVu.js Viewer</title>
		<style>
			html, body, #djvu-viewer { margin: 0; width: 100%; height: 100%; overflow: hidden; }
		</style>
		<!-- Classic scripts run before the deferred module below, so window.DjVu exists -->
		<script nonce="<?php p($nonce) ?>" src="<?php p($asset('js/djvujs/djvu.js')) ?>"></script>
		<script nonce="<?php p($nonce) ?>" src="<?php p($asset('js/djvujs/djvu_viewer.js')) ?>"></script>
		<script nonce="<?php p($nonce) ?>" src="<?php p($asset('js/files_djvuviewer-frame.mjs')) ?>" type="module"></script>
	</head>
	<body>
		<div id="djvu-viewer"></div>
	</body>
</html>
