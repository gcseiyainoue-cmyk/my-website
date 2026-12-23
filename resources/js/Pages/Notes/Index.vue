<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import DangerButton from '@/Components/DangerButton.vue';
import Modal from '@/Components/Modal.vue';
import SecondaryButton from '@/Components/SecondaryButton.vue';
import { Head, Link, router } from '@inertiajs/vue3';
import { ref } from 'vue';

const props = defineProps({
    notes: {
        type: Array,
        required: true,
    },
    filters: {
        type: Object,
        default: () => ({ search: '', status: 'all' }),
    },
});

const search = ref(props.filters.search || '');
const status = ref(props.filters.status || 'all');

let searchTimeout = null;
const handleSearch = (e) => {
    search.value = e.target.value;
    clearTimeout(searchTimeout);
    searchTimeout = setTimeout(() => {
        updateFilters();
    }, 300);
};

const setStatus = (newStatus) => {
    status.value = newStatus;
    updateFilters();
};

const updateFilters = () => {
    router.get(
        route('notes.index'),
        { search: search.value, status: status.value },
        { preserveState: true, replace: true }
    );
};

const confirmingNoteDeletion = ref(false);
const noteToDelete = ref(null);

const confirmDelete = (note) => {
    noteToDelete.value = note;
    confirmingNoteDeletion.value = true;
};

const closeModal = () => {
    confirmingNoteDeletion.value = false;
    noteToDelete.value = null;
};

const deleteNote = () => {
    if (!noteToDelete.value) return;

    router.delete(route('notes.destroy', noteToDelete.value.id), {
        preserveScroll: true,
        onSuccess: () => closeModal(),
    });
};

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
                <!-- 検索・絞り込みエリア -->
                <div class="mb-6 flex flex-col sm:flex-row gap-4 items-center justify-between bg-white p-4 shadow-sm sm:rounded-lg">
                    <div class="w-full sm:w-1/3">
                        <input
                            type="text"
                            :value="search"
                            @input="handleSearch"
                            placeholder="キーワード検索..."
                            class="w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm text-sm"
                        />
                    </div>
                    <div class="flex gap-2 w-full sm:w-auto justify-end">
                        <button
                            type="button"
                            @click="setStatus('all')"
                            :class="[
                                'px-4 py-2 text-sm font-medium rounded-md transition',
                                status === 'all'
                                    ? 'bg-gray-800 text-white'
                                    : 'bg-white text-gray-700 border border-gray-300 hover:bg-gray-50'
                            ]"
                        >
                            すべて
                        </button>
                        <button
                            type="button"
                            @click="setStatus('published')"
                            :class="[
                                'px-4 py-2 text-sm font-medium rounded-md transition',
                                status === 'published'
                                    ? 'bg-gray-800 text-white'
                                    : 'bg-white text-gray-700 border border-gray-300 hover:bg-gray-50'
                            ]"
                        >
                            公開
                        </button>
                        <button
                            type="button"
                            @click="setStatus('draft')"
                            :class="[
                                'px-4 py-2 text-sm font-medium rounded-md transition',
                                status === 'draft'
                                    ? 'bg-gray-800 text-white'
                                    : 'bg-white text-gray-700 border border-gray-300 hover:bg-gray-50'
                            ]"
                        >
                            下書き
                        </button>
                    </div>
                </div>

                <div v-if="notes.length === 0" class="overflow-hidden bg-white shadow-sm sm:rounded-lg p-6 text-gray-500 text-center">
                    該当するメモが見つかりません。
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
                                <div class="flex items-center space-x-2">
                                    <span
                                        v-if="note.category"
                                        class="px-2.5 py-0.5 text-xs font-medium rounded-full bg-blue-100 text-blue-800"
                                    >
                                        {{ note.category.name }}
                                    </span>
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
                                    @click="confirmDelete(note)"
                                    type="button"
                                    class="text-red-600 hover:text-red-900 font-medium"
                                >
                                    削除
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <Modal :show="confirmingNoteDeletion" @close="closeModal">
            <div class="p-6">
                <h2 class="text-lg font-medium text-gray-900">
                    本当に削除しますか？
                </h2>
                <p class="mt-1 text-sm text-gray-600">
                    この操作は元に戻すことができません。本当にこのメモを削除しますか？
                </p>
                <div class="mt-6 flex justify-end">
                    <SecondaryButton @click="closeModal">
                        キャンセル
                    </SecondaryButton>
                    <DangerButton
                        class="ms-3"
                        @click="deleteNote"
                    >
                        削除する
                    </DangerButton>
                </div>
            </div>
        </Modal>
    </AuthenticatedLayout>
</template>
