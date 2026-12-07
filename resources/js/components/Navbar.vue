<template>
    <nav class="navbar navbar-expand-lg navbar-dark navbar-carpinteria sticky-top py-2">
        <div class="container">
            <router-link class="navbar-brand fw-bold d-flex align-items-center gap-2" to="/">
                <i class="bi bi-tree-fill text-warning"></i>
                <span>CARPINTERÍA</span>
            </router-link>

            <button
                class="navbar-toggler"
                type="button"
                data-bs-toggle="collapse"
                data-bs-target="#mainNavbar"
                aria-controls="mainNavbar"
                aria-expanded="false"
                aria-label="Abrir menú"
            >
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="mainNavbar">
                <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                    <li class="nav-item">
                        <router-link class="nav-link" to="/">Inicio</router-link>
                    </li>
                    <li class="nav-item">
                        <router-link class="nav-link" to="/catalogo">Catálogo</router-link>
                    </li>
                    <li class="nav-item">
                        <router-link class="nav-link" to="/personalizar">Personalizar</router-link>
                    </li>
                    <template v-if="auth.isCliente">
                        <li class="nav-item">
                            <router-link class="nav-link" to="/cliente/disenos">
                                <i class="bi bi-rulers me-1"></i>Mis Diseños
                            </router-link>
                        </li>
                        <li class="nav-item">
                            <router-link class="nav-link" to="/cliente/pedidos">
                                <i class="bi bi-box-seam me-1"></i>Mis Pedidos
                            </router-link>
                        </li>
                    </template>
                    <template v-if="auth.isAdmin">
                        <li class="nav-item">
                            <router-link class="nav-link" to="/admin/dashboard">
                                <i class="bi bi-speedometer2 me-1"></i>Panel Admin
                            </router-link>
                        </li>
                    </template>
                </ul>

                <div class="d-flex align-items-center gap-2">
                    <template v-if="!auth.isAuthenticated">
                        <router-link class="btn btn-outline-light btn-sm" to="/login">
                            <i class="bi bi-box-arrow-in-right me-1"></i>Iniciar sesión
                        </router-link>
                        <router-link class="btn btn-warning btn-sm fw-semibold text-dark" to="/registro">
                            <i class="bi bi-person-plus me-1"></i>Registrarse
                        </router-link>
                    </template>
                    <template v-else>
                        <span class="badge bg-light text-dark px-3 py-2 d-none d-md-inline-flex align-items-center gap-1">
                            <i :class="auth.isAdmin ? 'bi bi-shield-lock-fill text-success' : 'bi bi-person-circle text-wood'"></i>
                            <span>{{ auth.nombreCompleto }}</span>
                            <small class="text-muted">({{ auth.usuario.rol }})</small>
                        </span>
                        <button class="btn btn-outline-light btn-sm" @click="cerrarSesion">
                            <i class="bi bi-box-arrow-right me-1"></i>Salir
                        </button>
                    </template>
                </div>
            </div>
        </div>
    </nav>
</template>

<script setup>
import Swal from 'sweetalert2';
import { useRouter } from 'vue-router';
import { useAuthStore } from '../stores/authStore';

const auth = useAuthStore();
const router = useRouter();

async function cerrarSesion() {
    const confirm = await Swal.fire({
        title: '¿Cerrar sesión?',
        text: 'Tu sesión actual se cerrará de forma segura.',
        icon: 'question',
        showCancelButton: true,
        confirmButtonColor: '#4a2e1b',
        cancelButtonColor: '#6c757d',
        confirmButtonText: 'Sí, salir',
        cancelButtonText: 'Cancelar',
    });

    if (!confirm.isConfirmed) return;

    await auth.logout();
    Swal.fire({
        icon: 'success',
        title: 'Sesión cerrada',
        timer: 1400,
        showConfirmButton: false,
    });
    router.push('/');
}
</script>
