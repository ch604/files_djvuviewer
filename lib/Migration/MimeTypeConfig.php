<?php

declare(strict_types=1);
/**
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace OCA\Files_DjVuViewer\Migration;

/**
 * Nextcloud core does not know DjVu, so the extensions are added to the
 * instance's config/mimetypemapping.json (the documented customisation file).
 */
final class MimeTypeConfig {
	public const MIME = 'image/vnd.djvu';
	public const EXTENSIONS = ['djvu', 'djv'];

	public static function mappingFile(): string {
		return \OC::$configDir . 'mimetypemapping.json';
	}

	/** @return array<string, list<string>> */
	public static function read(): array {
		$file = self::mappingFile();
		if (!is_file($file)) {
			return [];
		}
		$data = json_decode((string)file_get_contents($file), true);
		return is_array($data) ? $data : [];
	}

	/** @param array<string, list<string>> $mapping */
	public static function write(array $mapping): void {
		file_put_contents(self::mappingFile(), json_encode($mapping, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES) . "\n");
	}
}
