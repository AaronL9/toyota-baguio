import Alpine from '../shared/alpine';

import * as FloatingUIDOM from "@floating-ui/dom";
window.FloatingUIDOM = FloatingUIDOM;

import "@preline/select";
import Swal from 'sweetalert2';

Alpine.data('variants_default', () => ({
    loading: false,

    init() {
        console.log('Alpine.js is working!');
    },

    async submitForm(event) {
        this.loading = true;

        event.preventDefault();
        const form = event.target;
        const formData = new FormData(form);

        try {
            const response = await fetch(form.action, {
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                },
                method: form.method,
                body: formData,
            });

            const json = await response.json();

            Swal.fire({
                title: 'Success!',
                text: json.message,
                icon: 'success',
                confirmButtonText: 'OK'
            })
        } catch (error) {
            console.log(error);
        } finally {
            this.loading = false;
        }
    }
}));

Alpine.start();