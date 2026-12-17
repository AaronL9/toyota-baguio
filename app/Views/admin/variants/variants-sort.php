<?= $this->extend("admin/layout/admin_control_panel"); ?>

<?= $this->section("page") ?>
<nav class="mb-5" aria-label="Breadcrumb">
    <ol class="flex items-center gap-1.5 text-sm text-gray-500">
        <li><a href="/admin/vehicles" class="hover:text-gray-800 transition-colors">Vehicles</a></li>
        <li><svg class="size-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <path d="m9 18 6-6-6-6" />
            </svg></li>
        <li><a href="/admin/vehicles/<?= url_title($cc->vehicle_title, '-', true) ?>" class="hover:text-gray-800 transition-colors"><?= esc($cc->vehicle_title) ?></a></li>
        <li><svg class="size-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <path d="m9 18 6-6-6-6" />
            </svg></li>
        <li class="font-medium text-gray-800">Sort variants</li>
    </ol>
</nav>

<div class="w-full mx-auto">

    <!-- Vehicle banner -->
    <div class="flex items-center gap-4 bg-white border border-gray-200 rounded-xl p-5 mb-6">

        <!-- Icon -->
        <div class="size-14 rounded-xl bg-gray-100 border border-gray-200 flex items-center justify-center flex-shrink-0">
            <svg class="size-7 text-gray-500" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
                <path d="M5 17H3a2 2 0 0 1-2-2V9a2 2 0 0 1 2-2h1m15 10h2a2 2 0 0 0 2-2V9a2 2 0 0 0-2-2h-1M8 17h8M7 9l1-4h8l1 4" />
                <circle cx="7.5" cy="17.5" r="1.5" />
                <circle cx="16.5" cy="17.5" r="1.5" />
            </svg>
        </div>

        <!-- Info -->
        <div class="flex-1 min-w-0">
            <p class="text-lg font-medium text-gray-900 leading-tight"><?= esc($cc->vehicle_title) ?></p>
            <p class="text-sm text-gray-500 mt-0.5"><?= esc($cc->vehicle_tagline) ?></p>
        </div>

    </div>

    <!-- Section header -->
    <div class="flex items-center justify-between gap-3 mb-4">
        <div>
            <p class="text-sm font-medium text-gray-800">
                Sort variants
                <span class="font-normal text-gray-400 text-xs ml-1">(5)</span>
            </p>
            <p class="text-xs text-gray-500 mt-0.5">Drag a variant by its handle to change the order customers see.</p>
        </div>

        <div class="flex items-center gap-2">
            <button x-data="saveBtn" @click="save" type="button" id="save-order"
                class="inline-flex items-center gap-1.5 text-sm font-medium py-1.5 px-3 rounded-lg bg-gray-900 text-white hover:bg-gray-700 transition-colors whitespace-nowrap">
                <svg class="size-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M20 6 9 17l-5-5" />
                </svg>
                Save order
            </button>
        </div>
    </div>

    <!-- Hint -->
    <div class="flex items-start gap-2.5 bg-blue-50 border border-blue-100 text-blue-800 rounded-xl px-4 py-3 mb-4">
        <svg class="size-4 mt-0.5 flex-shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
            <circle cx="12" cy="12" r="10" />
            <path d="M12 16v-4M12 8h.01" />
        </svg>
        <p class="text-xs leading-relaxed">The new order is only applied after you select <span class="font-medium">Save order</span>. The default variant keeps its badge wherever you place it.</p>
    </div>

    <!-- Sortable list -->
    <div id="variant-sort-list" class="flex flex-col gap-2">
        <?php foreach ($variants as $row): ?>
            <div data-id="<?= $row->variant_no ?>" class="sort-item flex items-center gap-4 bg-white border border-gray-200 rounded-xl p-3 pe-4 hover:border-gray-300 transition-colors">

                <!-- Drag handle -->
                <button type="button"
                    class="drag-handle size-9 inline-flex items-center justify-center rounded-lg text-gray-400 hover:bg-gray-100 hover:text-gray-700 cursor-grab active:cursor-grabbing focus:outline-hidden focus-visible:ring-2 focus-visible:ring-gray-300 transition-colors flex-shrink-0"
                    title="Drag to reorder" aria-label="Drag to reorder">
                    <svg class="size-4" viewBox="0 0 24 24" fill="currentColor">
                        <circle cx="9" cy="6" r="1.5" />
                        <circle cx="15" cy="6" r="1.5" />
                        <circle cx="9" cy="12" r="1.5" />
                        <circle cx="15" cy="12" r="1.5" />
                        <circle cx="9" cy="18" r="1.5" />
                        <circle cx="15" cy="18" r="1.5" />
                    </svg>
                </button>

                <!-- Position -->
                <!-- <span class="sort-position size-7 inline-flex items-center justify-center rounded-md bg-gray-100 border border-gray-200 text-xs font-medium text-gray-600 flex-shrink-0">1</span> -->

                <!-- Name + subtitle -->
                <div class="flex-1 min-w-0">
                    <p class="text-sm font-medium text-gray-900 leading-snug truncate"><?= $row->variant_model ?></p>
                </div>

                <!-- Status -->
                <div class="inline-flex items-center gap-1.5 flex-shrink-0">
                    <?php if ($row->variant_isdefault): ?>
                        <span class="inline-flex items-center gap-1 text-[11px] font-medium px-2 py-0.5 rounded-full border bg-amber-50 text-amber-700 border-amber-100">
                            <i class="fa-solid fa-star text-[9px]"></i>
                            Default
                        </span>
                    <?php endif; ?>
                    <span class="text-[11px] font-medium px-2 py-0.5 rounded-full border bg-blue-50 text-blue-700 border-blue-100">Active</span>
                </div>
            </div>
        <?php endforeach; ?>

        <!-- <div data-id="1" class="sort-item flex items-center gap-4 bg-white border border-gray-200 rounded-xl p-3 pe-4 hover:border-gray-300 transition-colors">

            <button type="button"
                class="drag-handle size-9 inline-flex items-center justify-center rounded-lg text-gray-400 hover:bg-gray-100 hover:text-gray-700 cursor-grab active:cursor-grabbing focus:outline-hidden focus-visible:ring-2 focus-visible:ring-gray-300 transition-colors flex-shrink-0"
                title="Drag to reorder" aria-label="Drag to reorder">
                <svg class="size-4" viewBox="0 0 24 24" fill="currentColor">
                    <circle cx="9" cy="6" r="1.5" />
                    <circle cx="15" cy="6" r="1.5" />
                    <circle cx="9" cy="12" r="1.5" />
                    <circle cx="15" cy="12" r="1.5" />
                    <circle cx="9" cy="18" r="1.5" />
                    <circle cx="15" cy="18" r="1.5" />
                </svg>
            </button>

            <span class="sort-position size-7 inline-flex items-center justify-center rounded-md bg-gray-100 border border-gray-200 text-xs font-medium text-gray-600 flex-shrink-0">1</span>

            <div class="flex-1 min-w-0">
                <p class="text-sm font-medium text-gray-900 leading-snug truncate">Model 1.5 E MT</p>
                <p class="text-xs text-gray-500 mt-0.5 truncate">1.5L petrol, 6-speed manual</p>
            </div>

            <div class="hidden md:flex flex-wrap gap-1 max-w-xs justify-end">
                <span class="text-[11px] px-2 py-0.5 rounded-md bg-gray-100 text-gray-500 border border-gray-200">Pearl White</span>
                <span class="text-[11px] px-2 py-0.5 rounded-md bg-gray-100 text-gray-500 border border-gray-200">Jet Black</span>
                <span class="text-[11px] px-2 py-0.5 rounded-md bg-gray-100 text-gray-500 border border-gray-200">Silver</span>
            </div>

            <p class="hidden sm:block w-28 text-end text-sm font-medium text-gray-900 flex-shrink-0">₱ 798,000</p>

            <div class="inline-flex items-center gap-1.5 flex-shrink-0">
                <span class="inline-flex items-center gap-1 text-[11px] font-medium px-2 py-0.5 rounded-full border bg-amber-50 text-amber-700 border-amber-100">
                    <i class="fa-solid fa-star text-[9px]"></i>
                    Default
                </span>
                <span class="text-[11px] font-medium px-2 py-0.5 rounded-full border bg-blue-50 text-blue-700 border-blue-100">Active</span>
            </div>
        </div> -->


    </div>

    <!-- Empty state (show when there are no variants) -->
    <div class="hidden text-center py-16 text-gray-400 text-sm bg-white border border-dashed border-gray-200 rounded-xl">
        There are no variants to sort.
        <a href="/admin/vehicles/<?= url_title($cc->vehicle_title, '-', true) ?>/new" class="text-primary-600 hover:underline ml-1">Add a variant.</a>
    </div>

    <!-- Footer -->
    <div class="flex justify-between items-center mt-5">
        <p class="text-sm text-gray-500">
            <span class="font-medium text-gray-800">5</span> variants
        </p>
        <p class="text-xs text-gray-400">Unsaved changes will be lost if you leave this page.</p>
    </div>

</div>

<script>
    window.APP = {
        flash: <?= json_encode(session()->getFlashdata()) ?>
    }
</script>
<?= $this->endSection() ?>