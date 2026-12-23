<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, Link } from '@inertiajs/vue3';

defineProps({
    notes: {
        type: Array,
        required: true,
    },
});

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
    <Head title="メモ一覧" />

    <AuthenticatedLayout>
        <template #header>
            <div class="flex justify-between items-center">
                <h2 class="text-xl font-semibold leading-tight text-gray-800">
                    メモ一覧
                </h2>
                <Link
                    :href="route('notes.create')"
                    class="inline-flex items-center px-4 py-2 bg-gray-800 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-gray-700 focus:bg-gray-700 active:bg-gray-900 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 transition ease-in-out duration-150"
                >
                    新規作成
                </Link>
            </div>
        </template>

        <div class="py-12">
            <div class="mx-auto max-w-7xl sm:px-6 lg:px-8">
                <div v-if="notes.length === 0" class="overflow-hidden bg-white shadow-sm sm:rounded-lg p-6 text-gray-500 text-center">
                    メモがありません。
                </div>

                <div v-else class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                    <div
                        v-for="note in notes"
                        :key="note.id"
                        class="overflow-hidden bg-white shadow-sm sm:rounded-lg p-6 text-gray-900 flex flex-col justify-between"
                    >
                        <div>
                            <div class="flex items-center justify-between mb-3">
                                <h3 class="text-lg font-semibold text-gray-900 truncate pr-2">
                                    {{ note.title }}
                                </h3>
                                <span
                                    :class="[
                                        'px-2.5 py-0.5 text-xs font-medium rounded-full',
                                        note.status === 'published'
                                            ? 'bg-green-100 text-green-800'
                                            : 'bg-gray-100 text-gray-800'
                                    ]"
                                >
                                    {{ note.status === 'published' ? '公開' : '下書き' }}
                                </span>
                            </div>
                            <p class="text-sm text-gray-600 line-clamp-3 mb-4">
                                {{ note.body }}
                            </p>
                        </div>
                        <div class="text-xs text-gray-400 pt-4 border-t border-gray-100 flex justify-between items-center">
                            <span>作成日: {{ formatDate(note.created_at) }}</span>
                            <Link
                                :href="route('notes.edit', note.id)"
                                class="text-indigo-600 hover:text-indigo-900 font-medium"
                            >
                                編集
                            </Link>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
