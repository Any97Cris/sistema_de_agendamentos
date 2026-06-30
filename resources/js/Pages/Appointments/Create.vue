<template>
    <AppLayout>
        <div class="max-w-2xl mx-auto">
            <div class="flex items-center gap-3 mb-6">
                <RouterLink to="/appointments" class="text-gray-400 hover:text-gray-600 transition">← Voltar</RouterLink>
                <h1 class="text-2xl font-bold text-gray-800">Novo Agendamento</h1>
            </div>

            <form @submit.prevent="handleSubmit" novalidate class="space-y-6">

                <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6 space-y-5">
                    <h2 class="text-base font-semibold text-gray-700">1. Selecione o atendente e a data</h2>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">
                            Atendente <span class="text-red-500">*</span>
                        </label>
                        <select
                            v-model="form.attendant_id"
                            class="field-input"
                            :class="{ 'border-red-500': fieldErrors.attendant_id }"
                            @change="fetchSlots"
                        >
                            <option value="" disabled>Selecione um atendente…</option>
                            <option v-for="u in attendants" :key="u.id" :value="u.id">
                                {{ u.name }}
                            </option>
                        </select>
                        <p v-if="fieldErrors.attendant_id" class="field-error">
                            {{ fieldErrors.attendant_id[0] }}
                        </p>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">
                            Data <span class="text-red-500">*</span>
                        </label>
                        <input
                            v-model="form.date"
                            type="date"
                            :min="today"
                            class="field-input"
                            :class="{ 'border-red-500': fieldErrors.date }"
                            @change="fetchSlots"
                        />
                        <p v-if="fieldErrors.date" class="field-error">{{ fieldErrors.date[0] }}</p>
                    </div>
                </div>

                <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
                    <h2 class="text-base font-semibold text-gray-700 mb-4">2. Selecione um horário</h2>

                    <div v-if="loadingSlots" class="text-center py-6 text-gray-400">
                        Buscando horários disponíveis…
                    </div>

                    <div
                        v-else-if="!form.attendant_id || !form.date"
                        class="text-center py-6 text-gray-400 text-sm"
                    >
                        Selecione o atendente e a data para ver os horários disponíveis.
                    </div>

                    <div
                        v-else-if="slots.length === 0"
                        class="text-center py-6 text-gray-400 text-sm"
                    >
                        Nenhum horário disponível para esta data.
                    </div>

                    <div v-else class="flex flex-wrap gap-2">
                        <button
                            v-for="slot in slots"
                            :key="slot"
                            type="button"
                            class="px-4 py-2 rounded-lg border text-sm font-medium transition"
                            :class="form.slot === slot
                                ? 'bg-blue-600 border-blue-600 text-white'
                                : 'border-gray-300 text-gray-700 hover:border-blue-400 hover:text-blue-600'"
                            @click="form.slot = slot"
                        >
                            {{ slot }}
                        </button>
                    </div>
                    <p v-if="fieldErrors.slot" class="field-error mt-2">{{ fieldErrors.slot[0] }}</p>
                </div>

                <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6 space-y-5">
                    <h2 class="text-base font-semibold text-gray-700">3. Dados do cliente</h2>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">
                            Nome do Cliente <span class="text-red-500">*</span>
                        </label>
                        <input
                            v-model="form.client_name"
                            type="text"
                            class="field-input"
                            :class="{ 'border-red-500': fieldErrors.client_name }"
                            placeholder="Nome completo"
                        />
                        <p v-if="fieldErrors.client_name" class="field-error">
                            {{ fieldErrors.client_name[0] }}
                        </p>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">
                            E-mail do Cliente <span class="text-red-500">*</span>
                        </label>
                        <input
                            v-model="form.client_email"
                            type="email"
                            class="field-input"
                            :class="{ 'border-red-500': fieldErrors.client_email }"
                            placeholder="cliente@email.com"
                        />
                        <p v-if="fieldErrors.client_email" class="field-error">
                            {{ fieldErrors.client_email[0] }}
                        </p>
                    </div>
                </div>

                <p v-if="generalError" class="text-sm text-red-600 bg-red-50 border border-red-200 rounded-lg px-4 py-3">
                    {{ generalError }}
                </p>

                <div class="flex justify-end gap-3">
                    <RouterLink
                        to="/appointments"
                        class="px-4 py-2 text-sm border border-gray-300 rounded-lg text-gray-700 hover:bg-gray-50 transition"
                    >Cancelar</RouterLink>

                    <button
                        type="submit"
                        :disabled="saving"
                        class="px-6 py-2 text-sm bg-blue-600 hover:bg-blue-700 disabled:opacity-50 text-white font-medium rounded-lg transition"
                    >
                        {{ saving ? 'Agendando…' : 'Agendar' }}
                    </button>
                </div>

            </form>
        </div>
    </AppLayout>
</template>

<script setup>
import { reactive, ref, onMounted } from 'vue';
import { useRouter } from 'vue-router';
import { useApi } from '@/composables/useApi';
import { useNotification } from '@/composables/useNotification';
import AppLayout from '@/Components/AppLayout.vue';

const router         = useRouter();
const { get, post }  = useApi();
const { success, error: notifyError } = useNotification();

const today = new Date().toISOString().split('T')[0];

const form = reactive({
    attendant_id: '',
    date:         '',
    slot:         '',
    client_name:  '',
    client_email: '',
});

const attendants   = ref([]);
const slots        = ref([]);
const loadingSlots = ref(false);
const fieldErrors  = ref({});
const generalError = ref('');
const saving       = ref(false);

async function loadAttendants() {
    const users = await get('/users');
    attendants.value = (users ?? []).filter((u) => u.role === 'attendant');
}

async function fetchSlots() {
    form.slot = '';
    slots.value = [];
    if (!form.attendant_id || !form.date) return;

    loadingSlots.value = true;
    const data = await get('/availabilities/slots', {
        attendant_id: form.attendant_id,
        date: form.date,
    });
    slots.value = data ?? [];
    loadingSlots.value = false;
}

function clientValidate() {
    const errs = {};
    if (!form.attendant_id)           errs.attendant_id = ['Selecione um atendente.'];
    if (!form.date)                   errs.date         = ['Selecione uma data.'];
    if (!form.slot)                   errs.slot         = ['Selecione um horário disponível.'];
    if (!form.client_name.trim())     errs.client_name  = ['O nome do cliente é obrigatório.'];
    if (!form.client_email.trim())    errs.client_email = ['O e-mail do cliente é obrigatório.'];
    return errs;
}

async function handleSubmit() {
    fieldErrors.value = clientValidate();
    generalError.value = '';
    if (Object.keys(fieldErrors.value).length) return;

    const scheduledAt = `${form.date} ${form.slot}:00`;

    saving.value = true;
    try {
        await post('/appointments', {
            attendant_id:  form.attendant_id,
            client_name:   form.client_name,
            client_email:  form.client_email,
            scheduled_at:  scheduledAt,
        });
        success('Agendamento realizado com sucesso!');
        router.push({ name: 'appointments.index' });
    } catch (err) {
        const serverErrors = err.response?.data?.errors;
        if (serverErrors) {
            fieldErrors.value = serverErrors;
        } else {
            generalError.value = err.response?.data?.message ?? 'Não foi possível realizar o agendamento.';
        }
    } finally {
        saving.value = false;
    }
}

onMounted(loadAttendants);
</script>

<style scoped>
.field-input { @apply w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500; }
.field-error { @apply text-xs text-red-600 mt-1; }
</style>
