<?= $this->extend("admin/layout/admin-control-panel"); ?>
<?= $this->section("page") ?>
<?php
$slug  = url_title($vehicle->vehicle_title, '-', true);
$base  = "/admin/vehicles/{$vehicle->vehicle_no}/variants/{$variant->variant_no}/photos";
?>
<style>
    [x-cloak] {
        display: none !important;
    }

    /* jSuites only reacts when the pointer is on the card itself, not on its children */
    #photo-sort-list.is-dragging>* * {
        pointer-events: none;
    }
</style>

<div class="w-full max-w-3xl px-2" x-data="photoSort" data-url="<?= $base ?>/order">

    <nav class="mb-5" aria-label="Breadcrumb">
        <ol class="flex items-center gap-1.5 text-sm text-gray-500">
            <li><a href="/admin/vehicles" class="hover:text-gray-800">Vehicles</a></li>
            <li aria-hidden="true">/</li>
            <li><a href="/admin/vehicles/<?= $slug ?>" class="hover:text-gray-800"><?= esc($vehicle->vehicle_title) ?></a></li>
            <li aria-hidden="true">/</li>
            <li class="font-medium text-gray-800">Photos</li>
        </ol>
    </nav>

    <div class="flex flex-wrap items-start justify-between gap-4 mb-4">
        <div>
            <h1 class="text-2xl font-bold text-gray-800">Variant photos</h1>
            <p class="text-sm text-gray-500 mt-1"><?= esc($vehicle->vehicle_title) ?>, <?= esc($variant->variant_model) ?>. Each color has one photo.</p>
        </div>
        <div class="flex gap-2">
            <a href="/admin/vehicles/<?= $slug ?>/variant/photo/<?= $variant->variant_no ?>" class="py-2 px-4 text-sm font-medium rounded-lg border border-gray-200 bg-white text-gray-800 hover:bg-gray-50">Add photo</a>
            <button type="button" @click="save" :disabled="!dirty || saving"
                class="py-2 px-4 text-sm font-medium rounded-lg bg-gray-900 text-white hover:bg-gray-700 disabled:opacity-40 disabled:pointer-events-none"
                x-text="saving ? 'Saving…' : 'Save order'">Save order</button>
        </div>
    </div>

    <?php if (session()->getFlashdata('success')): ?>
        <div class="bg-green-50 border border-green-200 text-sm font-medium text-green-800 rounded-lg p-4 mb-3" role="alert">
            <?= esc(session()->getFlashdata('success')) ?>
        </div>
    <?php endif; ?>

    <?php if (empty($photos)): ?>
        <div class="text-center py-16 text-sm text-gray-500 border border-dashed border-gray-300 rounded-xl">
            No photos yet. Select <span class="font-medium">Add photo</span> to upload the first color.
        </div>
    <?php else: ?>
        <div class="bg-amber-50 border border-amber-200 text-amber-900 rounded-xl px-4 py-3 mb-4 text-sm">
            <p class="font-medium">The first photo is the default color of this variant.</p>
            <p class="mt-0.5">Drag a card, or use the arrows, to change the order. Then select <span class="font-medium">Save order</span>.</p>
        </div>

        <p x-show="dirty" x-cloak class="text-sm text-amber-700 mb-2" role="status">You have unsaved changes.</p>

        <div id="photo-sort-list" x-ref="list" class="flex flex-col gap-2">
            <?php foreach ($photos as $photo): ?>
                <?php $img = "/uploads/img/variants/{$photo->variant_filename}"; ?>
                <article data-id="<?= $photo->photo_no ?>"
                    class="group flex items-center gap-3 p-3 bg-white border border-gray-200 first:border-amber-400 rounded-xl cursor-grab active:cursor-grabbing">

                    <i class="fa-solid fa-grip-vertical text-gray-400" aria-hidden="true"></i>

                    <div class="shrink-0 w-24 h-16 sm:w-32 sm:h-20 rounded-lg overflow-hidden bg-gray-100 flex items-center justify-center text-gray-300">
                        <?php if (is_file($_SERVER['DOCUMENT_ROOT'] . $img)): ?>
                            <img src="<?= esc($img, 'attr') ?>" alt="<?= esc($photo->color_title, 'attr') ?>" draggable="false" class="w-full h-full object-cover">
                        <?php else: ?>
                            <i class="fa-regular fa-image text-2xl"></i>
                        <?php endif; ?>
                    </div>

                    <div class="flex-1 min-w-0">
                        <div class="flex items-center gap-2">
                            <span class="shrink-0 size-4 rounded-full border border-gray-300" style="background-color:<?= esc($photo->color_hex_value, 'attr') ?>"></span>
                            <h3 class="text-sm font-semibold text-gray-800 truncate"><?= esc($photo->color_title) ?></h3>
                        </div>
                        <span class="hidden group-first:inline-block mt-1 text-xs font-medium px-2 py-0.5 rounded-full bg-amber-100 text-amber-800">Default color</span>
                    </div>

                    <div class="flex items-center gap-1 shrink-0 text-gray-500">
                        <button type="button" @click="move($el, -1)" class="size-8 rounded-md hover:bg-gray-100 group-first:opacity-30" aria-label="Move up" title="Move up"><i class="fa-solid fa-arrow-up text-xs"></i></button>
                        <button type="button" @click="move($el, 1)" class="size-8 rounded-md hover:bg-gray-100 group-last:opacity-30" aria-label="Move down" title="Move down"><i class="fa-solid fa-arrow-down text-xs"></i></button>
                        <a href="/admin/vehicles/<?= $slug ?>/<?= $photo->variant_no ?>/photos/<?= $photo->photo_no ?>" draggable="false" class="size-8 inline-flex items-center justify-center rounded-md hover:bg-gray-100" aria-label="Edit photo" title="Edit photo"><i class="fa-solid fa-pencil text-xs"></i></a>
                        <form action="<?= $base ?>/<?= $photo->photo_no ?>" method="post" onsubmit="return confirm('Delete this photo? This cannot be undone.')">
                            <input type="hidden" name="_method" value="DELETE">
                            <?= csrf_field() ?>
                            <button type="submit" class="size-8 rounded-md hover:text-red-600 hover:bg-red-50" aria-label="Delete photo" title="Delete photo"><i class="fa-solid fa-trash text-xs"></i></button>
                        </form>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</div>
<?= $this->endSection() ?>