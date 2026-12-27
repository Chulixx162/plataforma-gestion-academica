(() => {
    const { request, escapeHtml, formatValidationErrors } = window.AcadiaApi;
    const app = () => window.AcadiaApp;

    function statusBadge(status) {
        const ok = ['activo', 'activa', 'aprobada', true].includes(status);
        return `<span class="badge ${ok ? 'badge-ok' : 'text-bg-secondary'}">${escapeHtml(String(status))}</span>`;
    }

    function bindModalForm(formId, onSubmit) {
        const form = document.getElementById(formId);
        form.addEventListener('submit', async (e) => {
            e.preventDefault();
            if (!form.checkValidity()) {
                form.classList.add('was-validated');
                return;
            }
            const submitBtn = form.querySelector('button[type="submit"]');
            const originalHtml = submitBtn ? submitBtn.innerHTML : '';
            if (submitBtn) {
                submitBtn.disabled = true;
                submitBtn.innerHTML = '<span class="spinner-border spinner-border-sm me-1"></span> Guardando...';
            }
            try {
                await onSubmit(Object.fromEntries(new FormData(form).entries()), form);
                app().closeModal();
            } catch (err) {
                const errBox = document.getElementById('modal-error');
                if (errBox) {
                    errBox.textContent = formatValidationErrors(err);
                    errBox.classList.remove('d-none');
                } else {
                    app().showAlert(formatValidationErrors(err), 'danger');
                }
            } finally {
                if (submitBtn) {
                    submitBtn.disabled = false;
                    submitBtn.innerHTML = originalHtml;
                }
            }
        });
    }

    // 1. USUARIOS (crear, editar, filtrar rol/estado, activar/inactivar)
    async function users(root, filters = {}) {
        const params = new URLSearchParams({ per_page: 50 });
        if (filters.search) params.set('search', filters.search);
        if (filters.role) params.set('role', filters.role);
        if (filters.status) params.set('status', filters.status);

        const res = await request(`/users?${params.toString()}`);
        const rows = res.data || [];

        root.innerHTML = `
            <div class="card-acadia p-3">
                <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
                    <div class="d-flex flex-wrap gap-2">
                        <input id="user-search" type="search" class="form-control form-control-sm" style="width:210px" placeholder="Buscar nombre, correo o doc..." value="${escapeHtml(filters.search || '')}">
                        <select id="user-role-filter" class="form-select form-select-sm" style="width:170px">
                            <option value="">Todos los roles</option>
                            <option value="administrador" ${filters.role === 'administrador' ? 'selected' : ''}>Administrador</option>
                            <option value="coordinador_academico" ${filters.role === 'coordinador_academico' ? 'selected' : ''}>Coordinador</option>
                            <option value="instructor" ${filters.role === 'instructor' ? 'selected' : ''}>Instructor</option>
                            <option value="director_academico" ${filters.role === 'director_academico' ? 'selected' : ''}>Director</option>
                            <option value="aprendiz" ${filters.role === 'aprendiz' ? 'selected' : ''}>Aprendiz</option>
                        </select>
                        <select id="user-status-filter" class="form-select form-select-sm" style="width:140px">
                            <option value="">Todos estados</option>
                            <option value="activo" ${filters.status === 'activo' ? 'selected' : ''}>Activo</option>
                            <option value="inactivo" ${filters.status === 'inactivo' ? 'selected' : ''}>Inactivo</option>
                        </select>
                        <button id="btn-filter-users" class="btn btn-outline-secondary btn-sm">Filtrar</button>
                    </div>
                    <button id="btn-new-user" class="btn btn-primary btn-sm"><i class="bi bi-plus-lg me-1"></i> Nuevo usuario</button>
                </div>
                <div class="table-responsive">
                    <table class="table table-hover align-middle small mb-0">
                        <thead class="table-light">
                            <tr><th>Documento</th><th>Nombre</th><th>Correo</th><th>Rol</th><th>Estado</th><th class="text-end">Acciones</th></tr>
                        </thead>
                        <tbody>
                            ${rows.length === 0 ? '<tr><td colspan="6" class="text-muted text-center">Sin resultados.</td></tr>' : rows.map((u) => `
                                <tr>
                                    <td class="font-mono">${escapeHtml(u.document_type)} ${escapeHtml(u.document_number)}</td>
                                    <td class="fw-semibold">${escapeHtml(u.name)}</td>
                                    <td>${escapeHtml(u.email)}</td>
                                    <td><span class="badge text-bg-light border">${escapeHtml(u.role)}</span></td>
                                    <td>${statusBadge(u.status)}</td>
                                    <td class="text-end">
                                        <button class="btn btn-outline-primary btn-sm btn-edit-user" data-id="${u.id}">Editar</button>
                                        <button class="btn btn-outline-secondary btn-sm btn-toggle-user" data-id="${u.id}" data-status="${u.status}">
                                            ${u.status === 'activo' ? 'Inactivar' : 'Activar'}
                                        </button>
                                    </td>
                                </tr>
                            `).join('')}
                        </tbody>
                    </table>
                </div>
            </div>
        `;

        const applyUserFilters = () => users(root, {
            search: document.getElementById('user-search').value.trim(),
            role: document.getElementById('user-role-filter').value,
            status: document.getElementById('user-status-filter').value,
        });
        document.getElementById('btn-filter-users').addEventListener('click', applyUserFilters);

        const openUserForm = (u = null) => {
            app().openModal(u ? 'Editar usuario' : 'Registrar usuario', `
                <div id="modal-error" class="alert alert-danger d-none small"></div>
                <form id="form-user" novalidate>
                    <div class="row g-3">
                        <div class="col-md-4"><label class="form-label small fw-semibold">Tipo Doc.</label>
                            <select class="form-select" name="document_type">
                                ${['CC', 'TI', 'CE'].map((t) => `<option value="${t}" ${u?.document_type === t ? 'selected' : ''}>${t}</option>`).join('')}
                            </select>
                        </div>
                        <div class="col-md-8"><label class="form-label small fw-semibold">Número Doc.</label>
                            <input class="form-control" name="document_number" value="${escapeHtml(u?.document_number || '')}" required>
                        </div>
                        <div class="col-md-6"><label class="form-label small fw-semibold">Nombre completo</label>
                            <input class="form-control" name="name" value="${escapeHtml(u?.name || '')}" required>
                        </div>
                        <div class="col-md-6"><label class="form-label small fw-semibold">Correo</label>
                            <input type="email" class="form-control" name="email" value="${escapeHtml(u?.email || '')}" required>
                        </div>
                        <div class="col-md-6"><label class="form-label small fw-semibold">Rol</label>
                            <select class="form-select" name="role" required>
                                ${[['administrador', 'Administrador'], ['coordinador_academico', 'Coordinador académico'], ['instructor', 'Instructor'], ['director_academico', 'Director académico'], ['aprendiz', 'Aprendiz']]
                                    .map(([val, lbl]) => `<option value="${val}" ${u?.role === val ? 'selected' : ''}>${lbl}</option>`).join('')}
                            </select>
                        </div>
                        <div class="col-md-6"><label class="form-label small fw-semibold">${u ? 'Nueva contraseña (opcional)' : 'Contraseña (mín. 8)'}</label>
                            <input type="password" class="form-control" name="password" ${u ? '' : 'minlength="8" required'}>
                        </div>
                    </div>
                    <div class="mt-3 text-end"><button class="btn btn-primary" type="submit">Guardar</button></div>
                </form>
            `);
            bindModalForm('form-user', async (data) => {
                if (u && !data.password) delete data.password;
                await request(u ? `/users/${u.id}` : '/users', { method: u ? 'PUT' : 'POST', body: JSON.stringify(data) });
                app().showAlert(u ? 'Usuario actualizado correctamente.' : 'Usuario creado correctamente.');
                await users(root, filters);
            });
        };

        document.getElementById('btn-new-user').addEventListener('click', () => openUserForm());
        root.querySelectorAll('.btn-edit-user').forEach((btn) => {
            btn.addEventListener('click', () => {
                const target = rows.find((r) => r.id == btn.dataset.id);
                if (target) openUserForm(target);
            });
        });

        root.querySelectorAll('.btn-toggle-user').forEach((btn) => {
            btn.addEventListener('click', async () => {
                const nextStatus = btn.dataset.status === 'activo' ? 'inactivo' : 'activo';
                try {
                    await request(`/users/${btn.dataset.id}/status`, { method: 'PATCH', body: JSON.stringify({ status: nextStatus }) });
                    app().showAlert('Estado actualizado.');
                    await users(root, filters);
                } catch (err) {
                    app().showAlert(formatValidationErrors(err), 'danger');
                }
            });
        });
    }

    // 2. APRENDICES (crear, editar, estado, historial, documentos agregar/eliminar)
    async function apprentices(root, filters = {}) {
        const params = new URLSearchParams({ per_page: 50 });
        if (filters.search) params.set('search', filters.search);
        if (filters.status) params.set('status', filters.status);

        const res = await request(`/apprentices?${params.toString()}`);
        const rows = res.data || [];

        root.innerHTML = `
            <div class="card-acadia p-3">
                <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
                    <div class="d-flex flex-wrap gap-2">
                        <input id="apprentice-search" type="search" class="form-control form-control-sm" style="width:220px" placeholder="Buscar nombre o documento..." value="${escapeHtml(filters.search || '')}">
                        <select id="apprentice-status-filter" class="form-select form-select-sm" style="width:150px">
                            <option value="">Todos estados</option>
                            ${['activo', 'inactivo', 'retirado', 'egresado'].map((s) => `<option value="${s}" ${filters.status === s ? 'selected' : ''}>${s}</option>`).join('')}
                        </select>
                        <button id="btn-filter-apprentices" class="btn btn-outline-secondary btn-sm">Filtrar</button>
                    </div>
                    <button id="btn-new-apprentice" class="btn btn-primary btn-sm"><i class="bi bi-plus-lg me-1"></i> Registrar aprendiz</button>
                </div>
                <div class="table-responsive">
                    <table class="table table-hover align-middle small mb-0">
                        <thead class="table-light"><tr><th>Documento</th><th>Nombre</th><th>Correo</th><th>Estado</th><th class="text-end">Acciones</th></tr></thead>
                        <tbody>
                            ${rows.length === 0 ? '<tr><td colspan="5" class="text-muted text-center">Sin resultados.</td></tr>' : rows.map((a) => `
                                <tr>
                                    <td class="font-mono">${escapeHtml(a.document_type)} ${escapeHtml(a.document_number)}</td>
                                    <td class="fw-semibold">${escapeHtml(a.name)}</td>
                                    <td>${escapeHtml(a.email)}</td>
                                    <td>${statusBadge(a.status)}</td>
                                    <td class="text-end">
                                        <button class="btn btn-outline-primary btn-sm btn-edit-apprentice" data-id="${a.id}">Editar</button>
                                        <button class="btn btn-outline-secondary btn-sm btn-status-apprentice" data-id="${a.id}" data-status="${a.status}">Estado</button>
                                        <button class="btn btn-outline-info btn-sm btn-history-apprentice" data-id="${a.id}">Historial</button>
                                        <button class="btn btn-outline-dark btn-sm btn-doc-apprentice" data-id="${a.id}" data-name="${escapeHtml(a.name)}">Docs</button>
                                    </td>
                                </tr>
                            `).join('')}
                        </tbody>
                    </table>
                </div>
            </div>
        `;

        document.getElementById('btn-filter-apprentices').addEventListener('click', () => {
            apprentices(root, {
                search: document.getElementById('apprentice-search').value.trim(),
                status: document.getElementById('apprentice-status-filter').value,
            });
        });

        const openApprenticeForm = (a = null) => {
            app().openModal(a ? 'Editar aprendiz' : 'Registrar aprendiz', `
                <div id="modal-error" class="alert alert-danger d-none small"></div>
                <form id="form-apprentice" novalidate>
                    <div class="row g-3">
                        <div class="col-md-4"><label class="form-label small fw-semibold">Tipo Doc.</label>
                            <select class="form-select" name="document_type">
                                ${['CC', 'TI', 'CE'].map((t) => `<option value="${t}" ${a?.document_type === t ? 'selected' : ''}>${t}</option>`).join('')}
                            </select>
                        </div>
                        <div class="col-md-8"><label class="form-label small fw-semibold">Número Doc.</label><input class="form-control" name="document_number" value="${escapeHtml(a?.document_number || '')}" required></div>
                        <div class="col-md-6"><label class="form-label small fw-semibold">Nombre</label><input class="form-control" name="name" value="${escapeHtml(a?.name || '')}" required></div>
                        <div class="col-md-6"><label class="form-label small fw-semibold">Correo</label><input type="email" class="form-control" name="email" value="${escapeHtml(a?.email || '')}" required></div>
                        <div class="col-md-6"><label class="form-label small fw-semibold">Teléfono</label><input class="form-control" name="phone" value="${escapeHtml(a?.phone || '')}"></div>
                        <div class="col-md-6"><label class="form-label small fw-semibold">Dirección</label><input class="form-control" name="address" value="${escapeHtml(a?.address || '')}"></div>
                        ${a ? '' : '<div class="col-12"><label class="form-label small fw-semibold">Contraseña (mín. 8)</label><input type="password" class="form-control" name="password" minlength="8" required></div>'}
                    </div>
                    <div class="mt-3 text-end"><button class="btn btn-primary" type="submit">Guardar</button></div>
                </form>
            `);
            bindModalForm('form-apprentice', async (data) => {
                await request(a ? `/apprentices/${a.id}` : '/apprentices', { method: a ? 'PUT' : 'POST', body: JSON.stringify(data) });
                app().showAlert(a ? 'Aprendiz actualizado correctamente.' : 'Aprendiz registrado correctamente.');
                await apprentices(root, filters);
            });
        };

        document.getElementById('btn-new-apprentice').addEventListener('click', () => openApprenticeForm());
        root.querySelectorAll('.btn-edit-apprentice').forEach((btn) => {
            btn.addEventListener('click', () => {
                const target = rows.find((r) => r.id == btn.dataset.id);
                if (target) openApprenticeForm(target);
            });
        });

        root.querySelectorAll('.btn-status-apprentice').forEach((btn) => {
            btn.addEventListener('click', () => {
                app().openModal('Cambiar estado académico', `
                    <div id="modal-error" class="alert alert-danger d-none small"></div>
                    <form id="form-app-status" novalidate>
                        <div class="mb-3"><label class="form-label small fw-semibold">Estado</label>
                            <select class="form-select" name="status" required>
                                ${['activo', 'inactivo', 'retirado', 'egresado'].map((s) => `<option value="${s}" ${btn.dataset.status === s ? 'selected' : ''}>${s}</option>`).join('')}
                            </select>
                        </div>
                        <div class="text-end"><button class="btn btn-primary" type="submit">Actualizar</button></div>
                    </form>
                `);
                bindModalForm('form-app-status', async (data) => {
                    await request(`/apprentices/${btn.dataset.id}/status`, { method: 'PATCH', body: JSON.stringify(data) });
                    app().showAlert('Estado del aprendiz actualizado.');
                    await apprentices(root, filters);
                });
            });
        });

        root.querySelectorAll('.btn-history-apprentice').forEach((btn) => {
            btn.addEventListener('click', async () => {
                const detail = await request(`/apprentices/${btn.dataset.id}`);
                const ap = detail.data;
                const list = ap.enrollments || [];
                app().openModal(`Historial — ${ap.name}`, `
                    <table class="table table-sm small mb-0">
                        <thead class="table-light"><tr><th>Curso</th><th>Programa</th><th>Promedio</th><th>Estado</th></tr></thead>
                        <tbody>
                            ${list.length === 0 ? '<tr><td colspan="4" class="text-muted">Sin matrículas registradas.</td></tr>' : list.map((e) => `
                                <tr>
                                    <td class="font-mono">${escapeHtml(e.course?.code || '')} ${escapeHtml(e.course?.name || '')}</td>
                                    <td>${escapeHtml(e.course?.training_program?.name || '-')}</td>
                                    <td class="font-mono fw-bold">${Number(e.final_average).toFixed(2)}</td>
                                    <td>${statusBadge(e.status)}</td>
                                </tr>
                            `).join('')}
                        </tbody>
                    </table>
                `);
            });
        });

        const openDocsModal = async (apprenticeId, apprenticeName) => {
            const docs = await request(`/apprentices/${apprenticeId}/documents`);
            app().openModal(`Documentos — ${apprenticeName}`, `
                <div id="modal-error" class="alert alert-danger d-none small"></div>
                <ul class="list-group mb-3 small">
                    ${(docs.data || []).length === 0 ? '<li class="list-group-item text-muted">Sin documentos cargados.</li>' : docs.data.map((d) => `
                        <li class="list-group-item d-flex justify-content-between align-items-center">
                            <span><strong>${escapeHtml(d.document_name)}</strong> (${escapeHtml(d.document_type)})<br><span class="font-mono text-muted">${escapeHtml(d.file_path)}</span></span>
                            <button type="button" class="btn btn-outline-danger btn-sm btn-del-doc" data-doc-id="${d.id}">Eliminar</button>
                        </li>
                    `).join('')}
                </ul>
                <form id="form-doc" novalidate>
                    <div class="row g-2">
                        <div class="col-md-4"><input class="form-control form-control-sm" name="document_name" placeholder="Nombre doc." required></div>
                        <div class="col-md-4"><input class="form-control form-control-sm" name="document_type" placeholder="Tipo (ej. identificacion)" required></div>
                        <div class="col-md-4"><input class="form-control form-control-sm" name="file_path" placeholder="Ruta/archivo" required></div>
                    </div>
                    <div class="mt-2 text-end"><button class="btn btn-primary btn-sm" type="submit">Adjuntar</button></div>
                </form>
            `);
            document.querySelectorAll('.btn-del-doc').forEach((dbtn) => {
                dbtn.addEventListener('click', async () => {
                    await request(`/apprentices/${apprenticeId}/documents/${dbtn.dataset.docId}`, { method: 'DELETE' });
                    app().showAlert('Documento eliminado.');
                    await openDocsModal(apprenticeId, apprenticeName);
                });
            });
            bindModalForm('form-doc', async (data) => {
                await request(`/apprentices/${apprenticeId}/documents`, { method: 'POST', body: JSON.stringify(data) });
                app().showAlert('Documento agregado.');
            });
        };

        root.querySelectorAll('.btn-doc-apprentice').forEach((btn) => {
            btn.addEventListener('click', () => openDocsModal(btn.dataset.id, btn.dataset.name));
        });
    }

    // 3. INSTRUCTORES (crear, editar, filtrar, activar/inactivar)
    async function instructors(root, filters = {}) {
        const params = new URLSearchParams({ per_page: 50 });
        if (filters.search) params.set('search', filters.search);
        if (filters.status) params.set('status', filters.status);

        const res = await request(`/instructors?${params.toString()}`);
        const rows = res.data || [];

        root.innerHTML = `
            <div class="card-acadia p-3">
                <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
                    <div class="d-flex flex-wrap gap-2">
                        <input id="inst-search" type="search" class="form-control form-control-sm" style="width:220px" placeholder="Buscar nombre o especialidad..." value="${escapeHtml(filters.search || '')}">
                        <select id="inst-status-filter" class="form-select form-select-sm" style="width:140px">
                            <option value="">Todos estados</option>
                            <option value="activo" ${filters.status === 'activo' ? 'selected' : ''}>Activo</option>
                            <option value="inactivo" ${filters.status === 'inactivo' ? 'selected' : ''}>Inactivo</option>
                        </select>
                        <button id="btn-filter-inst" class="btn btn-outline-secondary btn-sm">Filtrar</button>
                    </div>
                    <button id="btn-new-instructor" class="btn btn-primary btn-sm"><i class="bi bi-plus-lg me-1"></i> Nuevo instructor</button>
                </div>
                <div class="table-responsive">
                    <table class="table table-hover align-middle small mb-0">
                        <thead class="table-light"><tr><th>Nombre</th><th>Profesión</th><th>Especialidad</th><th>Cursos</th><th>Estado</th><th class="text-end">Acciones</th></tr></thead>
                        <tbody>
                            ${rows.length === 0 ? '<tr><td colspan="6" class="text-muted text-center">Sin resultados.</td></tr>' : rows.map((i) => `
                                <tr>
                                    <td class="fw-semibold">${escapeHtml(i.name)}<div class="text-muted">${escapeHtml(i.email)}</div></td>
                                    <td>${escapeHtml(i.instructor_profile?.profession || '-')}</td>
                                    <td>${escapeHtml(i.instructor_profile?.specialty || '-')}</td>
                                    <td><span class="badge text-bg-light border">${i.instructed_courses_count || 0}</span></td>
                                    <td>${statusBadge(i.status)}</td>
                                    <td class="text-end">
                                        <button class="btn btn-outline-primary btn-sm btn-edit-inst" data-id="${i.id}">Editar</button>
                                        <button class="btn btn-outline-secondary btn-sm btn-toggle-inst" data-id="${i.id}" data-active="${i.status === 'activo' ? '1' : '0'}">
                                            ${i.status === 'activo' ? 'Inactivar' : 'Activar'}
                                        </button>
                                    </td>
                                </tr>
                            `).join('')}
                        </tbody>
                    </table>
                </div>
            </div>
        `;

        document.getElementById('btn-filter-inst').addEventListener('click', () => {
            instructors(root, {
                search: document.getElementById('inst-search').value.trim(),
                status: document.getElementById('inst-status-filter').value,
            });
        });

        const openInstForm = (i = null) => {
            app().openModal(i ? 'Editar instructor' : 'Registrar instructor', `
                <div id="modal-error" class="alert alert-danger d-none small"></div>
                <form id="form-instructor" novalidate>
                    <div class="row g-3">
                        <div class="col-md-4"><label class="form-label small fw-semibold">Tipo Doc.</label>
                            <select class="form-select" name="document_type">${['CC', 'CE'].map((t) => `<option value="${t}" ${i?.document_type === t ? 'selected' : ''}>${t}</option>`).join('')}</select>
                        </div>
                        <div class="col-md-8"><label class="form-label small fw-semibold">Número Doc.</label><input class="form-control" name="document_number" value="${escapeHtml(i?.document_number || '')}" required></div>
                        <div class="col-md-6"><label class="form-label small fw-semibold">Nombre</label><input class="form-control" name="name" value="${escapeHtml(i?.name || '')}" required></div>
                        <div class="col-md-6"><label class="form-label small fw-semibold">Correo</label><input type="email" class="form-control" name="email" value="${escapeHtml(i?.email || '')}" required></div>
                        <div class="col-md-6"><label class="form-label small fw-semibold">Profesión</label><input class="form-control" name="profession" value="${escapeHtml(i?.instructor_profile?.profession || '')}" required></div>
                        <div class="col-md-6"><label class="form-label small fw-semibold">Especialidad</label><input class="form-control" name="specialty" value="${escapeHtml(i?.instructor_profile?.specialty || '')}" required></div>
                        ${i ? '' : '<div class="col-12"><label class="form-label small fw-semibold">Contraseña (mín. 8)</label><input type="password" class="form-control" name="password" minlength="8" required></div>'}
                    </div>
                    <div class="mt-3 text-end"><button class="btn btn-primary" type="submit">Guardar</button></div>
                </form>
            `);
            bindModalForm('form-instructor', async (data) => {
                await request(i ? `/instructors/${i.id}` : '/instructors', { method: i ? 'PUT' : 'POST', body: JSON.stringify(data) });
                app().showAlert(i ? 'Instructor actualizado correctamente.' : 'Instructor creado correctamente.');
                await instructors(root, filters);
            });
        };

        document.getElementById('btn-new-instructor').addEventListener('click', () => openInstForm());
        root.querySelectorAll('.btn-edit-inst').forEach((btn) => {
            btn.addEventListener('click', () => {
                const target = rows.find((r) => r.id == btn.dataset.id);
                if (target) openInstForm(target);
            });
        });

        root.querySelectorAll('.btn-toggle-inst').forEach((btn) => {
            btn.addEventListener('click', async () => {
                const isActive = btn.dataset.active !== '1';
                await request(`/instructors/${btn.dataset.id}/status`, { method: 'PATCH', body: JSON.stringify({ is_active: isActive }) });
                app().showAlert('Estado del instructor actualizado.');
                await instructors(root, filters);
            });
        });
    }

    // 3b. MIS CURSOS (Instructor)
    async function instructorCourses(root) {
        const res = await request('/instructor/courses');
        const rows = res.data || [];
        root.innerHTML = `
            <div class="row g-3">
                ${rows.length === 0 ? '<div class="col-12"><div class="alert alert-info">No tienes cursos asignados.</div></div>' : rows.map((c) => `
                    <div class="col-12 col-md-6">
                        <div class="card-acadia p-3 h-100">
                            <div class="d-flex justify-content-between"><span class="font-mono small text-primary fw-semibold">${escapeHtml(c.code)}</span>${statusBadge(c.status)}</div>
                            <h3 class="h6 fw-bold mt-2">${escapeHtml(c.name)}</h3>
                            <div class="small text-muted mb-2">${escapeHtml(c.training_program?.name || '')}</div>
                            <div class="small">Competencias: ${escapeHtml(c.competencies || 'N/A')}</div>
                            <div class="small mt-1">Matriculados: <strong>${c.enrollments_count || 0}</strong> / ${c.max_capacity}</div>
                        </div>
                    </div>
                `).join('')}
            </div>
        `;
    }

    // 4. PROGRAMAS (crear, editar, activar/inactivar, detalle)
    async function programs(root) {
        const res = await request('/training-programs?per_page=50');
        const rows = res.data || [];
        const canWrite = ['administrador', 'coordinador_academico'].includes(app().getCurrentUser().role);

        root.innerHTML = `
            <div class="card-acadia p-3">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <span class="small text-muted">Programas registrados: ${rows.length}</span>
                    ${canWrite ? '<button id="btn-new-program" class="btn btn-primary btn-sm"><i class="bi bi-plus-lg me-1"></i> Nuevo programa</button>' : ''}
                </div>
                <div class="table-responsive">
                    <table class="table table-hover align-middle small mb-0">
                        <thead class="table-light"><tr><th>Código</th><th>Nombre</th><th>Nivel</th><th>Duración</th><th>Cursos</th><th>Estado</th><th class="text-end">Acciones</th></tr></thead>
                        <tbody>
                            ${rows.map((p) => `
                                <tr>
                                    <td class="font-mono fw-semibold">${escapeHtml(p.code)}</td>
                                    <td>${escapeHtml(p.name)}</td>
                                    <td>${escapeHtml(p.level)}</td>
                                    <td>${p.duration_months} meses</td>
                                    <td>${p.courses_count || 0}</td>
                                    <td>${statusBadge(p.is_active ? 'activo' : 'inactivo')}</td>
                                    <td class="text-end">
                                        <button class="btn btn-outline-info btn-sm btn-detail-prog" data-id="${p.id}">Detalle</button>
                                        ${canWrite ? `
                                            <button class="btn btn-outline-primary btn-sm btn-edit-prog" data-id="${p.id}">Editar</button>
                                            <button class="btn btn-outline-secondary btn-sm btn-toggle-prog" data-id="${p.id}" data-active="${p.is_active ? '1' : '0'}">${p.is_active ? 'Inactivar' : 'Activar'}</button>
                                        ` : ''}
                                    </td>
                                </tr>
                            `).join('')}
                        </tbody>
                    </table>
                </div>
            </div>
        `;

        root.querySelectorAll('.btn-detail-prog').forEach((btn) => {
            btn.addEventListener('click', async () => {
                const detail = await request(`/training-programs/${btn.dataset.id}`);
                const prog = detail.data;
                app().openModal(`${prog.code} — ${prog.name}`, `
                    <p class="small text-muted">${escapeHtml(prog.description || 'Sin descripción.')}</p>
                    <h6 class="fw-bold small">Cursos asociados</h6>
                    <ul class="list-group small">
                        ${(prog.courses || []).length === 0 ? '<li class="list-group-item text-muted">Sin cursos asociados.</li>' : prog.courses.map((c) => `
                            <li class="list-group-item d-flex justify-content-between">
                                <span><strong class="font-mono">${escapeHtml(c.code)}</strong> ${escapeHtml(c.name)} (${escapeHtml(c.instructor?.name || 'Sin instructor')})</span>
                                <span>${c.enrollments_count || 0} matriculados</span>
                            </li>
                        `).join('')}
                    </ul>
                `);
            });
        });

        if (canWrite) {
            const openProgramForm = (p = null) => {
                app().openModal(p ? 'Editar programa de formación' : 'Crear programa de formación', `
                    <div id="modal-error" class="alert alert-danger d-none small"></div>
                    <form id="form-program" novalidate>
                        <div class="row g-3">
                            <div class="col-md-4"><label class="form-label small fw-semibold">Código</label><input class="form-control" name="code" value="${escapeHtml(p?.code || '')}" required></div>
                            <div class="col-md-8"><label class="form-label small fw-semibold">Nombre</label><input class="form-control" name="name" value="${escapeHtml(p?.name || '')}" required></div>
                            <div class="col-md-6"><label class="form-label small fw-semibold">Nivel</label>
                                <select class="form-select" name="level">
                                    ${[['tecnologo', 'Tecnólogo'], ['tecnico', 'Técnico'], ['curso_corto', 'Curso corto'], ['diplomado', 'Diplomado']]
                                        .map(([v, l]) => `<option value="${v}" ${p?.level === v ? 'selected' : ''}>${l}</option>`).join('')}
                                </select>
                            </div>
                            <div class="col-md-6"><label class="form-label small fw-semibold">Duración (meses)</label><input type="number" class="form-control" name="duration_months" min="1" max="120" value="${p?.duration_months || 24}" required></div>
                            <div class="col-12"><label class="form-label small fw-semibold">Descripción</label><textarea class="form-control" name="description" rows="2">${escapeHtml(p?.description || '')}</textarea></div>
                        </div>
                        <div class="mt-3 text-end"><button class="btn btn-primary" type="submit">Guardar</button></div>
                    </form>
                `);
                bindModalForm('form-program', async (data) => {
                    await request(p ? `/training-programs/${p.id}` : '/training-programs', { method: p ? 'PUT' : 'POST', body: JSON.stringify(data) });
                    app().showAlert(p ? 'Programa actualizado correctamente.' : 'Programa creado correctamente.');
                    await programs(root);
                });
            };

            document.getElementById('btn-new-program').addEventListener('click', () => openProgramForm());
            root.querySelectorAll('.btn-edit-prog').forEach((btn) => {
                btn.addEventListener('click', () => {
                    const target = rows.find((r) => r.id == btn.dataset.id);
                    if (target) openProgramForm(target);
                });
            });
            root.querySelectorAll('.btn-toggle-prog').forEach((btn) => {
                btn.addEventListener('click', async () => {
                    await request(`/training-programs/${btn.dataset.id}/status`, { method: 'PATCH', body: JSON.stringify({ is_active: btn.dataset.active !== '1' }) });
                    app().showAlert('Estado del programa actualizado.');
                    await programs(root);
                });
            });
        }
    }

    // 5. CURSOS (filtrar, crear, editar, cambiar estado, asignar instructor)
    async function courses(root, filters = {}) {
        const params = new URLSearchParams({ per_page: 50 });
        if (filters.search) params.set('search', filters.search);
        if (filters.status) params.set('status', filters.status);

        const res = await request(`/courses?${params.toString()}`);
        const rows = res.data || [];
        const canWrite = ['administrador', 'coordinador_academico'].includes(app().getCurrentUser().role);

        root.innerHTML = `
            <div class="card-acadia p-3">
                <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
                    <div class="d-flex flex-wrap gap-2">
                        <input id="course-search" type="search" class="form-control form-control-sm" style="width:210px" placeholder="Buscar ficha o curso..." value="${escapeHtml(filters.search || '')}">
                        <select id="course-status-filter" class="form-select form-select-sm" style="width:140px">
                            <option value="">Todos estados</option>
                            ${['activo', 'finalizado', 'inactivo'].map((s) => `<option value="${s}" ${filters.status === s ? 'selected' : ''}>${s}</option>`).join('')}
                        </select>
                        <button id="btn-filter-courses" class="btn btn-outline-secondary btn-sm">Filtrar</button>
                    </div>
                    ${canWrite ? '<button id="btn-new-course" class="btn btn-primary btn-sm"><i class="bi bi-plus-lg me-1"></i> Nuevo curso</button>' : ''}
                </div>
                <div class="table-responsive">
                    <table class="table table-hover align-middle small mb-0">
                        <thead class="table-light"><tr><th>Ficha</th><th>Curso</th><th>Programa</th><th>Instructor</th><th>Cupo</th><th>Estado</th><th class="text-end">Acciones</th></tr></thead>
                        <tbody>
                            ${rows.length === 0 ? '<tr><td colspan="7" class="text-muted text-center">Sin resultados.</td></tr>' : rows.map((c) => `
                                <tr>
                                    <td class="font-mono fw-semibold">${escapeHtml(c.code)}</td>
                                    <td>${escapeHtml(c.name)}</td>
                                    <td>${escapeHtml(c.training_program?.name || '-')}</td>
                                    <td>${escapeHtml(c.instructor?.name || '-')}</td>
                                    <td>${c.enrollments_count || 0} / ${c.max_capacity}</td>
                                    <td>${statusBadge(c.status)}</td>
                                    <td class="text-end">
                                        ${canWrite ? `
                                            <button class="btn btn-outline-primary btn-sm btn-edit-course" data-id="${c.id}">Editar</button>
                                            <button class="btn btn-outline-secondary btn-sm btn-assign-inst" data-id="${c.id}">Instructor</button>
                                            <button class="btn btn-outline-dark btn-sm btn-status-course" data-id="${c.id}" data-status="${c.status}">Estado</button>
                                        ` : ''}
                                    </td>
                                </tr>
                            `).join('')}
                        </tbody>
                    </table>
                </div>
            </div>
        `;

        document.getElementById('btn-filter-courses').addEventListener('click', () => {
            courses(root, {
                search: document.getElementById('course-search').value.trim(),
                status: document.getElementById('course-status-filter').value,
            });
        });

        if (canWrite) {
            const openCourseForm = async (c = null) => {
                const [progRes, instRes] = await Promise.all([
                    request('/training-programs?is_active=true&per_page=100'),
                    request('/instructors?is_active=true&per_page=100'),
                ]);
                app().openModal(c ? 'Editar curso / ficha' : 'Crear curso / ficha', `
                    <div id="modal-error" class="alert alert-danger d-none small"></div>
                    <form id="form-course" novalidate>
                        <div class="row g-3">
                            <div class="col-md-6"><label class="form-label small fw-semibold">Programa activo</label>
                                <select class="form-select" name="training_program_id" required>${(progRes.data || []).map((p) => `<option value="${p.id}" ${c?.training_program_id == p.id ? 'selected' : ''}>${escapeHtml(p.code)} - ${escapeHtml(p.name)}</option>`).join('')}</select>
                            </div>
                            <div class="col-md-6"><label class="form-label small fw-semibold">Instructor activo</label>
                                <select class="form-select" name="instructor_id" required>${(instRes.data || []).map((i) => `<option value="${i.id}" ${c?.instructor_id == i.id ? 'selected' : ''}>${escapeHtml(i.name)}</option>`).join('')}</select>
                            </div>
                            <div class="col-md-4"><label class="form-label small fw-semibold">Código / Ficha</label><input class="form-control" name="code" value="${escapeHtml(c?.code || '')}" required></div>
                            <div class="col-md-8"><label class="form-label small fw-semibold">Nombre del curso</label><input class="form-control" name="name" value="${escapeHtml(c?.name || '')}" required></div>
                            <div class="col-md-4"><label class="form-label small fw-semibold">Cupo máx.</label><input type="number" class="form-control" name="max_capacity" min="1" value="${c?.max_capacity || 30}" required></div>
                            <div class="col-md-4"><label class="form-label small fw-semibold">Fecha inicio</label><input type="date" class="form-control" name="start_date" value="${c ? String(c.start_date).slice(0, 10) : ''}" required></div>
                            <div class="col-md-4"><label class="form-label small fw-semibold">Fecha fin</label><input type="date" class="form-control" name="end_date" value="${c ? String(c.end_date).slice(0, 10) : ''}" required></div>
                            <div class="col-12"><label class="form-label small fw-semibold">Competencias</label><textarea class="form-control" name="competencies" rows="2">${escapeHtml(c?.competencies || '')}</textarea></div>
                        </div>
                        <div class="mt-3 text-end"><button class="btn btn-primary" type="submit">Guardar</button></div>
                    </form>
                `);
                bindModalForm('form-course', async (data) => {
                    if (data.end_date <= data.start_date) {
                        throw new Error('La fecha fin debe ser posterior a la fecha inicio.');
                    }
                    await request(c ? `/courses/${c.id}` : '/courses', { method: c ? 'PUT' : 'POST', body: JSON.stringify(data) });
                    app().showAlert(c ? 'Curso actualizado correctamente.' : 'Curso creado correctamente.');
                    await courses(root, filters);
                });
            };

            document.getElementById('btn-new-course').addEventListener('click', () => openCourseForm());
            root.querySelectorAll('.btn-edit-course').forEach((btn) => {
                btn.addEventListener('click', () => {
                    const target = rows.find((r) => r.id == btn.dataset.id);
                    if (target) openCourseForm(target);
                });
            });

            root.querySelectorAll('.btn-assign-inst').forEach((btn) => {
                btn.addEventListener('click', async () => {
                    const instRes = await request('/instructors?is_active=true&per_page=100');
                    app().openModal('Asignar / Reasignar instructor', `
                        <div id="modal-error" class="alert alert-danger d-none small"></div>
                        <form id="form-assign-inst" novalidate>
                            <div class="mb-3"><label class="form-label small fw-semibold">Instructor activo</label>
                                <select class="form-select" name="instructor_id" required>${(instRes.data || []).map((i) => `<option value="${i.id}">${escapeHtml(i.name)}</option>`).join('')}</select>
                            </div>
                            <div class="text-end"><button class="btn btn-primary" type="submit">Asignar</button></div>
                        </form>
                    `);
                    bindModalForm('form-assign-inst', async (data) => {
                        await request(`/courses/${btn.dataset.id}/instructor`, { method: 'PATCH', body: JSON.stringify(data) });
                        app().showAlert('Instructor asignado correctamente.');
                        await courses(root, filters);
                    });
                });
            });

            root.querySelectorAll('.btn-status-course').forEach((btn) => {
                btn.addEventListener('click', () => {
                    app().openModal('Cambiar estado del curso', `
                        <div id="modal-error" class="alert alert-danger d-none small"></div>
                        <form id="form-course-status" novalidate>
                            <div class="mb-3"><label class="form-label small fw-semibold">Estado</label>
                                <select class="form-select" name="status" required>
                                    ${['activo', 'finalizado', 'inactivo'].map((s) => `<option value="${s}" ${btn.dataset.status === s ? 'selected' : ''}>${s}</option>`).join('')}
                                </select>
                            </div>
                            <div class="text-end"><button class="btn btn-primary" type="submit">Actualizar</button></div>
                        </form>
                    `);
                    bindModalForm('form-course-status', async (data) => {
                        await request(`/courses/${btn.dataset.id}/status`, { method: 'PATCH', body: JSON.stringify(data) });
                        app().showAlert('Estado del curso actualizado.');
                        await courses(root, filters);
                    });
                });
            });
        }
    }

    // 6. MATRÍCULAS (filtrar por riesgo, crear, cambiar estado)
    async function enrollments(root, filters = {}) {
        const params = new URLSearchParams({ per_page: 50 });
        if (filters.is_at_risk !== undefined && filters.is_at_risk !== '') params.set('is_at_risk', filters.is_at_risk);

        const res = await request(`/enrollments?${params.toString()}`);
        const rows = res.data || [];
        const canWrite = ['administrador', 'coordinador_academico'].includes(app().getCurrentUser().role);

        root.innerHTML = `
            <div class="card-acadia p-3">
                <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
                    <div class="d-flex gap-2 align-items-center">
                        <select id="enr-risk-filter" class="form-select form-select-sm" style="width:180px">
                            <option value="">Todas las matrículas</option>
                            <option value="true" ${filters.is_at_risk === 'true' ? 'selected' : ''}>Solo en riesgo (&lt; 3.0)</option>
                            <option value="false" ${filters.is_at_risk === 'false' ? 'selected' : ''}>Sin riesgo (≥ 3.0)</option>
                        </select>
                        <button id="btn-filter-enr" class="btn btn-outline-secondary btn-sm">Filtrar</button>
                    </div>
                    ${canWrite ? '<button id="btn-new-enrollment" class="btn btn-primary btn-sm"><i class="bi bi-plus-lg me-1"></i> Nueva matrícula</button>' : ''}
                </div>
                <div class="table-responsive">
                    <table class="table table-hover align-middle small mb-0">
                        <thead class="table-light"><tr><th>Aprendiz</th><th>Curso</th><th>Promedio</th><th>Riesgo</th><th>Estado</th><th class="text-end">Acciones</th></tr></thead>
                        <tbody>
                            ${rows.length === 0 ? '<tr><td colspan="6" class="text-muted text-center">Sin matrículas.</td></tr>' : rows.map((e) => `
                                <tr>
                                    <td class="fw-semibold">${escapeHtml(e.apprentice?.name || '-')}</td>
                                    <td><span class="font-mono">${escapeHtml(e.course?.code || '')}</span> ${escapeHtml(e.course?.name || '')}</td>
                                    <td class="font-mono fw-bold">${Number(e.final_average).toFixed(2)}</td>
                                    <td>${e.is_at_risk ? '<span class="badge badge-risk">En riesgo académico</span>' : '<span class="badge badge-ok">Óptimo</span>'}</td>
                                    <td>${statusBadge(e.status)}</td>
                                    <td class="text-end">
                                        ${canWrite ? `<button class="btn btn-outline-dark btn-sm btn-status-enr" data-id="${e.id}" data-status="${e.status}">Estado</button>` : ''}
                                    </td>
                                </tr>
                            `).join('')}
                        </tbody>
                    </table>
                </div>
            </div>
        `;

        document.getElementById('btn-filter-enr').addEventListener('click', () => {
            enrollments(root, { is_at_risk: document.getElementById('enr-risk-filter').value });
        });

        if (canWrite) {
            document.getElementById('btn-new-enrollment').addEventListener('click', async () => {
                const [appRes, courseRes] = await Promise.all([
                    request('/apprentices?status=activo&per_page=100'),
                    request('/courses?status=activo&per_page=100'),
                ]);
                app().openModal('Matricular aprendiz', `
                    <div id="modal-error" class="alert alert-danger d-none small"></div>
                    <form id="form-enrollment" novalidate>
                        <div class="mb-3"><label class="form-label small fw-semibold">Aprendiz activo</label>
                            <select class="form-select" name="apprentice_id" required>${(appRes.data || []).map((a) => `<option value="${a.id}">${escapeHtml(a.document_number)} - ${escapeHtml(a.name)}</option>`).join('')}</select>
                        </div>
                        <div class="mb-3"><label class="form-label small fw-semibold">Curso activo</label>
                            <select class="form-select" name="course_id" required>${(courseRes.data || []).map((c) => `<option value="${c.id}">${escapeHtml(c.code)} - ${escapeHtml(c.name)}</option>`).join('')}</select>
                        </div>
                        <div class="text-end"><button class="btn btn-primary" type="submit">Matricular</button></div>
                    </form>
                `);
                bindModalForm('form-enrollment', async (data) => {
                    await request('/enrollments', { method: 'POST', body: JSON.stringify(data) });
                    app().showAlert('Matrícula registrada correctamente.');
                    await enrollments(root, filters);
                });
            });

            root.querySelectorAll('.btn-status-enr').forEach((btn) => {
                btn.addEventListener('click', () => {
                    app().openModal('Cambiar estado de matrícula', `
                        <div id="modal-error" class="alert alert-danger d-none small"></div>
                        <form id="form-enr-status" novalidate>
                            <div class="mb-3"><label class="form-label small fw-semibold">Estado</label>
                                <select class="form-select" name="status" required>
                                    ${['activa', 'retirada', 'aprobada', 'reprobada'].map((s) => `<option value="${s}" ${btn.dataset.status === s ? 'selected' : ''}>${s}</option>`).join('')}
                                </select>
                            </div>
                            <div class="text-end"><button class="btn btn-primary" type="submit">Actualizar</button></div>
                        </form>
                    `);
                    bindModalForm('form-enr-status', async (data) => {
                        await request(`/enrollments/${btn.dataset.id}/status`, { method: 'PATCH', body: JSON.stringify(data) });
                        app().showAlert('Estado de matrícula actualizado.');
                        await enrollments(root, filters);
                    });
                });
            });
        }
    }

    // 6b. MIS CALIFICACIONES (Aprendiz)
    async function myEnrollments(root) {
        const res = await request('/my-enrollments');
        const rows = res.data || [];
        root.innerHTML = rows.length === 0
            ? '<div class="alert alert-info">Aún no tienes matrículas registradas.</div>'
            : rows.map((e) => `
                <div class="card-acadia p-3 mb-3">
                    <div class="d-flex flex-wrap justify-content-between align-items-center mb-2">
                        <div>
                            <span class="font-mono text-primary small fw-semibold">${escapeHtml(e.course?.code || '')}</span>
                            <h3 class="h6 fw-bold mb-0">${escapeHtml(e.course?.name || '')}</h3>
                        </div>
                        <div class="d-flex align-items-center gap-2">
                            <span class="font-mono fw-bold">Promedio: ${Number(e.final_average).toFixed(2)}</span>
                            ${e.is_at_risk ? '<span class="badge badge-risk">En riesgo académico</span>' : '<span class="badge badge-ok">Aprobando</span>'}
                        </div>
                    </div>
                    <table class="table table-sm small mb-0">
                        <thead class="table-light"><tr><th>Evaluación</th><th>Peso</th><th>Nota (0.0-5.0)</th><th>Observaciones</th></tr></thead>
                        <tbody>
                            ${(e.grades || []).length === 0 ? '<tr><td colspan="4" class="text-muted">Sin calificaciones registradas aún.</td></tr>' : e.grades.map((g) => `
                                <tr>
                                    <td>${escapeHtml(g.evaluation?.title || '-')}</td>
                                    <td class="font-mono">${g.evaluation?.weight_percentage || 0}%</td>
                                    <td class="font-mono fw-bold ${Number(g.score) < 3 ? 'text-danger' : 'text-success'}">${Number(g.score).toFixed(2)}</td>
                                    <td>${escapeHtml(g.observations || '-')}</td>
                                </tr>
                            `).join('')}
                        </tbody>
                    </table>
                </div>
            `).join('');
    }

    // 7. EVALUACIONES Y NOTAS (crear, editar, eliminar evaluación, calificar, filtro riesgo)
    async function evaluations(root) {
        const coursesRes = await request('/courses?per_page=100');
        const coursesList = coursesRes.data || [];
        if (coursesList.length === 0) {
            root.innerHTML = '<div class="alert alert-info">No hay cursos registrados para evaluar.</div>';
            return;
        }

        const selectedId = window._selectedEvalCourseId || coursesList[0].id;
        const onlyRisk = Boolean(window._onlyRiskFilter);
        const [evalRes, enrRes] = await Promise.all([
            request(`/courses/${selectedId}/evaluations`),
            request(`/enrollments?course_id=${selectedId}&per_page=100${onlyRisk ? '&is_at_risk=true' : ''}`),
        ]);

        const evals = evalRes.data || [];
        const meta = evalRes.meta || { accumulated_weight: 0, available_weight: 100 };
        const courseEnrollments = enrRes.data || [];

        root.innerHTML = `
            <div class="card-acadia p-3 mb-3">
                <div class="row g-2 align-items-center">
                    <div class="col-md-6">
                        <label class="form-label small fw-semibold mb-1">Curso / Ficha</label>
                        <select id="eval-course-select" class="form-select form-select-sm">
                            ${coursesList.map((c) => `<option value="${c.id}" ${c.id == selectedId ? 'selected' : ''}>${escapeHtml(c.code)} — ${escapeHtml(c.name)}</option>`).join('')}
                        </select>
                    </div>
                    <div class="col-md-6 text-md-end">
                        <span class="small me-2">Ponderación: <strong>${meta.accumulated_weight}%</strong> (Disp.: <strong>${meta.available_weight}%</strong>)</span>
                        <button id="btn-new-eval" class="btn btn-primary btn-sm" ${meta.available_weight <= 0 ? 'disabled' : ''}>
                            <i class="bi bi-plus-lg me-1"></i> Nueva evaluación
                        </button>
                    </div>
                </div>
            </div>

            <div class="row g-3">
                <div class="col-12 col-lg-6">
                    <div class="card-acadia p-3 h-100">
                        <h2 class="h6 fw-bold mb-3">Actividades evaluativas</h2>
                        <table class="table table-sm align-middle small mb-0">
                            <thead class="table-light"><tr><th>Título</th><th>Peso</th><th>Fecha</th><th class="text-end">Acciones</th></tr></thead>
                            <tbody>
                                ${evals.length === 0 ? '<tr><td colspan="4" class="text-muted">Sin evaluaciones creadas.</td></tr>' : evals.map((ev) => `
                                    <tr>
                                        <td class="fw-semibold">${escapeHtml(ev.title)}</td>
                                        <td class="font-mono">${ev.weight_percentage}%</td>
                                        <td>${String(ev.evaluation_date).slice(0, 10)}</td>
                                        <td class="text-end">
                                            <button class="btn btn-outline-primary btn-sm btn-grade-eval" data-id="${ev.id}" data-title="${escapeHtml(ev.title)}">Calificar</button>
                                            <button class="btn btn-outline-secondary btn-sm btn-edit-eval" data-id="${ev.id}">Editar</button>
                                            <button class="btn btn-outline-danger btn-sm btn-del-eval" data-id="${ev.id}">X</button>
                                        </td>
                                    </tr>
                                `).join('')}
                            </tbody>
                        </table>
                    </div>
                </div>
                <div class="col-12 col-lg-6">
                    <div class="card-acadia p-3 h-100">
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <h2 class="h6 fw-bold mb-0">Aprendices y riesgo académico</h2>
                            <div class="form-check form-switch small mb-0">
                                <input class="form-check-input" type="checkbox" id="toggle-only-risk" ${onlyRisk ? 'checked' : ''}>
                                <label class="form-check-label" for="toggle-only-risk">Solo en riesgo</label>
                            </div>
                        </div>
                        <table class="table table-sm align-middle small mb-0">
                            <thead class="table-light"><tr><th>Aprendiz</th><th>Promedio</th><th>Estado</th></tr></thead>
                            <tbody>
                                ${courseEnrollments.length === 0 ? '<tr><td colspan="3" class="text-muted">Sin aprendices para mostrar.</td></tr>' : courseEnrollments.map((en) => `
                                    <tr>
                                        <td>${escapeHtml(en.apprentice?.name || '-')}</td>
                                        <td class="font-mono fw-bold">${Number(en.final_average).toFixed(2)}</td>
                                        <td>${en.is_at_risk ? '<span class="badge badge-risk">En riesgo académico</span>' : '<span class="badge badge-ok">Óptimo</span>'}</td>
                                    </tr>
                                `).join('')}
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        `;

        document.getElementById('eval-course-select').addEventListener('change', async (e) => {
            window._selectedEvalCourseId = e.target.value;
            await evaluations(root);
        });
        document.getElementById('toggle-only-risk').addEventListener('change', async (e) => {
            window._onlyRiskFilter = e.target.checked;
            await evaluations(root);
        });

        const openEvalForm = (ev = null) => {
            const maxAllowed = ev ? Number(meta.available_weight) + Number(ev.weight_percentage) : Number(meta.available_weight);
            app().openModal(ev ? 'Editar actividad evaluativa' : 'Crear actividad evaluativa', `
                <div id="modal-error" class="alert alert-danger d-none small"></div>
                <form id="form-eval" novalidate>
                    <div class="mb-3"><label class="form-label small fw-semibold">Título</label><input class="form-control" name="title" value="${escapeHtml(ev?.title || '')}" required></div>
                    <div class="row g-3 mb-3">
                        <div class="col-md-6"><label class="form-label small fw-semibold">Porcentaje (máx. ${maxAllowed.toFixed(2)}%)</label><input type="number" step="0.01" min="0.01" max="${maxAllowed}" class="form-control" name="weight_percentage" value="${ev?.weight_percentage || ''}" required></div>
                        <div class="col-md-6"><label class="form-label small fw-semibold">Fecha</label><input type="date" class="form-control" name="evaluation_date" value="${ev ? String(ev.evaluation_date).slice(0, 10) : ''}" required></div>
                    </div>
                    <div class="mb-3"><label class="form-label small fw-semibold">Descripción</label><textarea class="form-control" name="description" rows="2">${escapeHtml(ev?.description || '')}</textarea></div>
                    <div class="text-end"><button class="btn btn-primary" type="submit">Guardar</button></div>
                </form>
            `);
            bindModalForm('form-eval', async (data) => {
                await request(ev ? `/evaluations/${ev.id}` : `/courses/${selectedId}/evaluations`, {
                    method: ev ? 'PUT' : 'POST',
                    body: JSON.stringify(data),
                });
                app().showAlert(ev ? 'Evaluación actualizada.' : 'Evaluación creada correctamente.');
                await evaluations(root);
            });
        };

        document.getElementById('btn-new-eval').addEventListener('click', () => openEvalForm());
        root.querySelectorAll('.btn-edit-eval').forEach((btn) => {
            btn.addEventListener('click', () => {
                const target = evals.find((x) => x.id == btn.dataset.id);
                if (target) openEvalForm(target);
            });
        });
        root.querySelectorAll('.btn-del-eval').forEach((btn) => {
            btn.addEventListener('click', async () => {
                await request(`/evaluations/${btn.dataset.id}`, { method: 'DELETE' });
                app().showAlert('Evaluación eliminada y promedios recalculados.');
                await evaluations(root);
            });
        });

        root.querySelectorAll('.btn-grade-eval').forEach((btn) => {
            btn.addEventListener('click', () => {
                if (courseEnrollments.length === 0) {
                    app().showAlert('No hay aprendices matriculados en este curso.', 'warning');
                    return;
                }
                app().openModal(`Registrar calificación — ${btn.dataset.title}`, `
                    <div id="modal-error" class="alert alert-danger d-none small"></div>
                    <form id="form-grade" novalidate>
                        <div class="mb-3"><label class="form-label small fw-semibold">Aprendiz matriculado</label>
                            <select class="form-select" name="enrollment_id" required>${courseEnrollments.map((en) => `<option value="${en.id}">${escapeHtml(en.apprentice?.name || 'Aprendiz')}</option>`).join('')}</select>
                        </div>
                        <div class="mb-3"><label class="form-label small fw-semibold">Nota (0.0 a 5.0)</label>
                            <input type="number" step="0.01" min="0" max="5" class="form-control" name="score" required>
                        </div>
                        <div class="mb-3"><label class="form-label small fw-semibold">Observaciones</label>
                            <textarea class="form-control" name="observations" rows="2"></textarea>
                        </div>
                        <div class="text-end"><button class="btn btn-primary" type="submit">Guardar nota</button></div>
                    </form>
                `);
                bindModalForm('form-grade', async (data) => {
                    await request(`/evaluations/${btn.dataset.id}/grades`, { method: 'POST', body: JSON.stringify(data) });
                    app().showAlert('Calificación guardada y promedio recalculado.');
                    await evaluations(root);
                });
            });
        });
    }

    // 8. REPORTES E IA (por curso y por aprendiz)
    async function reports(root) {
        const res = await request('/ai-reports?per_page=30');
        const rows = res.data || [];
        const isAdmin = app().getCurrentUser().role === 'administrador';

        root.innerHTML = `
            <div class="card-acadia p-3">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <span class="small text-muted">Historial de informes con IA: ${rows.length}</span>
                    ${isAdmin ? '<button id="btn-new-ai-report" class="btn btn-primary btn-sm"><i class="bi bi-stars me-1"></i> Generar informe IA</button>' : ''}
                </div>
                ${rows.length === 0 ? '<div class="text-muted small">No hay informes generados aún.</div>' : rows.map((r) => `
                    <div class="border rounded-3 p-3 mb-2">
                        <div class="d-flex justify-content-between align-items-center mb-1">
                            <span class="fw-bold small text-uppercase">${escapeHtml(r.target_type)} #${r.target_id}</span>
                            <span class="badge ${r.risk_level === 'alto' ? 'badge-risk' : (r.risk_level === 'medio' ? 'text-bg-warning' : 'badge-ok')}">Riesgo ${escapeHtml(r.risk_level)}</span>
                        </div>
                        <p class="small mb-1">${escapeHtml(r.summary)}</p>
                        <div class="small text-muted"><strong>Recomendación:</strong> ${escapeHtml(r.recommendations)}</div>
                    </div>
                `).join('')}
            </div>
        `;

        if (isAdmin) {
            document.getElementById('btn-new-ai-report').addEventListener('click', async () => {
                const [coursesRes, appRes] = await Promise.all([
                    request('/courses?per_page=100'),
                    request('/apprentices?per_page=100'),
                ]);
                const courseOpts = (coursesRes.data || []).map((c) => `<option value="${c.id}">${escapeHtml(c.code)} — ${escapeHtml(c.name)}</option>`).join('');
                const appOpts = (appRes.data || []).map((a) => `<option value="${a.id}">${escapeHtml(a.document_number)} — ${escapeHtml(a.name)}</option>`).join('');

                app().openModal('Generar informe con IA', `
                    <div id="modal-error" class="alert alert-danger d-none small"></div>
                    <form id="form-ai-report" novalidate>
                        <div class="mb-3"><label class="form-label small fw-semibold">Tipo de análisis</label>
                            <select id="ai-target-type" class="form-select" name="target_type" required>
                                <option value="course">Curso / Ficha</option>
                                <option value="apprentice">Aprendiz</option>
                            </select>
                        </div>
                        <div class="mb-3"><label class="form-label small fw-semibold">Objetivo</label>
                            <select id="ai-target-id" class="form-select" name="target_id" required>${courseOpts}</select>
                        </div>
                        <div class="text-end"><button class="btn btn-primary" type="submit">Generar análisis</button></div>
                    </form>
                `);

                document.getElementById('ai-target-type').addEventListener('change', (e) => {
                    document.getElementById('ai-target-id').innerHTML = e.target.value === 'course' ? courseOpts : appOpts;
                });

                bindModalForm('form-ai-report', async (data) => {
                    await request('/ai-reports', { method: 'POST', body: JSON.stringify(data) });
                    app().showAlert('Informe con IA generado correctamente.');
                    await reports(root);
                });
            });
        }
    }

    window.AcadiaModules = {
        users,
        apprentices,
        instructors,
        'instructor-courses': instructorCourses,
        programs,
        courses,
        enrollments,
        'my-enrollments': myEnrollments,
        evaluations,
        reports,
    };
})();
