<template>
    <AppLayout>
        <div class="max-w-lg mx-auto">
            <div class="flex items-center gap-3 mb-6">
                <RouterLink to="/users" class="text-gray-400 hover:text-gray-600 transition">← Voltar</RouterLink>
                <h1 class="text-2xl font-bold text-gray-800">Editar Usuário</h1>
            </div>

            <div v-if="loading" class="text-center py-12 text-gray-400">Carregando…</div>

            <form
                v-else
                @submit.prevent="handleSubmit"
                novalidate
                class="bg-white rounded-xl shadow-sm border border-gray-200 p-6 space-y-5"
            >
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">
                        Nome <span class="text-red-500">*</span>
                    </label>
                    <input
                        v-model="form.name"
                        type="text"
                        class="field-input"
                        :class="{ 'border-red-500': fieldErrors.name }"
                        placeholder="Nome completo"
                    />
                    <p v-if="fieldErrors.name" class="field-error">{{ fieldErrors.name[0] }}</p>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">
                        Tipo de Usuário <span class="text-red-500">*</span>
                    </label>
                    <select
                        v-model="form.role"
                        class="field-input"
                        :class="{ 'border-red-500': fieldErrors.role }"
                        :disabled="!isAdmin"
                    >
                        <option value="admin">Administrador</option>
                        <option value="attendant">Atendente</option>
                    </select>
                    <p v-if="!isAdmin" class="text-xs text-gray-400 mt-1">
                        Apenas administradores podem alterar o tipo de usuário.
                    </p>
                    <p v-if="fieldErrors.role" class="field-error">{{ fieldErrors.role[0] }}</p>
                </div>

                <div class="flex justify-end gap-3 pt-2">
                    <RouterLink
                        to="/users"
                        class="px-4 py-2 text-sm border border-gray-300 rounded-lg text-gray-700 hover:bg-gray-50 transition"
                    >Cancelar</RouterLink>

                    <button
                        type="submit"
                        :disabled="saving"
                        class="px-5 py-2 text-sm bg-blue-600 hover:bg-blue-700 disabled:opacity-50 text-white font-medium rounded-lg transition"
                    >
                        {{ saving ? 'Salvando…' : 'Salvar' }}
                    </button>
                </div>
            </form>
        </div>
    </AppLayout>
</template>

<script setup>
import { reactive, ref, computed, onMounted } from 'vue';
import { useRoute, useRouter } from 'vue-router';
import { useAuthStore } from '@/store/auth';
import { useApi } from '@/composables/useApi';
import { useNotification } from '@/composables/useNotification';
import AppLayout from '@/Components/AppLayout.vue';

const route     = useRoute();
const router    = useRouter();
const authStore = useAuthStore();
const { get, put } = useApi();
const { success }  = useNotification();

const userId  = computed(() => Number(route.params.id));
const isAdmin = computed(() => authStore.isAdmin);

const form = reactive({ name: '', role: '' });
const fieldErrors = ref({});
const loading = ref(true);
const saving  = ref(false);

async function loadUser() {
    loading.value = true;
    const data = await get(`/users/${userId.value}`);
    if (data) {
        form.name = data.name;
        form.role = data.role;
    }
    loading.value = false;
}

async function handleSubmit() {
    fieldErrors.value = {};
    if (!form.name.trim()) {
        fieldErrors.value.name = ['O nome é obrigatório.'];
        return;
    }

    saving.value = true;
    try {
        const payload = { name: form.name };
        if (isAdmin.value) payload.role = form.role;

        await put(`/users/${userId.value}`, payload);
        success('Usuário atualizado com sucesso!');
        router.push({ name: 'users.index' });
    } catch (err) {
        fieldErrors.value = err.response?.data?.errors ?? {};
    } finally {
        saving.value = false;
    }
}

onMounted(loadUser);
</script>

<style scoped>
.field-input { @apply w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 disabled:bg-gray-50 disabled:text-gray-400; }
.field-error { @apply text-xs text-red-600 mt-1; }
</style>
