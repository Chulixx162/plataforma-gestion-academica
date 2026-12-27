(() => {
    const TOKEN_KEY = 'acadia_token';
    const USER_KEY = 'acadia_user';

    function getToken() {
        return localStorage.getItem(TOKEN_KEY);
    }

    function setSession(token, user) {
        localStorage.setItem(TOKEN_KEY, token);
        localStorage.setItem(USER_KEY, JSON.stringify(user));
    }

    function clearSession() {
        localStorage.removeItem(TOKEN_KEY);
        localStorage.removeItem(USER_KEY);
    }

    function getUser() {
        try {
            return JSON.parse(localStorage.getItem(USER_KEY) || 'null');
        } catch {
            return null;
        }
    }

    function escapeHtml(value) {
        if (value === null || value === undefined) return '';
        return String(value)
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;')
            .replace(/'/g, '&#039;');
    }

    async function request(path, options = {}) {
        const headers = {
            Accept: 'application/json',
            ...(options.headers || {}),
        };

        const isFormData = options.body instanceof FormData;
        if (!isFormData && options.body && !headers['Content-Type']) {
            headers['Content-Type'] = 'application/json';
        }

        const token = getToken();
        if (token) {
            headers.Authorization = `Bearer ${token}`;
        }

        const response = await fetch(`/api${path}`, {
            ...options,
            headers,
        });

        const contentType = response.headers.get('content-type') || '';
        const payload = contentType.includes('application/json')
            ? await response.json()
            : { message: await response.text() };

        if (response.status === 401 && !path.startsWith('/auth/login')) {
            clearSession();
            window.location.href = '/login';
            throw new Error(payload.message || 'Sesión expirada.');
        }

        if (!response.ok) {
            const error = new Error(payload.message || 'Error en la solicitud.');
            error.status = response.status;
            error.errors = payload.errors || {};
            throw error;
        }

        return payload;
    }

    function formatValidationErrors(err) {
        if (err.errors && Object.keys(err.errors).length > 0) {
            return Object.values(err.errors).flat().join(' ');
        }
        return err.message || 'Ocurrió un error inesperado.';
    }

    window.AcadiaApi = {
        getToken,
        setSession,
        clearSession,
        getUser,
        escapeHtml,
        request,
        formatValidationErrors,
    };
})();
