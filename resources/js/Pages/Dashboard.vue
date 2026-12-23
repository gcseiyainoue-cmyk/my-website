<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, Link } from '@inertiajs/vue3';
</script>

<template>
    <Head title="Dashboard" />

    <AuthenticatedLayout>
        <template #header>
            <h2
                class="text-xl font-semibold leading-tight text-gray-800"
            >
                ようこそ、DevNotesへ
            </h2>
        </template>

        <div class="py-12">
            <div class="mx-auto max-w-7xl sm:px-6 lg:px-8">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <!-- メモ一覧カードプレースホルダー -->
                    <div class="overflow-hidden bg-white shadow-sm sm:rounded-lg p-6 text-gray-900 flex flex-col justify-between">
                        <div>
                            <h3 class="text-lg font-medium text-gray-900 mb-2">メモ一覧</h3>
                            <p class="text-sm text-gray-600 mb-4">保存されたメモの一覧を確認・管理します。</p>
                        </div>
                        <div>
                            <Link
                                :href="route('notes.index')"
                                class="inline-flex items-center px-4 py-2 bg-gray-800 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-gray-700 focus:bg-gray-700 active:bg-gray-900 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 transition ease-in-out duration-150"
                            >
                                メモ一覧を見る
                            </Link>
                        </div>
                    </div>

                    <!-- 新規メモ作成カードプレースホルダー -->
                    <div class="overflow-hidden bg-white shadow-sm sm:rounded-lg p-6 text-gray-900 flex flex-col justify-between">
                        <div>
                            <h3 class="text-lg font-medium text-gray-900 mb-2">新規メモ作成</h3>
                            <p class="text-sm text-gray-600 mb-4">新しいメモを素早く作成して保存します。</p>
                        </div>
                        <div>
                            <Link
                                :href="route('notes.create')"
                                class="inline-flex items-center px-4 py-2 bg-gray-800 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-gray-700 focus:bg-gray-700 active:bg-gray-900 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 transition ease-in-out duration-150"
                            >
                                新規作成
                            </Link>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>


