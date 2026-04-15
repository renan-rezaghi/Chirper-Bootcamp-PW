<script setup lang="ts">
import { Head, Link } from '@inertiajs/vue3';
import { ref } from 'vue';

const mobileMenuOpen = ref(false);
</script>

<template>
    <div class="min-h-screen bg-gray-50">
        <!-- Navigation -->
        <nav class="border-b border-gray-200 bg-white shadow-sm">
            <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
                <div class="flex h-16 justify-between">
                    <div class="flex items-center">
                        <Link href="/" class="text-xl font-bold text-indigo-600">
                            Chirper
                        </Link>
                        <div class="hidden space-x-8 sm:ml-10 sm:flex">
                            <Link
                                href="/chirps"
                                class="inline-flex items-center border-b-2 border-indigo-600 px-1 pt-1 text-sm font-medium text-gray-900"
                            >
                                Chirps
                            </Link>
                        </div>
                    </div>
                    <div class="flex items-center space-x-4">
                        <div class="text-sm text-gray-500">
                            {{ $page.props.auth.user?.name }}
                        </div>
                        <form method="POST" action="/logout" class="inline">
                            <input type="hidden" name="_token" :value="$page.props.csrf_token" />
                            <button
                                type="submit"
                                class="inline-flex items-center rounded-md bg-red-100 px-3 py-2 text-sm font-medium text-red-700 hover:bg-red-200"
                            >
                                Logout
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </nav>

        <!-- Main content -->
        <main class="mx-auto max-w-7xl py-12 px-4 sm:px-6 lg:px-8">
            <slot />
        </main>
    </div>
</template>
