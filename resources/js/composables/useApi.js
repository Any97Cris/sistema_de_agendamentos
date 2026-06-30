import axios from 'axios';
import { useAuthStore } from '@/store/auth';
import { useNotification } from '@/composables/useNotification';
import router from '@/router';

const api = axios.create({
    baseURL: '/api',
    headers: { 'Content-Type': 'application/json', Accept: 'application/json' },
});

api.interceptors.request.use((config) => {
    const authStore = useAuthStore();
    if (authStore.token) {
        config.headers.Authorization = `Bearer ${authStore.token}`;
    }
    return config;
});

api.interceptors.response.use(
    (response) => response,
    (err) => {
        const { error: notifyError } = useNotification();
        const status = err.response?.status;

        if (status === 401) {
            const authStore = useAuthStore();
            authStore.clearAuth();
            router.push({ name: 'login' });
        } else if (status === 403) {
            notifyError('Sem permissão para realizar esta ação.');
        } else if (status === 500) {
            notifyError('Erro interno no servidor. Tente novamente mais tarde.');
        }

        return Promise.reject(err);
    }
);

export function useApi() {
    const { error: notifyError } = useNotification();

    function extractError(err) {
        const data = err.response?.data;
        if (data?.errors) {
            const messages = Object.values(data.errors).flat();
            return messages.join(' ');
        }
        return data?.message ?? 'Ocorreu um erro inesperado.';
    }

    async function get(url, params = {}) {
        try {
            const response = await api.get(url, { params });
            return response.data.data ?? response.data;
        } catch (err) {
            const status = err.response?.status;
            if (![401, 403, 422, 500].includes(status)) {
                notifyError(extractError(err));
            }
            return null;
        }
    }

    async function post(url, payload = {}) {
        try {
            const response = await api.post(url, payload);
            return response.data.data ?? response.data;
        } catch (err) {
            const status = err.response?.status;
            if (![401, 403, 422, 500].includes(status)) {
                notifyError(extractError(err));
            }
            throw err;
        }
    }

    async function put(url, payload = {}) {
        try {
            const response = await api.put(url, payload);
            return response.data.data ?? response.data;
        } catch (err) {
            const status = err.response?.status;
            if (![401, 403, 422, 500].includes(status)) {
                notifyError(extractError(err));
            }
            throw err;
        }
    }

    async function del(url) {
        try {
            const response = await api.delete(url);
            return response.data;
        } catch (err) {
            const status = err.response?.status;
            if (![401, 403, 422, 500].includes(status)) {
                notifyError(extractError(err));
            }
            throw err;
        }
    }

    return { get, post, put, del };
}
