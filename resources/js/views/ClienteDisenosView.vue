<template>
    <div class="container py-5">
        <div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-2">
            <div>
                <h1 class="text-wood fw-bold mb-1">Mis Diseños Guardados</h1>
                <p class="text-muted mb-0">
                    Capacidad utilizada: <strong>{{ disenos.length }} / {{ limite }}</strong> diseños.
                </p>
            </div>
            <router-link to="/personalizar" class="btn btn-wood" :class="{ disabled: disenos.length >= limite }">
                <i class="bi bi-plus-lg me-1"></i>Nuevo diseño
            </router-link>
        </div>

        <div v-if="cargando" class="text-center py-5">
            <div class="spinner-border text-wood"></div>
        </div>

        <div v-else-if="disenos.length === 0" class="card card-carpinteria p-5 text-center">
            <i class="bi bi-rulers fs-1 text-muted mb-2"></i>
            <h5 class="text-wood">Todavía no has guardado ningún diseño</h5>
            <p class="text-muted">Personaliza tu primer mueble, calcula su cotización estimada y guárdalo aquí.</p>
            <div>
                <router-link to="/personalizar" class="btn btn-forest">Personalizar ahora</router-link>
            </div>
        </div>

        <div v-else class="row g-4">
            <div v-for="d in disenos" :key="d.id_diseno" class="col-lg-6">
                <div class="card card-carpinteria p-4 h-100 d-flex flex-column">
                    <div class="d-flex justify-content-between align-items-start mb-2">
                        <div>
                            <span class="badge badge-wood me-2">{{ d.tipo_label || 'Personalizado' }}</span>
                            <span class="badge" :class="d.tiene_pedido ? 'bg-success' : 'bg-secondary'">
                                {{ d.tiene_pedido ? 'Con pedido registrado' : 'Guardado' }}
                            </span>
                        </div>
                        <span class="fs-5 fw-bold text-forest">${{ formatMoney(d.precio_estimado) }}</span>
                    </div>

                    <h5 class="fw-bold text-wood mb-1">
                        Diseño #{{ d.id_diseno }} — {{ d.mueble?.nombre || 'Diseño desde cero' }}
                    </h5>
                    <p class="small text-muted mb-3">
                        <i class="bi bi-tree me-1"></i>{{ d.madera?.tipo_madera }}
                        · <i class="bi bi-brush me-1"></i>{{ d.acabado?.tipo_acabado }}
                        · <i class="bi bi-calendar3 me-1"></i>{{ formatFecha(d.fecha_creacion) }}
                    </p>

                    <div class="mb-3 flex-grow-1">
                        <PersonalizacionResumen :datos="d.personalizacion" />
                    </div>

                    <div class="d-flex flex-wrap gap-2 pt-3 border-top">
                        <button
                            v-if="!d.tiene_pedido"
                            class="btn btn-forest btn-sm"
                            @click="solicitarPedido(d)"
                        >
                            <i class="bi bi-cart-check me-1"></i>Solicitar pedido
                        </button>
                        <router-link
                            v-if="d.puede_editar"
                            :to="{ name: 'personalizar', params: { categoria: d.tipo_personalizacion || 'mesa' }, query: { editar: d.id_diseno } }"
                            class="btn btn-outline-wood btn-sm"
                        >
                            <i class="bi bi-pencil me-1"></i>Editar
                        </router-link>
                        <button
                            v-if="d.puede_editar"
                            class="btn btn-outline-danger btn-sm"
                            @click="eliminarDiseno(d)"
                        >
                            <i class="bi bi-trash me-1"></i>Eliminar
                        </button>
                        <router-link
                            v-if="d.tiene_pedido"
                            to="/cliente/pedidos"
                            class="btn btn-outline-success btn-sm"
                        >
                            <i class="bi bi-truck me-1"></i>Ver seguimiento en Mis Pedidos
                        </router-link>
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>

<script setup>
import { onMounted, ref } from 'vue';
import { useRouter } from 'vue-router';
import Swal from 'sweetalert2';
import PersonalizacionResumen from '../components/PersonalizacionResumen.vue';
import { disenoService, pedidoService } from '../services/carpinteriaService';

const router = useRouter();
const disenos = ref([]);
const limite = ref(20);
const cargando = ref(false);

async function cargar() {
    cargando.value = true;
    try {
        const res = await disenoService.listar();
        disenos.value = res.data || [];
        limite.value = res.limite_maximo || 20;
    } finally {
        cargando.value = false;
    }
}

async function solicitarPedido(diseno) {
    const confirm = await Swal.fire({
        title: `¿Solicitar pedido del Diseño #${diseno.id_diseno}?`,
        text: `Precio estimado: $${formatMoney(diseno.precio_estimado)}. El administrador revisará y confirmará el precio final.`,
        icon: 'question',
        showCancelButton: true,
        confirmButtonColor: '#2e5e4e',
        confirmButtonText: 'Sí, solicitar pedido',
        cancelButtonText: 'Cancelar',
    });
    if (!confirm.isConfirmed) return;

    try {
        const res = await pedidoService.crear(diseno.id_diseno);
        await Swal.fire({ icon: 'success', title: 'Pedido registrado', text: res.message, confirmButtonColor: '#4a2e1b' });
        router.push('/cliente/pedidos');
    } catch (err) {
        Swal.fire({ icon: 'error', title: 'Error', text: err.message });
    }
}

async function eliminarDiseno(diseno) {
    const confirm = await Swal.fire({
        title: `¿Eliminar Diseño #${diseno.id_diseno}?`,
        text: 'Esta acción no se puede deshacer.',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#dc3545',
        confirmButtonText: 'Sí, eliminar',
        cancelButtonText: 'Cancelar',
    });
    if (!confirm.isConfirmed) return;

    try {
        await disenoService.eliminar(diseno.id_diseno);
        Swal.fire({ icon: 'success', title: 'Diseño eliminado', timer: 1400, showConfirmButton: false });
        await cargar();
    } catch (err) {
        Swal.fire({ icon: 'error', title: 'No se pudo eliminar', text: err.message });
    }
}

function formatMoney(v) {
    return Number(v || 0).toLocaleString('es-MX', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
}

function formatFecha(f) {
    if (!f) return '-';
    return new Date(f).toLocaleDateString('es-MX');
}

onMounted(cargar);
</script>
