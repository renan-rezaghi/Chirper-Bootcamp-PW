<script setup lang="ts">
import AuthenticatedLayout from '@/layouts/AuthenticatedLayout.vue';
import { Head, Link } from '@inertiajs/vue3';
import ChirpItem from '@/components/ChirpItem.vue';

defineProps<{
    chirps: {
        data: Array<{
            id: number;
            message: string;
            created_at: string;
            updated_at: string;
            user: {
                id: number;
                name: string;
            };
        }>;
        links: {
            first: string;
            last: string;
            prev: string | null;
            next: string | null;
        };
        meta: {
            current_page: number;
            from: number;
            last_page: number;
            per_page: number;
            to: number;
            total: number;
        };
    };
}>();
</script>

<template>
    <AuthenticatedLayout>
        <Head title="Chirps" />

        <div class="space-y-6 py-12">
            <div class="mx-auto max-w-2xl">
                <!-- Card para criar novo chirp -->
                <div class="overflow-hidden rounded-lg bg-white shadow-sm">
                    <div class="border-b border-gray-200 bg-white px-4 py-6 sm:px-6">
                        <h2 class="text-lg font-medium text-gray-900">O que você pensa?</h2>
                    </div>
                    <div class="border-t border-gray-200 bg-gray-50 px-4 py-4 sm:px-6">
                        <Link
                            href="/chirps/create"
                            class="inline-flex items-center rounded-md bg-indigo-600 px-3 py-2 text-sm font-medium text-white shadow-sm hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2"
                        >
                            Novo Chirp
                        </Link>
                    </div>
                </div>

                <!-- Lista de chirps -->
                <div class="space-y-4">
                    <div v-if="chirps.data.length === 0" class="py-12 text-center">
                        <p class="text-gray-500">Nenhum chirp ainda. Seja o primeiro!</p>
                    </div>
                    <div v-for="chirp in chirps.data" :key="chirp.id">
                        <ChirpItem :chirp="chirp" />
                    </div>
                </div>

                <!-- Paginação -->
                <div v-if="chirps.meta.last_page > 1" class="mt-6 flex items-center justify-between">
                    <Link
                        v-if="chirps.links.prev"
                        :href="chirps.links.prev"
                        class="inline-flex items-center rounded-md bg-white px-3 py-2 text-sm font-medium text-gray-700 shadow-sm hover:bg-gray-50"
                    >
                        ← Anterior
                    </Link>
                    <span class="text-sm text-gray-600">
                        Página {{ chirps.meta.current_page }} de {{ chirps.meta.last_page }}
                    </span>
                    <Link
                        v-if="chirps.links.next"
                        :href="chirps.links.next"
                        class="inline-flex items-center rounded-md bg-white px-3 py-2 text-sm font-medium text-gray-700 shadow-sm hover:bg-gray-50"
                    >
                        Próxima →
                    </Link>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
