import { api } from './api';

export const authService = {
    registrar: (payload) => api.post('/api/usuarios/registrar', payload),
    login: (payload) => api.post('/api/auth/login', payload),
    logout: () => api.post('/api/auth/logout', {}),
    usuarioActual: () => api.get('/api/auth/usuario'),
};

export const catalogoService = {
    categorias: () => api.get('/api/categorias'),
    muebles: (params = {}) => {
        const qs = new URLSearchParams();
        if (params.categoria_id) qs.append('categoria_id', params.categoria_id);
        if (params.buscar) qs.append('buscar', params.buscar);
        const query = qs.toString();
        return api.get(`/api/muebles${query ? `?${query}` : ''}`);
    },
    maderas: () => api.get('/api/maderas'),
    acabados: () => api.get('/api/acabados'),
    estimarCotizacion: (payload) => api.post('/api/cotizaciones/estimar', payload),
};

export const disenoService = {
    listar: () => api.get('/api/disenos'),
    obtener: (id) => api.get(`/api/disenos/${id}`),
    crear: (payload) => api.post('/api/disenos', payload),
    actualizar: (id, payload) => api.put(`/api/disenos/${id}`, payload),
    eliminar: (id) => api.delete(`/api/disenos/${id}`),
};

export const pedidoService = {
    listar: () => api.get('/api/pedidos'),
    crear: (disenoId) => api.post('/api/pedidos', { diseno_id: disenoId }),
    seguimiento: (id) => api.get(`/api/pedidos/${id}/seguimiento`),
    registrarPago: (id, payload) => api.post(`/api/pedidos/${id}/pagos`, payload),
};

export const adminService = {
    dashboard: () => api.get('/api/admin/dashboard'),

    // Categorías
    listarCategorias: () => api.get('/api/admin/categorias'),
    crearCategoria: (payload) => api.post('/api/admin/categorias', payload),
    actualizarCategoria: (id, payload) => api.put(`/api/admin/categorias/${id}`, payload),
    eliminarCategoria: (id) => api.delete(`/api/admin/categorias/${id}`),

    // Muebles
    listarMuebles: () => api.get('/api/admin/muebles'),
    crearMueble: (payload) => api.post('/api/admin/muebles', payload),
    actualizarMueble: (id, payload) =>
        payload instanceof FormData
            ? api.post(`/api/admin/muebles/${id}`, payload)
            : api.put(`/api/admin/muebles/${id}`, payload),
    eliminarMueble: (id) => api.delete(`/api/admin/muebles/${id}`),

    // Maderas
    listarMaderas: () => api.get('/api/admin/maderas'),
    crearMadera: (payload) => api.post('/api/admin/maderas', payload),
    actualizarMadera: (id, payload) => api.put(`/api/admin/maderas/${id}`, payload),
    eliminarMadera: (id) => api.delete(`/api/admin/maderas/${id}`),

    // Acabados
    listarAcabados: () => api.get('/api/admin/acabados'),
    crearAcabado: (payload) => api.post('/api/admin/acabados', payload),
    actualizarAcabado: (id, payload) => api.put(`/api/admin/acabados/${id}`, payload),
    eliminarAcabado: (id) => api.delete(`/api/admin/acabados/${id}`),

    // Clientes
    listarClientes: () => api.get('/api/admin/clientes'),

    // Cotizaciones
    listarCotizaciones: () => api.get('/api/admin/cotizaciones'),
    confirmarCotizacion: (id, payload) => api.put(`/api/admin/cotizaciones/${id}/confirmar`, payload),

    // Pedidos y Pagos
    listarPedidos: () => api.get('/api/admin/pedidos'),
    actualizarEstadoPedido: (id, payload) => api.put(`/api/admin/pedidos/${id}/estado`, payload),
    listarPagosPedido: (id) => api.get(`/api/admin/pedidos/${id}/pagos`),
    registrarPagoPedido: (id, payload) => api.post(`/api/admin/pedidos/${id}/pagos`, payload),

    // Reportes
    consultarReporte: (tipo, filtros = {}) => {
        const qs = new URLSearchParams();
        if (filtros.desde) qs.append('desde', filtros.desde);
        if (filtros.hasta) qs.append('hasta', filtros.hasta);
        if (filtros.estado) qs.append('estado', filtros.estado);
        const query = qs.toString();
        return api.get(`/api/admin/reportes/${tipo}${query ? `?${query}` : ''}`);
    },
    urlExportarReporte: (tipo, formato, filtros = {}) => {
        const qs = new URLSearchParams();
        if (filtros.desde) qs.append('desde', filtros.desde);
        if (filtros.hasta) qs.append('hasta', filtros.hasta);
        if (filtros.estado) qs.append('estado', filtros.estado);
        const query = qs.toString();
        return `/api/admin/reportes/${tipo}/${formato}${query ? `?${query}` : ''}`;
    },
};
