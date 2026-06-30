import { createRouter, createWebHistory } from 'vue-router';
import { useAuthStore } from '@/store/auth';

const routes = [
    {
        path: '/login',
        name: 'login',
        component: () => import('@/Pages/Login.vue'),
        meta: { guest: true },
    },
    {
        path: '/users',
        name: 'users.index',
        component: () => import('@/Pages/Users/Index.vue'),
        meta: { requiresAuth: true },
    },
    {
        path: '/users/create',
        name: 'users.create',
        component: () => import('@/Pages/Users/Create.vue'),
        meta: { requiresAuth: true, adminOnly: true },
    },
    {
        path: '/users/:id/edit',
        name: 'users.edit',
        component: () => import('@/Pages/Users/Edit.vue'),
        meta: { requiresAuth: true },
    },
    {
        path: '/availabilities',
        name: 'availabilities.index',
        component: () => import('@/Pages/Availabilities/Index.vue'),
        meta: { requiresAuth: true, adminOnly: true },
    },
    {
        path: '/availabilities/create',
        name: 'availabilities.create',
        component: () => import('@/Pages/Availabilities/Form.vue'),
        meta: { requiresAuth: true, adminOnly: true },
    },
    {
        path: '/availabilities/:id/edit',
        name: 'availabilities.edit',
        component: () => import('@/Pages/Availabilities/Form.vue'),
        meta: { requiresAuth: true, adminOnly: true },
    },
    {
        path: '/appointments',
        name: 'appointments.index',
        component: () => import('@/Pages/Appointments/Index.vue'),
        meta: { requiresAuth: true },
    },
    {
        path: '/appointments/create',
        name: 'appointments.create',
        component: () => import('@/Pages/Appointments/Create.vue'),
        meta: { requiresAuth: true },
    },
    { path: '/', redirect: '/appointments' },
    {
        path: '/:pathMatch(.*)*',
        redirect: () => {
            const auth = useAuthStore();
            return auth.isAuthenticated ? '/appointments' : '/login';
        },
    },
];

const router = createRouter({
    history: createWebHistory(),
    routes,
});

router.beforeEach((to, _from) => {
    const auth = useAuthStore();

    if (to.meta.guest && auth.isAuthenticated) {
        return { name: 'appointments.index' };
    }

    if (to.meta.requiresAuth && !auth.isAuthenticated) {
        return { name: 'login' };
    }

    if (to.meta.adminOnly && !auth.isAdmin) {
        return { name: 'appointments.index' };
    }

    if (to.name === 'users.edit' && auth.isAttendant) {
        if (String(to.params.id) !== String(auth.user?.id)) {
            return { name: 'users.edit', params: { id: auth.user?.id } };
        }
    }
});

export default router;
