<?php

/**
 * @var object $cc
 * @var array $colors
 */
?>

<?= $this->extend("admin/layout/admin-control-panel"); ?>

<?= $this->section("breadcrump") ?>

<?= $this->endSection() ?>

<?= $this->section("page") ?>
<div class="w-full max-w-xl px-2">

    <nav class="mb-5" aria-label="Breadcrumb">
        <ol class="flex items-center gap-1.5 text-sm text-gray-500">
            <li><a href="/admin/vehicles" class="hover:text-gray-800 transition-colors">Vehicles</a></li>
            <li>
                <svg class="size-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path d="m9 18 6-6-6-6" />
                </svg>
            </li>
            <li>
                <a href="/admin/vehicles/<?= url_title($cc->vehicle_title, '-', true) ?>" class="hover:text-gray-800 transition-colors"><?= $cc->vehicle_title ?></a>
            </li>
            <li>
                <svg class="size-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path d="m9 18 6-6-6-6" />
                </svg>
            </li>
            <li class="font-medium text-gray-800">Edit Photo Color</li>
        </ol>
    </nav>

    <!-- Page Header -->
    <div class="mb-6">
        <h1 class="text-2xl font-bold text-gray-800">Variant Photo</h1>
        <p class="text-sm text-gray-500 mt-1">Edit and manage photos for this variant.</p>
    </div>

    <!-- ── Variant Info Banner ─────────────────────────────────────── -->
    <div class="flex items-center gap-3 px-4 py-3 bg-gray-50 rounded-lg border border-gray-100 mb-6">
        <i class="fa-solid fa-hexagon-nodes text-gray-400"></i>
        <div class="text-sm">
            <span class="font-medium text-gray-800"><?= esc($cc->vehicle_title) ?></span>
            <?php if (!empty($cc->variant_model)): ?>
                <span class="text-gray-400 ml-2">&mdash; <?= esc($cc->variant_model) ?></span>
            <?php endif; ?>
        </div>
    </div>

    <!-- Flash: error -->
    <?php if (session()->getFlashdata('error')): ?>
        <div class="bg-red-50 border border-red-200 text-sm text-red-800 rounded-lg p-4 mb-2" role="alert">
            <div class="flex gap-x-3">
                <svg class="shrink-0 size-4 mt-0.5" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <circle cx="12" cy="12" r="10" />
                    <path d="m15 9-6 6" />
                    <path d="m9 9 6 6" />
                </svg>
                <p class="font-medium"><?= session()->getFlashdata('error') ?></p>
            </div>
        </div>
    <?php endif; ?>

    <!-- Flash: success -->
    <?php if (session()->getFlashdata('success')): ?>
        <div class="bg-green-50 border border-green-200 text-sm text-green-800 rounded-lg p-4 mb-2" role="alert">
            <div class="flex gap-x-3">
                <svg class="shrink-0 size-4 mt-0.5" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14" />
                    <polyline points="22 4 12 14.01 9 11.01" />
                </svg>
                <p class="font-medium"><?= session()->getFlashdata('success') ?></p>
            </div>
        </div>
    <?php endif; ?>

    <!-- ── Upload Card ─────────────────────────────────────────────── -->
    <div class="bg-white border border-gray-200 rounded-xl shadow-sm overflow-hidden mb-6">

        <!-- Card header: CURRENT color -->
        <!-- PHP: current color swatch (hex), title and hex value -->
        <header class=" flex items-center justify-between gap-3 px-6 py-4 border-b border-gray-100">
            <div class="flex items-center gap-3 min-w-0">
                <span class="shrink-0 w-10 h-10 rounded-full border border-gray-300 shadow-inner" style="background-color:<?= $cc->color_hex_value ?>"></span>
                <div class="min-w-0">
                    <p class="text-xs text-gray-400">Current color</p>
                    <h2 class="text-base font-semibold text-gray-800 truncate"><?= $cc->color_title ?></h2>
                </div>
            </div>
            <span class="shrink-0 font-mono text-xs text-gray-500 py-1 px-2.5 rounded-md bg-gray-100"><?= $cc->color_hex_value ?></span>
        </header>

        <div class="w-full aspect-video bg-gradient-to-br from-gray-200 to-gray-100 flex items-center justify-center text-gray-300">
            <?php $img = "/uploads/img/variants/{$cc->variant_filename}" ?>
            <?php if (file_exists($_SERVER['DOCUMENT_ROOT'] . $img)): ?>
                <img src="<?= $img ?>" class="w-full h-full object-cover object-top">
            <?php else: ?>
                <i class="fa-regular fa-image text-4xl"></i>
            <?php endif; ?>
        </div>

        <form
            action="/admin/vehicles/<?= $cc->vehicle_no ?>/variants/<?= $cc->variant_no ?>/photos/<?= $cc->photo_no ?>"
            method="post"
            enctype="multipart/form-data"
            class="flex flex-col gap-5 p-6 border-t border-gray-100">

            <input type="hidden" name="_method" value="PUT">
            <?= csrf_field() ?>

            <div>
                <label for="hs-multiple-with-option-template" class="block text-sm font-medium mb-2">Select Color <span class="text-red-600">*</span></label>
                <select id="hs-multiple-with-option-template" name="color_no" :disabled="isNotAvailable" data-hs-select='{
          "placeholder": "Select option...",
          "hasSearch": true,
          "searchClasses": "block w-full sm:text-sm bg-transparent border-layer-line rounded-lg text-foreground placeholder:text-muted-foreground-1 focus:border-primary-focus focus:ring-primary-focus before:absolute before:inset-0 before:z-1 py-1.5 sm:py-2 px-3",
          "toggleTag": "<button type=\"button\" aria-expanded=\"false\"></button>",
          "toggleClasses": "hs-select-disabled:pointer-events-none hs-select-disabled:opacity-50 relative py-3 ps-4 pe-9 flex text-nowrap w-full cursor-pointer bg-layer border border-layer-line text-layer-foreground rounded-lg text-start text-sm hover:bg-layer-hover focus:outline-hidden focus:bg-layer-focus",
          "dropdownClasses": "mt-2 z-50 w-full max-h-72 p-1 space-y-0.5 bg-select border border-select-line rounded-lg shadow-xl overflow-hidden overflow-y-auto [&::-webkit-scrollbar]:w-2 [&::-webkit-scrollbar-thumb]:rounded-none [&::-webkit-scrollbar-track]:bg-scrollbar-track [&::-webkit-scrollbar-thumb]:bg-scrollbar-thumb",
          "optionClasses": "py-2 px-4 w-full text-sm text-select-item-foreground cursor-pointer hover:bg-select-item-hover rounded-lg focus:outline-hidden focus:bg-select-item-focus",
          "optionTemplate": "<div class=\"flex items-center\"><div class=\"me-2\" data-icon></div><div><div class=\"hs-selected:font-semibold text-sm text-foreground\" data-title></div></div><div class=\"ms-auto\"><span class=\"hidden hs-selected:block\"><svg class=\"shrink-0 size-4 text-primary\" xmlns=\"http://www.w3.org/2000/svg\" width=\"16\" height=\"16\" fill=\"currentColor\" viewBox=\"0 0 16 16\"><path d=\"M12.736 3.97a.733.733 0 0 1 1.047 0c.286.289.29.756.01 1.05L7.88 12.01a.733.733 0 0 1-1.065.02L3.217 8.384a.757.757 0 0 1 0-1.06.733.733 0 0 1 1.047 0l3.052 3.093 5.4-6.425a.247.247 0 0 1 .02-.022Z\"/></svg></span></div></div>",
          "extraMarkup": "<div class=\"absolute top-1/2 end-3 -translate-y-1/2\"><svg class=\"shrink-0 size-3.5 text-muted-foreground-1\" xmlns=\"http://www.w3.org/2000/svg\" width=\"24\" height=\"24\" viewBox=\"0 0 24 24\" fill=\"none\" stroke=\"currentColor\" stroke-width=\"2\" stroke-linecap=\"round\" stroke-linejoin=\"round\"><path d=\"m7 15 5 5 5-5\"/><path d=\"m7 9 5-5 5 5\"/></svg></div>"
              }' class="hidden">
                    <option value="">Choose</option>
                    <?php foreach ($colors as $color): ?>
                        <option value="<?= $color->color_no ?>" data-hs-select-option='{ 
                "icon": "<div class=\"w-4 h-4 rounded-full border border-gray-300\" style=\"background-color: <?= $color->color_hex_value ?>\"></div>"
                }'>
                            <?= $color->color_title ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <!-- Flash: error -->
            <?php if (session()->getFlashdata('userfile_error')): ?>
                <div class="bg-red-50 border border-red-200 text-sm text-red-800 rounded-lg p-4" role="alert">
                    <div class="flex gap-x-3">
                        <svg class="shrink-0 size-4 mt-0.5" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <circle cx="12" cy="12" r="10" />
                            <path d="m15 9-6 6" />
                            <path d="m9 9 6 6" />
                        </svg>
                        <p class="font-medium"><?= session()->getFlashdata('userfile_error') ?></p>
                    </div>
                </div>
            <?php endif; ?>

            <!-- Submit Button -->
            <div class="flex items-center justify-end pt-2 border-t border-gray-100">
                <button type="submit" class="py-2 px-6 inline-flex items-center gap-x-2 text-sm font-medium rounded-lg bg-gray-900 text-white hover:bg-gray-700 transition-colors">
                    <svg class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M20 6 9 17l-5-5" />
                    </svg>
                    Save changes
                </button>
            </div>
        </form>
    </div>
</div>
<?= $this->endSection() ?>