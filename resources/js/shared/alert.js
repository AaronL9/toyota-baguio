/**
 * Generate an alert HTML element.
 *
 * @param {string} message
 * @returns {string}
 */
export function createSuccessAlert(message) {
    return `
        <div
            id="dismiss-alert"
            class="hs-removing:translate-x-5 hs-removing:opacity-0 transition duration-300 bg-teal-50 border border-teal-200 text-sm text-teal-800 rounded-lg p-4"
            role="alert"
        >
            <div class="flex">
                <div class="shrink-0">
                    <svg class="shrink-0 size-4 mt-0.5" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M12 22c5.523 0 10-4.477 10-10S17.523 2 12 2 2 6.477 2 12s4.477 10 10 10z" />
                        <path d="m9 12 2 2 4-4" />
                    </svg>
                </div>

                <div class="ms-2">
                    <h3 class="text-sm font-medium">
                        ${message}
                    </h3>
                </div>
            </div>
        </div>
    `;
}