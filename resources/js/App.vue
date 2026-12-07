<template>
    <div class="d-flex flex-column min-vh-100">
        <Navbar />
        <main class="flex-grow-1">
            <router-view />
        </main>
        <Footer />
    </div>
</template>

<script setup>
import { onMounted } from 'vue';
import Navbar from './components/Navbar.vue';
import Footer from './components/Footer.vue';
import { useAuthStore } from './stores/authStore';

const auth = useAuthStore();

onMounted(() => {
    if (!auth.inicializado) {
        auth.cargarUsuario();
    }
});
</script>
