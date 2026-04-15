<script setup lang="ts">
import { Link, useForm, usePage } from '@inertiajs/vue3';
import { computed } from 'vue';

const props = defineProps<{
    chirp: {
        id: number;
        message: string;
        created_at: string;
        updated_at: string;
        user: {
            id: number;
            name: string;
        };
        likes: Array<{
            id: number;
            user_id: number;
        }>;
    };
}>();

const page = usePage();
const currentUser = computed(() => page.props.auth?.user);
const form = useForm({});

const isOwner = computed(() => currentUser.value?.id === props.chirp.user.id);
const isLiked = computed(() =>
    props.chirp.likes.some((like) => like.user_id === currentUser.value?.id)
);
const likesCount = computed(() => props.chirp.likes.length);

const deleteChirp = () => {
    if (confirm('Tem certeza que deseja deletar este chirp?')) {
        form.delete(route('chirps.destroy', props.chirp.id));
    }
};

const toggleLike = () => {
    if (isLiked.value) {
        form.delete(route('chirps.unlike', props.chirp.id));
    } else {
        form.post(route('chirps.like', props.chirp.id));
    }
};

const formatDate = (date: string) => {
    return new Date(date).toLocaleDateString('pt-BR', {
        year: 'numeric',
        month: 'long',
        day: 'numeric',
        hour: '2-digit',
        minute: '2-digit',
    });
};
</script>

<template>
    <div class="overflow-hidden rounded-lg bg-white shadow-sm">
        <div class="px-4 py-6 sm:px-6">
            <!-- Header com nome do usuário -->
            <div class="flex items-start justify-between">
                <div class="flex items-center space-x-3">
                    <div class="flex-shrink-0">
                        <div
                            class="flex h-10 w-10 items-center justify-center rounded-full bg-indigo-100 text-indigo-600"
                        >
                            {{ chirp.user.name.charAt(0).toUpperCase() }}
                        </div>
                    </div>
                    <div>
                        <p class="text-sm font-medium text-gray-900">{{ chirp.user.name }}</p>
                        <p class="text-xs text-gray-500">{{ formatDate(chirp.created_at) }}</p>
                    </div>
                </div>
                <!-- Botões de ação -->
                <div v-if="isOwner" class="flex items-center space-x-2">
                    <Link
                        :href="route('chirps.edit', chirp.id)"
                        class="inline-flex items-center rounded-md bg-white px-2 py-1 text-sm font-medium text-gray-700 shadow-sm hover:bg-gray-50"
                    >
                        Editar
                    </Link>
                    <button
                        @click="deleteChirp"
                        class="inline-flex items-center rounded-md bg-red-50 px-2 py-1 text-sm font-medium text-red-700 shadow-sm hover:bg-red-100"
                    >
                        Deletar
                    </button>
                </div>
            </div>

            <!-- Mensagem -->
            <div class="mt-4">
                <p class="text-gray-900">{{ chirp.message }}</p>
            </div>

            <!-- Indicador de edição -->
            <div v-if="chirp.created_at !== chirp.updated_at" class="mt-2 text-xs text-gray-500">
                Editado em {{ formatDate(chirp.updated_at) }}
            </div>

            <!-- Botão de Like -->
            <div class="mt-4 flex items-center space-x-2 border-t border-gray-200 pt-4">
                <button
                    @click="toggleLike"
                    :disabled="form.processing"
                    :class="[
                        'inline-flex items-center space-x-1 rounded-md px-2 py-1 text-sm font-medium',
                        isLiked
                            ? 'bg-red-50 text-red-700 hover:bg-red-100'
                            : 'bg-gray-50 text-gray-700 hover:bg-gray-100',
                    ]"
                >
                    <svg
                        class="h-4 w-4"
                        :fill="isLiked ? 'currentColor' : 'none'"
                        stroke="currentColor"
                        viewBox="0 0 24 24"
                    >
                        <path
                            stroke-linecap="round"
                            stroke-linejoin="round"
                            stroke-width="2"
                            d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"
                        />
                    </svg>
                    <span>{{ likesCount }}</span>
                </button>
            </div>
        </div>
    </div>
</template>
