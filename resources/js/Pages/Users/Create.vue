<template>
    <AppLayout>
        <div class="max-w-lg mx-auto">
            <div class="flex items-center gap-3 mb-6">
                <RouterLink to="/users" class="text-gray-400 hover:text-gray-600 transition">← Voltar</RouterLink>
                <h1 class="text-2xl font-bold text-gray-800">Novo Usuário</h1>
            </div>

            <form @submit.prevent="handleSubmit" novalidate class="bg-white rounded-xl shadow-sm border border-gray-200 p-6 space-y-5">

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
                        E-mail <span class="text-red-500">*</span>
                    </label>
                    <input
                        v-model="form.email"
                        type="email"
                        class="field-input"
                        :class="{ 'border-red-500': fieldErrors.email }"
                        placeholder="usuario@email.com"
                    />
                    <p v-if="fieldErrors.email" class="field-error">{{ fieldErrors.email[0] }}</p>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">
                        Tipo de Usuário <span class="text-red-500">*</span>
                    </label>
                    <select
                        v-model="form.role"
                        class="field-input"
                        :class="{ 'border-red-500': fieldErrors.role }"
                    >
                        <option value="" disabled>Selecione…</option>
                        <option value="admin">Administrador</option>
                        <option value="attendant">Atendente</option>
                    </select>
                    <p v-if="fieldErrors.role" class="field-error">{{ fieldErrors.role[0] }}</p>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">
                        Senha <span class="text-red-500">*</span>
                    </label>
                    <input
                        v-model="form.password"
                        type="password"
                        class="field-input"
                        :class="{ 'border-red-500': fieldErrors.password }"
                        placeholder="Mínimo 8 caracteres"
                    />
                    <p v-if="fieldErrors.password" class="field-error">{{ fieldErrors.password[0] }}</p>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">
                        Confirme a Senha <span class="text-red-500">*</span>
                    </label>
                    <input
                        v-model="form.password_confirmation"
                        type="password"
                        class="field-input"
                        :class="{ 'border-red-500': fieldErrors.password_confirmation }"
                        placeholder="Repita a senha"
                    />
                    <p v-if="fieldErrors.password_confirmation" class="field-error">
                        {{ fieldErrors.password_confirmation[0] }}
                    </p>
                </div>

                <div class="flex justify-end gap-3 pt-2">
                    <RouterLink
                        to="/users"
                        class="px-4 py-2 text-sm border border-gray-300 rounded-lg text-gray-700 hover:bg-gray-50 transition"
                    >Cancelar</RouterLink>

                    <button
                        type="submit"
                        :disabled="loading"
                        class="px-5 py-2 text-sm bg-blue-600 hover:bg-blue-700 disabled:opacity-50 text-white font-medium rounded-lg transition"
                    >
                        {{ loading ? 'Salvando…' : 'Salvar' }}
                    </button>
                </div>
            </form>
        </div>
    </AppLayout>
</template>

<script setup>
import { reactive, ref } from 'vue';
import { useRouter } from 'vue-router';
import { useApi } from '@/composables/useApi';
import { useNotification } from '@/composables/useNotification';
import AppLayout from '@/Components/AppLayout.vue';

const router     = useRouter();
const { post }   = useApi();
const { success } = useNotification();

const form = reactive({
    name:                  '',
    email:                 '',
    role:                  '',
    password:              '',
    password_confirmation: '',
});

const fieldErrors = ref({});
const loading     = ref(false);

function clientValidate() {
    const errs = {};
    if (!form.name.trim())                   errs.name = ['O nome é obrigatório.'];
    if (!form.email.trim())                  errs.email = ['O e-mail é obrigatório.'];
    if (!form.role)                          errs.role = ['O tipo de usuário é obrigatório.'];
    if (!form.password)                      errs.password = ['A senha é obrigatória.'];
    else if (form.password.length < 8)       errs.password = ['A senha deve ter no mínimo 8 caracteres.'];
    if (form.password !== form.password_confirmation) {
        errs.password_confirmation = ['As senhas não conferem.'];
    }
    return errs;
}

async function handleSubmit() {
    fieldErrors.value = clientValidate();
    if (Object.keys(fieldErrors.value).length) return;

    loading.value = true;
    try {
        await post('/users', { ...form });
        success('Usuário criado com sucesso!');
        router.push({ name: 'users.index' });
    } catch (err) {
        fieldErrors.value = err.response?.data?.errors ?? {};
    } finally {
        loading.value = false;
    }
}
</script>

<style scoped>
.field-input { @apply w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500; }
.field-error { @apply text-xs text-red-600 mt-1; }
</style>
