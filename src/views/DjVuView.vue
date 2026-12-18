<!--
  - SPDX-License-Identifier: AGPL-3.0-or-later
  -->
<template>
	<iframe
		v-if="canView"
		class="files-djvuviewer__iframe"
		:src="iframeSrc"
		:title="file.basename"
		@load="emit('loaded')" />
	<div v-else class="files-djvuviewer__empty">
		<h3>{{ t('files_djvuviewer', 'To view a shared DjVu file, the download needs to be allowed for this file share') }}</h3>
	</div>
</template>

<script setup>
import { loadState } from '@nextcloud/initial-state'
import { getLanguage, t } from '@nextcloud/l10n'
import { generateUrl } from '@nextcloud/router'
import { computed, onBeforeUnmount, onMounted } from 'vue'
import logger from '../services/logger.js'
import { isDownloadable, isDownloadHidden } from '../utils/downloadRestrictions.js'

const props = defineProps({
	// the file on screen, handed over by the viewer (the element is
	// remounted for every file, so this never changes on a live element)
	file: { type: Object, required: true },
})

const emit = defineEmits(['loaded', 'errored'])

const allowViewWithoutDownload = loadState('files_djvuviewer', 'allowViewWithoutDownload', false)
const downloadable = computed(() => isDownloadable(props.file))
const canView = computed(() => downloadable.value || allowViewWithoutDownload)

const iframeSrc = computed(() => generateUrl('/apps/files_djvuviewer/?file={file}&lang={lang}&nodl={nodl}', {
	// encoded once more by generateUrl, URLSearchParams in the frame decodes it back
	file: props.file.encodedSource,
	lang: getLanguage(),
	nodl: (isDownloadHidden(props.file) || !downloadable.value) ? '1' : '0',
}))

/**
 * Messages from src/frame.js inside the iframe
 *
 * @param {MessageEvent} event the message
 */
function onMessage(event) {
	if (event.origin !== window.location.origin || event.data?.app !== 'files_djvuviewer') {
		return
	}
	if (event.data.type === 'error') {
		logger.error('DjVu viewer failed', { error: event.data.message })
		emit('errored', new Error(event.data.message))
	}
}

onMounted(() => {
	if (!canView.value) {
		emit('loaded')
		return
	}
	window.addEventListener('message', onMessage)
})

onBeforeUnmount(() => window.removeEventListener('message', onMessage))
</script>

<style>
.files-djvuviewer__iframe {
	width: 100%;
	height: 100%;
	border: none;
}

.files-djvuviewer__empty {
	display: flex;
	height: 100%;
	align-items: center;
	justify-content: center;
	text-align: center;
}
</style>
