<template>
    <div class="min-h-screen bg-gray-50">
        <nav class="bg-white border-b border-gray-200 shadow-sm">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="flex items-center justify-between h-16">

                    <RouterLink
                        to="/appointments"
                        class="text-xl font-bold text-blue-700 tracking-tight hover:text-blue-800 transition"
                    >
                        Agendamentos
                    </RouterLink>

                    <div class="flex items-center gap-1">
                        <RouterLink
                            to="/appointments"
                            class="nav-link"
                            active-class="nav-link--active"
                        >Agendamentos</RouterLink>

                        <RouterLink
                            to="/users"
                            class="nav-link"
                            active-class="nav-link--active"
                        >Usuários</RouterLink>

                        <RouterLink
                            v-if="isAdmin"
                            to="/availabilities"
                            class="nav-link"
                            active-class="nav-link--active"
                        >Disponibilidades</RouterLink>
                    </div>

                    <div class="flex items-center gap-4">
                        <span class="text-sm text-gray-500 hidden sm:block">
                            {{ userName }}
                            <span class="ml-1 text-xs bg-blue-100 text-blue-700 rounded-full px-2 py-0.5 font-medium capitalize">
                                {{ roleLabel }}
                            </span>
                        </span>

                        <button
                            class="text-sm text-red-600 hover:text-red-800 font-medium transition"
                            @click="handleLogout"
                        >Sair</button>
                    </div>

                </div>
            </div>
        </nav>

        <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
            <slot />
        </main>

        <FlashMessage />
    </div>
</template>

<script setup>
import { computed } from 'vue';
import { useAuthStore } from '@/store/auth';
import { useAuth } from '@/composables/useAuth';
import FlashMessage from '@/Components/FlashMessage.vue';

const authStore = useAuthStore();
const { logout } = useAuth();

const isAdmin   = computed(() => authStore.isAdmin);
const userName  = computed(() => authStore.user?.name ?? '');
const roleLabel = computed(() => authStore.user?.role === 'admin' ? 'Admin' : 'Atendente');

async function handleLogout() {
    await logout();
}
</script>

<style scoped>
.nav-link {
    @apply px-3 py-2 rounded-md text-sm font-medium text-gray-600 hover:text-blue-700 hover:bg-blue-50 transition;
}
.nav-link--active {
    @apply text-blue-700 bg-blue-50;
}
</style>
