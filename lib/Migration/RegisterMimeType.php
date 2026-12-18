<?php

declare(strict_types=1);
/**
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace OCA\Files_DjVuViewer\Migration;

use OCP\Files\IMimeTypeLoader;
use OCP\Migration\IOutput;
use OCP\Migration\IRepairStep;

class RegisterMimeType implements IRepairStep {
	public function __construct(
		private IMimeTypeLoader $mimeTypeLoader,
	) {
	}

	#[\Override]
	public function getName(): string {
		return 'Register the DjVu mime type';
	}

	#[\Override]
	public function run(IOutput $output): void {
		$mapping = MimeTypeConfig::read();
		$changed = false;
		foreach (MimeTypeConfig::EXTENSIONS as $ext) {
			if (($mapping[$ext] ?? null) !== [MimeTypeConfig::MIME]) {
				$mapping[$ext] = [MimeTypeConfig::MIME];
				$changed = true;
			}
		}
		if ($changed) {
			MimeTypeConfig::write($mapping);
		}

		// Fix files that were already scanned as application/octet-stream
		$mimeId = $this->mimeTypeLoader->getId(MimeTypeConfig::MIME);
		foreach (MimeTypeConfig::EXTENSIONS as $ext) {
			$this->mimeTypeLoader->updateFilecache($ext, $mimeId);
		}

		$output->info('DjVu mime type registered. Run "occ maintenance:mimetype:update-js" to refresh the frontend mime list.');
	}
}
