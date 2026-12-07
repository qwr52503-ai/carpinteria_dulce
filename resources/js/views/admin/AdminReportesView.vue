<template>
    <div>
        <h2 class="text-wood fw-bold mb-1">Reportes y Exportación (PDF / Excel)</h2>
        <p class="text-muted small mb-4">Consulta información real desde la base de datos y expórtala en PDF o Excel (.xlsx).</p>

        <div class="card card-carpinteria p-4 mb-4">
            <div class="row g-3 align-items-end">
                <div class="col-md-3">
                    <label class="form-label fw-semibold">Tipo de reporte</label>
                    <select class="form-select" v-model="tipo" @change="consultar">
                        <option value="clientes">Clientes</option>
                        <option value="muebles">Muebles</option>
                        <option value="cotizaciones">Cotizaciones</option>
                        <option value="pedidos">Pedidos</option>
                        <option value="pagos">Pagos e Ingresos</option>
                    </select>
                </div>
                <div class="col-md-2" v-if="usaFechas">
                    <label class="form-label fw-semibold">Desde</label>
                    <input type="date" class="form-control" v-model="filtros.desde" />
                </div>
                <div class="col-md-2" v-if="usaFechas">
                    <label class="form-label fw-semibold">Hasta</label>
                    <input type="date" class="form-control" v-model="filtros.hasta" />
                </div>
                <div class="col-md-5 d-flex flex-wrap gap-2">
                    <button class="btn btn-wood" @click="consultar" :disabled="cargando">
                        <i class="bi bi-search me-1"></i>Consultar
                    </button>
                    <a :href="urlPdf" target="_blank" class="btn btn-danger">
                        <i class="bi bi-file-earmark-pdf me-1"></i>Descargar PDF
                    </a>
                    <a :href="urlExcel" target="_blank" class="btn btn-success">
                        <i class="bi bi-file-earmark-excel me-1"></i>Descargar Excel
                    </a>
                </div>
            </div>
        </div>

        <div v-if="reporte" class="card card-carpinteria p-4">
            <div class="d-flex flex-wrap justify-content-between align-items-center mb-3 gap-2">
                <h5 class="font-serif text-wood fw-bold mb-0">{{ reporte.titulo }}</h5>
                <div class="d-flex flex-wrap gap-2">
                    <span v-for="(val, key) in reporte.resumen" :key="key" class="badge badge-wood fs-6">
                        {{ key }}: {{ val }}
                    </span>
                </div>
            </div>

            <DataTableWrapper :data-key="tableKey">
                <thead>
                    <tr>
                        <th v-for="(col, i) in reporte.columnas" :key="i">{{ col }}</th>
                    </tr>
                </thead>
                <tbody>
                    <tr v-for="(fila, idx) in reporte.filas" :key="idx">
                        <td v-for="(celda, cIdx) in fila" :key="cIdx">{{ celda }}</td>
                    </tr>
                </tbody>
            </DataTableWrapper>
        </div>
    </div>
</template>

<script setup>
import { computed, onMounted, reactive, ref } from 'vue';
import DataTableWrapper from '../../components/DataTableWrapper.vue';
import { adminService } from '../../services/carpinteriaService';

const tipo = ref('pedidos');
const filtros = reactive({ desde: '', hasta: '' });
const reporte = ref(null);
const cargando = ref(false);
const tableKey = ref(0);

const usaFechas = computed(() => ['cotizaciones', 'pedidos', 'pagos'].includes(tipo.value));
const urlPdf = computed(() => adminService.urlExportarReporte(tipo.value, 'pdf', usaFechas.value ? filtros : {}));
const urlExcel = computed(() => adminService.urlExportarReporte(tipo.value, 'excel', usaFechas.value ? filtros : {}));

async function consultar() {
    cargando.value = true;
    try {
        const res = await adminService.consultarReporte(tipo.value, usaFechas.value ? filtros : {});
        reporte.value = res.data;
        tableKey.value++;
    } finally {
        cargando.value = false;
    }
}

onMounted(consultar);
</script>
