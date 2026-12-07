<template>
    <div class="container py-5">
        <div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-3">
            <div>
                <h1 class="text-wood fw-bold mb-1">Catálogo de Muebles</h1>
                <p class="text-muted mb-0">Selecciona un mueble base para personalizarlo o diseña uno desde cero.</p>
            </div>
            <router-link to="/personalizar" class="btn btn-forest">
                <i class="bi bi-sliders me-2"></i>Diseñar desde cero
            </router-link>
        </div>

        <!-- Filtros AJAX -->
        <div class="card card-carpinteria p-3 mb-4">
            <div class="row g-3 align-items-end">
                <div class="col-md-5">
                    <label class="form-label small fw-semibold text-wood">Buscar mueble</label>
                    <div class="input-group">
                        <span class="input-group-text bg-beige"><i class="bi bi-search"></i></span>
                        <input
                            type="text"
                            class="form-control"
                            placeholder="Ej. Roble, comedor, escritorio..."
                            v-model="filtros.buscar"
                            @input="filtrar"
                        />
                    </div>
                </div>
                <div class="col-md-5">
                    <label class="form-label small fw-semibold text-wood">Categoría</label>
                    <select class="form-select" v-model="filtros.categoria_id" @change="filtrar">
                        <option value="">Todas las categorías ({{ catalogo.categorias.length }})</option>
                        <option
                            v-for="cat in catalogo.categorias"
                            :key="cat.id_categoria"
                            :value="cat.id_categoria"
                        >
                            {{ cat.nombre }}
                        </option>
                    </select>
                </div>
                <div class="col-md-2 d-grid">
                    <button class="btn btn-outline-wood" @click="limpiarFiltros">
                        <i class="bi bi-arrow-counterclockwise me-1"></i>Limpiar
                    </button>
                </div>
            </div>
        </div>

        <div v-if="cargando" class="text-center py-5">
            <div class="spinner-border text-wood"></div>
            <p class="text-muted mt-2">Cargando catálogo...</p>
        </div>

        <div v-else-if="muebles.length === 0" class="alert alert-light border text-center py-5">
            <i class="bi bi-search fs-1 text-muted d-block mb-2"></i>
            <h5 class="text-wood">No encontramos muebles con esos filtros</h5>
            <p class="text-muted mb-3">Puedes limpiar los filtros o crear un diseño totalmente personalizado.</p>
            <router-link to="/personalizar" class="btn btn-wood">Ir al personalizador</router-link>
        </div>

        <div v-else class="row g-4">
            <div v-for="m in muebles" :key="m.id_mueble" class="col-sm-6 col-lg-4 col-xl-3">
                <MuebleCard :mueble="m" />
            </div>
        </div>
    </div>
</template>

<script setup>
import { onMounted, reactive, ref } from 'vue';
import MuebleCard from '../components/MuebleCard.vue';
import { catalogoService } from '../services/carpinteriaService';
import { useCatalogoStore } from '../stores/catalogoStore';

const catalogo = useCatalogoStore();
const muebles = ref([]);
const cargando = ref(false);
const filtros = reactive({
    buscar: '',
    categoria_id: '',
});

let timer = null;

async function cargarMuebles() {
    cargando.value = true;
    try {
        const res = await catalogoService.muebles(filtros);
        muebles.value = res.data || [];
    } finally {
        cargando.value = false;
    }
}

function filtrar() {
    clearTimeout(timer);
    timer = setTimeout(cargarMuebles, 250);
}

function limpiarFiltros() {
    filtros.buscar = '';
    filtros.categoria_id = '';
    cargarMuebles();
}

onMounted(async () => {
    await catalogo.cargarBase();
    await cargarMuebles();
});
</script>
