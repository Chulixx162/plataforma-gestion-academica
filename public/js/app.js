(() => {
    const { request, getToken, getUser, setSession, clearSession, escapeHtml, formatValidationErrors } = window.AcadiaApi;

    if (!getToken()) {
        window.location.href = '/login';
        return;
    }

    const MENU_ITEMS = [
        { id: 'dashboard', label: 'Dashboard', icon: 'bi-speedometer2', roles: ['administrador', 'coordinador_academico', 'instructor', 'aprendiz', 'director_academico'] },
        { id: 'users', label: 'Usuarios', icon: 'bi-people', roles: ['administrador'] },
        { id: 'apprentices', label: 'Aprendices', icon: 'bi-person-badge', roles: ['administrador', 'coordinador_academico'] },
        { id: 'instructors', label: 'Instructores', icon: 'bi-person-workspace', roles: ['administrador', 'coordinador_academico'] },
        { id: 'programs', label: 'Programas', icon: 'bi-journal-bookmark', roles: ['administrador', 'coordinador_academico', 'director_academico'] },
        { id: 'courses', label: 'Cursos / Fichas', icon: 'bi-collection', roles: ['administrador', 'coordinador_academico', 'director_academico'] },
        { id: 'instructor-courses', label: 'Mis Cursos', icon: 'bi-easel', roles: ['instructor'] },
        { id: 'enrollments', label: 'Matrículas', icon: 'bi-card-checklist', roles: ['administrador', 'coordinador_academico', 'instructor', 'director_academico'] },
        { id: 'my-enrollments', label: 'Mis Calificaciones', icon: 'bi-award', roles: ['aprendiz'] },
        { id: 'evaluations', label: 'Evaluaciones y Notas', icon: 'bi-clipboard-check', roles: ['administrador', 'coordinador_academico', 'instructor'] },
        { id: 'reports', label: 'Reportes e IA', icon: 'bi-robot', roles: ['administrador', 'coordinador_academico', 'director_academico'] },
        { id: 'profile', label: 'Mi Perfil', icon: 'bi-person-circle', roles: ['administrador', 'coordinador_academico', 'instructor', 'aprendiz', 'director_academico'] },
    ];

    let currentUser = getUser();
    let currentSection = 'dashboard';
    let barChart = null;
    let donutChart = null;
    const modalEl = document.getElementById('app-modal');
    const modal = new bootstrap.Modal(modalEl);

    function showAlert(message, type = 'success') {
        const box = document.getElementById('global-alert');
        box.className = `alert alert-${type} alert-dismissible fade show`;
        box.innerHTML = `${escapeHtml(message)} <button type="button" class="btn-close" data-bs-dismiss="alert"></button>`;
        box.classList.remove('d-none');
    }

    function clearAlert() {
        const box = document.getElementById('global-alert');
        box.classList.add('d-none');
    }

    function openModal(title, html) {
        document.getElementById('app-modal-title').textContent = title;
        document.getElementById('app-modal-body').innerHTML = html;
        modal.show();
    }

    function closeModal() {
        modal.hide();
    }

    function renderSidebar() {
        const nav = document.getElementById('sidebar-nav');
        const allowed = MENU_ITEMS.filter((item) => item.roles.includes(currentUser.role));

        nav.innerHTML = allowed.map((item) => `
            <button type="button" class="nav-link ${item.id === currentSection ? 'active' : ''}" data-section="${item.id}">
                <i class="bi ${item.icon}"></i>
                <span>${item.label}</span>
            </button>
        `).join('');

        nav.querySelectorAll('.nav-link').forEach((btn) => {
            btn.addEventListener('click', () => {
                document.getElementById('sidebar').classList.remove('show');
                navigateTo(btn.dataset.section);
            });
        });
    }

    async function navigateTo(section) {
        currentSection = section;
        clearAlert();
        renderSidebar();

        const item = MENU_ITEMS.find((m) => m.id === section);
        document.getElementById('page-title').textContent = item ? item.label : 'Panel Académico';

        const root = document.getElementById('module-root');
        root.innerHTML = `<div class="text-center py-5 text-muted"><div class="spinner-border text-primary mb-2"></div><div>Cargando...</div></div>`;

        try {
            if (section === 'dashboard') {
                await renderDashboard(root);
            } else if (section === 'profile') {
                await renderProfile(root);
            } else if (window.AcadiaModules[section]) {
                await window.AcadiaModules[section](root);
            }
        } catch (err) {
            root.innerHTML = `<div class="alert alert-danger">${escapeHtml(formatValidationErrors(err))}</div>`;
        }
    }

    async function renderDashboard(root) {
        const res = await request('/reports/dashboard');
        const { kpis, course_averages: courseAverages, performance_distribution: dist } = res.data;

        const kpiCards = currentUser.role === 'aprendiz'
            ? [
                { label: 'Cursos matriculados', value: kpis.total_enrollments, cls: '' },
                { label: 'Matrículas activas', value: kpis.active_enrollments, cls: 'kpi-success' },
                { label: 'Promedio acumulado', value: Number(kpis.overall_average).toFixed(2), cls: 'kpi-warning' },
                { label: 'Cursos en riesgo (<3.0)', value: kpis.at_risk_courses, cls: 'kpi-risk' },
            ]
            : [
                { label: 'Programas activos', value: kpis.total_programs, cls: '' },
                { label: 'Cursos / Fichas', value: kpis.total_courses, cls: 'kpi-success' },
                { label: 'Promedio general', value: Number(kpis.overall_average).toFixed(2), cls: 'kpi-warning' },
                { label: 'Aprendices en riesgo', value: kpis.at_risk_count, cls: 'kpi-risk' },
            ];

        root.innerHTML = `
            <div class="row g-3 mb-4">
                ${kpiCards.map((c) => `
                    <div class="col-12 col-sm-6 col-xl-3">
                        <div class="card-acadia kpi-card ${c.cls} p-3 h-100">
                            <div class="text-muted small fw-semibold">${c.label}</div>
                            <div class="kpi-value mt-1">${c.value}</div>
                        </div>
                    </div>
                `).join('')}
            </div>

            <div class="row g-3">
                <div class="col-12 col-lg-7">
                    <div class="card-acadia p-3 h-100">
                        <h2 class="h6 fw-bold mb-3">Promedio por curso</h2>
                        <canvas id="chart-courses" height="140"></canvas>
                    </div>
                </div>
                <div class="col-12 col-lg-5">
                    <div class="card-acadia p-3 h-100">
                        <h2 class="h6 fw-bold mb-3">Distribución de desempeño</h2>
                        <canvas id="chart-distribution" height="140"></canvas>
                    </div>
                </div>
            </div>
        `;

        if (barChart) barChart.destroy();
        if (donutChart) donutChart.destroy();

        const barCtx = document.getElementById('chart-courses');
        barChart = new Chart(barCtx, {
            type: 'bar',
            data: {
                labels: courseAverages.map((c) => c.course_code || c.course_name),
                datasets: [{
                    label: 'Promedio (0.0 - 5.0)',
                    data: courseAverages.map((c) => c.average),
                    backgroundColor: '#2563eb',
                    borderRadius: 6,
                }],
            },
            options: {
                scales: { y: { min: 0, max: 5 } },
                plugins: { legend: { display: false } },
            },
        });

        const donutCtx = document.getElementById('chart-distribution');
        donutChart = new Chart(donutCtx, {
            type: 'doughnut',
            data: {
                labels: ['Óptimo (≥ 4.0)', 'Seguimiento (3.0 - 3.99)', 'En riesgo (< 3.0)'],
                datasets: [{
                    data: [dist.optimo || 0, dist.seguimiento || 0, dist.en_riesgo || 0],
                    backgroundColor: ['#006e2d', '#d97706', '#dc2626'],
                }],
            },
        });
    }

    async function renderProfile(root) {
        const res = await request('/auth/me');
        const u = res.data;
        currentUser = u;
        setSession(getToken(), u);

        root.innerHTML = `
            <div class="row g-4">
                <div class="col-12 col-lg-6">
                    <div class="card-acadia p-4">
                        <h2 class="h6 fw-bold mb-3">Datos de contacto</h2>
                        <form id="profile-form" novalidate>
                            <div class="mb-3">
                                <label class="form-label small fw-semibold">Nombre completo</label>
                                <input type="text" class="form-control" name="name" value="${escapeHtml(u.name)}" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label small fw-semibold">Correo</label>
                                <input type="email" class="form-control" value="${escapeHtml(u.email)}" disabled>
                            </div>
                            <div class="mb-3">
                                <label class="form-label small fw-semibold">Teléfono</label>
                                <input type="text" class="form-control" name="phone" value="${escapeHtml(u.phone || '')}">
                            </div>
                            <div class="mb-3">
                                <label class="form-label small fw-semibold">Dirección</label>
                                <input type="text" class="form-control" name="address" value="${escapeHtml(u.address || '')}">
                            </div>
                            <button type="submit" class="btn btn-primary">Guardar cambios</button>
                        </form>
                    </div>
                </div>
                <div class="col-12 col-lg-6">
                    <div class="card-acadia p-4">
                        <h2 class="h6 fw-bold mb-3">Cambiar contraseña</h2>
                        <form id="password-form" novalidate>
                            <div class="mb-3">
                                <label class="form-label small fw-semibold">Contraseña actual</label>
                                <input type="password" class="form-control" name="current_password" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label small fw-semibold">Nueva contraseña</label>
                                <input type="password" class="form-control" name="password" minlength="8" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label small fw-semibold">Confirmar contraseña</label>
                                <input type="password" class="form-control" name="password_confirmation" minlength="8" required>
                            </div>
                            <button type="submit" class="btn btn-outline-primary">Actualizar contraseña</button>
                        </form>
                    </div>
                </div>
            </div>
        `;

        document.getElementById('profile-form').addEventListener('submit', async (e) => {
            e.preventDefault();
            if (!e.target.checkValidity()) {
                e.target.classList.add('was-validated');
                return;
            }
            const fd = new FormData(e.target);
            try {
                const updated = await request('/auth/profile', {
                    method: 'PUT',
                    body: JSON.stringify(Object.fromEntries(fd.entries())),
                });
                currentUser = updated.data;
                setSession(getToken(), currentUser);
                document.getElementById('user-name-label').textContent = currentUser.name;
                showAlert('Perfil actualizado correctamente.');
            } catch (err) {
                showAlert(formatValidationErrors(err), 'danger');
            }
        });

        document.getElementById('password-form').addEventListener('submit', async (e) => {
            e.preventDefault();
            if (!e.target.checkValidity()) {
                e.target.classList.add('was-validated');
                return;
            }
            const data = Object.fromEntries(new FormData(e.target).entries());
            if (data.password !== data.password_confirmation) {
                showAlert('La confirmación de contraseña no coincide.', 'danger');
                return;
            }
            try {
                await request('/auth/password', {
                    method: 'PUT',
                    body: JSON.stringify(data),
                });
                e.target.reset();
                showAlert('Contraseña actualizada correctamente.');
            } catch (err) {
                showAlert(formatValidationErrors(err), 'danger');
            }
        });
    }

    document.getElementById('open-sidebar').addEventListener('click', () => {
        document.getElementById('sidebar').classList.add('show');
    });
    document.getElementById('close-sidebar').addEventListener('click', () => {
        document.getElementById('sidebar').classList.remove('show');
    });

    document.getElementById('logout-btn').addEventListener('click', async () => {
        try {
            await request('/auth/logout', { method: 'POST' });
        } catch {
            // ignore network errors on logout
        } finally {
            clearSession();
            window.location.href = '/login';
        }
    });

    window.AcadiaApp = {
        getCurrentUser: () => currentUser,
        showAlert,
        openModal,
        closeModal,
        navigateTo,
    };

    (async () => {
        try {
            const me = await request('/auth/me');
            currentUser = me.data;
            setSession(getToken(), currentUser);
            document.getElementById('user-name-label').textContent = currentUser.name;
            document.getElementById('user-role-badge').textContent = currentUser.role.replace('_', ' ');
            await navigateTo('dashboard');
        } catch {
            clearSession();
            window.location.href = '/login';
        }
    })();
})();
