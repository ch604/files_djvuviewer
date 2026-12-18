/**
 * SPDX-License-Identifier: AGPL-3.0-or-later
 *
 * DjVu.js is not published on npm: fetch the prebuilt djvu.js and
 * djvu_viewer.js from the GitHub release into js/djvujs/ (like
 * files_pdfviewer's pdfjs-get.js does for pdf.js).
 */
import { mkdir, writeFile } from 'node:fs/promises'
import path from 'node:path'

// Library version L.x, viewer version V.y — bump both here
const RELEASE = 'L.0.5.4_V.0.10.1'
const FILES = ['djvu.js', 'djvu_viewer.js']
const outDir = path.resolve(import.meta.dirname, 'js', 'djvujs')

await mkdir(outDir, { recursive: true })
for (const name of FILES) {
	const url = `https://github.com/RussCoder/djvujs/releases/download/${RELEASE}/${name}`
	const res = await fetch(url)
	if (!res.ok) {
		throw new Error(`Failed to fetch ${url}: ${res.status}`)
	}
	await writeFile(path.join(outDir, name), Buffer.from(await res.arrayBuffer()))
	console.log(`fetched ${name} (${RELEASE})`)
}
await writeFile(path.join(outDir, 'VERSION'), RELEASE + '\n')
