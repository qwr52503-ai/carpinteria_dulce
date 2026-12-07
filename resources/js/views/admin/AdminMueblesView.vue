<template>
    <div>
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2 class="text-wood fw-bold mb-0">Administración de Muebles</h2>
            <button class="btn btn-wood" @click="abrirNuevo">
                <i class="bi bi-plus-lg me-1"></i>Nuevo mueble
            </button>
        </div>

        <div v-if="mostrarForm" class="card card-carpinteria p-4 mb-4">
            <h5 class="text-wood fw-bold mb-3">{{ form.id_mueble ? 'Editar mueble' : 'Nuevo mueble' }}</h5>
            <form @submit.prevent="guardar" class="row g-3">
                <div class="col-md-4">
                    <label class="form-label fw-semibold">Categoría *</label>
                    <select class="form-select" v-model.number="form.categoria_id" required>
                        <option v-for="c in categorias" :key="c.id_categoria" :value="c.id_categoria">
                            {{ c.nombre }}
                        </option>
                    </select>
                </div>
                <div class="col-md-5">
                    <label class="form-label fw-semibold">Nombre *</label>
                    <input type="text" class="form-control" v-model.trim="form.nombre" maxlength="150" required />
                </div>
                <div class="col-md-3">
                    <label class="form-label fw-semibold">Precio base ($) *</label>
                    <input type="number" step="0.01" min="0" class="form-control" v-model.number="form.precio_base" required />
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-semibold">Descripción *</label>
                    <textarea class="form-control" rows="2" v-model.trim="form.descripcion" required></textarea>
                </div>
                <div class="col-md-3">
                    <label class="form-label fw-semibold">URL de imagen *</label>
                    <input type="text" class="form-control" v-model.trim="form.imagen_url" placeholder="/images/muebles/mesa_roble_imperial.svg" :required="!archivoImagen" />
                </div>
                <div class="col-md-3">
                    <label class="form-label fw-semibold">O subir imagen (JPG/PNG/WEBP)</label>
                    <input type="file" class="form-control" accept="image/*" @change="onFile" />
                </div>
                <div class="col-12 d-flex justify-content-between align-items-center">
                    <div class="form-check form-switch">
                        <input class="form-check-input" type="checkbox" id="muebleActivo" v-model="form.activo" />
                        <label class="form-check-label" for="muebleActivo">Mueble activo en catálogo</label>
                    </div>
                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-forest">Guardar mueble</button>
                        <button type="button" class="btn btn-outline-secondary" @click="mostrarForm = false">Cancelar</button>
                    </div>
                </div>
            </form>
        </div>

        <div class="card card-carpinteria p-4">
            <DataTableWrapper :data-key="tableKey">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Imagen</th>
                        <th>Nombre</th>
                        <th>Categoría</th>
                        <th>Precio base</th>
                        <th>Diseños</th>
                        <th>Estado</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    <tr v-for="m in muebles" :key="m.id_mueble">
                        <td>{{ m.id_mueble }}</td>
                        <td>
                            <img :src="m.imagen_url || '/images/muebles/mesa.svg'" alt="" style="width: 52px; height: 38px; object-fit: cover; border-radius: 6px;" />
                        </td>
                        <td class="fw-semibold text-wood">{{ m.nombre }}</td>
                        <td><span class="badge badge-wood">{{ m.categoria?.nombre }}</span></td>
                        <td class="fw-semibold">${{ Number(m.precio_base).toLocaleString('es-MX', { minimumFractionDigits: 2 }) }}</td>
                        <td>{{ m.disenos_count }}</td>
                        <td>
                            <span class="badge" :class="m.activo ? 'bg-success' : 'bg-secondary'">
                                {{ m.activo ? 'Activo' : 'Inactivo' }}
                            </span>
                        </td>
                        <td>
                            <button class="btn btn-outline-wood btn-sm me-1" @click="editar(m)">
                                <i class="bi bi-pencil"></i>
                            </button>
                            <button class="btn btn-outline-danger btn-sm" @click="eliminar(m)">
                                <i class="bi bi-trash"></i>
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
import { adminService } from '../../services/carpinteriaService';

const muebles = ref([]);
const categorias = ref([]);
const tableKey = ref(0);
const mostrarForm = ref(false);
const archivoImagen = ref(null);
const form = reactive({
    id_mueble: null,
    categoria_id: 1,
    nombre: '',
    descripcion: '',
    precio_base: 0,
    imagen_url: '',
    activo: true,
});

async function cargar() {
    const [mRes, cRes] = await Promise.all([
        adminService.listarMuebles(),
        adminService.listarCategorias(),
    ]);
    muebles.value = mRes.data || [];
    categorias.value = cRes.data || [];
    tableKey.value++;
}

function abrirNuevo() {
    archivoImagen.value = null;
    Object.assign(form, {
        id_mueble: null,
        categoria_id: categorias.value[0]?.id_categoria || 1,
        nombre: '',
        descripcion: '',
        precio_base: 0,
        imagen_url: '',
        activo: true,
    });
    mostrarForm.value = true;
}

function editar(m) {
    archivoImagen.value = null;
    Object.assign(form, {
        id_mueble: m.id_mueble,
        categoria_id: m.categoria_id,
        nombre: m.nombre,
        descripcion: m.descripcion || '',
        precio_base: Number(m.precio_base),
        imagen_url: m.imagen_url || '',
        activo: Boolean(m.activo),
    });
    mostrarForm.value = true;
}

function onFile(e) {
    archivoImagen.value = e.target.files?.[0] || null;
}

async function guardar() {
    if (
        !form.categoria_id ||
        !form.nombre.trim() ||
        !form.descripcion.trim() ||
        form.precio_base === '' ||
        form.precio_base === null ||
        Number.isNaN(Number(form.precio_base)) ||
        (!form.imagen_url.trim() && !archivoImagen.value)
    ) {
        Swal.fire({
            icon: 'warning',
            title: 'Campos vacíos',
            text: 'Debes llenar todos los campos del mueble (incluyendo descripción e imagen).',
        });
        return;
    }
    try {
        let payload;
        if (archivoImagen.value) {
            payload = new FormData();
            payload.append('categoria_id', String(form.categoria_id));
            payload.append('nombre', form.nombre);
            payload.append('descripcion', form.descripcion || '');
            payload.append('precio_base', String(form.precio_base));
            payload.append('activo', form.activo ? '1' : '0');
            payload.append('imagen', archivoImagen.value);
        } else {
            payload = { ...form };
        }

        if (form.id_mueble) {
            await adminService.actualizarMueble(form.id_mueble, payload);
        } else {
            await adminService.crearMueble(payload);
        }

        mostrarForm.value = false;
        Swal.fire({ icon: 'success', title: 'Mueble guardado', timer: 1300, showConfirmButton: false });
        await cargar();
    } catch (err) {
        Swal.fire({ icon: 'error', title: 'Error', text: err.message });
    }
}

async function eliminar(m) {
    const ok = await Swal.fire({
        title: `¿Eliminar "${m.nombre}"?`,
        text: 'Si tiene diseños relacionados, se desactivará en lugar de eliminarse físicamente.',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#dc3545',
        confirmButtonText: 'Continuar',
    });
    if (!ok.isConfirmed) return;

    try {
        const res = await adminService.eliminarMueble(m.id_mueble);
        Swal.fire({ icon: 'info', title: 'Actualizado', text: res.message });
        await cargar();
    } catch (err) {
        Swal.fire({ icon: 'error', title: 'Error', text: err.message });
    }
}

onMounted(cargar);
</script>
