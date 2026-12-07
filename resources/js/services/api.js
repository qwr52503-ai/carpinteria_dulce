let cachedCsrfToken =
    document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';

export function setCsrfToken(token) {
    if (!token) return;
    cachedCsrfToken = token;
    const meta = document.querySelector('meta[name="csrf-token"]');
    if (meta) {
        meta.setAttribute('content', token);
    }
}

export function getCsrfToken() {
    if (cachedCsrfToken) return cachedCsrfToken;
    return document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';
}

export class ApiError extends Error {
    constructor(message, status, errors = null, data = null) {
        super(message);
        this.name = 'ApiError';
        this.status = status;
        this.errors = errors;
        this.data = data;
    }
}

export async function apiRequest(url, options = {}) {
    const method = (options.method || 'GET').toUpperCase();
    const isFormData = options.body instanceof FormData;

    const headers = {
        Accept: 'application/json',
        'X-Requested-With': 'XMLHttpRequest',
        ...(options.headers || {}),
    };

    if (!isFormData && method !== 'GET' && method !== 'HEAD') {
        headers['Content-Type'] = 'application/json';
    }

    if (method !== 'GET' && method !== 'HEAD') {
        const token = getCsrfToken();
        if (token) {
            headers['X-CSRF-TOKEN'] = token;
        }
    }

    const fetchOptions = {
        method,
        headers,
        credentials: 'same-origin',
    };

    if (options.body !== undefined) {
        fetchOptions.body = isFormData
            ? options.body
            : typeof options.body === 'string'
                ? options.body
                : JSON.stringify(options.body);
    }

    const response = await fetch(url, fetchOptions);
    const contentType = response.headers.get('content-type') || '';
    const isJson = contentType.includes('application/json');
    const payload = isJson ? await response.json() : null;

    if (payload && payload.csrf_token) {
        setCsrfToken(payload.csrf_token);
    }

    if (!response.ok) {
        const firstValidationError = payload?.errors
            ? Object.values(payload.errors).flat()[0]
            : null;
        const message =
            firstValidationError ||
            payload?.message ||
            `Error en la solicitud (HTTP ${response.status})`;
        throw new ApiError(message, response.status, payload?.errors || null, payload);
    }

    return payload;
}

export const api = {
    get: (url) => apiRequest(url, { method: 'GET' }),
    post: (url, body) => apiRequest(url, { method: 'POST', body }),
    put: (url, body) => apiRequest(url, { method: 'PUT', body }),
    delete: (url) => apiRequest(url, { method: 'DELETE' }),
};
