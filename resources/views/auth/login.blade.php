@extends('layouts.app')

@section('title', 'Iniciar sesión — AcadIA')

@section('content')
<div class="login-wrapper d-flex align-items-center justify-content-center p-3">
    <div class="card login-card bg-white p-4 p-md-5" style="max-width: 440px; width: 100%;">
        <div class="text-center mb-4">
            <div class="d-inline-flex align-items-center justify-content-center rounded-3 bg-primary text-white mb-3" style="width: 52px; height: 52px;">
                <i class="bi bi-mortarboard-fill fs-3"></i>
            </div>
            <h1 class="h4 fw-bold mb-1">AcadIA</h1>
            <p class="text-muted small mb-0">Plataforma de Gestión Académica con IA</p>
        </div>

        <div id="login-alert" class="alert alert-danger d-none small" role="alert"></div>

        <form id="login-form" novalidate>
            <div class="mb-3">
                <label for="email" class="form-label fw-semibold small">Correo electrónico</label>
                <input type="email" class="form-control" id="email" name="email" placeholder="usuario@pinto.edu.co" required>
                <div class="invalid-feedback">Ingresa un correo electrónico válido.</div>
            </div>

            <div class="mb-3">
                <label for="password" class="form-label fw-semibold small">Contraseña</label>
                <input type="password" class="form-control" id="password" name="password" placeholder="••••••••" minlength="6" required>
                <div class="invalid-feedback">La contraseña es obligatoria (mínimo 6 caracteres).</div>
            </div>

            <button type="submit" id="login-btn" class="btn btn-primary w-100 py-2 fw-semibold">
                <i class="bi bi-box-arrow-in-right me-1"></i> Iniciar sesión
            </button>
        </form>

        <hr class="my-4">
        <div class="small text-muted">
            <div class="fw-semibold mb-2">Acceso rápido (datos de prueba):</div>
            <div class="d-flex flex-wrap gap-1">
                <button type="button" class="btn btn-outline-secondary btn-sm quick-login" data-email="admin@pinto.edu.co">Administrador</button>
                <button type="button" class="btn btn-outline-secondary btn-sm quick-login" data-email="coordinador@pinto.edu.co">Coordinador</button>
                <button type="button" class="btn btn-outline-secondary btn-sm quick-login" data-email="instructor@pinto.edu.co">Instructor</button>
                <button type="button" class="btn btn-outline-secondary btn-sm quick-login" data-email="director@pinto.edu.co">Director</button>
                <button type="button" class="btn btn-outline-secondary btn-sm quick-login" data-email="aprendiz@pinto.edu.co">Aprendiz</button>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
(() => {
    if (AcadiaApi.getToken()) {
        window.location.href = '/dashboard';
        return;
    }

    const form = document.getElementById('login-form');
    const alertBox = document.getElementById('login-alert');
    const loginBtn = document.getElementById('login-btn');

    document.querySelectorAll('.quick-login').forEach((btn) => {
        btn.addEventListener('click', () => {
            document.getElementById('email').value = btn.dataset.email;
            document.getElementById('password').value = 'Password123!';
        });
    });

    form.addEventListener('submit', async (e) => {
        e.preventDefault();
        alertBox.classList.add('d-none');

        if (!form.checkValidity()) {
            form.classList.add('was-validated');
            return;
        }

        loginBtn.disabled = true;
        loginBtn.innerHTML = '<span class="spinner-border spinner-border-sm me-1"></span> Verificando...';

        try {
            const payload = await AcadiaApi.request('/auth/login', {
                method: 'POST',
                body: JSON.stringify({
                    email: document.getElementById('email').value.trim(),
                    password: document.getElementById('password').value,
                }),
            });

            AcadiaApi.setSession(payload.token, payload.user);
            window.location.href = '/dashboard';
        } catch (err) {
            alertBox.textContent = AcadiaApi.formatValidationErrors(err);
            alertBox.classList.remove('d-none');
        } finally {
            loginBtn.disabled = false;
            loginBtn.innerHTML = '<i class="bi bi-box-arrow-in-right me-1"></i> Iniciar sesión';
        }
    });
})();
</script>
@endpush
