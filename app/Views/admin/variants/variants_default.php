<?= $this->extend("admin/layout/admin_control_panel"); ?>
<?= $this->section("page") ?>

<nav class="mb-5" aria-label="Breadcrumb">
    <ol class="flex items-center gap-1.5 text-sm text-gray-500">
        <li><a href="/admin/vehicles" class="hover:text-gray-800 transition-colors">Vehicles</a></li>
        <li>
            <svg class="size-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <path d="m9 18 6-6-6-6" />
            </svg>
        </li>
        <li>
            <a href="/admin/vehicles/<?= url_title(esc($cc->vehicle_title), '-', true) ?>" class="hover:text-gray-800 transition-colors">
                <?= esc($cc->vehicle_title) ?>
            </a>
        </li>
        <li>
            <svg class="size-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <path d="m9 18 6-6-6-6" />
            </svg>
        </li>
        <li class="font-medium text-gray-800">Default Variant</li>
    </ol>
</nav>

<form x-data="variants_default" @submit.prevent="submitForm($event)" method="post" class="flex flex-col gap-4 w-full max-w-3xl">
    <?= csrf_field() ?>
    <input type="hidden" name="vehicle_no" value="<?= $cc->vehicle_no ?>">

    <!-- Select -->
    <div>
        <label for="hs-multiple-with-option-template" class="block text-sm font-medium mb-2">Current Default Variant <span class="text-red-600">*</span></label>
        <select id="hs-multiple-with-option-template" name="variant" data-hs-select='{
              "placeholder": "Select multiple options...",
              "toggleTag": "<button type=\"button\" aria-expanded=\"false\"></button>",
              "toggleClasses": "hs-select-disabled:pointer-events-none hs-select-disabled:opacity-50 relative py-3 ps-4 pe-9 flex text-nowrap w-full cursor-pointer bg-layer border border-layer-line text-layer-foreground rounded-lg text-start text-sm hover:bg-layer-hover focus:outline-hidden focus:bg-layer-focus",
              "dropdownClasses": "mt-2 z-50 w-full max-h-72 p-1 space-y-0.5 bg-select border border-select-line rounded-lg shadow-xl overflow-hidden overflow-y-auto [&::-webkit-scrollbar]:w-2 [&::-webkit-scrollbar-thumb]:rounded-none [&::-webkit-scrollbar-track]:bg-scrollbar-track [&::-webkit-scrollbar-thumb]:bg-scrollbar-thumb",
              "optionClasses": "py-2 px-4 w-full text-sm text-select-item-foreground cursor-pointer hover:bg-select-item-hover rounded-lg focus:outline-hidden focus:bg-select-item-focus",
              "optionTemplate": "<div class=\"flex items-center\"><div class=\"me-2\" data-icon></div><div><div class=\"hs-selected:font-semibold text-sm text-foreground\" data-title></div></div><div class=\"ms-auto\"><span class=\"hidden hs-selected:block\"><svg class=\"shrink-0 size-4 text-primary\" xmlns=\"http://www.w3.org/2000/svg\" width=\"16\" height=\"16\" fill=\"currentColor\" viewBox=\"0 0 16 16\"><path d=\"M12.736 3.97a.733.733 0 0 1 1.047 0c.286.289.29.756.01 1.05L7.88 12.01a.733.733 0 0 1-1.065.02L3.217 8.384a.757.757 0 0 1 0-1.06.733.733 0 0 1 1.047 0l3.052 3.093 5.4-6.425a.247.247 0 0 1 .02-.022Z\"/></svg></span></div></div>",
                "extraMarkup": "<div class=\"absolute top-1/2 end-3 -translate-y-1/2\"><svg class=\"shrink-0 size-3.5 text-muted-foreground-1\" xmlns=\"http://www.w3.org/2000/svg\" width=\"24\" height=\"24\" viewBox=\"0 0 24 24\" fill=\"none\" stroke=\"currentColor\" stroke-width=\"2\" stroke-linecap=\"round\" stroke-linejoin=\"round\"><path d=\"m7 15 5 5 5-5\"/><path d=\"m7 9 5-5 5 5\"/></svg></div>"
                  }' class="hidden">
            <?php foreach ($variants as $row): ?>
                <option value="<?= $row->variant_no ?>" <?= $row->variant_isdefault ? 'selected' : '' ?>><?= $row->variant_model ?></option>
            <?php endforeach; ?>
        </select>
    </div>
    <!-- End Select -->

    <!-- Actions -->
    <div class="flex justify-start pt-4">
        <button
            :disabled="loading"
            type="submit"
            class="py-2 px-6 inline-flex items-center gap-x-2 text-sm font-medium rounded-lg bg-primary-950 border border-primary-line text-primary-foreground hover:bg-primary-hover focus:outline-hidden focus:bg-primary-hover disabled:opacity-50 disabled:pointer-events-none">
            <span x-show="loading" class="animate-spin inline-block size-4 border-3 border-current border-t-transparent rounded-[999px] text-primary-foreground" role="status" aria-label="loading"></span>
            <span x-text="loading ? 'Loading...' : 'Save'"></span>
        </button>
    </div>
</form>


<?= $this->endSection() ?>