import Alpine from '../shared/alpine';

// alert('hello world');

Alpine.data('account', () => ({
    // ── Change password state ───────────────────────────────────────
    password: {
        current: '',
        new: '',
        confirm: '',
    },
    touched: false,     // becomes true after the first submit attempt
    submitting: false,

    init() {
        // Reset the button when the user comes back via the browser's back button
        window.addEventListener('pageshow', () => {
            this.submitting = false;
        });
    },

    // ── Client-side validation (server still validates again) ───────
    get errors() {
        const e = {};

        if (!this.password.current) {
            e.current = 'Please enter your current password.';
        }

        if (!this.password.new) {
            e.new = 'Please enter a new password.';
        } else if (this.password.new.length < 8) {
            e.new = 'New password must be at least 8 characters.';
        } else if (this.password.new === this.password.current) {
            e.new = 'New password must be different from your current password.';
        }

        if (!this.password.confirm) {
            e.confirm = 'Please confirm your new password.';
        } else if (this.password.confirm !== this.password.new) {
            e.confirm = 'Passwords do not match.';
        }

        return e;
    },

    get hasErrors() {
        return Object.keys(this.errors).length > 0;
    },

    get passwordsMatch() {
        return this.password.confirm.length > 0 && this.password.confirm === this.password.new;
    },

    // ── Submit ──────────────────────────────────────────────────────
    onSubmitPassword(event) {
        if (this.submitting) {
            event.preventDefault();
            return;
        }

        this.touched = true;

        if (this.hasErrors) {
            event.preventDefault();
            return;
        }

        // Let the browser post the form normally; just lock the button
        this.submitting = true;
    },
}));

Alpine.start();