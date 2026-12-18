/*!
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

/*
 * Nextcloud 35 and older: the separate "viewer" app with its
 * OCA.Viewer.registerHandler() API. Loaded by LegacyLoadViewerListener after
 * the viewer app's own script.
 *
 * The component is a plain Vue 2 options object with a render function: the
 * viewer app renders it with its own Vue 2 and mixes in its "Mime" mixin,
 * which provides the props (basename, fileid, fileList, ...), `src` (the
 * file's dav URL) and `doneLoading()`. That way no Vue 2 is bundled here.
 */

import { loadState } from '@nextcloud/initial-state'
import { t } from '@nextcloud/l10n'
import logger from './services/logger.js'
import { frameUrl, onFrameError } from './utils/frameUrl.js'
import { DJVU_MIMES } from './utils/isDjVu.js'

const allowViewWithoutDownload = loadState('files_djvuviewer', 'allowViewWithoutDownload', false)

/**
 * Share restrictions, in the old viewer's file info format.
 *
 * @param {object|undefined} fileInfo entry of the viewer's fileList
 * @return {{ downloadable: boolean, hidden: boolean }}
 */
function downloadRestrictions(fileInfo) {
	let downloadable = true
	if (fileInfo?.shareAttributes) {
		const attributes = typeof fileInfo.shareAttributes === 'string' ? JSON.parse(fileInfo.shareAttributes) : fileInfo.shareAttributes
		const download = attributes.find(({ scope, key }) => scope === 'permissions' && key === 'download')
		downloadable = download ? download.value : true
	}
	return { downloadable, hidden: fileInfo?.hideDownload === true }
}

window.OCA.Viewer.registerHandler({
	id: 'djvu',
	mimes: DJVU_MIMES,
	component: {
		name: 'FilesDjVuViewer',
		computed: {
			restrictions() {
				return downloadRestrictions(this.fileList.find((file) => file.fileid === this.fileid))
			},
			canView() {
				return this.restrictions.downloadable || allowViewWithoutDownload
			},
		},
		mounted() {
			if (!this.canView) {
				this.doneLoading()
				return
			}
			this.stopListening = onFrameError((message) => {
				logger.error('DjVu viewer failed', { error: message })
				this.$emit('error', new Error(message))
			})
		},
		beforeDestroy() {
			this.stopListening?.()
		},
		render(h) {
			if (!this.canView) {
				return h('div', { class: 'files-djvuviewer__empty' }, [
					h('h3', t('files_djvuviewer', 'To view a shared DjVu file, the download needs to be allowed for this file share')),
				])
			}
			return h('iframe', {
				class: 'files-djvuviewer__iframe',
				style: { width: '100%', height: '100%', border: 'none' },
				attrs: {
					src: frameUrl(this.src, this.restrictions.hidden || !this.restrictions.downloadable),
					title: this.basename,
				},
				on: { load: () => this.doneLoading() },
			})
		},
	},
})
