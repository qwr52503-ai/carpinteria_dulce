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

const MAX_CONCURRENT_REQUESTS = 2;
let activeRequests = 0;
const requestQueue = [];

function enqueueRequest(task) {
    return new Promise((resolve, reject) => {
        const run = () => {
            activeRequests++;
            Promise.resolve()
                .then(task)
                .then(resolve, reject)
                .finally(() => {
                    activeRequests--;
                    if (requestQueue.length > 0) {
                        const next = requestQueue.shift();
                        next();
                    }
                });
        };

        if (activeRequests < MAX_CONCURRENT_REQUESTS) {
            run();
        } else {
            requestQueue.push(run);
        }
    });
}

function wait(ms) {
    return new Promise((resolve) => setTimeout(resolve, ms));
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

    const maxRetries = method === 'GET' ? 2 : 0;

    for (let attempt = 0; attempt <= maxRetries; attempt++) {
        const { response, payload } = await enqueueRequest(async () => {
            const res = await fetch(url, fetchOptions);
            const contentType = res.headers.get('content-type') || '';
            const isJson = contentType.includes('application/json');
            const data = isJson ? await res.json() : null;
            return { response: res, payload: data };
        });

        if (payload && payload.csrf_token) {
            setCsrfToken(payload.csrf_token);
        }

        if (response.ok) {
            return payload;
        }

        const firstValidationError = payload?.errors
            ? Object.values(payload.errors).flat()[0]
            : null;
        const message =
            firstValidationError ||
            payload?.message ||
            `Error en la solicitud (HTTP ${response.status})`;

        const isConnLimit =
            response.status === 500 &&
            /max_user_connections|1226|too many connections/i.test(message);

        if (isConnLimit && attempt < maxRetries) {
            await wait(600 * (attempt + 1));
            continue;
        }

        throw new ApiError(message, response.status, payload?.errors || null, payload);
    }
}

export const api = {
    get: (url) => apiRequest(url, { method: 'GET' }),
    post: (url, body) => apiRequest(url, { method: 'POST', body }),
    put: (url, body) => apiRequest(url, { method: 'PUT', body }),
    delete: (url) => apiRequest(url, { method: 'DELETE' }),
};
