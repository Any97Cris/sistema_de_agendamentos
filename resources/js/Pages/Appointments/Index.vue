<template>
    <AppLayout>
        <div class="flex items-center justify-between mb-6">
            <h1 class="text-2xl font-bold text-gray-800">Agendamentos</h1>
            <RouterLink
                to="/appointments/create"
                class="inline-flex items-center gap-2 bg-blue-600 hover:bg-blue-700 text-white text-sm font-medium px-4 py-2 rounded-lg transition"
            >
                + Novo Agendamento
            </RouterLink>
        </div>

        <div v-if="loading" class="text-center py-12 text-gray-400">Carregando…</div>

        <div
            v-else-if="!appointments.length"
            class="text-center py-12 text-gray-400 bg-white rounded-xl border border-dashed"
        >
            Nenhum agendamento encontrado.
        </div>

        <div v-else class="bg-white rounded-xl shadow-sm overflow-hidden border border-gray-200">
            <table class="min-w-full divide-y divide-gray-200 text-sm">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="th">Cliente</th>
                        <th class="th">E-mail</th>
                        <th class="th">Atendente</th>
                        <th class="th">Data / Hora</th>
                        <th class="th">Status</th>
                        <th class="th text-right">Ações</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    <tr
                        v-for="a in appointments"
                        :key="a.id"
                        class="hover:bg-gray-50 transition"
                        :class="{ 'opacity-50': a.status === 'cancelled' }"
                    >
                        <td class="td font-medium text-gray-800">{{ a.client_name }}</td>
                        <td class="td text-gray-600">{{ a.client_email }}</td>
                        <td class="td text-gray-600">{{ a.attendant?.name ?? '—' }}</td>
                        <td class="td text-gray-600">{{ formatDateTime(a.scheduled_at) }}</td>
                        <td class="td">
                            <span
                                class="inline-block text-xs font-medium rounded-full px-2.5 py-0.5"
                                :class="a.status === 'scheduled'
                                    ? 'bg-green-100 text-green-700'
                                    : 'bg-red-100 text-red-600'"
                            >
                                {{ a.status === 'scheduled' ? 'Agendado' : 'Cancelado' }}
                            </span>
                        </td>
                        <td class="td text-right">
                            <button
                                v-if="a.status === 'scheduled'"
                                class="text-red-500 hover:text-red-700 font-medium transition"
                                @click="openCancelModal(a)"
                            >Cancelar</button>
                            <span v-else class="text-gray-400 text-xs">—</span>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>

        <ConfirmModal
            v-if="showModal"
            title="Cancelar agendamento"
            :message="`Cancelar o agendamento de &quot;${selected?.client_name}&quot; para ${formatDateTime(selected?.scheduled_at)}?`"
            confirm-label="Cancelar agendamento"
            cancel-label="Voltar"
            @confirm="cancelAppointment"
            @cancel="showModal = false"
        />
    </AppLayout>
</template>

<script setup>
import { ref, onMounted } from 'vue';
import { useApi } from '@/composables/useApi';
import { useNotification } from '@/composables/useNotification';
import AppLayout from '@/Components/AppLayout.vue';
import ConfirmModal from '@/Components/ConfirmModal.vue';

const { get, del } = useApi();
const { success }  = useNotification();

const appointments = ref([]);
const loading      = ref(true);
const showModal    = ref(false);
const selected     = ref(null);

function formatDateTime(dt) {
    if (!dt) return '—';
    return new Date(dt).toLocaleString('pt-BR', {
        day: '2-digit', month: '2-digit', year: 'numeric',
        hour: '2-digit', minute: '2-digit',
    });
}

async function loadAppointments() {
    loading.value = true;
    const data = await get('/appointments');
    appointments.value = data ?? [];
    loading.value = false;
}

function openCancelModal(a) {
    selected.value = a;
    showModal.value = true;
}

async function cancelAppointment() {
    showModal.value = false;
    try {
        await del(`/appointments/${selected.value.id}`);
        success('Agendamento cancelado com sucesso.');
        await loadAppointments();
    } catch {
        //
    }
}

onMounted(loadAppointments);
</script>

<style scoped>
.th { @apply px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wide; }
.td { @apply px-4 py-3 text-sm; }
</style>
