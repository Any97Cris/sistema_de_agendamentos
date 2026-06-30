<template>
    <Teleport to="body">
        <div class="fixed top-4 right-4 z-50 flex flex-col gap-2 w-80">
            <TransitionGroup name="flash">
                <div
                    v-for="n in notifications"
                    :key="n.id"
                    :class="typeClasses[n.type]"
                    class="flex items-start gap-3 rounded-lg px-4 py-3 shadow-lg text-sm font-medium"
                >
                    <span class="mt-0.5 shrink-0 text-base">{{ typeIcon[n.type] }}</span>
                    <span class="flex-1">{{ n.message }}</span>
                    <button
                        class="shrink-0 opacity-60 hover:opacity-100 transition-opacity"
                        @click="dismiss(n.id)"
                    >✕</button>
                </div>
            </TransitionGroup>
        </div>
    </Teleport>
</template>

<script setup>
import { useNotification } from '@/composables/useNotification';

const { notifications, dismiss } = useNotification();

const typeClasses = {
    success: 'bg-green-600 text-white',
    error:   'bg-red-600 text-white',
    warning: 'bg-yellow-500 text-white',
};

const typeIcon = {
    success: '✔',
    error:   '✖',
    warning: '⚠',
};
</script>

<style scoped>
.flash-enter-active,
.flash-leave-active { transition: all 0.3s ease; }
.flash-enter-from   { opacity: 0; transform: translateX(100%); }
.flash-leave-to     { opacity: 0; transform: translateX(100%); }
</style>
