import { defineStore } from 'pinia';
import { catalogoService } from '../services/carpinteriaService';

export const useCatalogoStore = defineStore('catalogo', {
    state: () => ({
        categorias: [],
        muebles: [],
        maderas: [],
        acabados: [],
        cargando: false,
        cargado: false,
    }),

    actions: {
        async cargarBase(forzar = false) {
            if (this.cargado && !forzar) return;
            this.cargando = true;
            try {
                const [catRes, mueRes, madRes, acaRes] = await Promise.all([
                    catalogoService.categorias(),
                    catalogoService.muebles(),
                    catalogoService.maderas(),
                    catalogoService.acabados(),
                ]);
                this.categorias = catRes.data || [];
                this.muebles = mueRes.data || [];
                this.maderas = madRes.data || [];
                this.acabados = acaRes.data || [];
                this.cargado = true;
            } finally {
                this.cargando = false;
            }
        },

        async buscarMuebles(filtros = {}) {
            const res = await catalogoService.muebles(filtros);
            this.muebles = res.data || [];
            return this.muebles;
        },
    },
});
