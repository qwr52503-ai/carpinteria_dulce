<template>
    <div>
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h2 class="text-wood fw-bold mb-1">Dashboard Administrativo</h2>
                <p class="text-muted small mb-0">Estadísticas reales en tiempo real desde la base de datos CARPINTERIA.</p>
            </div>
            <button class="btn btn-outline-wood btn-sm" @click="cargar" :disabled="cargando">
                <i class="bi bi-arrow-clockwise me-1"></i>Actualizar
            </button>
        </div>

        <div v-if="cargando && !resumen" class="text-center py-5">
            <div class="spinner-border text-wood"></div>
        </div>

        <template v-else-if="resumen">
            <!-- 8 Tarjetas KPI obligatorias -->
            <div class="row g-3 mb-4">
                <div class="col-sm-6 col-xl-3" v-for="kpi in kpiCards" :key="kpi.label">
                    <div class="card card-carpinteria p-3 h-100">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <div class="small text-muted">{{ kpi.label }}</div>
                                <div class="fs-3 fw-bold" :class="kpi.color">{{ kpi.value }}</div>
                            </div>
                            <div class="fs-2 opacity-50" :class="kpi.color">
                                <i :class="kpi.icon"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Gráficas Chart.js -->
            <div class="row g-4">
                <div class="col-lg-6">
                    <div class="card card-carpinteria p-4 h-100">
                        <h5 class="font-serif text-wood fw-bold mb-3">Pedidos por Estado</h5>
                        <div style="height: 280px; position: relative;">
                            <canvas ref="chartEstadosRef"></canvas>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="card card-carpinteria p-4 h-100">
                        <h5 class="font-serif text-wood fw-bold mb-3">Ingresos por Método de Pago ($)</h5>
                        <div style="height: 280px; position: relative;">
                            <canvas ref="chartPagosRef"></canvas>
                        </div>
                    </div>
                </div>
                <div class="col-12">
                    <div class="card card-carpinteria p-4">
                        <h5 class="font-serif text-wood fw-bold mb-3">Muebles Activos por Categoría</h5>
                        <div style="height: 260px; position: relative;">
                            <canvas ref="chartCategoriasRef"></canvas>
                        </div>
                    </div>
                </div>
            </div>
        </template>
    </div>
</template>

<script setup>
import { computed, nextTick, onBeforeUnmount, onMounted, ref } from 'vue';
import Chart from 'chart.js/auto';
import { adminService } from '../../services/carpinteriaService';

const resumen = ref(null);
const graficas = ref(null);
const cargando = ref(false);

const chartEstadosRef = ref(null);
const chartPagosRef = ref(null);
const chartCategoriasRef = ref(null);
let charts = [];

const kpiCards = computed(() => {
    if (!resumen.value) return [];
    const r = resumen.value;
    return [
        { label: 'Clientes registrados', value: r.clientes, icon: 'bi bi-people-fill', color: 'text-wood' },
        { label: 'Muebles activos', value: r.muebles_activos, icon: 'bi bi-box-seam-fill', color: 'text-forest' },
        { label: 'Diseños guardados', value: r.disenos_guardados, icon: 'bi bi-rulers', color: 'text-wood' },
        { label: 'Cotizaciones pendientes', value: r.cotizaciones_pendientes, icon: 'bi bi-hourglass-split', color: 'text-warning' },
        { label: 'Pedidos registrados', value: r.pedidos_registrados, icon: 'bi bi-cart-check-fill', color: 'text-primary' },
        { label: 'Pedidos en fabricación', value: r.pedidos_en_fabricacion, icon: 'bi bi-hammer', color: 'text-wood' },
        { label: 'Pedidos entregados', value: r.pedidos_entregados, icon: 'bi bi-check-circle-fill', color: 'text-success' },
        {
            label: 'Ingresos por pagos',
            value: `$${Number(r.ingresos_pagos || 0).toLocaleString('es-MX', { minimumFractionDigits: 2 })}`,
            icon: 'bi bi-cash-coin',
            color: 'text-forest',
        },
    ];
});

function destruirGraficas() {
    charts.forEach((c) => c.destroy());
    charts = [];
}

function renderizarGraficas() {
    destruirGraficas();
    if (!graficas.value) return;

    if (chartEstadosRef.value) {
        const items = graficas.value.pedidos_por_estado || [];
        charts.push(
            new Chart(chartEstadosRef.value, {
                type: 'bar',
                data: {
                    labels: items.map((i) => i.estado),
                    datasets: [
                        {
                            label: 'Pedidos',
                            data: items.map((i) => i.total),
                            backgroundColor: ['#a66e3c', '#c69c6d', '#2e5e4e', '#4a2e1b', '#52796f', '#198754'],
                            borderRadius: 6,
                        },
                    ],
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: { legend: { display: false } },
                    scales: { y: { beginAtZero: true, ticks: { precision: 0 } } },
                },
            })
        );
    }

    if (chartPagosRef.value) {
        const items = graficas.value.ingresos_por_metodo || [];
        charts.push(
            new Chart(chartPagosRef.value, {
                type: 'doughnut',
                data: {
                    labels: items.map((i) => i.metodo),
                    datasets: [
                        {
                            data: items.map((i) => i.total),
                            backgroundColor: ['#2e5e4e', '#7a4b2a', '#c69c6d'],
                        },
                    ],
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                },
            })
        );
    }

    if (chartCategoriasRef.value) {
        const items = graficas.value.muebles_por_categoria || [];
        charts.push(
            new Chart(chartCategoriasRef.value, {
                type: 'bar',
                data: {
                    labels: items.map((i) => i.categoria),
                    datasets: [
                        {
                            label: 'Muebles activos',
                            data: items.map((i) => i.total),
                            backgroundColor: '#7a4b2a',
                            borderRadius: 6,
                        },
                    ],
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: { legend: { display: false } },
                    scales: { y: { beginAtZero: true, ticks: { precision: 0 } } },
                },
            })
        );
    }
}

async function cargar() {
    cargando.value = true;
    try {
        const res = await adminService.dashboard();
        resumen.value = res.data.resumen;
        graficas.value = res.data.graficas;
        await nextTick();
        renderizarGraficas();
    } finally {
        cargando.value = false;
    }
}

onMounted(cargar);
onBeforeUnmount(destruirGraficas);
</script>
