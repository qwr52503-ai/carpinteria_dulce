<template>
    <div class="container-fluid">
        <div class="row">
            <aside class="col-lg-2 col-md-3 admin-sidebar p-3">
                <div class="small text-uppercase opacity-75 fw-semibold px-2 mb-3">
                    Administración
                </div>
                <nav class="nav flex-column">
                    <router-link class="nav-link" to="/admin/dashboard">
                        <i class="bi bi-speedometer2 me-2"></i>Dashboard
                    </router-link>
                    <router-link class="nav-link" to="/admin/categorias">
                        <i class="bi bi-tags me-2"></i>Categorías
                    </router-link>
                    <router-link class="nav-link" to="/admin/muebles">
                        <i class="bi bi-box-seam me-2"></i>Muebles
                    </router-link>
                    <router-link class="nav-link" to="/admin/materiales">
                        <i class="bi bi-tree me-2"></i>Maderas y Acabados
                    </router-link>
                    <router-link class="nav-link" to="/admin/clientes">
                        <i class="bi bi-people me-2"></i>Clientes
                    </router-link>
                    <router-link class="nav-link" to="/admin/cotizaciones">
                        <i class="bi bi-file-earmark-check me-2"></i>Cotizaciones y Diseños
                    </router-link>
                    <router-link class="nav-link" to="/admin/pedidos">
                        <i class="bi bi-truck me-2"></i>Pedidos y Pagos
                    </router-link>
                    <router-link class="nav-link" to="/admin/reportes">
                        <i class="bi bi-file-earmark-bar-graph me-2"></i>Reportes PDF / Excel
                    </router-link>
                </nav>
            </aside>

            <main class="col-lg-10 col-md-9 p-4">
                <router-view />
            </main>
        </div>
    </div>
</template>
