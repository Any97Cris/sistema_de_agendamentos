import { useAuthStore } from '@/store/auth';
import { useApi } from '@/composables/useApi';
import { useRouter } from 'vue-router';

export function useAuth() {
    const authStore = useAuthStore();
    const { post }  = useApi();
    const router    = useRouter();

    async function login(email, password) {
        const data = await post('/login', { email, password });
        if (data) {
            authStore.setAuth(data.token, data.user);
            router.push({ name: 'appointments.index' });
        }
        return data;
    }

    async function logout() {
        await post('/logout');
        authStore.clearAuth();
        router.push({ name: 'login' });
    }

    return {
        user:            authStore.user,
        isAuthenticated: authStore.isAuthenticated,
        isAdmin:         authStore.isAdmin,
        isAttendant:     authStore.isAttendant,
        login,
        logout,
    };
}
