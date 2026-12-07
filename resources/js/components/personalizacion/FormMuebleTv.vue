<template>
    <div class="row g-3">
        <div class="col-md-4">
            <label class="form-label fw-semibold">Ancho (cm) *</label>
            <input type="number" step="0.5" min="10" max="400" class="form-control" v-model.number="modelValue.ancho" required />
            <div class="form-text">Entre 10 y 400 cm</div>
        </div>
        <div class="col-md-4">
            <label class="form-label fw-semibold">Alto (cm) *</label>
            <input type="number" step="0.5" min="10" max="400" class="form-control" v-model.number="modelValue.alto" required />
            <div class="form-text">Entre 10 y 400 cm</div>
        </div>
        <div class="col-md-4">
            <label class="form-label fw-semibold">Profundidad (cm) *</label>
            <input type="number" step="0.5" min="10" max="400" class="form-control" v-model.number="modelValue.profundidad" required />
            <div class="form-text">Entre 10 y 400 cm</div>
        </div>
        <div class="col-md-4">
            <label class="form-label fw-semibold">Pulgadas de pantalla *</label>
            <input type="number" step="1" min="15" max="150" class="form-control" v-model.number="modelValue.pulgadas_pantalla" required />
            <div class="form-text">Entre 15 y 150 pulgadas</div>
        </div>
        <div class="col-md-4">
            <label class="form-label fw-semibold">Número de compartimentos *</label>
            <input type="number" min="0" max="20" class="form-control" v-model.number="modelValue.num_compartimentos" required />
            <div class="form-text">Entre 0 y 20</div>
        </div>
        <div class="col-md-4">
            <label class="form-label fw-semibold">Número de cajones *</label>
            <input type="number" min="0" max="20" class="form-control" v-model.number="modelValue.num_cajones" required />
            <div class="form-text">Entre 0 y 20</div>
        </div>
    </div>
</template>

<script setup>
defineProps({
    modelValue: { type: Object, required: true },
});
</script>
