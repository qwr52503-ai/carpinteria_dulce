<template>
    <div>
        <h2 class="text-wood fw-bold mb-1">Clientes Registrados</h2>
        <p class="text-muted small mb-4">Listado de clientes con sus datos de contacto, diseños y pedidos.</p>

        <div class="card card-carpinteria p-4">
            <DataTableWrapper :data-key="tableKey">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Nombre</th>
                        <th>Correo</th>
                        <th>Teléfono</th>
                        <th>Ciudad / Dirección</th>
                        <th>Diseños</th>
                        <th>Pedidos</th>
                        <th>Registro</th>
                    </tr>
                </thead>
                <tbody>
                    <tr v-for="c in clientes" :key="c.id_cliente">
                        <td>{{ c.id_cliente }}</td>
                        <td class="fw-semibold text-wood">{{ c.usuario?.nombre }} {{ c.usuario?.apellidos }}</td>
                        <td>{{ c.usuario?.correo }}</td>
                        <td>{{ c.telefono }}</td>
                        <td class="small">
                            <div>{{ c.ciudad || '-' }}</div>
                            <span class="text-muted">{{ c.direccion || '' }}</span>
                        </td>
                        <td><span class="badge badge-wood">{{ c.disenos_count }}</span></td>
                        <td><span class="badge bg-success">{{ c.pedidos_count }}</span></td>
                        <td class="small">{{ formatFecha(c.usuario?.fecha_registro) }}</td>
                    </tr>
                </tbody>
            </DataTableWrapper>
        </div>
    </div>
</template>

<script setup>
import { onMounted, ref } from 'vue';
import DataTableWrapper from '../../components/DataTableWrapper.vue';
import { adminService } from '../../services/carpinteriaService';

const clientes = ref([]);
const tableKey = ref(0);

async function cargar() {
    const res = await adminService.listarClientes();
    clientes.value = res.data || [];
    tableKey.value++;
}

function formatFecha(f) {
    return f ? new Date(f).toLocaleDateString('es-MX') : '-';
}

onMounted(cargar);
</script>
