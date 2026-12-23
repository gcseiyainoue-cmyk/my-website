<script setup>
defineProps({
    status: {
        type: String,
        required: true,
    },
});
</script>

<template>
    <span
        :class="[
            'px-2.5 py-0.5 text-xs font-medium rounded-full',
            status === 'published'
                ? 'bg-green-100 text-green-800'
                : 'bg-gray-100 text-gray-800'
        ]"
    >
        {{ status === 'published' ? '公開' : '下書き' }}
    </span>
</template>
