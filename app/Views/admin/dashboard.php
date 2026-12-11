<?= $this->extend("admin/layout/admin_control_panel"); ?>

<?= $this->section("page") ?>

<style>
    /* Self-contained so the switch renders even if Tailwind hasn't been rebuilt */
    .maint-switch input {
        position: absolute;
        opacity: 0;
        width: 0;
        height: 0;
    }

    .maint-switch .track {
        position: relative;
        display: block;
        flex-shrink: 0;
        width: 44px;
        height: 24px;
        border-radius: 9999px;
        background: #d1d5db;
        transition: background-color .2s;
    }

    .maint-switch .track::after {
        content: "";
        position: absolute;
        top: 2px;
        left: 2px;
        width: 20px;
        height: 20px;
        border-radius: 9999px;
        background: #fff;
        box-shadow: 0 1px 2px rgba(0, 0, 0, .3);
        transition: transform .2s;
    }

    .maint-switch input:checked~.track {
        background: #f59e0b;
    }

    .maint-switch input:checked~.track::after {
        transform: translateX(20px);
    }

    .maint-switch input:focus-visible~.track {
        outline: 2px solid #f59e0b;
        outline-offset: 2px;
    }

    .maint-switch .label-on {
        display: none;
        min-width: 10rem;
    }

    .maint-switch .label-off {
        min-width: 10rem;
    }

    .maint-switch input:checked~.label-off {
        display: none;
    }

    .maint-switch input:checked~.label-on {
        display: block;
    }
</style>

<div class="w-full max-w-5xl px-2 flex flex-col gap-6">

    <!-- Page Header -->
    <div>
        <h1 class="text-2xl font-bold text-gray-800">Dashboard</h1>
        <p class="text-sm text-gray-500 mt-1">Overview of your system and quick controls.</p>
    </div>

    <!-- ── Stats ─────────────────────────────────────────────────────── -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">

        <!-- ── Maintenance Mode ──────────────────────────────────────────── -->
        <form action="<?= site_url('admin/dashboard') ?>" method="post" class="flex flex-col gap-6">
            <?= csrf_field() ?>
            <input type="hidden" name="_method" value="PUT">

            <div class="bg-white border border-gray-200 rounded-xl shadow-sm p-6">

                <h2 class="text-xs font-semibold uppercase text-gray-400 tracking-wider mb-5">Website Status</h2>

                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-5">

                    <div class="flex items-start gap-4">
                        <div class="size-11 rounded-lg bg-amber-100 text-amber-600 flex items-center justify-center shrink-0">
                            <i class="fa-solid fa-screwdriver-wrench"></i>
                        </div>

                        <div>
                            <p class="text-sm font-semibold text-gray-800">Maintenance Mode</p>
                            <p class="text-xs text-gray-500 mt-1 max-w-md">
                                Turn this on to show a maintenance page to website visitors.
                                Administrators can still access the system.
                            </p>
                        </div>
                    </div>

                    <!-- Switch (pure CSS, no JS) -->
                    <label for="maintenance" class="maint-switch inline-flex items-center gap-3 cursor-pointer">
                        <input type="checkbox" id="maintenance" name="status" value="1" <?= $maintenance->config_value ? 'checked' : '' ?> />
                        <span class="track"></span>
                        <span class="label-off text-xs font-medium text-green-600">Live &middot; visitors can access</span>
                        <span class="label-on text-xs font-medium text-amber-600">Under maintenance</span>
                    </label>

                </div>

                <!-- Action -->
                <div class="flex justify-end mt-6 pt-5 border-t border-gray-100">
                    <button type="submit"
                        class="py-2 px-6 inline-flex items-center gap-x-2 text-sm font-medium rounded-lg bg-primary-950 text-white hover:bg-primary-800 disabled:opacity-60 disabled:cursor-not-allowed transition-colors duration-150">
                        <i class="fa-solid fa-floppy-disk text-xs"></i>
                        Save Status
                    </button>
                </div>

            </div>
        </form>

    </div>

    <?= $this->endSection() ?>