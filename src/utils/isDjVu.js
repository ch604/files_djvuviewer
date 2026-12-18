/**
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

export const DJVU_MIMES = ['image/vnd.djvu', 'image/x-djvu']
const EXTENSIONS = /\.djvu?$/i

/**
 * Core has no DjVu mapping until our repair step ran (and the file cache was
 * updated), so fall back to the extension for application/octet-stream.
 *
 * @param {import('@nextcloud/files').IFile} node the node to check
 * @return {boolean}
 */
export function isDjVu(node) {
	return DJVU_MIMES.includes(node.mime) || EXTENSIONS.test(node.basename)
}
