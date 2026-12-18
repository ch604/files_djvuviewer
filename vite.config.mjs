/**
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */
import { createAppConfig } from '@nextcloud/vite-config'
import path from 'node:path'

export default createAppConfig({
	// init script registering the viewer handler (loaded on every page)
	main: path.resolve('src/main.js'),
	// bootstrap running inside the framed DjVu.js page
	frame: path.resolve('src/frame.js'),
}, {
	// "js/djvujs" is fetched by the "djvujs:get" script and must survive the build
	emptyOutputDirectory: false,
	extractLicenseInformation: true,
})
