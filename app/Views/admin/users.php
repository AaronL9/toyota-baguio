<?= $this->extend("admin/layout/admin-control-panel"); ?>

<?= $this->section("breadcrump") ?>
<?= $this->endSection() ?>

<?= $this->section("page") ?>
<div class="w-full mx-auto">
    <div class="mb-4">
        <h1 class="text-2xl font-bold text-gray-800">
            Users
        </h1>
        <p class="text-sm text-gray-500 mt-1">Manage your user list below.</p>
    </div>

    <div class="flex flex-col min-w-full py-5 mx-auto">
        <!-- Header -->
        <div class="mb-5 flex justify-between">
            <div class="relative max-w-xs">
                <form>
                    <label for="hs-table-search" class="sr-only">Search</label>
                    <input type="text" name="search" id="search" value="<?= $search ?>" class="py-1.5 sm:py-2 px-3 ps-9 block w-full bg-layer border-layer-line shadow-2xs rounded-lg sm:text-sm text-foreground placeholder:text-muted-foreground-1 focus:z-10 focus:border-primary-focus focus:ring-primary-focus disabled:opacity-50 disabled:pointer-events-none" placeholder="Search for users">
                    <button type="submit" class="sr-only">Search</button>
                    <div class="absolute inset-y-0 start-0 flex items-center pointer-events-none ps-3">
                        <svg class="size-4 text-muted-foreground" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <circle cx="11" cy="11" r="8" />
                            <path d="m21 21-4.3-4.3" />
                        </svg>
                    </div>
                </form>
            </div>

            <a href="/admin/users/create" class="py-2 px-3 inline-flex items-center gap-x-2 text-sm font-medium rounded-lg bg-primary-950 border border-primary-line text-primary-foreground hover:bg-primary-hover focus:outline-hidden disabled:opacity-50 disabled:pointer-events-none">
                Add
            </a>
        </div>
        <!-- End Header -->

        <div class="-m-1.5 overflow-x-auto">
            <div class="p-1.5 min-w-full min-h-full inline-block align-middle">
                <div class="rounded-lg border border-gray-200 overflow-hidden mt-1 max-h-[calc(100vh-350px)] overflow-y-auto">
                    <table id="users-table" class="min-w-full h-full divide-y divide-gray-200">
                        <thead class="bg-gray-50 sticky top-0 z-10">
                            <tr>
                                <th scope="col" class="px-6 py-3 text-start text-xs font-medium text-gray-500 uppercase">Name</th>
                                <th scope="col" class="px-6 py-3 text-start text-xs font-medium text-gray-500 uppercase">Username</th>
                                <th scope="col" class="px-6 py-3 text-start text-xs font-medium text-gray-500 uppercase">Status</th>
                                <th scope="col" class="px-6 py-3 text-end text-xs font-medium text-gray-500 uppercase">Action</th>
                            </tr>
                        </thead>

                        <tbody class="divide-y divide-gray-100 bg-white">
                            <?php foreach ($users as $row): ?>
                                <tr class="odd:bg-white even:bg-gray-100">
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-800">
                                        <?= "{$row->user_fname} {$row->user_lname}" ?>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-800">
                                        <?= $row->user_uname ?>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm">
                                        <?php if (!$row->user_inactive): ?>
                                            <div>
                                                <span class="py-1 px-2 inline-flex items-center gap-x-1 text-xs font-medium bg-teal-100 text-teal-800 rounded-full">
                                                    <svg class="shrink-0 size-3" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                        <path d="M12 22c5.523 0 10-4.477 10-10S17.523 2 12 2 2 6.477 2 12s4.477 10 10 10z" />
                                                        <path d="m9 12 2 2 4-4" />
                                                    </svg>
                                                    Active
                                                </span>
                                            </div>
                                        <?php else: ?>
                                            <div>
                                                <span class="py-1 px-2 inline-flex items-center gap-x-1 text-xs bg-red-100 text-red-800 rounded-full">
                                                    <svg class="shrink-0 size-3" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                        <path d="M18.36 6.64a9 9 0 1 1-12.73 0" />
                                                        <line x1="12" x2="12" y1="2" y2="12" />
                                                    </svg>
                                                    Disabled
                                                </span>
                                            </div>
                                        <?php endif; ?>
                                    </td>
                                    <td class="px-6 py-3 whitespace-nowrap text-end text-sm font-medium">
                                        <div class="inline-flex gap-x-2">
                                            <a href="/admin/users/<?= $row->user_no ?>" class="inline-flex items-center gap-x-2 text-sm font-semibold rounded-lg border border-transparent text-neutral-600 hover:text-blue-400 focus:outline-hidden">
                                                <i class="fa-solid fa-eye"></i>
                                            </a>
                                            <a href="/admin/users/module/<?= $row->user_no ?>" class="inline-flex items-center gap-x-2 text-sm font-semibold rounded-lg border border-transparent text-neutral-600 hover:text-orange-400 focus:outline-hidden">
                                                <i class="fa-solid fa-key"></i>
                                            </a>
                                            <a href="/admin/users/<?= $row->user_no ?>/edit" class="inline-flex items-center gap-x-2 text-sm font-semibold rounded-lg border border-transparent text-neutral-600 hover:text-orange-400 focus:outline-hidden">
                                                <i class="fa-solid fa-pencil"></i>
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                            <?php endforeach ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div class="flex justify-between items-center mt-auto">
            <p class="h-0">
                <span class="font-medium"><?= $pagination['total'] ?></span>
                <span class="font-light">results</span>
            </p>
            <!-- Pagination -->
            <nav x-data="pagination" class="flex items-center gap-x-1 mt-5" aria-label="Pagination">
                <button @click="previous('<?= $pagination['previous'] ?>')" type="button" class="min-h-9.5 min-w-9.5 py-2 px-2.5 inline-flex justify-center items-center gap-x-2 text-sm rounded-lg text-gray-800 hover:bg-gray-100 focus:outline-hidden disabled:opacity-50 disabled:pointer-events-none" aria-label="Previous">
                    <svg class="shrink-0 size-3.5" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="m15 18-6-6 6-6" />
                    </svg>
                    <span class="sr-only">Previous</span>
                </button>

                <div class="flex items-center gap-x-1">
                    <span class="min-h-9.5 min-w-9.5 flex justify-center items-center border border-gray-200 text-gray-800 py-2 px-3 text-sm rounded-lg focus:outline-hidden disabled:opacity-50 disabled:pointer-events-none"><?= $pagination['currentPage'] ?></span>
                    <span class="min-h-9.5 flex justify-center items-center text-gray-500 py-2 px-1.5 text-sm">of</span>
                    <span class="min-h-9.5 flex justify-center items-center text-gray-500 py-2 px-1.5 text-sm"><?= $pagination['pageCount'] ?></span>
                </div>

                <button @click="next('<?= $pagination['next'] ?>')" type="button" class="min-h-9.5 min-w-9.5 py-2 px-2.5 inline-flex justify-center items-center gap-x-2 text-sm rounded-lg text-gray-800 hover:bg-gray-100 focus:outline-hidden disabled:opacity-50 disabled:pointer-events-none" aria-label="Next">
                    <span class="sr-only">Next</span>
                    <svg class="shrink-0 size-3.5" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="m9 18 6-6-6-6" />
                    </svg>
                </button>
            </nav>
            <!-- End Pagination -->
        </div>
    </div>

    <div id="hs-vertically-centered-scrollable-modal" class="hs-overlay hidden size-full fixed top-0 start-0 z-80 overflow-x-hidden overflow-y-auto pointer-events-none" role="dialog" tabindex="-1" aria-labelledby="hs-vertically-centered-scrollable-modal-label">
        <div class="hs-overlay-open:mt-7 hs-overlay-open:opacity-100 hs-overlay-open:duration-500 mt-0 opacity-0 ease-out transition-all sm:max-w-lg sm:w-full m-3 sm:mx-auto h-[calc(100%-56px)] min-h-[calc(100%-56px)] flex items-center">
            <div class="w-full max-h-full overflow-hidden flex flex-col bg-white border border-gray-200 shadow-2xs rounded-xl pointer-events-auto">
                <div class="flex justify-between items-center py-3 px-4 border-b border-gray-200">
                    <h3 id="inquiry-modal-title" class="font-bold text-gray-800">
                        Modal title
                    </h3>
                </div>
                <div class="p-4 overflow-y-auto">
                    <div id="inquiry-modal-body" class="space-y-4">
                        <!-- Content -->
                    </div>
                </div>
                <div class="flex justify-end items-center gap-x-2 py-3 px-4 border-t border-gray-200">
                    <button type="button" class="py-2 px-3 inline-flex items-center gap-x-2 text-sm font-medium rounded-lg border border-gray-200 bg-white text-gray-800 shadow-2xs hover:bg-gray-50 focus:outline-hidden focus:bg-gray-50 disabled:opacity-50 disabled:pointer-events-none" data-hs-overlay="#hs-vertically-centered-scrollable-modal">
                        Close
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>