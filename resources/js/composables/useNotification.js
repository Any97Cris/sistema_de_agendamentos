import { ref } from 'vue';

const notifications = ref([]);
let nextId = 0;

export function useNotification() {
    function notify(message, type = 'success', duration = 4000) {
        const id = ++nextId;
        notifications.value.push({ id, message, type });

        setTimeout(() => {
            dismiss(id);
        }, duration);
    }

    function dismiss(id) {
        const index = notifications.value.findIndex((n) => n.id === id);
        if (index !== -1) notifications.value.splice(index, 1);
    }

    const success = (message) => notify(message, 'success');
    const error   = (message) => notify(message, 'error');
    const warning = (message) => notify(message, 'warning');

    return { notifications, notify, dismiss, success, error, warning };
}
