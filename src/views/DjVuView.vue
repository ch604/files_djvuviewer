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
import { t } from '@nextcloud/l10n'
import { computed, onBeforeUnmount, onMounted } from 'vue'
import logger from '../services/logger.js'
import { isDownloadable, isDownloadHidden } from '../utils/downloadRestrictions.js'
import { frameUrl, onFrameError } from '../utils/frameUrl.js'

const props = defineProps({
	// the file on screen, handed over by the viewer (the element is
	// remounted for every file, so this never changes on a live element)
	file: { type: Object, required: true },
})

const emit = defineEmits(['loaded', 'errored'])

const allowViewWithoutDownload = loadState('files_djvuviewer', 'allowViewWithoutDownload', false)
const downloadable = computed(() => isDownloadable(props.file))
const canView = computed(() => downloadable.value || allowViewWithoutDownload)
const iframeSrc = computed(() => frameUrl(props.file.encodedSource, isDownloadHidden(props.file) || !downloadable.value))

let stopListening = () => {}

onMounted(() => {
	if (!canView.value) {
		emit('loaded')
		return
	}
	stopListening = onFrameError((message) => {
		logger.error('DjVu viewer failed', { error: message })
		emit('errored', new Error(message))
	})
})

onBeforeUnmount(() => stopListening())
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
