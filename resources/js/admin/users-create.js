import Alpine from '../shared/alpine';

Alpine.data('users_create', () => ({
    showPassword: false,
    showConfirm: false,
}));

Alpine.start();