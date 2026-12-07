<template>
    <div :key="dataKey" v-memo="[dataKey]" class="table-responsive">
        <table ref="tableRef" class="table table-hover align-middle w-100">
            <slot />
        </table>
    </div>
</template>

<script setup>
import { nextTick, onBeforeUnmount, onMounted, ref, watch } from 'vue';
import DataTable from 'datatables.net-bs5';

const props = defineProps({
    dataKey: {
        type: [String, Number],
        default: 0,
    },
    pageLength: {
        type: Number,
        default: 10,
    },
});

const tableRef = ref(null);
let dtInstance = null;

function destroyTable() {
    if (dtInstance) {
        try {
            dtInstance.destroy();
        } catch {
            // El nodo ya fue desmontado por Vue
        }
        dtInstance = null;
    }
}

async function initTable() {
    destroyTable();
    if (!props.dataKey) return;
    await nextTick();
    if (!tableRef.value) return;

    dtInstance = new DataTable(tableRef.value, {
        pageLength: props.pageLength,
        lengthMenu: [5, 10, 25, 50],
        order: [],
        language: {
            search: 'Buscar:',
            lengthMenu: 'Mostrar _MENU_ registros',
            info: 'Mostrando _START_ a _END_ de _TOTAL_ registros',
            infoEmpty: 'Mostrando 0 registros',
            infoFiltered: '(filtrado de _MAX_ registros totales)',
            zeroRecords: 'No se encontraron coincidencias',
            emptyTable: 'No hay registros disponibles',
            paginate: {
                first: 'Primero',
                last: 'Último',
                next: 'Siguiente',
                previous: 'Anterior',
            },
        },
    });
}

onMounted(() => {
    if (props.dataKey) {
        initTable();
    }
});

watch(
    () => props.dataKey,
    () => {
        destroyTable();
    },
    { flush: 'pre' }
);

watch(
    () => props.dataKey,
    () => {
        initTable();
    },
    { flush: 'post' }
);

onBeforeUnmount(() => {
    destroyTable();
});
</script>
