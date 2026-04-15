<script setup lang="ts">
import AuthenticatedLayout from '@/layouts/AuthenticatedLayout.vue';
import { Head, useForm } from '@inertiajs/vue3';

interface ChirpData {
    id: number;
    message: string;
    created_at: string;
    updated_at: string;
    user: {
        id: number;
        name: string;
    };
}

const props = defineProps<{
    chirp: ChirpData;
}>();

const form = useForm({
    message: props.chirp.message,
});

const submit = () => {
    form.put(route('chirps.update', props.chirp.id), {
        onSuccess: () => {
            form.reset();
        },
    });
};
</script>

<template>
    <AuthenticatedLayout>
        <Head title="Editar Chirp" />

        <div class="space-y-6 py-12">
            <div class="mx-auto max-w-2xl">
                <!-- Form para editar chirp -->
                <div class="overflow-hidden rounded-lg bg-white shadow-sm">
                    <div class="border-b border-gray-200 bg-white px-4 py-6 sm:px-6">
                        <h2 class="text-lg font-medium text-gray-900">Editar Chirp</h2>
                    </div>

                    <form @submit.prevent="submit" class="space-y-6 px-4 py-6 sm:px-6">
                        <div>
                            <label for="message" class="block text-sm font-medium text-gray-700">
                                Mensagem
                            </label>
                            <textarea
                                id="message"
                                v-model="form.message"
                                rows="4"
                                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm"
                                :class="{ 'border-red-500': form.errors.message }"
                                placeholder="O que você pensa?"
                            />
                            <p v-if="form.errors.message" class="mt-2 text-sm text-red-600">
                                {{ form.errors.message }}
                            </p>
                        </div>

                        <div class="flex items-center gap-4">
                            <button
                                type="submit"
                                :disabled="form.processing"
                                class="inline-flex items-center rounded-md bg-indigo-600 px-4 py-2 text-sm font-medium text-white shadow-sm hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 disabled:opacity-50"
                            >
                                Salvar Alterações
                            </button>
                            <a href="/chirps" class="text-sm text-indigo-600 hover:text-indigo-700">
                                Cancelar
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
