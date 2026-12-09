import Alpine from "alpinejs";

window.Alpine = Alpine;

Alpine.data('pagination', () => ({
    next(nextPageUri) {
        if (!nextPageUri) return;

        window.location.href = nextPageUri;
    },

    previous(previousPageUri) {
        if (!previousPageUri) return;

        window.location.href = previousPageUri;
    }
}));

Alpine.start();