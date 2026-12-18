<?php

declare(strict_types=1);
/**
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

return [
	'routes' => [
		// The page the viewer frames: djvu.js + djvu_viewer.js with its own CSP
		['name' => 'display#showDjVuViewer', 'url' => '/', 'verb' => 'GET'],
	],
];
