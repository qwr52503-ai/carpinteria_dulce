<template>
    <div>
        <!-- Hero principal -->
        <section class="hero-carpinteria py-5">
            <div class="container py-lg-4 position-relative" style="z-index: 1;">
                <div class="row align-items-center g-4">
                    <div class="col-lg-7">
                        <span class="badge bg-warning text-dark fw-semibold px-3 py-2 mb-3">
                            <i class="bi bi-award me-1"></i>Carpintería Artesanal a la Medida
                        </span>
                        <h1 class="display-4 fw-bold mb-3">
                            Muebles de madera diseñados exactamente para tu espacio
                        </h1>
                        <p class="lead opacity-90 mb-4">
                            Elige entre 8 categorías de muebles, personaliza dimensiones, madera y acabado,
                            calcula tu cotización estimada al instante y da seguimiento en línea a tu pedido.
                        </p>
                        <div class="d-flex flex-wrap gap-3">
                            <router-link to="/catalogo" class="btn btn-warning btn-lg fw-semibold text-dark px-4">
                                <i class="bi bi-grid-fill me-2"></i>Explorar catálogo
                            </router-link>
                            <router-link to="/personalizar" class="btn btn-outline-light btn-lg px-4">
                                <i class="bi bi-sliders me-2"></i>Cotizar a medida
                            </router-link>
                        </div>
                    </div>
                    <div class="col-lg-5">
                        <div class="card card-carpinteria text-dark p-4">
                            <h5 class="font-serif text-wood fw-bold mb-3">
                                <i class="bi bi-compass me-2 text-forest"></i>¿Cómo funciona?
                            </h5>
                            <ol class="list-unstyled mb-0 d-flex flex-column gap-3 small">
                                <li class="d-flex gap-3">
                                    <span class="badge rounded-pill bg-success align-self-start">1</span>
                                    <div><strong>Explora o elige categoría:</strong> Mesas, sillas, roperos, escritorios, libreros, closets, comedores o muebles para TV.</div>
                                </li>
                                <li class="d-flex gap-3">
                                    <span class="badge rounded-pill bg-success align-self-start">2</span>
                                    <div><strong>Personaliza y cotiza:</strong> Define medidas en cm, tipo de madera y acabado. El servidor calcula la estimación.</div>
                                </li>
                                <li class="d-flex gap-3">
                                    <span class="badge rounded-pill bg-success align-self-start">3</span>
                                    <div><strong>Guarda tu diseño y haz tu pedido:</strong> Inicia sesión, solicita fabricación y consulta avances y pagos en tiempo real.</div>
                                </li>
                            </ol>
                            <div v-if="!auth.isAuthenticated" class="mt-4 pt-3 border-top d-flex gap-2">
                                <router-link to="/login" class="btn btn-wood btn-sm flex-fill">Iniciar sesión</router-link>
                                <router-link to="/registro" class="btn btn-outline-wood btn-sm flex-fill">Crear cuenta</router-link>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Categorías de personalización -->
        <section class="py-5 bg-beige">
            <div class="container">
                <div class="text-center mb-4">
                    <h2 class="text-wood fw-bold">8 Categorías Personalizables</h2>
                    <p class="text-muted mb-0">Cada tipo de mueble cuenta con su propio formulario de medidas y características.</p>
                </div>
                <div class="row g-3">
                    <div
                        v-for="cat in catalogo.categorias"
                        :key="cat.id_categoria"
                        class="col-6 col-md-4 col-lg-3"
                    >
                        <router-link
                            :to="{ name: 'personalizar', params: { categoria: cat.tipo_personalizacion || 'mesa' } }"
                            class="text-decoration-none"
                        >
                            <div class="card card-carpinteria hover-lift h-100 p-3 text-center">
                                <div class="fs-2 text-wood mb-2">
                                    <i :class="iconoCategoria(cat.tipo_personalizacion)"></i>
                                </div>
                                <h6 class="fw-bold text-wood mb-1">{{ cat.nombre }}</h6>
                                <small class="text-muted">{{ cat.muebles_count ?? 0 }} modelo(s) base</small>
                            </div>
                        </router-link>
                    </div>
                </div>
            </div>
        </section>

        <!-- Catálogo destacado -->
        <section class="py-5">
            <div class="container">
                <div class="d-flex flex-wrap justify-content-between align-items-end mb-4 gap-2">
                    <div>
                        <h2 class="text-wood fw-bold mb-1">Catálogo Destacado</h2>
                        <p class="text-muted mb-0">Muebles activos directamente desde nuestra base de datos.</p>
                    </div>
                    <router-link to="/catalogo" class="btn btn-outline-wood">
                        Ver todo el catálogo <i class="bi bi-arrow-right ms-1"></i>
                    </router-link>
                </div>

                <div v-if="catalogo.cargando" class="text-center py-5">
                    <div class="spinner-border text-wood" role="status"></div>
                </div>

                <div v-else-if="catalogo.muebles.length === 0" class="alert alert-warning">
                    Aún no hay muebles activos registrados en el catálogo.
                </div>

                <div v-else class="row g-4">
                    <div
                        v-for="mueble in catalogo.muebles.slice(0, 8)"
                        :key="mueble.id_mueble"
                        class="col-sm-6 col-lg-3"
                    >
                        <MuebleCard :mueble="mueble" />
                    </div>
                </div>
            </div>
        </section>

        <!-- Maderas y Acabados -->
        <section class="py-5 bg-beige">
            <div class="container">
                <div class="row g-4">
                    <div class="col-lg-6">
                        <div class="card card-carpinteria p-4 h-100">
                            <h4 class="font-serif text-wood fw-bold mb-3">
                                <i class="bi bi-tree me-2 text-forest"></i>Maderas Disponibles
                            </h4>
                            <div class="list-group list-group-flush">
                                <div
                                    v-for="m in catalogo.maderas"
                                    :key="m.id_madera"
                                    class="list-group-item px-0 d-flex justify-content-between align-items-center"
                                >
                                    <div>
                                        <div class="fw-semibold text-wood">{{ m.tipo_madera }}</div>
                                        <small class="text-muted">{{ m.descripcion }}</small>
                                    </div>
                                    <span class="badge badge-wood fs-6">${{ formatMoney(m.costo_m3) }}/m³</span>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-6">
                        <div class="card card-carpinteria p-4 h-100">
                            <h4 class="font-serif text-wood fw-bold mb-3">
                                <i class="bi bi-brush me-2 text-forest"></i>Acabados Artesanales
                            </h4>
                            <div class="list-group list-group-flush">
                                <div
                                    v-for="a in catalogo.acabados"
                                    :key="a.id_acabado"
                                    class="list-group-item px-0 d-flex justify-content-between align-items-center"
                                >
                                    <div>
                                        <div class="fw-semibold text-wood">{{ a.tipo_acabado }}</div>
                                        <small class="text-muted">{{ a.descripcion }}</small>
                                    </div>
                                    <span class="badge bg-success-subtle text-success border border-success-subtle fs-6">
                                        +${{ formatMoney(a.costo_adicional) }}
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </div>
</template>

<script setup>
import { onMounted } from 'vue';
import MuebleCard from '../components/MuebleCard.vue';
import { useAuthStore } from '../stores/authStore';
import { useCatalogoStore } from '../stores/catalogoStore';

const auth = useAuthStore();
const catalogo = useCatalogoStore();

onMounted(() => {
    catalogo.cargarBase();
});

function iconoCategoria(tipo) {
    const map = {
        mesa: 'bi bi-table',
        silla: 'bi bi-person-workspace',
        ropero: 'bi bi-door-closed',
        escritorio: 'bi bi-laptop',
        librero: 'bi bi-bookshelf',
        closet: 'bi bi-columns-gap',
        comedor: 'bi bi-people',
        mueble_tv: 'bi bi-tv',
    };
    return map[tipo] || 'bi bi-box';
}

function formatMoney(val) {
    return Number(val || 0).toLocaleString('es-MX', {
        minimumFractionDigits: 2,
        maximumFractionDigits: 2,
    });
}
</script>
