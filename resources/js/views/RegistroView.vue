<template>
    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-md-8 col-lg-7">
                <div class="card card-carpinteria p-4 p-md-5">
                    <div class="text-center mb-4">
                        <i class="bi bi-person-plus-fill fs-1 text-forest"></i>
                        <h2 class="font-serif text-wood fw-bold mt-2">Registro de Cliente</h2>
                        <p class="text-muted small mb-0">
                            Crea tu cuenta para guardar hasta 20 diseños personalizados y solicitar pedidos.
                        </p>
                    </div>

                    <div v-if="errorMsg" class="alert alert-danger small">
                        <i class="bi bi-exclamation-circle me-2"></i>{{ errorMsg }}
                    </div>

                    <form @submit.prevent="registrar">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Nombre *</label>
                                <input
                                    type="text"
                                    class="form-control"
                                    v-model.trim="form.nombre"
                                    maxlength="100"
                                    pattern="[A-Za-zÁÉÍÓÚáéíóúÑñÜü\s]+"
                                    title="Solo letras y espacios (sin números ni símbolos)"
                                    required
                                />
                                <div class="form-text">Solo letras y espacios (sin números ni símbolos).</div>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Apellidos *</label>
                                <input
                                    type="text"
                                    class="form-control"
                                    v-model.trim="form.apellidos"
                                    maxlength="150"
                                    pattern="[A-Za-zÁÉÍÓÚáéíóúÑñÜü\s]+"
                                    title="Solo letras y espacios (sin números ni símbolos)"
                                    required
                                />
                                <div class="form-text">Solo letras y espacios (sin números ni símbolos).</div>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Correo electrónico *</label>
                                <input type="email" class="form-control" v-model.trim="form.correo" maxlength="150" required />
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Teléfono (10 dígitos) *</label>
                                <input
                                    type="text"
                                    class="form-control"
                                    v-model.trim="form.telefono"
                                    maxlength="10"
                                    pattern="[0-9]{10}"
                                    placeholder="Ej. 5512345678"
                                    required
                                />
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Contraseña *</label>
                                <input type="password" class="form-control" v-model="form.contrasena" minlength="8" required />
                                <div class="form-text">Mínimo 8 caracteres, al menos una letra y un número.</div>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Confirmar contraseña *</label>
                                <input type="password" class="form-control" v-model="form.contrasena_confirmation" minlength="8" required />
                            </div>
                            <div class="col-md-8">
                                <label class="form-label fw-semibold">Dirección *</label>
                                <input type="text" class="form-control" v-model.trim="form.direccion" maxlength="255" placeholder="Calle, número y colonia" required />
                            </div>
                            <div class="col-md-4">
                                <label class="form-label fw-semibold">Ciudad *</label>
                                <input type="text" class="form-control" v-model.trim="form.ciudad" maxlength="100" placeholder="Ej. Ciudad de México" required />
                            </div>
                        </div>

                        <div class="d-grid mt-4">
                            <button type="submit" class="btn btn-forest btn-lg" :disabled="enviando">
                                <span v-if="enviando" class="spinner-border spinner-border-sm me-2"></span>
                                Crear cuenta
                            </button>
                        </div>
                    </form>

                    <div class="text-center mt-4 pt-3 border-top small">
                        ¿Ya tienes cuenta?
                        <router-link to="/login" class="fw-semibold text-wood">Inicia sesión</router-link>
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
    nombre: '',
    apellidos: '',
    correo: '',
    telefono: '',
    contrasena: '',
    contrasena_confirmation: '',
    direccion: '',
    ciudad: '',
});
const enviando = ref(false);
const errorMsg = ref('');

async function registrar() {
    errorMsg.value = '';

    const obligatorios = [
        ['nombre', 'Nombre'],
        ['apellidos', 'Apellidos'],
        ['correo', 'Correo electrónico'],
        ['telefono', 'Teléfono'],
        ['contrasena', 'Contraseña'],
        ['contrasena_confirmation', 'Confirmar contraseña'],
        ['direccion', 'Dirección'],
        ['ciudad', 'Ciudad'],
    ];
    for (const [campo, etiqueta] of obligatorios) {
        if (!String(form[campo] ?? '').trim()) {
            errorMsg.value = `El campo "${etiqueta}" es obligatorio y no puede quedar vacío.`;
            return;
        }
    }

    const soloLetras = /^[\p{L}]+(?:\s+[\p{L}]+)*$/u;
    if (!soloLetras.test(form.nombre)) {
        errorMsg.value = 'El nombre solo debe contener letras y espacios (sin números ni símbolos).';
        return;
    }
    if (!soloLetras.test(form.apellidos)) {
        errorMsg.value = 'Los apellidos solo deben contener letras y espacios (sin números ni símbolos).';
        return;
    }
    if (!/^[0-9]{10}$/.test(form.telefono)) {
        errorMsg.value = 'El teléfono debe tener exactamente 10 dígitos numéricos.';
        return;
    }
    if (!/(?=.*[A-Za-z])(?=.*\d).{8,}/.test(form.contrasena)) {
        errorMsg.value = 'La contraseña debe tener al menos 8 caracteres, una letra y un número.';
        return;
    }
    if (form.contrasena !== form.contrasena_confirmation) {
        errorMsg.value = 'Las contraseñas no coinciden.';
        return;
    }

    enviando.value = true;
    try {
        await auth.registrar(form);
        await Swal.fire({
            icon: 'success',
            title: '¡Cuenta creada!',
            text: 'Ya puedes guardar tus diseños personalizados y realizar pedidos.',
            confirmButtonColor: '#2e5e4e',
        });
        router.push('/cliente/disenos');
    } catch (err) {
        errorMsg.value = err.message;
    } finally {
        enviando.value = false;
    }
}
</script>
