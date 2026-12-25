import Alpine from 'alpinejs';
import jSuites from 'jsuites';
import Swal from 'sweetalert2';

function photoSort() {
    return {
        dirty: false,
        saving: false,
        saved: '',

        init() {
            const list = this.$refs.list;
            if (!list) return; // no photos yet

            this.saved = this.order();

            jSuites.sorting(list, {
                // wait a tick so the browser can start the drag first
                ondragstart: () => setTimeout(() => list.classList.add('is-dragging')),
            });

            // Runs after every drag, including one dropped back in the same place
            list.addEventListener('dragend', () => {
                list.classList.remove('is-dragging');
                this.check();
            });

            window.addEventListener('beforeunload', (e) => {
                if (this.dirty) e.preventDefault();
            });
        },

        order() {
            return Array.from(this.$refs.list.children, (el) => el.dataset.id).join(',');
        },

        check() {
            this.dirty = this.order() !== this.saved;
        },

        // Arrow buttons: for phones, tablets and keyboard users
        move(button, step) {
            const card = button.closest('[data-id]');
            const other = step < 0 ? card.previousElementSibling : card.nextElementSibling;
            if (!other) return;

            step < 0 ? other.before(card) : other.after(card);
            button.focus();
            this.check();
        },

        async save() {
            const meta = document.querySelector('meta[name="X-CSRF-TOKEN"]');
            const order = this.order();
            this.saving = true;

            try {
                const response = await fetch(this.$root.dataset.url, {
                    method: 'PUT',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-Requested-With': 'XMLHttpRequest',
                        'X-CSRF-TOKEN': meta.content,
                    },
                    body: JSON.stringify({ ids: order.split(',') }),
                });

                if (!response.ok) throw new Error(response.statusText);
                const json = await response.json();

                // CI4 may issue a new token after each request
                meta.content = json.csrfHash;
                document.querySelectorAll(`input[name="${json.csrfName}"]`)
                    .forEach((input) => (input.value = json.csrfHash));

                this.saved = order;
                this.check();
                Swal.fire({ icon: 'success', title: 'Order saved', text: 'The first photo is now the default color.' });
            } catch (error) {
                console.error(error);
                Swal.fire({ icon: 'error', title: 'Order not saved', text: 'Reload the page and try again.' });
            } finally {
                this.saving = false;
            }
        },
    };
}

Alpine.data('photoSort', photoSort);
window.Alpine = Alpine;
Alpine.start();