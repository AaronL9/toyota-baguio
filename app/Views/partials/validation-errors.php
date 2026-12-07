<!-- Alert -->
<div x-data x-show="$store.error.fields" class="bg-red-50 border border-red-200 text-sm text-red-800 rounded-lg p-4" role="alert" tabindex="-1" aria-labelledby="hs-with-list-label">
    <div class="flex">
        <div class="shrink-0">
            <svg class="shrink-0 size-4 mt-0.5" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <circle cx="12" cy="12" r="10" />
                <path d="m15 9-6 6" />
                <path d="m9 9 6 6" />
            </svg>
        </div>
        <div class="ms-4">
            <h3 id="hs-with-list-label" class="text-sm font-semibold">
                A problem has been occurred while submitting your data.
            </h3>
            <div class="mt-2 text-sm text-red-800">
                <ul class="list-disc space-y-1 ps-5">
                    <template x-if="$store.error.fields !== null">
                        <template x-for="[key, value] in Object.entries($store.error.fields)" :key="key">
                            <li x-text="value"></li>
                        </template>
                    </template>
                </ul>
            </div>
        </div>
    </div>
</div>
<!-- End Alert -->