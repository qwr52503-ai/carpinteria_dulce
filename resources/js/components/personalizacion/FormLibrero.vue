<template>
    <div class="row g-3">
        <div class="col-md-4">
            <label class="form-label fw-semibold">Alto (cm) *</label>
            <input type="number" step="0.5" min="10" max="400" class="form-control" v-model.number="modelValue.alto" required />
            <div class="form-text">Entre 10 y 400 cm</div>
        </div>
        <div class="col-md-4">
            <label class="form-label fw-semibold">Ancho (cm) *</label>
            <input type="number" step="0.5" min="10" max="400" class="form-control" v-model.number="modelValue.ancho" required />
            <div class="form-text">Entre 10 y 400 cm</div>
        </div>
        <div class="col-md-4">
            <label class="form-label fw-semibold">Profundidad (cm) *</label>
            <input type="number" step="0.5" min="10" max="400" class="form-control" v-model.number="modelValue.profundidad" required />
            <div class="form-text">Entre 10 y 400 cm</div>
        </div>
        <div class="col-md-4">
            <label class="form-label fw-semibold">Número de estantes *</label>
            <input type="number" min="0" max="20" class="form-control" v-model.number="modelValue.num_estantes" required />
            <div class="form-text">Entre 0 y 20</div>
        </div>
        <div class="col-md-4">
            <label class="form-label fw-semibold">Capacidad de soporte (kg) *</label>
            <input type="number" step="0.5" min="1" max="2000" class="form-control" v-model.number="modelValue.soporte_peso_kg" required />
            <div class="form-text">Peso total en kilogramos</div>
        </div>
        <div class="col-md-4 d-flex align-items-end">
            <div class="form-check form-switch mb-2">
                <input class="form-check-input" type="checkbox" id="libreroFondo" v-model="modelValue.fondo_cerrado" />
                <label class="form-check-label fw-semibold" for="libreroFondo">
                    Fondo cerrado de madera
                </label>
            </div>
        </div>
    </div>
</template>

<script setup>
defineProps({
    modelValue: { type: Object, required: true },
});
</script>
