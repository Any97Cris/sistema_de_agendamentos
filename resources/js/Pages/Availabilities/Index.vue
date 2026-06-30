<template>
    <AppLayout>
        <div class="flex items-center justify-between mb-6">
            <h1 class="text-2xl font-bold text-gray-800">Disponibilidades</h1>
            <RouterLink
                to="/availabilities/create"
                class="inline-flex items-center gap-2 bg-blue-600 hover:bg-blue-700 text-white text-sm font-medium px-4 py-2 rounded-lg transition"
            >
                + Nova Disponibilidade
            </RouterLink>
        </div>

        <div v-if="loading" class="text-center py-12 text-gray-400">Carregando…</div>

        <div
            v-else-if="!availabilities.length"
            class="text-center py-12 text-gray-400 bg-white rounded-xl border border-dashed"
        >
            Nenhuma disponibilidade cadastrada.
        </div>

        <div v-else class="bg-white rounded-xl shadow-sm overflow-hidden border border-gray-200">
            <table class="min-w-full divide-y divide-gray-200 text-sm">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="th">Atendente</th>
                        <th class="th">Dia da Semana</th>
                        <th class="th">Hora Inicial</th>
                        <th class="th">Hora Final</th>
                        <th class="th">Ativo</th>
                        <th class="th text-right">Ações</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    <tr v-for="a in availabilities" :key="a.id" class="hover:bg-gray-50 transition">
                        <td class="td font-medium text-gray-800">{{ a.attendant?.name ?? '—' }}</td>
                        <td class="td text-gray-600">{{ dayLabel(a.day_of_week) }}</td>
                        <td class="td text-gray-600">{{ formatTime(a.start_time) }}</td>
                        <td class="td text-gray-600">{{ formatTime(a.end_time) }}</td>
                        <td class="td">
                            <span
                                class="inline-block text-xs font-medium rounded-full px-2.5 py-0.5"
                                :class="a.active ? 'bg-green-100 text-green-700' : 'bg-gray-100 text-gray-500'"
                            >
                                {{ a.active ? 'Sim' : 'Não' }}
                            </span>
                        </td>
                        <td class="td text-right space-x-2">
                            <RouterLink
                                :to="`/availabilities/${a.id}/edit`"
                                class="text-blue-600 hover:text-blue-800 font-medium transition"
                            >Editar</RouterLink>

                            <button
                                class="text-red-500 hover:text-red-700 font-medium transition"
                                @click="openDeleteModal(a)"
                            >Excluir</button>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>

        <ConfirmModal
            v-if="showModal"
            title="Excluir disponibilidade"
            :message="`Excluir a disponibilidade de ${selected?.attendant?.name} na ${dayLabel(selected?.day_of_week)}?`"
            confirm-label="Excluir"
            cancel-label="Cancelar"
            @confirm="deleteAvailability"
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

const availabilities = ref([]);
const loading        = ref(true);
const showModal      = ref(false);
const selected       = ref(null);

const DAY_LABELS = ['Domingo', 'Segunda-feira', 'Terça-feira', 'Quarta-feira', 'Quinta-feira', 'Sexta-feira', 'Sábado'];

function dayLabel(d) { return DAY_LABELS[d] ?? '—'; }
function formatTime(t) { return t ? t.substring(0, 5) : '—'; }

async function loadAvailabilities() {
    loading.value = true;
    const data = await get('/availabilities');
    availabilities.value = data ?? [];
    loading.value = false;
}

function openDeleteModal(a) {
    selected.value = a;
    showModal.value = true;
}

async function deleteAvailability() {
    showModal.value = false;
    try {
        await del(`/availabilities/${selected.value.id}`);
        success('Disponibilidade excluída com sucesso.');
        await loadAvailabilities();
    } catch {
        //
    }
}

onMounted(loadAvailabilities);
</script>

<style scoped>
.th { @apply px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wide; }
.td { @apply px-4 py-3 text-sm; }
</style>
