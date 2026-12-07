<template>
    <div class="container py-5">
        <div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-2">
            <div>
                <h1 class="text-wood fw-bold mb-1">Mis Pedidos y Pagos</h1>
                <p class="text-muted mb-0">Consulta el estado de fabricación, elige tu método de pago y revisa tu bitácora.</p>
            </div>
            <router-link to="/cliente/disenos" class="btn btn-outline-wood">
                <i class="bi bi-rulers me-1"></i>Ir a mis diseños
            </router-link>
        </div>

        <div v-if="cargando" class="text-center py-5">
            <div class="spinner-border text-wood"></div>
        </div>

        <div v-else-if="pedidos.length === 0" class="card card-carpinteria p-5 text-center">
            <i class="bi bi-box-seam fs-1 text-muted mb-2"></i>
            <h5 class="text-wood">Aún no tienes pedidos registrados</h5>
            <p class="text-muted">Guarda un diseño personalizado y solicita tu pedido cuando estés listo.</p>
            <div>
                <router-link to="/cliente/disenos" class="btn btn-wood">Ver mis diseños</router-link>
            </div>
        </div>

        <div v-else class="d-flex flex-column gap-4">
            <div v-for="p in pedidos" :key="p.id_pedido" class="card card-carpinteria p-4">
                <div class="d-flex flex-wrap justify-content-between align-items-start gap-2 mb-3">
                    <div>
                        <h4 class="font-serif text-wood fw-bold mb-1">
                            Pedido #{{ p.id_pedido }} — {{ p.cotizacion?.diseno?.mueble?.nombre || p.personalizacion_resumen?.label || 'Mueble personalizado' }}
                        </h4>
                        <div class="small text-muted">
                            Fecha: {{ formatFecha(p.fecha_pedido) }}
                            · Entrega estimada: <strong>{{ p.fecha_entrega_estimada ? formatFecha(p.fecha_entrega_estimada) : 'Por confirmar' }}</strong>
                        </div>
                    </div>
                    <div class="text-end">
                        <span class="badge bg-primary fs-6 mb-1">{{ p.estado_pedido?.nombre_estado }}</span>
                        <div class="small">
                            Cotización:
                            <span class="badge" :class="badgeCotizacion(p.cotizacion?.estado_cotizacion)">
                                {{ p.cotizacion?.estado_cotizacion }}
                            </span>
                        </div>
                    </div>
                </div>

                <div class="row g-3 mb-3">
                    <div class="col-md-4">
                        <div class="bg-beige rounded-3 p-3">
                            <div class="small text-muted">Monto total</div>
                            <div class="fs-5 fw-bold text-wood">${{ formatMoney(p.monto_total) }}</div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="bg-beige rounded-3 p-3">
                            <div class="small text-muted">Pagado</div>
                            <div class="fs-5 fw-bold text-success">${{ formatMoney(p.total_pagado) }}</div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="bg-beige rounded-3 p-3">
                            <div class="small text-muted">Saldo pendiente</div>
                            <div class="fs-5 fw-bold text-danger">${{ formatMoney(p.saldo_pendiente) }}</div>
                        </div>
                    </div>
                </div>

                <div class="d-flex flex-wrap justify-content-end gap-2">
                    <button
                        v-if="Number(p.saldo_pendiente) > 0"
                        class="btn btn-forest btn-sm"
                        @click="abrirPago(p)"
                    >
                        <i class="bi bi-credit-card me-1"></i>Realizar / Registrar pago
                    </button>
                    <button class="btn btn-wood btn-sm" @click="verSeguimiento(p.id_pedido)">
                        <i class="bi bi-list-check me-1"></i>Ver seguimiento completo, bitácora y pagos
                    </button>
                </div>
            </div>
        </div>

        <!-- Panel de Pago del Cliente -->
        <div v-if="pedidoPagar" class="card card-carpinteria p-4 mt-4 border-2 border-success">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h4 class="font-serif text-wood fw-bold mb-0">
                    <i class="bi bi-wallet2 me-2 text-forest"></i>Pagar Pedido #{{ pedidoPagar.id_pedido }}
                </h4>
                <button class="btn btn-sm btn-outline-secondary" @click="pedidoPagar = null">Cerrar</button>
            </div>

            <div class="alert alert-light border small mb-3">
                Saldo pendiente actual: <strong class="text-danger">${{ formatMoney(pedidoPagar.saldo_pendiente) }}</strong>
            </div>

            <form @submit.prevent="enviarPago" class="row g-3">
                <div class="col-md-4">
                    <label class="form-label fw-semibold">Método de pago *</label>
                    <select class="form-select" v-model="formPago.metodo_pago" required>
                        <option value="">-- Selecciona un método --</option>
                        <option value="efectivo">Efectivo (en taller o al entregar)</option>
                        <option value="transferencia">Transferencia bancaria</option>
                        <option value="deposito">Depósito bancario</option>
                        <option value="tarjeta">Tarjeta de débito / crédito</option>
                    </select>
                </div>

                <div class="col-md-4">
                    <label class="form-label fw-semibold">Monto a pagar ($) *</label>
                    <input
                        type="number"
                        step="0.01"
                        min="0.01"
                        :max="pedidoPagar.saldo_pendiente"
                        class="form-control"
                        v-model.number="formPago.monto"
                        required
                    />
                </div>

                <div class="col-md-4">
                    <label class="form-label fw-semibold">
                        Comprobante (JPG, PNG o PDF) {{ esTransferenciaODeposito ? '*' : '(opcional)' }}
                    </label>
                    <input
                        type="file"
                        class="form-control"
                        accept=".jpg,.jpeg,.png,.pdf"
                        @change="onComprobante"
                        :required="esTransferenciaODeposito"
                    />
                </div>

                <!-- Datos bancarios automáticos al elegir Transferencia o Depósito -->
                <div v-if="esTransferenciaODeposito" class="col-12">
                    <div class="p-3 rounded-3 border border-2 border-success bg-beige">
                        <div class="d-flex align-items-center gap-2 mb-2">
                            <i class="bi bi-bank fs-4 text-forest"></i>
                            <h6 class="fw-bold text-wood mb-0">
                                Datos para {{ formPago.metodo_pago === 'deposito' ? 'Depósito Bancario' : 'Transferencia Electrónica' }}
                            </h6>
                        </div>
                        <div class="row g-2 small">
                            <div class="col-md-6">
                                <span class="text-muted d-block">Banco:</span>
                                <strong>BBVA México</strong>
                            </div>
                            <div class="col-md-6">
                                <span class="text-muted d-block">Beneficiario:</span>
                                <strong>Carpintería Artesanal S.A. de C.V.</strong>
                            </div>
                            <div class="col-md-6">
                                <span class="text-muted d-block">Número de tarjeta para transferir / depositar:</span>
                                <div class="d-flex align-items-center gap-2 mt-1">
                                    <code class="fs-6 fw-bold text-wood bg-white px-2 py-1 rounded border">{{ TARJETA_DESTINO }}</code>
                                    <button type="button" class="btn btn-outline-wood btn-sm py-0" @click="copiarTexto(TARJETA_DESTINO, 'Número de tarjeta')">
                                        <i class="bi bi-clipboard me-1"></i>Copiar
                                    </button>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <span class="text-muted d-block">CLABE interbancaria:</span>
                                <div class="d-flex align-items-center gap-2 mt-1">
                                    <code class="fs-6 fw-bold text-wood bg-white px-2 py-1 rounded border">{{ CLABE_DESTINO }}</code>
                                    <button type="button" class="btn btn-outline-wood btn-sm py-0" @click="copiarTexto(CLABE_DESTINO, 'CLABE')">
                                        <i class="bi bi-clipboard me-1"></i>Copiar
                                    </button>
                                </div>
                            </div>
                            <div class="col-12 mt-2">
                                <span class="text-muted">Concepto sugerido:</span>
                                <strong class="ms-1 text-forest">Pedido #{{ pedidoPagar.id_pedido }}</strong>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-12 d-flex gap-2">
                    <button type="submit" class="btn btn-forest" :disabled="enviandoPago">
                        <span v-if="enviandoPago" class="spinner-border spinner-border-sm me-2"></span>
                        <i v-else class="bi bi-check-circle me-1"></i>Confirmar pago
                    </button>
                    <button type="button" class="btn btn-outline-secondary" @click="pedidoPagar = null">Cancelar</button>
                </div>
            </form>
        </div>

        <!-- Detalle de Seguimiento -->
        <div v-if="detalle" class="card card-carpinteria p-4 mt-4 border-2 border-primary">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h4 class="font-serif text-wood fw-bold mb-0">
                    Seguimiento del Pedido #{{ detalle.pedido.id_pedido }}
                </h4>
                <button class="btn btn-sm btn-outline-secondary" @click="detalle = null">Cerrar</button>
            </div>

            <EstadoStepper
                :estados="detalle.estados_secuencia"
                :estado-actual-id="detalle.pedido.estado_pedido_id"
                class="mb-4"
            />

            <div class="row g-4">
                <div class="col-lg-6">
                    <h6 class="fw-bold text-wood mb-2">Especificaciones del diseño</h6>
                    <p class="small text-muted mb-2">
                        Madera: <strong>{{ detalle.pedido.cotizacion?.diseno?.madera?.tipo_madera }}</strong> ·
                        Acabado: <strong>{{ detalle.pedido.cotizacion?.diseno?.acabado?.tipo_acabado }}</strong>
                    </p>
                    <PersonalizacionResumen :datos="detalle.personalizacion?.datos" class="mb-3" />

                    <div v-if="detalle.pedido.cotizacion?.observaciones_admin" class="alert alert-info small">
                        <strong>Observaciones del administrador:</strong>
                        {{ detalle.pedido.cotizacion.observaciones_admin }}
                    </div>

                    <h6 class="fw-bold text-wood mt-3 mb-2">Bitácora de cambios de estado</h6>
                    <ul class="list-group list-group-flush small">
                        <li
                            v-for="b in detalle.bitacora"
                            :key="b.id_bitacora"
                            class="list-group-item px-0"
                        >
                            <div class="d-flex justify-content-between">
                                <strong class="text-wood">{{ b.estado_pedido?.nombre_estado }}</strong>
                                <span class="text-muted">{{ formatFechaHora(b.fecha_cambio) }}</span>
                            </div>
                            <div class="text-muted">{{ b.comentario }}</div>
                        </li>
                    </ul>
                </div>

                <div class="col-lg-6">
                    <h6 class="fw-bold text-wood mb-2">Historial de Pagos</h6>
                    <div v-if="detalle.pagos.length === 0" class="alert alert-light border small">
                        Aún no hay pagos registrados para este pedido.
                    </div>
                    <table v-else class="table table-sm table-bordered small">
                        <thead class="table-light">
                            <tr>
                                <th>Fecha</th>
                                <th>Método</th>
                                <th>Monto</th>
                                <th>Comprobante</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr v-for="pg in detalle.pagos" :key="pg.id_pago">
                                <td>{{ formatFechaHora(pg.fecha_pago) }}</td>
                                <td class="text-capitalize">{{ pg.metodo_pago }}</td>
                                <td class="fw-semibold text-success">${{ formatMoney(pg.monto) }}</td>
                                <td>
                                    <a v-if="pg.comprobante_url" :href="pg.comprobante_url" target="_blank">Ver</a>
                                    <span v-else class="text-muted">—</span>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</template>

<script setup>
import { computed, onMounted, reactive, ref } from 'vue';
import Swal from 'sweetalert2';
import EstadoStepper from '../components/EstadoStepper.vue';
import PersonalizacionResumen from '../components/PersonalizacionResumen.vue';
import { pedidoService } from '../services/carpinteriaService';

const TARJETA_DESTINO = '4152 3138 7490 2516';
const CLABE_DESTINO = '0121 8000 1984 5230 14';

const pedidos = ref([]);
const cargando = ref(false);
const detalle = ref(null);

const pedidoPagar = ref(null);
const enviandoPago = ref(false);
const archivoComprobante = ref(null);
const formPago = reactive({
    metodo_pago: '',
    monto: '',
});

const esTransferenciaODeposito = computed(() =>
    ['transferencia', 'deposito'].includes(formPago.metodo_pago)
);

async function cargar() {
    cargando.value = true;
    try {
        const res = await pedidoService.listar();
        pedidos.value = res.data || [];
    } finally {
        cargando.value = false;
    }
}

function abrirPago(p) {
    detalle.value = null;
    pedidoPagar.value = p;
    archivoComprobante.value = null;
    formPago.metodo_pago = '';
    formPago.monto = Number(p.saldo_pendiente) || '';
}

function onComprobante(e) {
    archivoComprobante.value = e.target.files?.[0] || null;
}

async function copiarTexto(texto, etiqueta) {
    try {
        await navigator.clipboard.writeText(texto.replace(/\s+/g, ''));
        Swal.fire({ icon: 'success', title: `${etiqueta} copiado`, timer: 1200, showConfirmButton: false });
    } catch {
        Swal.fire({ icon: 'info', title: etiqueta, text: texto });
    }
}

async function enviarPago() {
    if (!formPago.metodo_pago) {
        Swal.fire({ icon: 'warning', title: 'Campo obligatorio', text: 'Debes seleccionar un método de pago.' });
        return;
    }
    if (formPago.monto === '' || formPago.monto === null || Number(formPago.monto) <= 0) {
        Swal.fire({ icon: 'warning', title: 'Campo obligatorio', text: 'Ingresa un monto mayor que cero.' });
        return;
    }
    if (esTransferenciaODeposito.value && !archivoComprobante.value) {
        Swal.fire({
            icon: 'warning',
            title: 'Comprobante requerido',
            text: 'Para transferencia o depósito debes adjuntar el comprobante de pago.',
        });
        return;
    }

    enviandoPago.value = true;
    try {
        let payload;
        if (archivoComprobante.value) {
            payload = new FormData();
            payload.append('monto', String(formPago.monto));
            payload.append('metodo_pago', formPago.metodo_pago);
            payload.append('comprobante', archivoComprobante.value);
        } else {
            payload = {
                monto: formPago.monto,
                metodo_pago: formPago.metodo_pago,
            };
        }

        const res = await pedidoService.registrarPago(pedidoPagar.value.id_pedido, payload);
        await Swal.fire({ icon: 'success', title: 'Pago registrado', text: res.message, confirmButtonColor: '#2e5e4e' });
        const idRecargar = pedidoPagar.value.id_pedido;
        pedidoPagar.value = null;
        await cargar();
        await verSeguimiento(idRecargar);
    } catch (err) {
        Swal.fire({ icon: 'error', title: 'No se pudo registrar el pago', text: err.message });
    } finally {
        enviandoPago.value = false;
    }
}

async function verSeguimiento(id) {
    try {
        const res = await pedidoService.seguimiento(id);
        detalle.value = res.data;
    } catch (err) {
        Swal.fire({ icon: 'error', title: 'Error', text: err.message });
    }
}

function badgeCotizacion(est) {
    return {
        pendiente: 'bg-warning text-dark',
        en_revision: 'bg-info text-dark',
        confirmada: 'bg-success',
        rechazada: 'bg-danger',
    }[est] || 'bg-secondary';
}

function formatMoney(v) {
    return Number(v || 0).toLocaleString('es-MX', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
}
function formatFecha(f) {
    return f ? new Date(f).toLocaleDateString('es-MX') : '-';
}
function formatFechaHora(f) {
    return f ? new Date(f).toLocaleString('es-MX') : '-';
}

onMounted(cargar);
</script>
