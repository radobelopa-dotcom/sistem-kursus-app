(function () {
    const csrf = document.querySelector('meta[name="csrf-token"]')?.content;

    async function request(method, url, body = null) {
        const options = {
            method,
            credentials: 'same-origin',
            headers: {
                'Accept': 'application/json',
                'X-Requested-With': 'XMLHttpRequest',
                'X-CSRF-TOKEN': csrf,
            },
        };

        if (body !== null) {
            options.headers['Content-Type'] = 'application/json';
            options.body = JSON.stringify(body);
        }

        let response;
        try {
            response = await fetch(url, options);
        } catch (e) {
            throw { status: 0, message: 'Tidak dapat terhubung ke server. Periksa koneksi Anda.' };
        }

        const payload = await response.json().catch(() => ({}));

        if (!response.ok) {
            const kesalahanPertama = payload.errors ? Object.values(payload.errors)[0][0] : null;
            throw {
                status: response.status,
                message: kesalahanPertama || payload.message || 'Terjadi kesalahan pada server.',
            };
        }

        return payload;
    }

    window.Api = {
        get: (url) => request('GET', url),
        post: (url, body) => request('POST', url, body ?? {}),
    };
})();