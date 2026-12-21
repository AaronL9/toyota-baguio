<?= $this->extend("admin/layout/admin-control-panel"); ?>
<?= $this->section("page") ?>


<!-- ============================================================
     PAGE WRAPPER
     ============================================================ -->
<div class="w-full max-w-3xl px-2">

    <!-- ── Breadcrumb ──────────────────────────────────────────── -->
    <nav class="mb-5" aria-label="Breadcrumb">
        <ol class="flex items-center gap-1.5 text-sm text-gray-500">
            <li><a href="#" class="hover:text-gray-800 transition-colors">Vehicles</a></li>
            <li>
                <svg class="size-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path d="m9 18 6-6-6-6" />
                </svg>
            </li>
            <li><a href="/admin/vehicles/<?= url_title($vehicle->vehicle_title, '-', true) ?>" class="hover:text-gray-800 transition-colors"><?= $vehicle->vehicle_title ?></a></li>
            <li>
                <svg class="size-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path d="m9 18 6-6-6-6" />
                </svg>
            </li>
            <li class="font-medium text-gray-800">Photos</li>
        </ol>
    </nav>

    <!-- ── Page header ─────────────────────────────────────────── -->
    <div class="flex flex-wrap items-start justify-between gap-4 mb-6">
        <div>
            <h1 class="text-2xl font-bold text-gray-800">Variant Photos</h1>
            <p class="text-sm text-gray-500 mt-1">Each color has one photo.</p>
        </div>
        <a href="/admin/vehicles/<?= url_title($vehicle->vehicle_title, '-', true) ?>/variant/photo/<?= $variant->variant_no ?>" class="py-2 px-4 inline-flex items-center gap-x-2 text-sm font-medium rounded-lg bg-gray-900 text-white hover:bg-gray-700 transition-colors">
            <svg class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <path d="M5 12h14" />
                <path d="M12 5v14" />
            </svg>
            Add photo
        </a>
    </div>

    <!-- ── Variant info banner ─────────────────────────────────── -->
    <div class="flex flex-wrap items-center justify-between gap-3 px-4 py-3 bg-gray-50 rounded-lg border border-gray-100 mb-6">
        <div class="flex items-center gap-3 text-sm">
            <i class="fa-solid fa-hexagon-nodes text-gray-400"></i>
            <div>
                <span class="font-medium text-gray-800"><?= $vehicle->vehicle_title ?></span>
                <span class="text-gray-400 ml-2">&mdash; <?= $variant->variant_model ?></span>
            </div>
        </div>
    </div>

    <!-- ============================================================
       SECTION · PHOTOS BY COLOR (one card per color)
       ============================================================ -->
    <section aria-labelledby="gallery-title">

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

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <?php foreach ($photos as $photo): ?>
                <!-- ── Card: color WITH photo ─────────────────────────── -->
                <article class="bg-white border border-gray-200 rounded-xl shadow-sm overflow-hidden">
                    <!-- Header: color name -->
                    <header class="flex items-center gap-3 px-4 py-3 border-b border-gray-100">
                        <span class="shrink-0 w-7 h-7 rounded-full border border-gray-300 shadow-inner" style="background-color:<?= $photo->color_hex_value ?>"></span>
                        <div class="min-w-0">
                            <h3 class="text-sm font-semibold text-gray-800 truncate"><?= $photo->color_title ?></h3>
                            <p class="text-xs text-gray-400 font-mono"><?= $photo->color_hex_value ?></p>
                        </div>
                    </header>

                    <!-- Photo -->
                    <div class="w-full h-44 overflow-hidden bg-gradient-to-br from-gray-200 to-gray-100 flex items-center justify-center text-gray-300">
                        <?php $img = "/uploads/img/variants/{$photo->variant_filename}" ?>
                        <?php if (file_exists($_SERVER['DOCUMENT_ROOT'] . $img)): ?>
                            <img src="<?= $img ?>" alt="<?= esc($photo->color_title) ?>" class="w-full h-full object-cover">
                        <?php else: ?>
                            <i class="fa-regular fa-image text-3xl"></i>
                        <?php endif; ?>
                    </div>

                    <!-- Footer: file + actions -->
                    <footer class="flex items-center justify-end gap-2 px-4 py-2.5 border-t border-gray-100">
                        <div class="flex items-center gap-1 shrink-0">
                            <a href="/admin/vehicles/<?= url_title($vehicle->vehicle_title, '-', true) ?>/<?= $photo->variant_no ?>/photos/<?= $photo->photo_no ?>" class="p-1.5 inline-flex items-center justify-center text-gray-400 hover:text-gray-700 hover:bg-gray-100 rounded-md transition-colors" aria-label="Edit Color" title="Edit Color">
                                <i class="fa-solid fa-pencil text-xs"></i>
                            </a>
                            <form
                                action="/admin/vehicles/<?= $vehicle->vehicle_no ?>/variants/<?= $photo->variant_no ?>/photos/<?= $photo->photo_no ?>"
                                onsubmit="return confirm('Delete this photo? This cannot be undone.')"
                                method="post">
                                <input type="hidden" name="_method" value="DELETE">
                                <?= csrf_field() ?>

                                <button type="submit" class="p-1.5 inline-flex items-center justify-center text-gray-400 hover:text-red-600 hover:bg-red-50 rounded-md transition-colors" aria-label="Delete photo" title="Delete photo">
                                    <i class="fa-solid fa-trash text-xs"></i>
                                </button>
                            </form>
                        </div>
                    </footer>
                </article>
            <?php endforeach; ?>
        </div>
    </section>
</div>

<?= $this->endSection() ?>