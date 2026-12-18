/**
 * SPDX-License-Identifier: AGPL-3.0-or-later
 *
 * Runs inside the framed page (templates/viewer.php), after djvu.js and
 * djvu_viewer.js put "DjVu" and "DjVu.Viewer" on window.
 */

const post = (type, extra = {}) => window.parent.postMessage({ app: 'files_djvuviewer', type, ...extra }, window.location.origin)

// Only meant to be framed by the viewer
if (window.parent === window) {
	window.location.href = '/'
}

const params = new URLSearchParams(window.location.search)
const file = params.get('file') ?? ''
const hideDownload = params.get('nodl') === '1'

/**
 * @param {string} lang Nextcloud language code, e.g. "pt_BR" or "de"
 * @return {string|undefined} closest language the viewer has a dictionary for
 */
function pickLanguage(lang) {
	const available = window.DjVu.Viewer.getAvailableLanguages()
	const normalized = (lang ?? '').replace('_', '-')
	return [normalized, normalized.split('-')[0]].find((l) => available.includes(l))
}

try {
	// Never fetch anything but same-origin dav URLs
	const url = new URL(file, window.location.origin)
	if (url.origin !== window.location.origin) {
		throw new Error('Refusing to open a file from another origin')
	}

	const viewer = new window.DjVu.Viewer({
		language: pickLanguage(params.get('lang')),
		theme: 'dark', // matches the viewer handler's default dark theme
		uiOptions: {
			hideOpenAndCloseButtons: true,
			// TODO: the viewer's save button downloads the file; wire it to
			// Nextcloud's download instead, or keep it hidden like this
			hideSaveButton: hideDownload,
			hidePrintButton: hideDownload,
		},
	})
	viewer.render(document.getElementById('djvu-viewer'))
	window.djvuViewer = viewer // handy for debugging from the parent

	viewer.loadDocumentByUrl(url.href)
} catch (error) {
	post('error', { message: error?.message ?? String(error) })
}
