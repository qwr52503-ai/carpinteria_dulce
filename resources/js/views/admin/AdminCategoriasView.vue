<template>
    <div>
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2 class="text-wood fw-bold mb-0">Administración de Categorías</h2>
            <button class="btn btn-wood" @click="abrirNuevo">
                <i class="bi bi-plus-lg me-1"></i>Nueva categoría
            </button>
        </div>

        <!-- Formulario inline / tarjeta -->
        <div v-if="mostrarForm" class="card card-carpinteria p-4 mb-4">
            <h5 class="text-wood fw-bold mb-3">{{ form.id_categoria ? 'Editar categoría' : 'Nueva categoría' }}</h5>
            <form @submit.prevent="guardar" class="row g-3">
                <div class="col-md-4">
                    <label class="form-label fw-semibold">Nombre *</label>
                    <input type="text" class="form-control" v-model.trim="form.nombre" maxlength="100" required />
                </div>
                <div class="col-md-5">
                    <label class="form-label fw-semibold">Descripción *</label>
                    <input type="text" class="form-control" v-model.trim="form.descripcion" required />
                </div>
                <div class="col-md-3 d-flex align-items-end">
                    <div class="form-check form-switch mb-2">
                        <input class="form-check-input" type="checkbox" id="catActiva" v-model="form.activo" />
                        <label class="form-check-label" for="catActiva">Activa</label>
                    </div>
                </div>
                <div class="col-12 d-flex gap-2">
                    <button type="submit" class="btn btn-forest">Guardar</button>
                    <button type="button" class="btn btn-outline-secondary" @click="mostrarForm = false">Cancelar</button>
                </div>
            </form>
        </div>

        <div class="card card-carpinteria p-4">
            <DataTableWrapper :data-key="tableKey">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Nombre</th>
                        <th>Descripción</th>
                        <th>Muebles</th>
                        <th>Estado</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    <tr v-for="c in categorias" :key="c.id_categoria">
                        <td>{{ c.id_categoria }}</td>
                        <td class="fw-semibold text-wood">{{ c.nombre }}</td>
                        <td class="small">{{ c.descripcion || '-' }}</td>
                        <td><span class="badge badge-wood">{{ c.muebles_count }}</span></td>
                        <td>
                            <span class="badge" :class="c.activo ? 'bg-success' : 'bg-secondary'">
                                {{ c.activo ? 'Activa' : 'Inactiva' }}
                            </span>
                        </td>
                        <td>
                            <button class="btn btn-outline-wood btn-sm me-1" @click="editar(c)">
                                <i class="bi bi-pencil"></i>
                            </button>
                            <button class="btn btn-outline-danger btn-sm" @click="eliminar(c)">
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

const categorias = ref([]);
const tableKey = ref(0);
const mostrarForm = ref(false);
const form = reactive({ id_categoria: null, nombre: '', descripcion: '', activo: true });

async function cargar() {
    const res = await adminService.listarCategorias();
    categorias.value = res.data || [];
    tableKey.value++;
}

function abrirNuevo() {
    Object.assign(form, { id_categoria: null, nombre: '', descripcion: '', activo: true });
    mostrarForm.value = true;
}

function editar(c) {
    Object.assign(form, {
        id_categoria: c.id_categoria,
        nombre: c.nombre,
        descripcion: c.descripcion || '',
        activo: Boolean(c.activo),
    });
    mostrarForm.value = true;
}

async function guardar() {
    if (!form.nombre.trim() || !form.descripcion.trim()) {
        Swal.fire({ icon: 'warning', title: 'Campos vacíos', text: 'Todos los campos son obligatorios.' });
        return;
    }
    try {
        if (form.id_categoria) {
            await adminService.actualizarCategoria(form.id_categoria, form);
        } else {
            await adminService.crearCategoria(form);
        }
        mostrarForm.value = false;
        Swal.fire({ icon: 'success', title: 'Guardado', timer: 1300, showConfirmButton: false });
        await cargar();
    } catch (err) {
        Swal.fire({ icon: 'error', title: 'Error', text: err.message });
    }
}

async function eliminar(c) {
    const ok = await Swal.fire({
        title: `¿Eliminar o desactivar "${c.nombre}"?`,
        text: 'Si tiene muebles asociados se desactivará automáticamente para proteger la integridad.',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#dc3545',
        confirmButtonText: 'Continuar',
    });
    if (!ok.isConfirmed) return;

    try {
        const res = await adminService.eliminarCategoria(c.id_categoria);
        Swal.fire({ icon: 'info', title: 'Listo', text: res.message });
        await cargar();
    } catch (err) {
        Swal.fire({ icon: 'error', title: 'Error', text: err.message });
    }
}

onMounted(cargar);
</script>
