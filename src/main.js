/**
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

import { t } from '@nextcloud/l10n'
import { registerHandler } from '@nextcloud/viewer/register'
import { isDjVu } from './utils/isDjVu.js'

const tagName = 'files_djvuviewer-view'

// Runs on every page as an init script: the view is only loaded, and its
// element defined, the first time the viewer opens a DjVu file.
registerHandler({
	id: 'djvu',
	displayName: t('files_djvuviewer', 'DjVu viewer'),
	tagName,
	enabled: (nodes) => nodes.every(isDjVu),
	onInit: async () => {
		const [{ defineCustomElement }, { default: DjVuView }] = await Promise.all([
			import('vue'),
			import('./views/DjVuView.vue'),
		])
		if (window.customElements.get(tagName) === undefined) {
			// Light DOM, so the server's styles and variables apply inside
			window.customElements.define(tagName, defineCustomElement(DjVuView, { shadowRoot: false }))
		}
	},
})
