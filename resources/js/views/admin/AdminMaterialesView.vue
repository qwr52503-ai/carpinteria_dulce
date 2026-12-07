<template>
    <div>
        <h2 class="text-wood fw-bold mb-1">Maderas y Acabados</h2>
        <p class="text-muted small mb-4">
            Solo los administradores pueden modificar precios. Los cambios no alteran cotizaciones ya confirmadas.
        </p>

        <ul class="nav nav-tabs mb-4">
            <li class="nav-item">
                <button class="nav-link" :class="{ active: tab === 'maderas' }" @click="tab = 'maderas'">
                    <i class="bi bi-tree me-1"></i>Maderas ({{ maderas.length }})
                </button>
            </li>
            <li class="nav-item">
                <button class="nav-link" :class="{ active: tab === 'acabados' }" @click="tab = 'acabados'">
                    <i class="bi bi-brush me-1"></i>Acabados ({{ acabados.length }})
                </button>
            </li>
        </ul>

        <!-- TAB MADERAS -->
        <div v-if="tab === 'maderas'">
            <div class="d-flex justify-content-end mb-3">
                <button class="btn btn-wood btn-sm" @click="nuevaMadera">
                    <i class="bi bi-plus-lg me-1"></i>Nueva madera
                </button>
            </div>
            <div v-if="showMaderaForm" class="card card-carpinteria p-4 mb-4">
                <form @submit.prevent="guardarMadera" class="row g-3">
                    <div class="col-md-3">
                        <label class="form-label fw-semibold">Tipo de madera *</label>
                        <input type="text" class="form-control" v-model.trim="formMadera.tipo_madera" maxlength="100" required />
                    </div>
                    <div class="col-md-3">
                        <label class="form-label fw-semibold">Costo por m³ ($) *</label>
                        <input type="number" step="0.01" min="0" class="form-control" v-model.number="formMadera.costo_m3" required />
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-semibold">Descripción *</label>
                        <input type="text" class="form-control" v-model.trim="formMadera.descripcion" required />
                    </div>
                    <div class="col-md-2 d-flex align-items-end">
                        <div class="form-check form-switch mb-2">
                            <input class="form-check-input" type="checkbox" v-model="formMadera.activo" id="madAct" />
                            <label class="form-check-label" for="madAct">Activa</label>
                        </div>
                    </div>
                    <div class="col-12 d-flex gap-2">
                        <button type="submit" class="btn btn-forest btn-sm">Guardar</button>
                        <button type="button" class="btn btn-outline-secondary btn-sm" @click="showMaderaForm = false">Cancelar</button>
                    </div>
                </form>
            </div>

            <div class="card card-carpinteria p-4">
                <DataTableWrapper :data-key="keyMadera">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Madera</th>
                            <th>Descripción</th>
                            <th>Costo / m³</th>
                            <th>Estado</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr v-for="m in maderas" :key="m.id_madera">
                            <td>{{ m.id_madera }}</td>
                            <td class="fw-semibold text-wood">{{ m.tipo_madera }}</td>
                            <td class="small">{{ m.descripcion || '-' }}</td>
                            <td class="fw-semibold">${{ formatMoney(m.costo_m3) }}</td>
                            <td><span class="badge" :class="m.activo ? 'bg-success' : 'bg-secondary'">{{ m.activo ? 'Activa' : 'Inactiva' }}</span></td>
                            <td>
                                <button class="btn btn-outline-wood btn-sm me-1" @click="editarMadera(m)"><i class="bi bi-pencil"></i></button>
                                <button class="btn btn-outline-danger btn-sm" @click="eliminarMadera(m)"><i class="bi bi-trash"></i></button>
                            </td>
                        </tr>
                    </tbody>
                </DataTableWrapper>
            </div>
        </div>

        <!-- TAB ACABADOS -->
        <div v-else>
            <div class="d-flex justify-content-end mb-3">
                <button class="btn btn-wood btn-sm" @click="nuevoAcabado">
                    <i class="bi bi-plus-lg me-1"></i>Nuevo acabado
                </button>
            </div>
            <div v-if="showAcabadoForm" class="card card-carpinteria p-4 mb-4">
                <form @submit.prevent="guardarAcabado" class="row g-3">
                    <div class="col-md-3">
                        <label class="form-label fw-semibold">Tipo de acabado *</label>
                        <input type="text" class="form-control" v-model.trim="formAcabado.tipo_acabado" maxlength="100" required />
                    </div>
                    <div class="col-md-3">
                        <label class="form-label fw-semibold">Costo adicional ($) *</label>
                        <input type="number" step="0.01" min="0" class="form-control" v-model.number="formAcabado.costo_adicional" required />
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-semibold">Descripción *</label>
                        <input type="text" class="form-control" v-model.trim="formAcabado.descripcion" required />
                    </div>
                    <div class="col-md-2 d-flex align-items-end">
                        <div class="form-check form-switch mb-2">
                            <input class="form-check-input" type="checkbox" v-model="formAcabado.activo" id="acaAct" />
                            <label class="form-check-label" for="acaAct">Activo</label>
                        </div>
                    </div>
                    <div class="col-12 d-flex gap-2">
                        <button type="submit" class="btn btn-forest btn-sm">Guardar</button>
                        <button type="button" class="btn btn-outline-secondary btn-sm" @click="showAcabadoForm = false">Cancelar</button>
                    </div>
                </form>
            </div>

            <div class="card card-carpinteria p-4">
                <DataTableWrapper :data-key="keyAcabado">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Acabado</th>
                            <th>Descripción</th>
                            <th>Costo adicional</th>
                            <th>Estado</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr v-for="a in acabados" :key="a.id_acabado">
                            <td>{{ a.id_acabado }}</td>
                            <td class="fw-semibold text-wood">{{ a.tipo_acabado }}</td>
                            <td class="small">{{ a.descripcion || '-' }}</td>
                            <td class="fw-semibold">${{ formatMoney(a.costo_adicional) }}</td>
                            <td><span class="badge" :class="a.activo ? 'bg-success' : 'bg-secondary'">{{ a.activo ? 'Activo' : 'Inactivo' }}</span></td>
                            <td>
                                <button class="btn btn-outline-wood btn-sm me-1" @click="editarAcabado(a)"><i class="bi bi-pencil"></i></button>
                                <button class="btn btn-outline-danger btn-sm" @click="eliminarAcabado(a)"><i class="bi bi-trash"></i></button>
                            </td>
                        </tr>
                    </tbody>
                </DataTableWrapper>
            </div>
        </div>
    </div>
</template>

<script setup>
import { onMounted, reactive, ref } from 'vue';
import Swal from 'sweetalert2';
import DataTableWrapper from '../../components/DataTableWrapper.vue';
import { adminService } from '../../services/carpinteriaService';

const tab = ref('maderas');
const maderas = ref([]);
const acabados = ref([]);
const keyMadera = ref(0);
const keyAcabado = ref(0);

const showMaderaForm = ref(false);
const showAcabadoForm = ref(false);

const formMadera = reactive({ id_madera: null, tipo_madera: '', descripcion: '', costo_m3: 0, activo: true });
const formAcabado = reactive({ id_acabado: null, tipo_acabado: '', descripcion: '', costo_adicional: 0, activo: true });

async function cargar() {
    const [mRes, aRes] = await Promise.all([
        adminService.listarMaderas(),
        adminService.listarAcabados(),
    ]);
    maderas.value = mRes.data || [];
    acabados.value = aRes.data || [];
    keyMadera.value++;
    keyAcabado.value++;
}

function nuevaMadera() {
    Object.assign(formMadera, { id_madera: null, tipo_madera: '', descripcion: '', costo_m3: 0, activo: true });
    showMaderaForm.value = true;
}
function editarMadera(m) {
    Object.assign(formMadera, { id_madera: m.id_madera, tipo_madera: m.tipo_madera, descripcion: m.descripcion || '', costo_m3: Number(m.costo_m3), activo: Boolean(m.activo) });
    showMaderaForm.value = true;
}
async function guardarMadera() {
    if (!formMadera.tipo_madera.trim() || !formMadera.descripcion.trim() || formMadera.costo_m3 === '' || formMadera.costo_m3 === null) {
        Swal.fire({ icon: 'warning', title: 'Campos vacíos', text: 'Completa todos los campos de la madera.' });
        return;
    }
    try {
        if (formMadera.id_madera) await adminService.actualizarMadera(formMadera.id_madera, formMadera);
        else await adminService.crearMadera(formMadera);
        showMaderaForm.value = false;
        Swal.fire({ icon: 'success', title: 'Madera guardada', timer: 1300, showConfirmButton: false });
        await cargar();
    } catch (err) {
        Swal.fire({ icon: 'error', title: 'Error', text: err.message });
    }
}
async function eliminarMadera(m) {
    const ok = await Swal.fire({ title: `¿Eliminar o desactivar ${m.tipo_madera}?`, icon: 'warning', showCancelButton: true });
    if (!ok.isConfirmed) return;
    try {
        const res = await adminService.eliminarMadera(m.id_madera);
        Swal.fire({ icon: 'info', title: 'Listo', text: res.message });
        await cargar();
    } catch (err) {
        Swal.fire({ icon: 'error', title: 'Error', text: err.message });
    }
}

function nuevoAcabado() {
    Object.assign(formAcabado, { id_acabado: null, tipo_acabado: '', descripcion: '', costo_adicional: 0, activo: true });
    showAcabadoForm.value = true;
}
function editarAcabado(a) {
    Object.assign(formAcabado, { id_acabado: a.id_acabado, tipo_acabado: a.tipo_acabado, descripcion: a.descripcion || '', costo_adicional: Number(a.costo_adicional), activo: Boolean(a.activo) });
    showAcabadoForm.value = true;
}
async function guardarAcabado() {
    if (!formAcabado.tipo_acabado.trim() || !formAcabado.descripcion.trim() || formAcabado.costo_adicional === '' || formAcabado.costo_adicional === null) {
        Swal.fire({ icon: 'warning', title: 'Campos vacíos', text: 'Completa todos los campos del acabado.' });
        return;
    }
    try {
        if (formAcabado.id_acabado) await adminService.actualizarAcabado(formAcabado.id_acabado, formAcabado);
        else await adminService.crearAcabado(formAcabado);
        showAcabadoForm.value = false;
        Swal.fire({ icon: 'success', title: 'Acabado guardado', timer: 1300, showConfirmButton: false });
        await cargar();
    } catch (err) {
        Swal.fire({ icon: 'error', title: 'Error', text: err.message });
    }
}
async function eliminarAcabado(a) {
    const ok = await Swal.fire({ title: `¿Eliminar o desactivar ${a.tipo_acabado}?`, icon: 'warning', showCancelButton: true });
    if (!ok.isConfirmed) return;
    try {
        const res = await adminService.eliminarAcabado(a.id_acabado);
        Swal.fire({ icon: 'info', title: 'Listo', text: res.message });
        await cargar();
    } catch (err) {
        Swal.fire({ icon: 'error', title: 'Error', text: err.message });
    }
}

function formatMoney(v) {
    return Number(v || 0).toLocaleString('es-MX', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
}

onMounted(cargar);
</script>
