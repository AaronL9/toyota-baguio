<?= $this->extend("admin/layout/admin_control_panel"); ?>

<?= $this->section("page") ?>

<div x-data="account" class="w-full max-w-3xl px-2 flex flex-col gap-6">

    <!-- Page Header -->
    <div>
        <h1 class="text-2xl font-bold text-gray-800">My Account</h1>
        <p class="text-sm text-gray-500 mt-1">Manage your personal information and change your password.</p>
    </div>

    <!-- Flash: Success -->
    <?php if (session()->getFlashdata('success')): ?>
        <div id="alert-success" class="bg-green-50 border border-green-200 text-sm text-green-800 rounded-lg p-4" role="alert">
            <div class="flex gap-x-3">
                <i class="fa-solid fa-circle-check mt-0.5"></i>
                <p class="font-medium flex-1"><?= esc(session()->getFlashdata('success')) ?></p>
                <button type="button" data-hs-remove-element="#alert-success"
                    class="text-green-600 hover:text-green-800 transition-colors" aria-label="Close">
                    <i class="fa-solid fa-xmark text-xs"></i>
                </button>
            </div>
        </div>
    <?php endif; ?>

    <!-- Flash: Error -->
    <?php if (session()->getFlashdata('error')): ?>
        <div id="alert-error" class="bg-red-50 border border-red-200 text-sm text-red-800 rounded-lg p-4" role="alert">
            <div class="flex gap-x-3">
                <i class="fa-solid fa-circle-xmark mt-0.5"></i>
                <p class="font-medium flex-1"><?= esc(session()->getFlashdata('error')) ?></p>
                <button type="button" data-hs-remove-element="#alert-error"
                    class="text-red-600 hover:text-red-800 transition-colors" aria-label="Close">
                    <i class="fa-solid fa-xmark text-xs"></i>
                </button>
            </div>
        </div>
    <?php endif; ?>

    <!-- Flash: Validation errors (array) -->
    <?php if (session()->getFlashdata('errors')): ?>
        <div id="alert-errors" class="bg-red-50 border border-red-200 text-sm text-red-800 rounded-lg p-4" role="alert">
            <div class="flex gap-x-3">
                <i class="fa-solid fa-circle-xmark mt-0.5"></i>
                <ul class="flex-1 list-disc list-inside space-y-1">
                    <?php foreach ((array) session()->getFlashdata('errors') as $err): ?>
                        <li><?= esc($err) ?></li>
                    <?php endforeach; ?>
                </ul>
                <button type="button" data-hs-remove-element="#alert-errors"
                    class="text-red-600 hover:text-red-800 transition-colors self-start" aria-label="Close">
                    <i class="fa-solid fa-xmark text-xs"></i>
                </button>
            </div>
        </div>
    <?php endif; ?>

    <!-- Account Summary -->
    <div class="bg-white border border-gray-200 rounded-xl shadow-sm p-6 flex items-center gap-4">
        <div class="size-14 rounded-full bg-primary-950 text-white flex items-center justify-center text-lg font-semibold">
            <?= esc(strtoupper(mb_substr($user->user_fname, 0, 1) . mb_substr($user->user_lname, 0, 1))) ?>
        </div>
        <div>
            <p class="text-base font-semibold text-gray-800"><?= esc(trim("{$user->user_fname} {$user->user_mname} {$user->user_lname}")) ?></p>
            <p class="text-xs text-gray-500 mt-0.5"><i class="fa-regular fa-user text-[10px] mr-1"></i>@<?= esc($user->user_uname) ?></p>
        </div>
    </div>

    <!-- ── Profile Form ──────────────────────────────────────────────── -->
    <form action="<?= site_url('admin/account/profile') ?>" method="post" class="flex flex-col gap-6">
        <input type="hidden" name="_method" value="PUT">
        <?= csrf_field() ?>

        <div class="bg-white border border-gray-200 rounded-xl shadow-sm p-6">

            <h2 class="text-xs font-semibold uppercase text-gray-400 tracking-wider mb-5">Personal Information</h2>

            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">

                <!-- Last Name -->
                <div class="flex flex-col gap-1.5">
                    <label for="user_lname" class="text-xs font-medium text-gray-600">
                        Last Name <span class="text-red-500">*</span>
                    </label>
                    <input type="text" id="user_lname" name="user_lname" value="<?= esc($user->user_lname) ?>" placeholder="e.g. Dela Cruz"
                        class="py-2 px-3 block w-full border border-gray-200 bg-gray-50 rounded-lg text-sm text-gray-800 placeholder-gray-400 focus:outline-none focus:ring-2 focus:border-primary-500 focus:ring-primary-100 transition-colors duration-150" />
                </div>

                <!-- First Name -->
                <div class="flex flex-col gap-1.5">
                    <label for="user_fname" class="text-xs font-medium text-gray-600">
                        First Name <span class="text-red-500">*</span>
                    </label>
                    <input type="text" id="user_fname" name="user_fname" value="<?= esc($user->user_fname) ?>" placeholder="e.g. Juan"
                        class="py-2 px-3 block w-full border border-gray-200 bg-gray-50 rounded-lg text-sm text-gray-800 placeholder-gray-400 focus:outline-none focus:ring-2 focus:border-primary-500 focus:ring-primary-100 transition-colors duration-150" />
                </div>

                <!-- Middle Name -->
                <div class="flex flex-col gap-1.5">
                    <label for="user_mname" class="text-xs font-medium text-gray-600">
                        Middle Name <span class="text-gray-400 font-normal">(optional)</span>
                    </label>
                    <input type="text" id="user_mname" name="user_mname" value="<?= esc($user->user_mname) ?>" placeholder="e.g. Santos"
                        class="py-2 px-3 block w-full border border-gray-200 bg-gray-50 rounded-lg text-sm text-gray-800 placeholder-gray-400 focus:outline-none focus:ring-2 focus:border-primary-500 focus:ring-primary-100 transition-colors duration-150" />
                </div>

            </div>

            <!-- Username -->
            <div class="flex flex-col gap-1.5 mt-4 sm:max-w-sm">
                <label for="user_uname" class="text-xs font-medium text-gray-600">
                    Username <span class="text-red-500">*</span>
                </label>
                <div class="relative">
                    <div class="absolute inset-y-0 left-0 flex items-center pl-3 pointer-events-none">
                        <i class="fa-regular fa-user text-gray-400 text-xs"></i>
                    </div>
                    <input type="text" id="user_uname" name="user_uname" value="<?= esc($user->user_uname) ?>" placeholder="e.g. jdelacruz" autocomplete="off"
                        class="py-2 pl-8 pr-3 block w-full border border-gray-200 bg-gray-50 rounded-lg text-sm text-gray-800 placeholder-gray-400 focus:outline-none focus:ring-2 focus:border-primary-500 focus:ring-primary-100 transition-colors duration-150" />
                </div>
                <p class="text-xs text-gray-400">Must be unique. Letters and numbers only.</p>
            </div>

            <!-- Action -->
            <div class="flex justify-end mt-6">
                <button type="submit"
                    class="py-2 px-6 inline-flex items-center gap-x-2 text-sm font-medium rounded-lg bg-primary-950 text-white hover:bg-primary-800 disabled:opacity-60 disabled:cursor-not-allowed transition-colors duration-150">
                    <i class="fa-solid fa-floppy-disk text-xs"></i>
                    Save Changes
                </button>
            </div>
        </div>
    </form>

    <!-- ── Change Password Form ──────────────────────────────────────── -->
    <form action="<?= site_url('admin/account/password') ?>" method="post" autocomplete="off" novalidate
        @submit="onSubmitPassword($event)"
        class="flex flex-col gap-6">
        <input type="hidden" name="_method" value="PUT">
        <?= csrf_field() ?>

        <div class="bg-white border border-gray-200 rounded-xl shadow-sm p-6">

            <h2 class="text-xs font-semibold uppercase text-gray-400 tracking-wider mb-5">Change Password</h2>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">

                <!-- Current Password -->
                <div class="flex flex-col gap-1.5 sm:col-span-2">
                    <label for="user_pword_current" class="text-xs font-medium text-gray-600">
                        Current Password <span class="text-red-500">*</span>
                    </label>
                    <div class="relative sm:max-w-sm">
                        <div class="absolute inset-y-0 left-0 flex items-center pl-3 pointer-events-none">
                            <i class="fa-solid fa-key text-gray-400 text-xs"></i>
                        </div>
                        <input type="password" id="user_pword_current" name="user_pword_current"
                            x-model="password.current"
                            placeholder="Enter current password" autocomplete="current-password"
                            :class="touched && errors.current ? 'border-red-400 bg-red-50' : 'border-gray-200 bg-gray-50'"
                            class="py-2 pl-8 pr-10 block w-full border rounded-lg text-sm text-gray-800 placeholder-gray-400 focus:outline-none focus:ring-2 focus:border-primary-500 focus:ring-primary-100 transition-colors duration-150" />
                        <button type="button" data-hs-toggle-password='{"target": "#user_pword_current"}'
                            class="group absolute inset-y-0 right-0 flex items-center pr-3 text-gray-400 hover:text-gray-600 transition-colors">
                            <span class="group-[.active]:hidden"><i class="fa-solid fa-eye text-xs"></i></span>
                            <span class="hidden group-[.active]:block"><i class="fa-solid fa-eye-slash text-xs"></i></span>
                        </button>
                    </div>
                    <p x-show="touched && errors.current" x-cloak x-text="errors.current"
                        class="text-xs text-red-500"></p>
                </div>

                <!-- New Password -->
                <div class="flex flex-col gap-1.5">
                    <label for="user_pword" class="text-xs font-medium text-gray-600">
                        New Password <span class="text-red-500">*</span>
                    </label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 flex items-center pl-3 pointer-events-none">
                            <i class="fa-solid fa-lock text-gray-400 text-xs"></i>
                        </div>
                        <input type="password" id="user_pword" name="user_pword"
                            x-model="password.new"
                            placeholder="Min. 8 characters" autocomplete="new-password"
                            :class="touched && errors.new ? 'border-red-400 bg-red-50' : 'border-gray-200 bg-gray-50'"
                            class="py-2 pl-8 pr-10 block w-full border rounded-lg text-sm text-gray-800 placeholder-gray-400 focus:outline-none focus:ring-2 focus:border-primary-500 focus:ring-primary-100 transition-colors duration-150" />
                        <button type="button" data-hs-toggle-password='{"target": "#user_pword"}'
                            class="group absolute inset-y-0 right-0 flex items-center pr-3 text-gray-400 hover:text-gray-600 transition-colors">
                            <span class="group-[.active]:hidden"><i class="fa-solid fa-eye text-xs"></i></span>
                            <span class="hidden group-[.active]:block"><i class="fa-solid fa-eye-slash text-xs"></i></span>
                        </button>
                    </div>

                    <p x-show="touched && errors.new" x-cloak x-text="errors.new"
                        class="text-xs text-red-500"></p>
                    <p x-show="!(touched && errors.new)" class="text-xs text-gray-400">At least 8 characters. Mix letters, numbers and symbols.</p>
                </div>

                <!-- Confirm New Password -->
                <div class="flex flex-col gap-1.5">
                    <label for="user_pword_confirm" class="text-xs font-medium text-gray-600">
                        Confirm New Password <span class="text-red-500">*</span>
                    </label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 flex items-center pl-3 pointer-events-none">
                            <i class="fa-solid fa-lock-open text-gray-400 text-xs"></i>
                        </div>
                        <input type="password" id="user_pword_confirm" name="user_pword_confirm"
                            x-model="password.confirm"
                            placeholder="Re-enter new password" autocomplete="new-password"
                            :class="touched && errors.confirm ? 'border-red-400 bg-red-50' : 'border-gray-200 bg-gray-50'"
                            class="py-2 pl-8 pr-10 block w-full border rounded-lg text-sm text-gray-800 placeholder-gray-400 focus:outline-none focus:ring-2 focus:border-primary-500 focus:ring-primary-100 transition-colors duration-150" />
                        <button type="button" data-hs-toggle-password='{"target": "#user_pword_confirm"}'
                            class="group absolute inset-y-0 right-0 flex items-center pr-3 text-gray-400 hover:text-gray-600 transition-colors">
                            <span class="group-[.active]:hidden"><i class="fa-solid fa-eye text-xs"></i></span>
                            <span class="hidden group-[.active]:block"><i class="fa-solid fa-eye-slash text-xs"></i></span>
                        </button>
                    </div>

                    <!-- Error (after submit) -->
                    <p x-show="touched && errors.confirm" x-cloak x-text="errors.confirm"
                        class="text-xs text-red-500"></p>

                    <!-- Live match hint (before submit) -->
                    <p x-show="!touched && password.confirm.length" x-cloak
                        :class="passwordsMatch ? 'text-green-600' : 'text-red-500'"
                        class="text-xs"
                        x-text="passwordsMatch ? 'Passwords match.' : 'Passwords do not match.'"></p>
                </div>

            </div>

            <!-- Action -->
            <div class="flex justify-end mt-6">
                <button type="submit" :disabled="submitting"
                    class="py-2 px-6 inline-flex items-center gap-x-2 text-sm font-medium rounded-lg bg-primary-950 text-white hover:bg-primary-800 disabled:opacity-60 disabled:cursor-not-allowed transition-colors duration-150">
                    <i :class="submitting ? 'fa-solid fa-circle-notch fa-spin' : 'fa-solid fa-shield-halved'" class="text-xs"></i>
                    <span x-text="submitting ? 'Updating…' : 'Update Password'"></span>
                </button>
            </div>

        </div>
    </form>

    <!-- Info Banner -->
    <div class="flex items-center gap-3 px-4 py-3 bg-gray-50 rounded-lg border border-gray-100 mb-4">
        <i class="fa-solid fa-circle-info text-gray-400 text-sm"></i>
        <p class="text-xs text-gray-500">
            You are signed in as <span class="font-medium text-gray-700"><?= esc($user->user_uname) ?></span>.
            Changing your username takes effect immediately.
        </p>
    </div>

</div>

<?= $this->endSection() ?>