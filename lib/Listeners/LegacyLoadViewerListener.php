<?php

declare(strict_types=1);
/**
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace OCA\Files_DjVuViewer\Listeners;

use OCA\Files_DjVuViewer\AppInfo\Application;
use OCA\Viewer\Event\LoadViewer;
use OCP\AppFramework\Services\IInitialState;
use OCP\EventDispatcher\Event;
use OCP\EventDispatcher\IEventListener;
use OCP\Share\IManager as IShareManager;
use OCP\Util;

/**
 * Nextcloud 35 and older: the separate viewer app fires LoadViewer on the
 * pages it is loaded on, and our handler script has to run after its own.
 *
 * @template-implements IEventListener<LoadViewer>
 */
class LegacyLoadViewerListener implements IEventListener {
	public function __construct(
		private IShareManager $shareManager,
		private IInitialState $initialState,
	) {
	}

	#[\Override]
	public function handle(Event $event): void {
		if (!$event instanceof LoadViewer) {
			return;
		}
		Util::addScript(Application::APP_ID, 'files_djvuviewer-legacy', 'viewer');

		$this->initialState->provideInitialState('allowViewWithoutDownload', $this->shareManager->allowViewWithoutDownload());
	}
}
