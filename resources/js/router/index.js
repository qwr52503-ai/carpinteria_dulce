import { createRouter, createWebHistory } from 'vue-router';
import { useAuthStore } from '../stores/authStore';

import HomeView from '../views/HomeView.vue';
import CatalogoView from '../views/CatalogoView.vue';
import PersonalizarView from '../views/PersonalizarView.vue';
import LoginView from '../views/LoginView.vue';
import RegistroView from '../views/RegistroView.vue';
import ClienteDisenosView from '../views/ClienteDisenosView.vue';
import ClientePedidosView from '../views/ClientePedidosView.vue';

import AdminLayoutView from '../views/admin/AdminLayoutView.vue';
import AdminDashboardView from '../views/admin/AdminDashboardView.vue';
import AdminCategoriasView from '../views/admin/AdminCategoriasView.vue';
import AdminMueblesView from '../views/admin/AdminMueblesView.vue';
import AdminMaterialesView from '../views/admin/AdminMaterialesView.vue';
import AdminClientesView from '../views/admin/AdminClientesView.vue';
import AdminCotizacionesView from '../views/admin/AdminCotizacionesView.vue';
import AdminPedidosView from '../views/admin/AdminPedidosView.vue';
import AdminReportesView from '../views/admin/AdminReportesView.vue';

const routes = [
    { path: '/', name: 'home', component: HomeView },
    { path: '/catalogo', name: 'catalogo', component: CatalogoView },
    { path: '/personalizar/:categoria?', name: 'personalizar', component: PersonalizarView },
    { path: '/login', name: 'login', component: LoginView, meta: { guestOnly: true } },
    { path: '/registro', name: 'registro', component: RegistroView, meta: { guestOnly: true } },

    {
        path: '/cliente/disenos',
        name: 'cliente.disenos',
        component: ClienteDisenosView,
        meta: { requiresAuth: true, role: 'cliente' },
    },
    {
        path: '/cliente/pedidos',
        name: 'cliente.pedidos',
        component: ClientePedidosView,
        meta: { requiresAuth: true, role: 'cliente' },
    },

    {
        path: '/admin',
        component: AdminLayoutView,
        meta: { requiresAuth: true, role: 'admin' },
        redirect: '/admin/dashboard',
        children: [
            { path: 'dashboard', name: 'admin.dashboard', component: AdminDashboardView },
            { path: 'categorias', name: 'admin.categorias', component: AdminCategoriasView },
            { path: 'muebles', name: 'admin.muebles', component: AdminMueblesView },
            { path: 'materiales', name: 'admin.materiales', component: AdminMaterialesView },
            { path: 'clientes', name: 'admin.clientes', component: AdminClientesView },
            { path: 'cotizaciones', name: 'admin.cotizaciones', component: AdminCotizacionesView },
            { path: 'pedidos', name: 'admin.pedidos', component: AdminPedidosView },
            { path: 'reportes', name: 'admin.reportes', component: AdminReportesView },
        ],
    },

    { path: '/:pathMatch(.*)*', redirect: '/' },
];

const router = createRouter({
    history: createWebHistory(),
    routes,
    scrollBehavior: () => ({ top: 0 }),
});

router.beforeEach(async (to) => {
    const auth = useAuthStore();
    if (!auth.inicializado) {
        await auth.cargarUsuario();
    }

    if (to.meta.requiresAuth && !auth.isAuthenticated) {
        return { name: 'login' };
    }

    if (to.meta.guestOnly && auth.isAuthenticated) {
        return auth.isAdmin ? { name: 'admin.dashboard' } : { name: 'cliente.disenos' };
    }

    if (to.meta.role && auth.usuario?.rol !== to.meta.role) {
        return auth.isAdmin ? { name: 'admin.dashboard' } : { name: 'home' };
    }

    return true;
});

export default router;
