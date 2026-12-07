import { defineStore } from 'pinia';
import { authService } from '../services/carpinteriaService';

export const useAuthStore = defineStore('auth', {
    state: () => ({
        usuario: null,
        inicializado: false,
        cargando: false,
    }),

    getters: {
        isAuthenticated: (state) => state.usuario !== null,
        isAdmin: (state) => state.usuario?.rol === 'admin',
        isCliente: (state) => state.usuario?.rol === 'cliente',
        nombreCompleto: (state) =>
            state.usuario ? `${state.usuario.nombre} ${state.usuario.apellidos}`.trim() : '',
    },

    actions: {
        async cargarUsuario() {
            if (this.cargando) return;
            this.cargando = true;
            try {
                const res = await authService.usuarioActual();
                this.usuario = res.usuario || null;
            } catch {
                this.usuario = null;
            } finally {
                this.inicializado = true;
                this.cargando = false;
            }
        },

        async login(credenciales) {
            const res = await authService.login(credenciales);
            this.usuario = res.usuario;
            this.inicializado = true;
            return res;
        },

        async registrar(datos) {
            const res = await authService.registrar(datos);
            this.usuario = res.usuario;
            this.inicializado = true;
            return res;
        },

        async logout() {
            try {
                await authService.logout();
            } catch {
                // Si la sesión ya había expirado, limpiamos el estado local igual
            } finally {
                this.usuario = null;
            }
        },
    },
});
