<template>
    <div class="row g-3">
        <div class="col-md-6">
            <label class="form-label fw-semibold">Largo de mesa (cm) *</label>
            <input type="number" step="0.5" min="10" max="400" class="form-control" v-model.number="modelValue.largo_mesa" required />
            <div class="form-text">Entre 10 y 400 cm (se usa altura estándar de 75 cm para cálculo de volumen)</div>
        </div>
        <div class="col-md-6">
            <label class="form-label fw-semibold">Ancho de mesa (cm) *</label>
            <input type="number" step="0.5" min="10" max="400" class="form-control" v-model.number="modelValue.ancho_mesa" required />
            <div class="form-text">Entre 10 y 400 cm</div>
        </div>
        <div class="col-md-6">
            <label class="form-label fw-semibold">Número de sillas incluidas *</label>
            <input type="number" min="0" max="20" class="form-control" v-model.number="modelValue.num_sillas_incluidas" required />
            <div class="form-text">Entre 0 y 20</div>
        </div>
        <div class="col-md-6">
            <label class="form-label fw-semibold">Tipo de cabecera *</label>
            <select class="form-select" v-model="modelValue.tipo_cabecera" required>
                <option value="Sillón con descansabrazos">Sillón con descansabrazos</option>
                <option value="Silla alta tapizada">Silla alta tapizada</option>
                <option value="Silla clásica igual al juego">Silla clásica igual al juego</option>
                <option value="Banca cabecera">Banca cabecera</option>
            </select>
        </div>
    </div>
</template>

<script setup>
defineProps({
    modelValue: { type: Object, required: true },
});
</script>
