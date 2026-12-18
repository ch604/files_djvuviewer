<?php

declare(strict_types=1);
/**
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace OCA\Files_DjVuViewer\Migration;

use OCP\Migration\IOutput;
use OCP\Migration\IRepairStep;

class UnregisterMimeType implements IRepairStep {
	#[\Override]
	public function getName(): string {
		return 'Unregister the DjVu mime type';
	}

	#[\Override]
	public function run(IOutput $output): void {
		$mapping = MimeTypeConfig::read();
		foreach (MimeTypeConfig::EXTENSIONS as $ext) {
			if (($mapping[$ext] ?? null) === [MimeTypeConfig::MIME]) {
				unset($mapping[$ext]);
			}
		}
		MimeTypeConfig::write($mapping);
	}
}
