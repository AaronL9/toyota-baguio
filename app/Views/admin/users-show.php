<?= $this->extend("admin/layout/admin_control_panel"); ?>
<?= $this->section("page") ?>

<?php
/**
 * @var object $user
 */
$isInactive = !empty($user->user_inactive);

$fullName = trim(implode(' ', array_filter([
    $user->user_fname ?? '',
    $user->user_mname ?? '',
    $user->user_lname ?? '',
])));
?>

<div class="w-full max-w-2xl px-2 flex flex-col gap-6">

    <!-- Header -->
    <div class="flex items-start justify-between gap-4">
        <div>
            <div class="flex items-center gap-x-3">
                <h1 class="text-2xl font-bold text-gray-800">User details</h1>
                <?php if ($isInactive): ?>
                    <span class="py-1 px-2.5 inline-flex items-center text-xs font-medium rounded-full bg-red-100 text-red-800">Disabled</span>
                <?php else: ?>
                    <span class="py-1 px-2.5 inline-flex items-center text-xs font-medium rounded-full bg-teal-100 text-teal-800">Active</span>
                <?php endif ?>
            </div>
            <p class="text-sm text-gray-500 mt-1">View account information.</p>
        </div>
        <a href="<?= site_url("admin/users/{$user->user_no}/edit") ?>"
            class="py-2 px-4 inline-flex items-center gap-x-2 text-sm font-medium rounded-lg border border-gray-200 bg-white text-gray-700 hover:bg-gray-50">
            <i class="fa-solid fa-pen text-xs"></i> Edit
        </a>
    </div>

    <!-- Flash: success -->
    <?php if (session()->getFlashdata('success')): ?>
        <div class="bg-green-50 border border-green-200 text-sm text-green-800 rounded-lg p-4" role="alert">
            <div class="flex gap-x-3">
                <svg class="shrink-0 size-4 mt-0.5" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14" />
                    <polyline points="22 4 12 14.01 9 11.01" />
                </svg>
                <p class="font-medium"><?= session()->getFlashdata('success') ?></p>
            </div>
        </div>
    <?php endif; ?>

    <!-- Personal information -->
    <div class="bg-white border border-gray-200 rounded-xl shadow-sm p-6">
        <h2 class="text-sm font-semibold text-gray-800 mb-4">Personal information</h2>
        <dl class="grid grid-cols-1 sm:grid-cols-3 gap-4">
            <div class="flex flex-col gap-1.5">
                <dt class="text-xs font-medium text-gray-600">Last name</dt>
                <dd class="text-sm text-gray-800"><?= esc($user->user_lname ?? '') ?: '—' ?></dd>
            </div>
            <div class="flex flex-col gap-1.5">
                <dt class="text-xs font-medium text-gray-600">First name</dt>
                <dd class="text-sm text-gray-800"><?= esc($user->user_fname ?? '') ?: '—' ?></dd>
            </div>
            <div class="flex flex-col gap-1.5">
                <dt class="text-xs font-medium text-gray-600">Middle name</dt>
                <dd class="text-sm text-gray-800"><?= esc($user->user_mname ?? '') ?: '—' ?></dd>
            </div>
        </dl>
    </div>

    <!-- Account -->
    <div class="bg-white border border-gray-200 rounded-xl shadow-sm p-6">
        <h2 class="text-sm font-semibold text-gray-800 mb-4">Account</h2>
        <dl class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div class="flex flex-col gap-1.5">
                <dt class="text-xs font-medium text-gray-600">Username</dt>
                <dd class="text-sm text-gray-800">@<?= esc($user->user_uname ?? '') ?></dd>
            </div>
            <div class="flex flex-col gap-1.5">
                <dt class="text-xs font-medium text-gray-600">Status</dt>
                <dd class="text-sm text-gray-800"><?= $isInactive ? 'Disabled' : 'Active' ?></dd>
            </div>
            <div class="flex flex-col gap-1.5">
                <dt class="text-xs font-medium text-gray-600">Date encoded</dt>
                <dd class="text-sm text-gray-800"><?= !empty($user->user_encode_date) ? esc(date('M d, Y h:i A', strtotime($user->user_encode_date))) : '—' ?></dd>
            </div>
        </dl>
    </div>

    <!-- Actions -->
    <div class="flex items-center justify-between pb-4">
        <a href="<?= site_url('admin/users') ?>"
            class="py-2.5 px-6 inline-flex items-center gap-x-2 text-sm font-medium rounded-lg border border-gray-200 bg-white text-gray-600 hover:bg-gray-50">
            Back to users
        </a>

        <?php if (!$isInactive): ?>
            <button type="button" data-hs-overlay="#account-status-modal"
                class="py-2.5 px-6 inline-flex items-center gap-x-2 text-sm font-medium rounded-lg bg-red-100 border border-transparent text-red-800 hover:bg-red-200 focus:outline-hidden focus:bg-red-200">
                Disable Account
            </button>
        <?php else: ?>
            <button type="button" data-hs-overlay="#account-status-modal"
                class="py-2.5 px-6 inline-flex items-center gap-x-2 text-sm font-medium rounded-lg bg-teal-100 border border-transparent text-teal-800 hover:bg-teal-200 focus:outline-hidden focus:bg-teal-200">
                Enable Account
            </button>
        <?php endif ?>
    </div>
</div>

<!-- Disable / Enable confirmation modal (Preline overlay, no JS framework needed) -->
<div id="account-status-modal"
    class="hs-overlay hidden size-full fixed top-0 start-0 z-[80] overflow-x-hidden overflow-y-auto pointer-events-none"
    role="dialog" tabindex="-1">
    <div class="hs-overlay-open:mt-7 hs-overlay-open:opacity-100 hs-overlay-open:duration-300 mt-0 opacity-0 ease-out transition-all sm:max-w-md sm:w-full m-3 sm:mx-auto">

        <?php if (!$isInactive): ?>
            <!-- Disable: DELETE /admin/users/{id} -->
            <form action="<?= site_url("admin/users/{$user->user_no}/disable") ?>" method="post"
                class="pointer-events-auto flex flex-col bg-white border border-gray-200 rounded-xl shadow-lg">
                <input type="hidden" name="_method" value="PUT">
            <?php else: ?>
                <!-- Enable: PUT /admin/users/{id}/enable -->
                <form action="<?= site_url("admin/users/{$user->user_no}/enable") ?>" method="post"
                    class="pointer-events-auto flex flex-col bg-white border border-gray-200 rounded-xl shadow-lg">
                    <input type="hidden" name="_method" value="PUT">
                <?php endif ?>
                <?= csrf_field() ?>

                <div class="flex justify-between items-start py-4 px-6 border-b border-gray-100">
                    <h3 class="text-base font-semibold text-gray-800">
                        <?= $isInactive ? 'Enable account' : 'Disable account' ?>
                    </h3>
                    <button type="button" data-hs-overlay="#account-status-modal" aria-label="Close"
                        class="size-8 inline-flex justify-center items-center rounded-full text-gray-500 hover:bg-gray-100">
                        <i class="fa-solid fa-xmark text-sm"></i>
                    </button>
                </div>

                <div class="p-6">
                    <p class="text-sm text-gray-600">
                        <?php if ($isInactive): ?>
                            Allow <span class="font-medium text-gray-800">@<?= esc($user->user_uname) ?></span> to sign in again?
                        <?php else: ?>
                            <span class="font-medium text-gray-800">@<?= esc($user->user_uname) ?></span> will no longer be able to sign in. Continue?
                        <?php endif ?>
                    </p>
                </div>

                <div class="flex justify-end gap-2 py-4 px-6 border-t border-gray-100">
                    <button type="button" data-hs-overlay="#account-status-modal"
                        class="py-2 px-4 text-sm font-medium rounded-lg border border-gray-200 bg-white text-gray-600 hover:bg-gray-50">Cancel</button>
                    <?php if ($isInactive): ?>
                        <button type="submit"
                            class="py-2 px-5 text-sm font-medium rounded-lg bg-teal-600 text-white hover:bg-teal-700">Enable</button>
                    <?php else: ?>
                        <button type="submit"
                            class="py-2 px-5 text-sm font-medium rounded-lg bg-red-600 text-white hover:bg-red-700">Disable</button>
                    <?php endif ?>
                </div>
                </form>
    </div>
</div>

<?= $this->endSection() ?>