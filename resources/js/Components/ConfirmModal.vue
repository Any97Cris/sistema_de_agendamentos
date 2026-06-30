<template>
    <Teleport to="body">
        <div
            class="fixed inset-0 z-50 flex items-center justify-center bg-black/50"
            @click.self="$emit('cancel')"
        >
            <div class="bg-white rounded-xl shadow-2xl w-full max-w-md mx-4 p-6">
                <h2 class="text-lg font-semibold text-gray-800 mb-2">{{ title }}</h2>
                <p class="text-sm text-gray-600 mb-6">{{ message }}</p>

                <div class="flex justify-end gap-3">
                    <button
                        class="px-4 py-2 text-sm rounded-lg border border-gray-300 text-gray-700 hover:bg-gray-50 transition"
                        @click="$emit('cancel')"
                    >{{ cancelLabel }}</button>

                    <button
                        class="px-4 py-2 text-sm rounded-lg bg-red-600 text-white hover:bg-red-700 transition"
                        @click="$emit('confirm')"
                    >{{ confirmLabel }}</button>
                </div>
            </div>
        </div>
    </Teleport>
</template>

<script setup>
defineProps({
    title:        { type: String, default: 'Confirmar ação' },
    message:      { type: String, default: 'Tem certeza que deseja continuar?' },
    confirmLabel: { type: String, default: 'Confirmar' },
    cancelLabel:  { type: String, default: 'Cancelar' },
});

defineEmits(['confirm', 'cancel']);
</script>
