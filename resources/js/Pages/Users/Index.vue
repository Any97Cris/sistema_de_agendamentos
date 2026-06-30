<template>
    <AppLayout>
        <div class="flex items-center justify-between mb-6">
            <h1 class="text-2xl font-bold text-gray-800">Usuários</h1>
            <RouterLink
                v-if="isAdmin"
                to="/users/create"
                class="inline-flex items-center gap-2 bg-blue-600 hover:bg-blue-700 text-white text-sm font-medium px-4 py-2 rounded-lg transition"
            >
                + Novo Usuário
            </RouterLink>
        </div>

        <div v-if="loading" class="text-center py-12 text-gray-400">Carregando…</div>

        <div
            v-else-if="!users.length"
            class="text-center py-12 text-gray-400 bg-white rounded-xl border border-dashed"
        >
            Nenhum usuário encontrado.
        </div>

        <div v-else class="bg-white rounded-xl shadow-sm overflow-hidden border border-gray-200">
            <table class="min-w-full divide-y divide-gray-200 text-sm">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="th">Nome</th>
                        <th class="th">E-mail</th>
                        <th class="th">Perfil</th>
                        <th class="th text-right">Ações</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    <tr v-for="u in users" :key="u.id" class="hover:bg-gray-50 transition">
                        <td class="td font-medium text-gray-800">{{ u.name }}</td>
                        <td class="td text-gray-600">{{ u.email }}</td>
                        <td class="td">
                            <span
                                class="inline-block text-xs font-medium rounded-full px-2.5 py-0.5"
                                :class="u.role === 'admin' ? 'bg-purple-100 text-purple-700' : 'bg-blue-100 text-blue-700'"
                            >
                                {{ u.role === 'admin' ? 'Administrador' : 'Atendente' }}
                            </span>
                        </td>
                        <td class="td text-right space-x-2">
                            <RouterLink
                                v-if="canEdit(u)"
                                :to="`/users/${u.id}/edit`"
                                class="text-blue-600 hover:text-blue-800 font-medium transition"
                            >Editar</RouterLink>

                            <button
                                v-if="isAdmin"
                                class="text-red-500 hover:text-red-700 font-medium transition"
                                @click="openDeleteModal(u)"
                            >Excluir</button>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>

        <ConfirmModal
            v-if="showModal"
            title="Excluir usuário"
            :message="`Tem certeza que deseja excluir o usuário &quot;${selected?.name}&quot;? Esta ação não pode ser desfeita.`"
            confirm-label="Excluir"
            cancel-label="Cancelar"
            @confirm="deleteUser"
            @cancel="showModal = false"
        />
    </AppLayout>
</template>

<script setup>
import { ref, onMounted, computed } from 'vue';
import { useAuthStore } from '@/store/auth';
import { useApi } from '@/composables/useApi';
import { useNotification } from '@/composables/useNotification';
import AppLayout from '@/Components/AppLayout.vue';
import ConfirmModal from '@/Components/ConfirmModal.vue';

const { get, del } = useApi();
const { success }  = useNotification();
const authStore    = useAuthStore();

const users     = ref([]);
const loading   = ref(true);
const showModal = ref(false);
const selected  = ref(null);

const isAdmin = computed(() => authStore.isAdmin);
const me      = computed(() => authStore.user);

function canEdit(user) {
    return isAdmin.value || user.id === me.value?.id;
}

async function loadUsers() {
    loading.value = true;
    const data = await get('/users');
    users.value  = data ?? [];
    loading.value = false;
}

function openDeleteModal(user) {
    selected.value = user;
    showModal.value = true;
}

async function deleteUser() {
    showModal.value = false;
    try {
        await del(`/users/${selected.value.id}`);
        success(`Usuário "${selected.value.name}" excluído com sucesso.`);
        await loadUsers();
    } catch {
        //
    }
}

onMounted(loadUsers);
</script>

<style scoped>
.th { @apply px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wide; }
.td { @apply px-4 py-3 text-sm; }
</style>
