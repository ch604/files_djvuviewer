<?php

declare(strict_types=1);
/**
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace OCA\Files_DjVuViewer\Controller;

use OCA\Files_DjVuViewer\AppInfo\Application;
use OCP\App\IAppManager;
use OCP\AppFramework\Controller;
use OCP\AppFramework\Http\Attribute\NoCSRFRequired;
use OCP\AppFramework\Http\Attribute\PublicPage;
use OCP\AppFramework\Http\ContentSecurityPolicy;
use OCP\AppFramework\Http\TemplateResponse;
use OCP\IRequest;
use OCP\IURLGenerator;
use OCP\ServerVersion;

class DisplayController extends Controller {
	public function __construct(
		IRequest $request,
		private IURLGenerator $urlGenerator,
		private IAppManager $appManager,
		private ServerVersion $serverVersion,
	) {
		parent::__construct(Application::APP_ID, $request);
	}

	/**
	 * Blank page hosting DjVu.js Viewer, framed by the viewer handler.
	 * The file to open is passed as "?file=<dav url>" and read client side.
	 */
	#[PublicPage]
	#[NoCSRFRequired]
	public function showDjVuViewer(): TemplateResponse {
		$response = new TemplateResponse(Application::APP_ID, 'viewer', [
			'urlGenerator' => $this->urlGenerator,
			'version' => $this->getVersionHash(),
		], TemplateResponse::RENDER_AS_BLANK);

		$policy = new ContentSecurityPolicy();
		// djvu.js spawns its decoder worker from a blob: URL of its own source
		$policy->addAllowedWorkerSrcDomain('\'self\'');
		$policy->addAllowedWorkerSrcDomain('blob:');
		// Decoded pages are drawn as blob:/data: images
		$policy->addAllowedImageDomain('blob:');
		$policy->addAllowedImageDomain('data:');
		$policy->addAllowedFontDomain('data:');
		// The viewer (React) injects its styles at runtime
		$policy->allowInlineStyle(true);
		$response->setContentSecurityPolicy($policy);

		return $response;
	}

	/**
	 * Cache buster for the static assets: app version + server version,
	 * like files_pdfviewer does.
	 */
	private function getVersionHash(): string {
		$appVersion = $this->appManager->getAppVersion(Application::APP_ID);
		$serverVersion = implode('.', $this->serverVersion->getVersion());
		return substr(md5($appVersion . '-' . $serverVersion), 0, 8);
	}
}
