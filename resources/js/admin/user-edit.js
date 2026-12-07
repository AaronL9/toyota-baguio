import Alpine from '../shared/alpine';
import HSOverlay from "@preline/overlay/non-auto";
import { createSuccessAlert } from '../shared/alert';

Alpine.store('alert', {
    html: '',
});

Alpine.store('error', {
    fields: null
});

Alpine.data('form', () => ({
    /**
     * Submits the form via AJAX.
     * 
     * @param {Event} event - The event object from the form submission.
     */
    async ajaxSubmit(event) {
        try {
            HSOverlay.open('#hs-scale-animation-modal');
            Alpine.store('error').fields = null;
            Alpine.store('alert').html = null;

            const form = event.currentTarget;

            if (!(form instanceof HTMLFormElement)) return;

            const uri = form.action;

            const response = await fetch(uri, {
                method: 'POST',
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                },
                body: new FormData(form)
            });

            const data = await response.json();

            if (!response.ok) {
                Alpine.store('error').fields = data.error;
                console.log(data);
                return;
            }

            Alpine.store('alert').html = createSuccessAlert('User updated successfully.');
        } catch (error) {
            console.error('Error submitting form:', error);
        } finally {
            HSOverlay.close('#hs-scale-animation-modal');
        }
    }
}));

Alpine.data('UserEdit', () => ({
    /**
     * Resets the password for the user.
     * 
     * @param {Event} event - The event object from the form submission.
     */
    async resetPassword(event) {
        try {
            HSOverlay.close('#reset-password-modal');
            HSOverlay.open('#hs-scale-animation-modal');
            Alpine.store('alert').html = null;

            const form = event.currentTarget;

            if (!(form instanceof HTMLFormElement)) return;

            const uri = form.action;

            const response = await fetch(uri, {
                method: 'POST',
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                },
                body: new FormData(form),
            });

            const data = await response.json();

            Alpine.store('alert').html = createSuccessAlert('User password reset successfully.');
        } catch (error) {
            console.error('Error resetting password:', error);
        } finally {
            HSOverlay.close('#hs-scale-animation-modal');
        }
    }
}));

Alpine.start();