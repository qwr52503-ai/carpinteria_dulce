<template>
    <div v-if="datos" class="d-flex flex-wrap gap-2">
        <span
            v-for="(item, idx) in etiquetas"
            :key="idx"
            class="badge bg-beige text-wood border"
        >
            <strong>{{ item.label }}:</strong> {{ item.value }}
        </span>
    </div>
    <span v-else class="text-muted small">Sin especificaciones registradas</span>
</template>

<script setup>
import { computed } from 'vue';

const props = defineProps({
    datos: {
        type: Object,
        default: null,
    },
});

const LABELS = {
    largo: ['Largo', ' cm'],
    ancho: ['Ancho', ' cm'],
    alto: ['Alto', ' cm'],
    profundidad: ['Profundidad', ' cm'],
    alto_asiento: ['Alto asiento', ' cm'],
    largo_mesa: ['Largo mesa', ' cm'],
    ancho_mesa: ['Ancho mesa', ' cm'],
    forma_cubierta: ['Cubierta', ''],
    tipo_patas: ['Patas', ''],
    num_personas: ['Personas', ''],
    tipo_respaldo: ['Respaldo', ''],
    asiento_acojinado: ['Acojinado', 'bool'],
    num_puertas: ['Puertas', ''],
    num_cajones: ['Cajones', ''],
    num_repisas: ['Repisas', ''],
    espacio_colgar: ['Espacio colgar', 'bool'],
    pasacables: ['Pasacables', 'bool'],
    portateclado_extraible: ['Portateclado', 'bool'],
    num_estantes: ['Estantes', ''],
    fondo_cerrado: ['Fondo cerrado', 'bool'],
    soporte_peso_kg: ['Soporte', ' kg'],
    num_secciones: ['Secciones', ''],
    num_maleteros: ['Maleteros', ''],
    puertas_corredizas: ['Corredizas', 'bool'],
    num_sillas_incluidas: ['Sillas', ''],
    tipo_cabecera: ['Cabecera', ''],
    pulgadas_pantalla: ['Pantalla', '"'],
    num_compartimentos: ['Compartimentos', ''],
};

const etiquetas = computed(() => {
    if (!props.datos) return [];
    const list = [];
    for (const [key, val] of Object.entries(props.datos)) {
        if (!LABELS[key] || val === null || val === undefined) continue;
        const [label, suffix] = LABELS[key];
        const formatted = suffix === 'bool' ? (val ? 'Sí' : 'No') : `${val}${suffix}`;
        list.push({ label, value: formatted });
    }
    return list;
});
</script>
