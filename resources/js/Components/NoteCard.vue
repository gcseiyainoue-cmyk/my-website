<script setup>
import StatusBadge from '@/Components/StatusBadge.vue';
import { Link } from '@inertiajs/vue3';

defineProps({
    note: {
        type: Object,
        required: true,
    },
});

defineEmits(['delete']);

const formatDate = (dateString) => {
    const date = new Date(dateString);
    return date.toLocaleDateString('ja-JP', {
        year: 'numeric',
        month: '2-digit',
        day: '2-digit',
        hour: '2-digit',
        minute: '2-digit',
    });
};
</script>

<template>
    <div class="overflow-hidden bg-white shadow-sm sm:rounded-lg p-6 text-gray-900 flex flex-col justify-between">
        <div>
            <div class="flex items-center justify-between mb-3">
                <h3 class="text-lg font-semibold text-gray-900 truncate pr-2">
                    {{ note.title }}
                </h3>
                <div class="flex items-center space-x-2">
                    <span
                        v-if="note.category"
                        class="px-2.5 py-0.5 text-xs font-medium rounded-full bg-blue-100 text-blue-800"
                    >
                        {{ note.category.name }}
                    </span>
                    <StatusBadge :status="note.status" />
                </div>
            </div>
            <p class="text-sm text-gray-600 line-clamp-3 mb-4">
                {{ note.body }}
            </p>
        </div>
        <div class="text-xs text-gray-400 pt-4 border-t border-gray-100 flex justify-between items-center">
            <span>作成日: {{ formatDate(note.created_at) }}</span>
            <div class="flex items-center space-x-3">
                <Link
                    :href="route('notes.edit', note.id)"
                    class="text-indigo-600 hover:text-indigo-900 font-medium"
                >
                    編集
                </Link>
                <button
                    @click="$emit('delete', note)"
                    type="button"
                    class="text-red-600 hover:text-red-900 font-medium"
                >
                    削除
                </button>
            </div>
        </div>
    </div>
</template>
