<template>
    <div class="row g-3">
        <div class="col-md-4">
            <label class="form-label fw-semibold">Alto del asiento (cm) *</label>
            <input type="number" step="0.5" min="10" max="400" class="form-control" v-model.number="modelValue.alto_asiento" required />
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
        <div class="col-md-6">
            <label class="form-label fw-semibold">Tipo de respaldo *</label>
            <select class="form-select" v-model="modelValue.tipo_respaldo" required>
                <option value="Listones verticales">Listones verticales</option>
                <option value="Curvo ergonómico">Curvo ergonómico</option>
                <option value="Cruzado">Cruzado</option>
                <option value="Sólido alto">Sólido alto</option>
                <option value="Bajo minimalista">Bajo minimalista</option>
            </select>
        </div>
        <div class="col-md-6 d-flex align-items-end">
            <div class="form-check form-switch fs-6 mb-2">
                <input class="form-check-input" type="checkbox" id="sillaAcojinado" v-model="modelValue.asiento_acojinado" />
                <label class="form-check-label fw-semibold" for="sillaAcojinado">
                    Incluir asiento acojinado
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
