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
            <label class="form-label fw-semibold">Forma de cubierta *</label>
            <select class="form-select" v-model="modelValue.forma_cubierta" required>
                <option value="Rectangular">Rectangular</option>
                <option value="Cuadrada">Cuadrada</option>
                <option value="Redonda">Redonda</option>
                <option value="Ovalada">Ovalada</option>
            </select>
        </div>
        <div class="col-md-4">
            <label class="form-label fw-semibold">Tipo de patas *</label>
            <select class="form-select" v-model="modelValue.tipo_patas" required>
                <option value="Rectas clásicas">Rectas clásicas</option>
                <option value="Torneadas">Torneadas</option>
                <option value="Caballete">Caballete</option>
                <option value="Pedestal central">Pedestal central</option>
                <option value="En X">En X</option>
            </select>
        </div>
        <div class="col-md-4">
            <label class="form-label fw-semibold">Número de personas *</label>
            <input type="number" min="0" max="20" class="form-control" v-model.number="modelValue.num_personas" required />
            <div class="form-text">Entero entre 0 y 20</div>
        </div>
    </div>
</template>

<script setup>
defineProps({
    modelValue: { type: Object, required: true },
});
</script>
