<?php

declare(strict_types=1);
/**
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace OCA\Files_DjVuViewer\AppInfo;

use OCA\Files_DjVuViewer\Listeners\CSPListener;
use OCA\Files_DjVuViewer\Listeners\LegacyLoadViewerListener;
use OCA\Files_DjVuViewer\Listeners\LoadViewerListener;
use OCP\AppFramework\App;
use OCP\AppFramework\Bootstrap\IBootContext;
use OCP\AppFramework\Bootstrap\IBootstrap;
use OCP\AppFramework\Bootstrap\IRegistrationContext;
use OCP\AppFramework\Http\Events\BeforeTemplateRenderedEvent;
use OCP\Security\CSP\AddContentSecurityPolicyEvent;
use OCP\Server;
use OCP\ServerVersion;

class Application extends App implements IBootstrap {
	public const APP_ID = 'files_djvuviewer';

	public function __construct() {
		parent::__construct(self::APP_ID);
	}

	#[\Override]
	public function register(IRegistrationContext $context): void {
		if (Server::get(ServerVersion::class)->getMajorVersion() >= 36) {
			// The viewer is part of the server: register with @nextcloud/viewer v2
			$context->registerEventListener(BeforeTemplateRenderedEvent::class, LoadViewerListener::class);
		} else {
			// The separate viewer app for nextcloud <= 35 and its OCA.Viewer API
			$context->registerEventListener('OCA\Viewer\Event\LoadViewer', LegacyLoadViewerListener::class);
		}
		$context->registerEventListener(AddContentSecurityPolicyEvent::class, CSPListener::class);
	}

	#[\Override]
	public function boot(IBootContext $context): void {
	}
}
