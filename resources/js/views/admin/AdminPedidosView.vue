<template>
    <div>
        <h2 class="text-wood fw-bold mb-1">Pedidos, Estados y Pagos</h2>
        <p class="text-muted small mb-4">
            Secuencia estricta: Pendiente → En revisión → Aceptado → En fabricación (requiere cotización confirmada) → Terminado → Entregado.
        </p>

        <!-- Panel avanzar estado -->
        <div v-if="pedidoEstado" class="card card-carpinteria p-4 mb-4 border-2 border-primary">
            <h5 class="text-wood fw-bold mb-2">
                Actualizar Estado del Pedido #{{ pedidoEstado.id_pedido }}
            </h5>
            <EstadoStepper
                :estados="estadosSecuencia"
                :estado-actual-id="pedidoEstado.estado_pedido_id"
                class="mb-3"
            />
            <div v-if="!pedidoEstado.siguiente_estado" class="alert alert-success mb-2">
                Este pedido ya llegó al estado final (Entregado).
            </div>
            <form v-else @submit.prevent="avanzarEstado" class="row g-3">
                <div class="col-md-4">
                    <label class="form-label fw-semibold">Siguiente estado permitido</label>
                    <input type="text" class="form-control bg-light fw-bold" :value="pedidoEstado.siguiente_estado.nombre_estado" disabled />
                </div>
                <div class="col-md-4">
                    <label class="form-label fw-semibold">Fecha de entrega estimada *</label>
                    <input type="date" class="form-control" v-model="formEstado.fecha_entrega_estimada" required />
                </div>
                <div class="col-md-4">
                    <label class="form-label fw-semibold">Comentario para bitácora *</label>
                    <input type="text" class="form-control" v-model.trim="formEstado.comentario" required />
                </div>
                <div class="col-12 d-flex gap-2">
                    <button type="submit" class="btn btn-forest">
                        <i class="bi bi-arrow-right-circle me-1"></i>Avanzar a {{ pedidoEstado.siguiente_estado.nombre_estado }}
                    </button>
                    <button type="button" class="btn btn-outline-secondary" @click="pedidoEstado = null">Cerrar</button>
                </div>
            </form>
        </div>

        <!-- Panel pagos -->
        <div v-if="pedidoPagos" class="card card-carpinteria p-4 mb-4 border-2 border-success">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h5 class="text-wood fw-bold mb-0">
                    Pagos del Pedido #{{ pedidoPagos.id_pedido }}
                </h5>
                <button class="btn btn-sm btn-outline-secondary" @click="pedidoPagos = null">Cerrar</button>
            </div>
            <div class="row g-3 mb-3">
                <div class="col-md-4"><div class="bg-beige p-2 rounded">Total: <strong>${{ formatMoney(resumenPagos.monto_total) }}</strong></div></div>
                <div class="col-md-4"><div class="bg-beige p-2 rounded">Pagado: <strong class="text-success">${{ formatMoney(resumenPagos.total_pagado) }}</strong></div></div>
                <div class="col-md-4"><div class="bg-beige p-2 rounded">Saldo: <strong class="text-danger">${{ formatMoney(resumenPagos.saldo_pendiente) }}</strong></div></div>
            </div>

            <form v-if="Number(resumenPagos.saldo_pendiente) > 0" @submit.prevent="registrarPago" class="row g-3 mb-4 pb-3 border-bottom">
                <div class="col-md-3">
                    <label class="form-label fw-semibold">Monto ($) *</label>
                    <input type="number" step="0.01" min="0.01" :max="resumenPagos.saldo_pendiente" class="form-control" v-model.number="formPago.monto" required />
                </div>
                <div class="col-md-3">
                    <label class="form-label fw-semibold">Método *</label>
                    <select class="form-select" v-model="formPago.metodo_pago" required>
                        <option value="">-- Selecciona --</option>
                        <option value="efectivo">Efectivo</option>
                        <option value="transferencia">Transferencia</option>
                        <option value="deposito">Depósito bancario</option>
                        <option value="tarjeta">Tarjeta</option>
                    </select>
                </div>
                <div class="col-md-4">
                    <label class="form-label fw-semibold">Comprobante (JPG/PNG/PDF opcional)</label>
                    <input type="file" class="form-control" accept=".jpg,.jpeg,.png,.pdf" @change="onComprobante" />
                </div>
                <div class="col-md-2 d-flex align-items-end">
                    <button type="submit" class="btn btn-forest w-100">Registrar</button>
                </div>
                <div v-if="formPago.metodo_pago === 'transferencia' || formPago.metodo_pago === 'deposito'" class="col-12">
                    <div class="p-2 px-3 rounded bg-beige border small">
                        <i class="bi bi-bank text-forest me-1"></i>
                        <strong>Datos bancarios destino (BBVA México — Carpintería Artesanal S.A. de C.V.):</strong>
                        Tarjeta: <code class="fw-bold text-wood">4152 3138 7490 2516</code> ·
                        CLABE: <code class="fw-bold text-wood">0121 8000 1984 5230 14</code>
                    </div>
                </div>
            </form>

            <table class="table table-sm table-bordered small mb-0">
                <thead class="table-light">
                    <tr>
                        <th>ID</th>
                        <th>Fecha</th>
                        <th>Método</th>
                        <th>Monto</th>
                        <th>Comprobante</th>
                    </tr>
                </thead>
                <tbody>
                    <tr v-if="listaPagos.length === 0">
                        <td colspan="5" class="text-center text-muted">Sin pagos registrados.</td>
                    </tr>
                    <tr v-for="pg in listaPagos" :key="pg.id_pago">
                        <td>#{{ pg.id_pago }}</td>
                        <td>{{ formatFechaHora(pg.fecha_pago) }}</td>
                        <td class="text-capitalize">{{ pg.metodo_pago }}</td>
                        <td class="fw-bold text-success">${{ formatMoney(pg.monto) }}</td>
                        <td>
                            <a v-if="pg.comprobante_url" :href="pg.comprobante_url" target="_blank">Ver archivo</a>
                            <span v-else class="text-muted">—</span>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>

        <!-- Tabla de pedidos -->
        <div class="card card-carpinteria p-4">
            <DataTableWrapper :data-key="tableKey">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Cliente</th>
                        <th>Mueble / Diseño</th>
                        <th>Cotización</th>
                        <th>Estado</th>
                        <th>Monto</th>
                        <th>Pagado / Saldo</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    <tr v-for="p in pedidos" :key="p.id_pedido">
                        <td>#{{ p.id_pedido }}</td>
                        <td class="fw-semibold">{{ p.cliente?.usuario?.nombre }} {{ p.cliente?.usuario?.apellidos }}</td>
                        <td>
                            <div class="fw-semibold text-wood">{{ p.cotizacion?.diseno?.mueble?.nombre || 'Diseño personalizado' }}</div>
                            <small class="text-muted">{{ p.personalizacion_resumen?.label }}</small>
                        </td>
                        <td>
                            <span class="badge" :class="p.cotizacion?.estado_cotizacion === 'confirmada' ? 'bg-success' : 'bg-warning text-dark'">
                                {{ p.cotizacion?.estado_cotizacion }}
                            </span>
                        </td>
                        <td><span class="badge bg-primary">{{ p.estado_pedido?.nombre_estado }}</span></td>
                        <td class="fw-semibold">${{ formatMoney(p.monto_total) }}</td>
                        <td class="small">
                            <div class="text-success">Pag: ${{ formatMoney(p.total_pagado) }}</div>
                            <div class="text-danger">Sal: ${{ formatMoney(p.saldo_pendiente) }}</div>
                        </td>
                        <td>
                            <button class="btn btn-outline-wood btn-sm me-1" @click="abrirEstado(p)" title="Cambiar estado">
                                <i class="bi bi-arrow-right-circle"></i> Estado
                            </button>
                            <button class="btn btn-outline-success btn-sm" @click="abrirPagos(p)" title="Gestionar pagos">
                                <i class="bi bi-cash-coin"></i> Pagos
                            </button>
                        </td>
                    </tr>
                </tbody>
            </DataTableWrapper>
        </div>
    </div>
</template>

<script setup>
import { onMounted, reactive, ref } from 'vue';
import Swal from 'sweetalert2';
import DataTableWrapper from '../../components/DataTableWrapper.vue';
import EstadoStepper from '../../components/EstadoStepper.vue';
import { adminService } from '../../services/carpinteriaService';

const pedidos = ref([]);
const estadosSecuencia = ref([]);
const tableKey = ref(0);

const pedidoEstado = ref(null);
const formEstado = reactive({ comentario: '', fecha_entrega_estimada: '' });

const pedidoPagos = ref(null);
const listaPagos = ref([]);
const resumenPagos = reactive({ monto_total: 0, total_pagado: 0, saldo_pendiente: 0 });
const formPago = reactive({ monto: 0, metodo_pago: 'efectivo' });
const archivoComprobante = ref(null);

async function cargar() {
    const res = await adminService.listarPedidos();
    pedidos.value = res.data || [];
    estadosSecuencia.value = res.estados_secuencia || [];
    tableKey.value++;
}

function abrirEstado(p) {
    pedidoPagos.value = null;
    pedidoEstado.value = p;
    formEstado.comentario = p.siguiente_estado ? `Avance a estado ${p.siguiente_estado.nombre_estado}.` : '';
    formEstado.fecha_entrega_estimada = p.fecha_entrega_estimada ? String(p.fecha_entrega_estimada).slice(0, 10) : '';
}

async function avanzarEstado() {
    if (!pedidoEstado.value?.siguiente_estado) return;
    if (!formEstado.fecha_entrega_estimada || !formEstado.comentario.trim()) {
        Swal.fire({ icon: 'warning', title: 'Campos vacíos', text: 'Debes indicar la fecha de entrega estimada y el comentario de bitácora.' });
        return;
    }
    try {
        const res = await adminService.actualizarEstadoPedido(pedidoEstado.value.id_pedido, {
            estado_pedido_id: pedidoEstado.value.siguiente_estado.id_estado_pedido,
            comentario: formEstado.comentario,
            fecha_entrega_estimada: formEstado.fecha_entrega_estimada || null,
        });
        Swal.fire({ icon: 'success', title: 'Estado actualizado', text: res.message, confirmButtonColor: '#2e5e4e' });
        pedidoEstado.value = null;
        await cargar();
    } catch (err) {
        Swal.fire({ icon: 'error', title: 'No permitido', text: err.message });
    }
}

async function abrirPagos(p) {
    pedidoEstado.value = null;
    pedidoPagos.value = p;
    archivoComprobante.value = null;
    const res = await adminService.listarPagosPedido(p.id_pedido);
    listaPagos.value = res.data || [];
    Object.assign(resumenPagos, res.resumen);
    formPago.monto = Number(res.resumen.saldo_pendiente) || 0;
    formPago.metodo_pago = 'efectivo';
}

function onComprobante(e) {
    archivoComprobante.value = e.target.files?.[0] || null;
}

async function registrarPago() {
    if (!formPago.metodo_pago || !formPago.monto || Number(formPago.monto) <= 0) {
        Swal.fire({ icon: 'warning', title: 'Campos vacíos', text: 'Debes indicar un monto mayor que cero y el método de pago.' });
        return;
    }
    try {
        let payload;
        if (archivoComprobante.value) {
            payload = new FormData();
            payload.append('monto', String(formPago.monto));
            payload.append('metodo_pago', formPago.metodo_pago);
            payload.append('comprobante', archivoComprobante.value);
        } else {
            payload = { ...formPago };
        }
        const res = await adminService.registrarPagoPedido(pedidoPagos.value.id_pedido, payload);
        Swal.fire({ icon: 'success', title: 'Pago registrado', text: res.message, confirmButtonColor: '#2e5e4e' });
        await abrirPagos(pedidoPagos.value);
        await cargar();
    } catch (err) {
        Swal.fire({ icon: 'error', title: 'Error', text: err.message });
    }
}

function formatMoney(v) {
    return Number(v || 0).toLocaleString('es-MX', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
}
function formatFechaHora(f) {
    return f ? new Date(f).toLocaleString('es-MX') : '-';
}

onMounted(cargar);
</script>
