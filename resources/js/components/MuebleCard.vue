<template>
    <div class="card card-carpinteria hover-lift h-100">
        <div class="mueble-img-wrap">
            <img
                :src="mueble.imagen_url || '/images/muebles/mesa.svg'"
                :alt="mueble.nombre"
                loading="lazy"
            />
        </div>
        <div class="card-body d-flex flex-column">
            <div class="d-flex justify-content-between align-items-center mb-2">
                <span class="badge badge-wood">{{ mueble.categoria?.nombre || 'Mueble' }}</span>
                <span class="fw-bold text-forest fs-5">
                    ${{ formatMoney(mueble.precio_base) }}
                </span>
            </div>
            <h5 class="card-title text-wood fw-bold mb-2">{{ mueble.nombre }}</h5>
            <p class="card-text text-muted small flex-grow-1">
                {{ mueble.descripcion || 'Mueble fabricado artesanalmente en madera seleccionada.' }}
            </p>
            <div class="mt-3 d-grid">
                <router-link
                    class="btn btn-wood"
                    :to="{
                        name: 'personalizar',
                        params: { categoria: mueble.tipo_personalizacion || 'mesa' },
                        query: { mueble_id: mueble.id_mueble }
                    }"
                >
                    <i class="bi bi-sliders me-1"></i>Personalizar y cotizar
                </router-link>
            </div>
        </div>
    </div>
</template>

<script setup>
defineProps({
    mueble: {
        type: Object,
        required: true,
    },
});

function formatMoney(val) {
    return Number(val || 0).toLocaleString('es-MX', {
        minimumFractionDigits: 2,
        maximumFractionDigits: 2,
    });
}
</script>
