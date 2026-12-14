<?= $this->extend("admin/layout/admin-control-panel"); ?>

<?= $this->section("page") ?>

<div class="w-full max-w-3xl px-2 flex flex-col gap-6">

    <!-- Page Header -->
    <div>
        <h1 class="text-2xl font-bold text-gray-800">Access Restricted</h1>
        <p class="text-sm text-gray-500 mt-1">Your account doesn't have any modules assigned yet.</p>
    </div>

    <!-- Message Card -->
    <div class="bg-white border border-gray-200 rounded-xl shadow-sm px-6 py-12 flex flex-col items-center text-center">

        <div class="size-16 rounded-full bg-amber-100 text-amber-600 flex items-center justify-center">
            <i class="fa-solid fa-lock text-2xl"></i>
        </div>

        <h2 class="mt-6 text-lg font-semibold text-gray-800">No modules available</h2>

        <p class="mt-2 text-sm text-gray-500 max-w-md">
            You don't have access to any module at the moment.
            Please contact the administrator to have the modules you need assigned to your account.
        </p>

        <div class="mt-8 flex flex-col sm:flex-row items-center gap-3">

            <form action="/admin/logout" method="post">
                <?= csrf_field() ?>
                <button type="submit"
                    class="py-2 px-6 inline-flex items-center gap-x-2 text-sm font-medium rounded-lg bg-primary-950 text-white hover:bg-primary-800 transition-colors duration-150">
                    <i class="fa-solid fa-right-from-bracket text-xs"></i>
                    Sign Out
                </button>
            </form>

        </div>
    </div>

    <!-- Info Banner -->
    <div class="flex items-center gap-3 px-4 py-3 bg-gray-50 rounded-lg border border-gray-100 mb-4">
        <i class="fa-solid fa-circle-info text-gray-400 text-sm"></i>
        <p class="text-xs text-gray-500">
            Once the administrator grants you access, refresh this page or sign in again to see your modules.
        </p>
    </div>

</div>

<?= $this->endSection() ?>