/*!
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

import { getLanguage } from '@nextcloud/l10n'
import { generateUrl } from '@nextcloud/router'

/**
 * URL of the framed DjVu.js page (templates/viewer.php, read by src/frame.js).
 *
 * @param {string} davUrl encoded dav URL of the file to open
 * @param {boolean} hideDownload whether to hide DjVu.js's save and print buttons
 * @return {string}
 */
export function frameUrl(davUrl, hideDownload) {
	return generateUrl('/apps/files_djvuviewer/?file={file}&lang={lang}&nodl={nodl}', {
		// encoded once more by generateUrl, URLSearchParams in the frame decodes it back
		file: davUrl,
		lang: getLanguage(),
		nodl: hideDownload ? '1' : '0',
	})
}

/**
 * Listen for errors reported by src/frame.js from inside the iframe.
 *
 * @param {(message: string) => void} onError called with the error message
 * @return {() => void} call to stop listening
 */
export function onFrameError(onError) {
	const listener = (event) => {
		if (event.origin === window.location.origin
			&& event.data?.app === 'files_djvuviewer'
			&& event.data.type === 'error') {
			onError(event.data.message)
		}
	}
	window.addEventListener('message', listener)
	return () => window.removeEventListener('message', listener)
}
