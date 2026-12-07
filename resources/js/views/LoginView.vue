<template>
    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-md-6 col-lg-5">
                <div class="card card-carpinteria p-4 p-md-5">
                    <div class="text-center mb-4">
                        <i class="bi bi-tree-fill fs-1 text-wood"></i>
                        <h2 class="font-serif text-wood fw-bold mt-2">Iniciar Sesión</h2>
                        <p class="text-muted small mb-0">Accede a tus diseños, pedidos o al panel administrativo.</p>
                    </div>

                    <div v-if="errorMsg" class="alert alert-danger small">
                        <i class="bi bi-shield-exclamation me-2"></i>{{ errorMsg }}
                    </div>

                    <form @submit.prevent="enviar">
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Correo electrónico</label>
                            <input
                                type="email"
                                class="form-control"
                                v-model.trim="form.correo"
                                placeholder="correo@ejemplo.com"
                                required
                                autocomplete="email"
                            />
                        </div>
                        <div class="mb-4">
                            <label class="form-label fw-semibold">Contraseña</label>
                            <input
                                type="password"
                                class="form-control"
                                v-model="form.contrasena"
                                placeholder="••••••••"
                                required
                                autocomplete="current-password"
                            />
                        </div>
                        <div class="d-grid">
                            <button type="submit" class="btn btn-wood btn-lg" :disabled="enviando">
                                <span v-if="enviando" class="spinner-border spinner-border-sm me-2"></span>
                                Entrar
                            </button>
                        </div>
                    </form>

                    <div class="text-center mt-4 pt-3 border-top small">
                        ¿Aún no tienes cuenta?
                        <router-link to="/registro" class="fw-semibold text-forest">Regístrate aquí</router-link>
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>

<script setup>
import { reactive, ref } from 'vue';
import { useRouter } from 'vue-router';
import Swal from 'sweetalert2';
import { useAuthStore } from '../stores/authStore';

const auth = useAuthStore();
const router = useRouter();

const form = reactive({
    correo: '',
    contrasena: '',
});
const enviando = ref(false);
const errorMsg = ref('');

async function enviar() {
    errorMsg.value = '';
    if (!form.correo.trim() || !form.contrasena.trim()) {
        errorMsg.value = 'Debes completar todos los campos (correo y contraseña).';
        return;
    }
    enviando.value = true;
    try {
        const res = await auth.login(form);
        Swal.fire({
            icon: 'success',
            title: `¡Bienvenido, ${res.usuario.nombre}!`,
            timer: 1400,
            showConfirmButton: false,
        });
        if (res.usuario.rol === 'admin') {
            router.push('/admin/dashboard');
        } else {
            router.push('/cliente/disenos');
        }
    } catch (err) {
        errorMsg.value = err.message;
    } finally {
        enviando.value = false;
    }
}
</script>
