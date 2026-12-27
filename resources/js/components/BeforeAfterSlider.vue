<template>
    <div
        ref="containerRef"
        class="ba-slider"
        @pointerdown="startDrag"
        @pointermove="onDrag"
        @pointerup="stopDrag"
        @pointercancel="stopDrag"
    >
        <!-- After image (base layer) -->
        <img :src="afterImage" :alt="afterLabel" class="ba-img" draggable="false" />

        <!-- Before image (clipped layer) -->
        <div class="ba-before-wrap" :style="{ clipPath: `inset(0 ${100 - position}% 0 0)` }">
            <img :src="beforeImage" :alt="beforeLabel" class="ba-img" draggable="false" />
        </div>

        <span class="ba-label ba-label--before">{{ beforeLabel }}</span>
        <span class="ba-label ba-label--after">{{ afterLabel }}</span>

        <div class="ba-divider" :style="{ left: `${position}%` }">
            <div class="ba-knob" aria-hidden="true">↔</div>
        </div>
    </div>
</template>

<script setup>
import { ref } from 'vue';

defineProps({
    beforeImage: { type: String, required: true },
    afterImage: { type: String, required: true },
    beforeLabel: { type: String, default: 'Before' },
    afterLabel: { type: String, default: 'After' },
});

const containerRef = ref(null);
const position = ref(50);
const dragging = ref(false);

function updatePosition(clientX) {
    if (!containerRef.value) return;
    const rect = containerRef.value.getBoundingClientRect();
    const raw = ((clientX - rect.left) / rect.width) * 100;
    position.value = Math.min(96, Math.max(4, raw));
}

function startDrag(e) {
    dragging.value = true;
    e.currentTarget.setPointerCapture(e.pointerId);
    updatePosition(e.clientX);
}

function onDrag(e) {
    if (!dragging.value) return;
    updatePosition(e.clientX);
}

function stopDrag() {
    dragging.value = false;
}
</script>
