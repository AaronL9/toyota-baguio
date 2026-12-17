import jSuites from 'jsuites';
import Swal from 'sweetalert2';

const variantSortListElem = document.getElementById('variant-sort-list');
const token = document.querySelector(`meta[name="X-CSRF-TOKEN"]`);

jSuites.sorting(variantSortListElem, {
    ondrop: function (container) {
        console.log(container.firstElementChild);
    }
});

// Btn
const saveBtn = document.getElementById('save-order');

if (saveBtn instanceof HTMLButtonElement) {
    saveBtn.addEventListener('click', async () => {
        variantSortListElem.children;

        const variants = [];
        Array.from(variantSortListElem.children).forEach((elem, index) => {
            variants.push({
                'id': elem.dataset.id,
                'order': index + 1
            });
        });

        try {
            const response = await fetch(window.location.href, {
                method: 'PUT',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': token.content
                },
                body: JSON.stringify(variants)
            });

            if (!response.ok) {
                console.log(response.statusText);
                return;
            }

            const json = await response.json();

            Swal.fire({
                icon: 'success',
                title: 'Successfully Saved',
            });
        } catch (error) {
            console.log(error);
        }
    });
};
