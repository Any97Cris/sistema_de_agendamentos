<template>
    <AppLayout>
        <div class="max-w-lg mx-auto">
            <div class="flex items-center gap-3 mb-6">
                <RouterLink to="/availabilities" class="text-gray-400 hover:text-gray-600 transition">← Voltar</RouterLink>
                <h1 class="text-2xl font-bold text-gray-800">
                    {{ isEdit ? 'Editar Disponibilidade' : 'Nova Disponibilidade' }}
                </h1>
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
                        Atendente <span class="text-red-500">*</span>
                    </label>
                    <select
                        v-model="form.attendant_id"
                        class="field-input"
                        :class="{ 'border-red-500': fieldErrors.attendant_id }"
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
                        Dia da Semana <span class="text-red-500">*</span>
                    </label>
                    <select
                        v-model="form.day_of_week"
                        class="field-input"
                        :class="{ 'border-red-500': fieldErrors.day_of_week }"
                    >
                        <option value="" disabled>Selecione…</option>
                        <option v-for="(label, idx) in DAY_LABELS" :key="idx" :value="idx">
                            {{ label }}
                        </option>
                    </select>
                    <p v-if="fieldErrors.day_of_week" class="field-error">
                        {{ fieldErrors.day_of_week[0] }}
                    </p>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">
                        Hora Inicial <span class="text-red-500">*</span>
                    </label>
                    <input
                        v-model="form.start_time"
                        type="time"
                        class="field-input"
                        :class="{ 'border-red-500': fieldErrors.start_time }"
                    />
                    <p v-if="fieldErrors.start_time" class="field-error">
                        {{ fieldErrors.start_time[0] }}
                    </p>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">
                        Hora Final <span class="text-red-500">*</span>
                    </label>
                    <input
                        v-model="form.end_time"
                        type="time"
                        class="field-input"
                        :class="{ 'border-red-500': fieldErrors.end_time }"
                    />
                    <p v-if="fieldErrors.end_time" class="field-error">
                        {{ fieldErrors.end_time[0] }}
                    </p>
                </div>

                <div class="flex items-center gap-3">
                    <button
                        type="button"
                        role="switch"
                        :aria-checked="form.active"
                        class="relative inline-flex h-6 w-11 items-center rounded-full transition-colors focus:outline-none focus:ring-2 focus:ring-blue-500"
                        :class="form.active ? 'bg-blue-600' : 'bg-gray-300'"
                        @click="form.active = !form.active"
                    >
                        <span
                            class="inline-block h-4 w-4 transform rounded-full bg-white shadow transition-transform"
                            :class="form.active ? 'translate-x-6' : 'translate-x-1'"
                        />
                    </button>
                    <label class="text-sm font-medium text-gray-700">
                        Ativo <span class="text-red-500">*</span>
                    </label>
                </div>

                <div class="flex justify-end gap-3 pt-2">
                    <RouterLink
                        to="/availabilities"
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
import { useApi } from '@/composables/useApi';
import { useNotification } from '@/composables/useNotification';
import AppLayout from '@/Components/AppLayout.vue';

const route   = useRoute();
const router  = useRouter();
const { get, post, put } = useApi();
const { success }        = useNotification();

const DAY_LABELS = ['Domingo', 'Segunda-feira', 'Terça-feira', 'Quarta-feira', 'Quinta-feira', 'Sexta-feira', 'Sábado'];

const isEdit = computed(() => !!route.params.id);

const form = reactive({
    attendant_id: '',
    day_of_week:  '',
    start_time:   '',
    end_time:     '',
    active:       true,
});

const attendants  = ref([]);
const fieldErrors = ref({});
const loading     = ref(true);
const saving      = ref(false);

function clientValidate() {
    const errs = {};
    if (!form.attendant_id)             errs.attendant_id = ['O atendente é obrigatório.'];
    if (form.day_of_week === '')        errs.day_of_week  = ['O dia da semana é obrigatório.'];
    if (!form.start_time)              errs.start_time   = ['A hora inicial é obrigatória.'];
    if (!form.end_time)                errs.end_time     = ['A hora final é obrigatória.'];
    else if (form.end_time <= form.start_time) {
        errs.end_time = ['A hora final deve ser maior que a hora inicial.'];
    }
    return errs;
}

async function loadData() {
    loading.value = true;

    const users = await get('/users');
    attendants.value = (users ?? []).filter((u) => u.role === 'attendant');

    if (isEdit.value) {
        const all = await get('/availabilities');
        const current = (all ?? []).find((a) => a.id === Number(route.params.id));
        if (current) {
            form.attendant_id = current.user_id ?? current.attendant?.id;
            form.day_of_week  = current.day_of_week;
            form.start_time   = current.start_time?.substring(0, 5) ?? '';
            form.end_time     = current.end_time?.substring(0, 5) ?? '';
            form.active       = current.active;
        }
    }

    loading.value = false;
}

async function handleSubmit() {
    fieldErrors.value = clientValidate();
    if (Object.keys(fieldErrors.value).length) return;

    saving.value = true;
    try {
        const payload = { ...form };

        if (isEdit.value) {
            await put(`/availabilities/${route.params.id}`, payload);
            success('Disponibilidade atualizada com sucesso!');
        } else {
            await post('/availabilities', payload);
            success('Disponibilidade criada com sucesso!');
        }

        router.push({ name: 'availabilities.index' });
    } catch (err) {
        fieldErrors.value = err.response?.data?.errors ?? {};
    } finally {
        saving.value = false;
    }
}

onMounted(loadData);
</script>

<style scoped>
.field-input { @apply w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500; }
.field-error { @apply text-xs text-red-600 mt-1; }
</style>
