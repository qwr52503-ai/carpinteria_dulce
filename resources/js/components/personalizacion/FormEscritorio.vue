<template>
    <div class="row g-3">
        <div class="col-md-4">
            <label class="form-label fw-semibold">Largo (cm) *</label>
            <input type="number" step="0.5" min="10" max="400" class="form-control" v-model.number="modelValue.largo" required />
            <div class="form-text">Entre 10 y 400 cm</div>
        </div>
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
            <label class="form-label fw-semibold">Número de cajones *</label>
            <input type="number" min="0" max="20" class="form-control" v-model.number="modelValue.num_cajones" required />
            <div class="form-text">Entre 0 y 20</div>
        </div>
        <div class="col-md-4 d-flex align-items-end">
            <div class="form-check form-switch mb-2">
                <input class="form-check-input" type="checkbox" id="deskPasacables" v-model="modelValue.pasacables" />
                <label class="form-check-label fw-semibold" for="deskPasacables">
                    Incluir pasacables
                </label>
            </div>
        </div>
        <div class="col-md-4 d-flex align-items-end">
            <div class="form-check form-switch mb-2">
                <input class="form-check-input" type="checkbox" id="deskTeclado" v-model="modelValue.portateclado_extraible" />
                <label class="form-check-label fw-semibold" for="deskTeclado">
                    Portateclado extraíble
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
