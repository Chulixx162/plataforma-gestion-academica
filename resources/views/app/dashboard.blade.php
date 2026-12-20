@extends('layouts.app')

@section('title', 'Panel Académico — AcadIA')

@section('content')
<div class="app-shell">
    <aside id="sidebar" class="sidebar">
        <div class="brand d-flex align-items-center justify-content-between">
            <div class="d-flex align-items-center gap-2">
                <span class="rounded-2 bg-primary d-inline-flex align-items-center justify-content-center" style="width: 34px; height: 34px;">
                    <i class="bi bi-mortarboard-fill text-white"></i>
                </span>
                <div>
                    <div class="fw-bold lh-1">AcadIA</div>
                    <small class="text-secondary" style="font-size: 0.72rem;">Gestión Académica</small>
                </div>
            </div>
            <button type="button" id="close-sidebar" class="btn btn-sm btn-outline-light d-lg-none">
                <i class="bi bi-x-lg"></i>
            </button>
        </div>

        <nav id="sidebar-nav" class="py-3 flex-grow-1"></nav>

        <div class="p-3 border-top border-secondary border-opacity-25">
            <button type="button" id="logout-btn" class="btn btn-outline-light btn-sm w-100">
                <i class="bi bi-box-arrow-left me-1"></i> Cerrar sesión
            </button>
        </div>
    </aside>

    <div class="main-area">
        <header class="topbar d-flex align-items-center justify-content-between gap-3">
            <div class="d-flex align-items-center gap-2">
                <button type="button" id="open-sidebar" class="btn btn-outline-secondary btn-sm d-lg-none">
                    <i class="bi bi-list"></i>
                </button>
                <h1 id="page-title" class="h5 fw-bold mb-0">Panel Académico</h1>
            </div>
            <div class="d-flex align-items-center gap-2">
                <span id="user-role-badge" class="badge text-bg-primary text-uppercase"></span>
                <span id="user-name-label" class="small fw-semibold"></span>
            </div>
        </header>

        <main class="content-area">
            <div id="global-alert" class="alert d-none" role="alert"></div>
            <div id="module-root">
                <div class="text-center py-5 text-muted">
                    <div class="spinner-border text-primary mb-2"></div>
                    <div>Cargando módulo...</div>
                </div>
            </div>
        </main>
    </div>
</div>

<!-- Modal reutilizable para formularios CRUD -->
<div class="modal fade" id="app-modal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header">
                <h5 id="app-modal-title" class="modal-title fw-bold">Formulario</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
            </div>
            <div id="app-modal-body" class="modal-body"></div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="/js/modules.js"></script>
<script src="/js/app.js"></script>
@endpush
