<template>
    <div class="stepper-track">
        <div
            v-for="(estado, index) in estados"
            :key="estado.id_estado_pedido"
            class="stepper-item"
            :class="{
                completed: index < currentIndex,
                active: index === currentIndex,
            }"
        >
            <div class="fw-bold small mb-1">
                <i v-if="index < currentIndex" class="bi bi-check-circle-fill me-1"></i>
                <i v-else-if="index === currentIndex" class="bi bi-hammer me-1"></i>
                <i v-else class="bi bi-circle me-1 opacity-50"></i>
                {{ index + 1 }}. {{ estado.nombre_estado }}
            </div>
            <div class="opacity-75" style="font-size: 0.72rem;">
                {{ estado.descripcion }}
            </div>
        </div>
    </div>
</template>

<script setup>
import { computed } from 'vue';

const props = defineProps({
    estados: {
        type: Array,
        default: () => [],
    },
    estadoActualId: {
        type: Number,
        required: true,
    },
});

const currentIndex = computed(() =>
    props.estados.findIndex((e) => Number(e.id_estado_pedido) === Number(props.estadoActualId))
);
</script>
