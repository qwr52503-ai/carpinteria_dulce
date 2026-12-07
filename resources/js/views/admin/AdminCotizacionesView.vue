<template>
    <div>
        <h2 class="text-wood fw-bold mb-1">Cotizaciones y Diseños</h2>
        <p class="text-muted small mb-4">Revisa especificaciones de diseños y confirma el precio final de cada cotización.</p>

        <!-- Formulario de confirmación -->
        <div v-if="editando" class="card card-carpinteria p-4 mb-4 border-2 border-success">
            <h5 class="text-wood fw-bold mb-3">
                Confirmar Cotización #{{ editando.id_cotizacion }} — {{ editando.diseno?.cliente?.usuario?.nombre }} {{ editando.diseno?.cliente?.usuario?.apellidos }}
            </h5>
            <div class="mb-3">
                <PersonalizacionResumen :datos="editando.personalizacion_resumen?.datos" />
            </div>
            <form @submit.prevent="confirmar" class="row g-3">
                <div class="col-md-3">
                    <label class="form-label fw-semibold">Precio estimado</label>
                    <input type="text" class="form-control bg-light" :value="`$${formatMoney(editando.diseno?.precio_estimado)}`" disabled />
                </div>
                <div class="col-md-3">
                    <label class="form-label fw-semibold">Precio final ($) *</label>
                    <input type="number" step="0.01" min="1" class="form-control" v-model.number="form.precio_final" required />
                </div>
                <div class="col-md-3">
                    <label class="form-label fw-semibold">Estado *</label>
                    <select class="form-select" v-model="form.estado_cotizacion" required>
                        <option value="confirmada">Confirmada</option>
                        <option value="en_revision">En revisión</option>
                        <option value="pendiente">Pendiente</option>
                        <option value="rechazada">Rechazada</option>
                    </select>
                </div>
                <div class="col-md-12">
                    <label class="form-label fw-semibold">Observaciones del administrador *</label>
                    <textarea class="form-control" rows="2" v-model.trim="form.observaciones_admin" required></textarea>
                </div>
                <div class="col-12 d-flex gap-2">
                    <button type="submit" class="btn btn-forest">Guardar confirmación</button>
                    <button type="button" class="btn btn-outline-secondary" @click="editando = null">Cancelar</button>
                </div>
            </form>
        </div>

        <div class="card card-carpinteria p-4 mb-4">
            <h5 class="font-serif text-wood fw-bold mb-3">Cotizaciones solicitadas</h5>
            <DataTableWrapper :data-key="keyCot">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Cliente</th>
                        <th>Mueble / Tipo</th>
                        <th>Materiales</th>
                        <th>Estimado</th>
                        <th>Precio final</th>
                        <th>Estado</th>
                        <th>Acción</th>
                    </tr>
                </thead>
                <tbody>
                    <tr v-for="c in cotizaciones" :key="c.id_cotizacion">
                        <td>#{{ c.id_cotizacion }}</td>
                        <td class="fw-semibold">{{ c.diseno?.cliente?.usuario?.nombre }} {{ c.diseno?.cliente?.usuario?.apellidos }}</td>
                        <td>
                            <div class="fw-semibold text-wood">{{ c.diseno?.mueble?.nombre || 'Diseño desde cero' }}</div>
                            <small class="text-muted">{{ c.personalizacion_resumen?.label }}</small>
                        </td>
                        <td class="small">{{ c.diseno?.madera?.tipo_madera }} / {{ c.diseno?.acabado?.tipo_acabado }}</td>
                        <td>${{ formatMoney(c.diseno?.precio_estimado) }}</td>
                        <td class="fw-bold text-forest">{{ c.precio_final ? `$${formatMoney(c.precio_final)}` : 'Por definir' }}</td>
                        <td><span class="badge" :class="badgeEstado(c.estado_cotizacion)">{{ c.estado_cotizacion }}</span></td>
                        <td>
                            <button class="btn btn-wood btn-sm" @click="abrirConfirmar(c)">
                                <i class="bi bi-check2-square me-1"></i>Revisar / Confirmar
                            </button>
                        </td>
                    </tr>
                </tbody>
            </DataTableWrapper>
        </div>

        <div class="card card-carpinteria p-4">
            <h5 class="font-serif text-wood fw-bold mb-3">Todos los diseños guardados por clientes ({{ disenos.length }})</h5>
            <DataTableWrapper :data-key="keyDis">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Cliente</th>
                        <th>Categoría / Mueble</th>
                        <th>Especificaciones</th>
                        <th>Precio estimado</th>
                        <th>Estado</th>
                    </tr>
                </thead>
                <tbody>
                    <tr v-for="d in disenos" :key="d.id_diseno">
                        <td>#{{ d.id_diseno }}</td>
                        <td>{{ d.cliente?.usuario?.nombre }} {{ d.cliente?.usuario?.apellidos }}</td>
                        <td>
                            <div class="fw-semibold text-wood">{{ d.mueble?.nombre || 'Desde cero' }}</div>
                            <small class="text-muted">{{ d.personalizacion_resumen?.label }}</small>
                        </td>
                        <td><PersonalizacionResumen :datos="d.personalizacion_resumen?.datos" /></td>
                        <td class="fw-semibold text-forest">${{ formatMoney(d.precio_estimado) }}</td>
                        <td><span class="badge bg-secondary">{{ d.estado }}</span></td>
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
import PersonalizacionResumen from '../../components/PersonalizacionResumen.vue';
import { adminService } from '../../services/carpinteriaService';

const cotizaciones = ref([]);
const disenos = ref([]);
const keyCot = ref(0);
const keyDis = ref(0);
const editando = ref(null);
const form = reactive({ precio_final: 0, estado_cotizacion: 'confirmada', observaciones_admin: '' });

async function cargar() {
    const res = await adminService.listarCotizaciones();
    cotizaciones.value = res.data || [];
    disenos.value = res.disenos || [];
    keyCot.value++;
    keyDis.value++;
}

function abrirConfirmar(c) {
    editando.value = c;
    form.precio_final = Number(c.precio_final ?? c.diseno?.precio_estimado ?? 0);
    form.estado_cotizacion = c.estado_cotizacion === 'pendiente' ? 'confirmada' : c.estado_cotizacion;
    form.observaciones_admin = c.observaciones_admin || '';
}

async function confirmar() {
    if (!form.precio_final || Number(form.precio_final) <= 0 || !form.estado_cotizacion || !form.observaciones_admin.trim()) {
        Swal.fire({ icon: 'warning', title: 'Campos vacíos', text: 'Completa el precio final, el estado y las observaciones.' });
        return;
    }
    try {
        const res = await adminService.confirmarCotizacion(editando.value.id_cotizacion, form);
        Swal.fire({ icon: 'success', title: 'Listo', text: res.message, confirmButtonColor: '#2e5e4e' });
        editando.value = null;
        await cargar();
    } catch (err) {
        Swal.fire({ icon: 'error', title: 'Error', text: err.message });
    }
}

function badgeEstado(est) {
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

onMounted(cargar);
</script>
