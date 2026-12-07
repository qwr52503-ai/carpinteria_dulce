<template>
    <div class="container py-5">
        <div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-2">
            <div>
                <h1 class="text-wood fw-bold mb-1">
                    {{ editandoId ? `Editar Diseño #${editandoId}` : 'Personalizar Mueble y Cotizar' }}
                </h1>
                <p class="text-muted mb-0">
                    Configura dimensiones (10 a 400 cm), características, madera y acabado. El precio estimado se calcula en el servidor.
                </p>
            </div>
            <router-link v-if="auth.isCliente" to="/cliente/disenos" class="btn btn-outline-wood">
                <i class="bi bi-rulers me-1"></i>Ver mis diseños
            </router-link>
        </div>

        <!-- Selector de las 8 categorías -->
        <div class="card card-carpinteria p-3 mb-4">
            <label class="form-label fw-bold text-wood mb-2">1. Selecciona el tipo de mueble:</label>
            <div class="d-flex flex-wrap gap-2">
                <button
                    v-for="item in TIPOS"
                    :key="item.key"
                    type="button"
                    class="btn btn-sm"
                    :class="tipoActual === item.key ? 'btn-wood' : 'btn-outline-wood'"
                    @click="cambiarTipo(item.key)"
                >
                    <i :class="item.icon" class="me-1"></i>{{ item.label }}
                </button>
            </div>
        </div>

        <div class="row g-4">
            <!-- Formulario -->
            <div class="col-lg-8">
                <form class="card card-carpinteria p-4" @submit.prevent="calcularEstimacion">
                    <h4 class="font-serif text-wood fw-bold mb-3">
                        2. Especificaciones de {{ labelTipoActual }}
                    </h4>

                    <!-- Mueble base opcional, madera y acabado -->
                    <div class="row g-3 mb-4 pb-3 border-bottom">
                        <div class="col-md-4">
                            <label class="form-label fw-semibold">Mueble base (opcional)</label>
                            <select class="form-select" v-model="seleccion.mueble_id">
                                <option :value="null">Diseño desde cero ($0 base)</option>
                                <option
                                    v-for="m in mueblesDeTipo"
                                    :key="m.id_mueble"
                                    :value="m.id_mueble"
                                >
                                    {{ m.nombre }} (${{ formatMoney(m.precio_base) }})
                                </option>
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-semibold">Tipo de madera *</label>
                            <select class="form-select" v-model.number="seleccion.madera_id" required>
                                <option v-for="m in catalogo.maderas" :key="m.id_madera" :value="m.id_madera">
                                    {{ m.tipo_madera }} (${{ formatMoney(m.costo_m3) }}/m³)
                                </option>
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-semibold">Acabado *</label>
                            <select class="form-select" v-model.number="seleccion.acabado_id" required>
                                <option v-for="a in catalogo.acabados" :key="a.id_acabado" :value="a.id_acabado">
                                    {{ a.tipo_acabado }} (+${{ formatMoney(a.costo_adicional) }})
                                </option>
                            </select>
                        </div>
                    </div>

                    <!-- Formulario específico de la categoría -->
                    <component
                        :is="componenteFormulario"
                        :model-value="formularios[tipoActual]"
                    />

                    <div v-if="errorMsg" class="alert alert-danger mt-4 mb-0">
                        <i class="bi bi-exclamation-triangle-fill me-2"></i>{{ errorMsg }}
                    </div>

                    <div class="d-flex flex-wrap gap-3 mt-4 pt-3 border-top">
                        <button type="submit" class="btn btn-wood px-4" :disabled="calculando">
                            <span v-if="calculando" class="spinner-border spinner-border-sm me-2"></span>
                            <i v-else class="bi bi-calculator me-2"></i>
                            Calcular cotización estimada
                        </button>

                        <button
                            v-if="auth.isCliente"
                            type="button"
                            class="btn btn-forest px-4"
                            :disabled="guardando"
                            @click="guardarDiseno"
                        >
                            <span v-if="guardando" class="spinner-border spinner-border-sm me-2"></span>
                            <i v-else class="bi bi-save me-2"></i>
                            {{ editandoId ? 'Actualizar diseño' : 'Guardar diseño' }}
                        </button>

                        <router-link
                            v-else-if="!auth.isAuthenticated"
                            to="/login"
                            class="btn btn-outline-success"
                        >
                            <i class="bi bi-lock me-1"></i>Inicia sesión para guardar tu diseño
                        </router-link>
                    </div>
                </form>
            </div>

            <!-- Panel resumen de cotización -->
            <div class="col-lg-4">
                <div class="card card-carpinteria p-4 sticky-top" style="top: 88px;">
                    <h4 class="font-serif text-wood fw-bold mb-3">
                        <i class="bi bi-receipt me-2 text-forest"></i>Resumen de Cotización
                    </h4>

                    <div v-if="!estimacion" class="text-center py-4 text-muted">
                        <i class="bi bi-calculator fs-1 d-block mb-2 opacity-50"></i>
                        <p class="small mb-0">
                            Completa los datos y presiona <strong>"Calcular cotización estimada"</strong> para obtener el desglose oficial desde el servidor.
                        </p>
                    </div>

                    <div v-else>
                        <div class="alert alert-warning py-2 small">
                            <i class="bi bi-info-circle me-1"></i>
                            <strong>Cotización estimada:</strong> el administrador confirmará el precio final al revisar tu pedido.
                        </div>

                        <ul class="list-group list-group-flush mb-3 small">
                            <li class="list-group-item px-0 d-flex justify-content-between">
                                <span>Mueble base:</span>
                                <strong>${{ formatMoney(estimacion.precio_base) }}</strong>
                            </li>
                            <li class="list-group-item px-0 d-flex justify-content-between">
                                <span>Volumen estimado:</span>
                                <strong>{{ estimacion.volumen_m3 }} m³</strong>
                            </li>
                            <li class="list-group-item px-0 d-flex justify-content-between">
                                <span>Madera ({{ estimacion.madera }}):</span>
                                <strong>${{ formatMoney(estimacion.costo_madera) }}</strong>
                            </li>
                            <li class="list-group-item px-0 d-flex justify-content-between">
                                <span>Acabado ({{ estimacion.acabado }}):</span>
                                <strong>${{ formatMoney(estimacion.costo_acabado) }}</strong>
                            </li>
                        </ul>

                        <div class="bg-beige rounded-3 p-3 d-flex justify-content-between align-items-center mb-3">
                            <span class="fw-bold text-wood">Precio estimado</span>
                            <span class="fs-4 fw-bold text-forest">
                                ${{ formatMoney(estimacion.precio_estimado) }}
                            </span>
                        </div>

                        <p class="text-muted mb-0" style="font-size: 0.78rem;">
                            <i class="bi bi-check2-circle text-success me-1"></i>{{ estimacion.criterio_calculo }}
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>

<script setup>
import { computed, onMounted, reactive, ref, watch } from 'vue';
import { useRoute, useRouter } from 'vue-router';
import Swal from 'sweetalert2';
import FormMesa from '../components/personalizacion/FormMesa.vue';
import FormSilla from '../components/personalizacion/FormSilla.vue';
import FormRopero from '../components/personalizacion/FormRopero.vue';
import FormEscritorio from '../components/personalizacion/FormEscritorio.vue';
import FormLibrero from '../components/personalizacion/FormLibrero.vue';
import FormCloset from '../components/personalizacion/FormCloset.vue';
import FormComedor from '../components/personalizacion/FormComedor.vue';
import FormMuebleTv from '../components/personalizacion/FormMuebleTv.vue';
import { catalogoService, disenoService } from '../services/carpinteriaService';
import { useAuthStore } from '../stores/authStore';
import { useCatalogoStore } from '../stores/catalogoStore';

const TIPOS = [
    { key: 'mesa', label: 'Mesas', icon: 'bi bi-table', component: FormMesa },
    { key: 'silla', label: 'Sillas', icon: 'bi bi-person-workspace', component: FormSilla },
    { key: 'ropero', label: 'Roperos', icon: 'bi bi-door-closed', component: FormRopero },
    { key: 'escritorio', label: 'Escritorios', icon: 'bi bi-laptop', component: FormEscritorio },
    { key: 'librero', label: 'Libreros', icon: 'bi bi-bookshelf', component: FormLibrero },
    { key: 'closet', label: 'Closets', icon: 'bi bi-columns-gap', component: FormCloset },
    { key: 'comedor', label: 'Comedores', icon: 'bi bi-people', component: FormComedor },
    { key: 'mueble_tv', label: 'Muebles para TV', icon: 'bi bi-tv', component: FormMuebleTv },
];

const route = useRoute();
const router = useRouter();
const auth = useAuthStore();
const catalogo = useCatalogoStore();

const tipoActual = ref('mesa');
const editandoId = ref(null);
const calculando = ref(false);
const guardando = ref(false);
const errorMsg = ref('');
const estimacion = ref(null);

const seleccion = reactive({
    mueble_id: null,
    madera_id: 1,
    acabado_id: 1,
});

const formularios = reactive({
    mesa: { largo: 160, ancho: 90, alto: 75, forma_cubierta: 'Rectangular', tipo_patas: 'Rectas clásicas', num_personas: 6 },
    silla: { alto_asiento: 45, ancho: 48, profundidad: 46, tipo_respaldo: 'Listones verticales', asiento_acojinado: true },
    ropero: { alto: 200, ancho: 120, profundidad: 60, num_puertas: 2, num_cajones: 3, num_repisas: 4, espacio_colgar: true },
    escritorio: { largo: 140, ancho: 70, alto: 75, num_cajones: 3, pasacables: true, portateclado_extraible: false },
    librero: { alto: 190, ancho: 100, profundidad: 35, num_estantes: 5, fondo_cerrado: true, soporte_peso_kg: 120 },
    closet: { alto: 230, ancho: 200, profundidad: 60, num_secciones: 3, num_maleteros: 2, puertas_corredizas: true },
    comedor: { largo_mesa: 180, ancho_mesa: 100, num_sillas_incluidas: 6, tipo_cabecera: 'Sillón con descansabrazos' },
    mueble_tv: { ancho: 160, alto: 55, profundidad: 42, pulgadas_pantalla: 55, num_compartimentos: 3, num_cajones: 2 },
});

const componenteFormulario = computed(
    () => TIPOS.find((t) => t.key === tipoActual.value)?.component || FormMesa
);
const labelTipoActual = computed(
    () => TIPOS.find((t) => t.key === tipoActual.value)?.label || 'Mueble'
);

const mueblesDeTipo = computed(() =>
    catalogo.muebles.filter((m) => m.tipo_personalizacion === tipoActual.value)
);

function cambiarTipo(nuevoTipo) {
    if (!TIPOS.some((t) => t.key === nuevoTipo)) return;
    tipoActual.value = nuevoTipo;
    estimacion.value = null;
    errorMsg.value = '';
    if (seleccion.mueble_id) {
        const existe = mueblesDeTipo.value.some((m) => m.id_mueble === seleccion.mueble_id);
        if (!existe) seleccion.mueble_id = null;
    }
}

function construirPayload() {
    return {
        tipo: tipoActual.value,
        mueble_id: seleccion.mueble_id || null,
        madera_id: seleccion.madera_id,
        acabado_id: seleccion.acabado_id,
        personalizacion: { ...formularios[tipoActual.value] },
    };
}

function validarCamposNoVacios() {
    if (!seleccion.madera_id || !seleccion.acabado_id) {
        return 'Debes seleccionar el tipo de madera y el acabado.';
    }
    const datos = formularios[tipoActual.value] || {};
    for (const [clave, valor] of Object.entries(datos)) {
        if (typeof valor === 'boolean') continue;
        if (valor === null || valor === undefined || String(valor).trim() === '' || (typeof valor === 'number' && Number.isNaN(valor))) {
            return `Todos los campos de personalización son obligatorios (falta completar "${clave.replace(/_/g, ' ')}").`;
        }
    }
    return null;
}

async function calcularEstimacion() {
    errorMsg.value = '';
    const errValidacion = validarCamposNoVacios();
    if (errValidacion) {
        errorMsg.value = errValidacion;
        return;
    }
    calculando.value = true;
    try {
        const res = await catalogoService.estimarCotizacion(construirPayload());
        estimacion.value = res.data;
    } catch (err) {
        errorMsg.value = err.message;
        estimacion.value = null;
    } finally {
        calculando.value = false;
    }
}

async function guardarDiseno() {
    errorMsg.value = '';
    const errValidacion = validarCamposNoVacios();
    if (errValidacion) {
        errorMsg.value = errValidacion;
        Swal.fire({ icon: 'warning', title: 'Campos incompletos', text: errValidacion, confirmButtonColor: '#4a2e1b' });
        return;
    }
    guardando.value = true;
    try {
        const payload = construirPayload();
        let res;
        if (editandoId.value) {
            res = await disenoService.actualizar(editandoId.value, payload);
        } else {
            res = await disenoService.crear(payload);
        }
        estimacion.value = res.estimacion || estimacion.value;
        await Swal.fire({
            icon: 'success',
            title: editandoId.value ? 'Diseño actualizado' : 'Diseño guardado',
            text: res.message,
            confirmButtonColor: '#4a2e1b',
        });
        router.push('/cliente/disenos');
    } catch (err) {
        errorMsg.value = err.message;
        Swal.fire({ icon: 'error', title: 'No se pudo guardar', text: err.message, confirmButtonColor: '#4a2e1b' });
    } finally {
        guardando.value = false;
    }
}

async function inicializarDesdeRuta() {
    await catalogo.cargarBase();

    if (catalogo.maderas.length && !seleccion.madera_id) {
        seleccion.madera_id = catalogo.maderas[0].id_madera;
    }
    if (catalogo.acabados.length && !seleccion.acabado_id) {
        seleccion.acabado_id = catalogo.acabados[0].id_acabado;
    }

    if (route.query.editar && auth.isCliente) {
        editandoId.value = Number(route.query.editar);
        try {
            const res = await disenoService.obtener(editandoId.value);
            const d = res.data;
            if (d.tipo_personalizacion && TIPOS.some((t) => t.key === d.tipo_personalizacion)) {
                tipoActual.value = d.tipo_personalizacion;
                Object.assign(formularios[tipoActual.value], d.personalizacion || {});
            }
            seleccion.mueble_id = d.mueble_id || null;
            seleccion.madera_id = d.madera_id;
            seleccion.acabado_id = d.acabado_id;
            await calcularEstimacion();
            return;
        } catch (err) {
            errorMsg.value = err.message;
            editandoId.value = null;
        }
    } else {
        editandoId.value = null;
    }

    if (route.params.categoria && TIPOS.some((t) => t.key === route.params.categoria)) {
        tipoActual.value = route.params.categoria;
    }
    if (route.query.mueble_id) {
        const mId = Number(route.query.mueble_id);
        const found = catalogo.muebles.find((m) => m.id_mueble === mId);
        if (found) {
            if (found.tipo_personalizacion) tipoActual.value = found.tipo_personalizacion;
            seleccion.mueble_id = found.id_mueble;
        }
    }
}

onMounted(inicializarDesdeRuta);
watch(() => route.fullPath, inicializarDesdeRuta);

function formatMoney(val) {
    return Number(val || 0).toLocaleString('es-MX', {
        minimumFractionDigits: 2,
        maximumFractionDigits: 2,
    });
}
</script>
