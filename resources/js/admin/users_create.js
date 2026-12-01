import Alpine from '../shared/alpine';

Alpine.data('users_create', () => ({
    showPassword: false,
    showConfirmPassword: false,

    init() {
        alert('users_create');
    },


}));

Alpine.start();