<template>
    <div class="min-h-screen bg-gray-100 flex items-center justify-center px-4">
        <div class="bg-white rounded-2xl shadow-lg w-full max-w-md p-8">
            <div class="text-center mb-8">
                <h1 class="text-2xl font-bold text-gray-800">Sistema de Agendamentos</h1>
                <p class="text-sm text-gray-500 mt-1">Acesse sua conta</p>
            </div>

            <form @submit.prevent="handleLogin" novalidate>
                <div class="space-y-5">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">
                            E-mail <span class="text-red-500">*</span>
                        </label>
                        <input
                            v-model="form.email"
                            type="email"
                            autocomplete="email"
                            placeholder="seu@email.com"
                            class="w-full border rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500"
                            :class="fieldErrors.email ? 'border-red-500' : 'border-gray-300'"
                        />
                        <p v-if="fieldErrors.email" class="text-xs text-red-600 mt-1">
                            {{ fieldErrors.email[0] }}
                        </p>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">
                            Senha <span class="text-red-500">*</span>
                        </label>
                        <input
                            v-model="form.password"
                            type="password"
                            autocomplete="current-password"
                            placeholder="••••••••"
                            class="w-full border rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500"
                            :class="fieldErrors.password ? 'border-red-500' : 'border-gray-300'"
                        />
                        <p v-if="fieldErrors.password" class="text-xs text-red-600 mt-1">
                            {{ fieldErrors.password[0] }}
                        </p>
                    </div>
                </div>

                <button
                    type="submit"
                    :disabled="loading"
                    class="mt-6 w-full py-2.5 bg-blue-600 hover:bg-blue-700 disabled:opacity-50 text-white font-semibold rounded-lg transition text-sm"
                >
                    {{ loading ? 'Entrando…' : 'Entrar' }}
                </button>
            </form>
        </div>

        <FlashMessage />
    </div>
</template>

<script setup>
import { reactive, ref } from 'vue';
import { useAuth } from '@/composables/useAuth';
import FlashMessage from '@/Components/FlashMessage.vue';

const { login } = useAuth();

const form        = reactive({ email: '', password: '' });
const fieldErrors = ref({});
const loading     = ref(false);

async function handleLogin() {
    fieldErrors.value = {};
    loading.value = true;

    try {
        await login(form.email, form.password);
    } catch (err) {
        fieldErrors.value = err.response?.data?.errors ?? {};
        if (!Object.keys(fieldErrors.value).length) {
            fieldErrors.value.email = [err.response?.data?.message ?? 'Erro ao fazer login.'];
        }
    } finally {
        loading.value = false;
    }
}
</script>
