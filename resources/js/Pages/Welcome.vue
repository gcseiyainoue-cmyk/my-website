<script setup>
import { Head, Link } from '@inertiajs/vue3';

defineProps({
    canLogin: {
        type: Boolean,
    },
    canRegister: {
        type: Boolean,
    },
});
</script>

<template>
    <Head title="Welcome" />

    <div class="min-h-screen bg-gray-50 flex flex-col justify-between text-gray-800 dark:bg-gray-900 dark:text-gray-100">
        <!-- Header -->
        <header class="w-full max-w-7xl mx-auto px-6 py-6 flex justify-between items-center">
            <div class="text-xl font-bold tracking-tight">
                DevNotes
            </div>

            <nav v-if="canLogin" class="flex items-center gap-4">
                <Link
                    v-if="$page.props.auth.user"
                    :href="route('dashboard')"
                    class="font-medium text-indigo-600 hover:text-indigo-500 dark:text-indigo-400"
                >
                    ダッシュボード
                </Link>

                <template v-else>
                    <Link
                        :href="route('login')"
                        class="font-medium text-gray-600 hover:text-gray-900 dark:text-gray-300 dark:hover:text-white"
                    >
                        ログイン
                    </Link>

                    <Link
                        v-if="canRegister"
                        :href="route('register')"
                        class="ml-4 inline-flex items-center px-4 py-2 bg-indigo-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-indigo-500 focus:bg-indigo-500 active:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 transition ease-in-out duration-150"
                    >
                        新規登録
                    </Link>
                </template>
            </nav>
        </header>

        <!-- Main Content -->
        <main class="flex-1 flex items-center justify-center px-6 py-12">
            <div class="text-center max-w-xl mx-auto">
                <h1 class="text-4xl font-extrabold tracking-tight sm:text-5xl mb-4">
                    DevNotes
                </h1>
                <p class="text-lg text-gray-600 dark:text-gray-300 mb-8 leading-relaxed">
                    技術・学習メモをスマートに管理するためのシンプルなアプリです。日々の学びやコードスニペットをすっきり記録しましょう。
                </p>

                <div v-if="canLogin && !$page.props.auth.user" class="flex justify-center gap-4">
                    <Link
                        :href="route('login')"
                        class="px-6 py-3 bg-gray-900 text-white font-semibold rounded-lg shadow hover:bg-gray-800 transition dark:bg-gray-100 dark:text-gray-900 dark:hover:bg-gray-200"
                    >
                        ログイン
                    </Link>
                    <Link
                        v-if="canRegister"
                        :href="route('register')"
                        class="px-6 py-3 bg-indigo-600 text-white font-semibold rounded-lg shadow hover:bg-indigo-500 transition"
                    >
                        新規登録
                    </Link>
                </div>
                <div v-else-if="canLogin && $page.props.auth.user">
                    <Link
                        :href="route('dashboard')"
                        class="px-6 py-3 bg-indigo-600 text-white font-semibold rounded-lg shadow hover:bg-indigo-500 transition"
                    >
                        ダッシュボードへ移動
                    </Link>
                </div>
            </div>
        </main>

        <!-- Footer -->
        <footer class="py-6 text-center text-sm text-gray-500 dark:text-gray-400">
            &copy; 2026 DevNotes. All rights reserved.
        </footer>
    </div>
</template>
