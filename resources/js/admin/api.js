const BASE_URL = '/api/admin';

export class ApiError extends Error {
    constructor(message, errors = {}) {
        super(message);
        this.name = 'ApiError';
        this.errors = errors;
    }
}

function getCsrfToken() {
    return document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') ?? '';
}

export async function apiRequest(path, { method = 'GET', body, params } = {}) {
    const url = new URL(BASE_URL + path, window.location.origin);

    if (params) {
        Object.entries(params).forEach(([key, value]) => {
            if (value !== undefined && value !== null && value !== '') {
                url.searchParams.set(key, value);
            }
        });
    }

    const normalizedMethod = method.toUpperCase();
    const headers = {
        Accept: 'application/json',
        'X-Requested-With': 'XMLHttpRequest',
    };

    if (body !== undefined) {
        headers['Content-Type'] = 'application/json';
    }

    if (!['GET', 'HEAD', 'OPTIONS'].includes(normalizedMethod)) {
        const token = getCsrfToken();

        if (token) {
            headers['X-CSRF-TOKEN'] = token;
        }
    }

    const response = await fetch(url, {
        method: normalizedMethod,
        headers,
        credentials: 'same-origin',
        body: body !== undefined ? JSON.stringify(body) : undefined,
    });

    if (response.status === 401) {
        window.location.href = '/admin/login';
        throw new ApiError('Sesi Anda telah berakhir. Silakan login kembali.');
    }

    let payload = null;

    try {
        payload = await response.json();
    } catch {
        payload = null;
    }

    if (!response.ok) {
        const message =
            payload?.message ||
            (response.status === 422 ? 'Data yang dikirim tidak valid.' : 'Terjadi kesalahan pada server.');

        throw new ApiError(message, payload?.errors ?? {});
    }

    return payload;
}

export function formatRupiah(value) {
    return 'Rp ' + new Intl.NumberFormat('id-ID').format(Number(value) || 0);
}

export function formatNumber(value) {
    return new Intl.NumberFormat('id-ID').format(Number(value) || 0);
}
