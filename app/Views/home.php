<?= $this->extend("layout/default"); ?>
<?= $this->section("mainContent"); ?>

<!-- Carousel -->
<section id="home" class="relative"
    data-hs-carousel='{
        "loadingClasses": "opacity-0",
        "dotsItemClasses": "hs-carousel-active:bg-white hs-carousel-active:border-white size-3 border border-white/70 rounded-full cursor-pointer",
        "isAutoPlay": true,
        "isInfiniteLoop": true
    }'>

    <div class="hs-carousel relative w-full h-75 sm:h-100 md:h-125 lg:h-150 overflow-hidden shadow-lg">

        <!-- Carousel Body -->
        <div class="hs-carousel-body absolute top-0 bottom-0 start-0 flex flex-nowrap opacity-0 transition-transform duration-700">

            <?php foreach ($banners as $row): ?>
                <div class="hs-carousel-slide">
                    <div class="relative h-full">
                        <img src="/uploads/img/banners/<?= esc($row->banner_photo) ?>"
                            alt="Banner"
                            class="h-full w-full object-cover" />
                    </div>
                </div>
            <?php endforeach; ?>

        </div>
        <!-- End Carousel Body -->
    </div>

    <!-- Previous -->
    <button type="button"
        class="hs-carousel-prev hs-carousel-disabled:opacity-50 hs-carousel-disabled:cursor-default absolute top-1/2 start-3 z-10 inline-flex size-10 -translate-y-1/2 items-center justify-center rounded-full bg-black/40 text-white hover:bg-black/60 transition focus:outline-hidden">
        <svg class="shrink-0 size-5" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
            <path d="m15 18-6-6 6-6" />
        </svg>
        <span class="sr-only">Previous</span>
    </button>

    <!-- Next -->
    <button type="button"
        class="hs-carousel-next hs-carousel-disabled:opacity-50 hs-carousel-disabled:cursor-default absolute top-1/2 end-3 z-10 inline-flex size-10 -translate-y-1/2 items-center justify-center rounded-full bg-black/40 text-white hover:bg-black/60 transition focus:outline-hidden">
        <span class="sr-only">Next</span>
        <svg class="shrink-0 size-5" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
            <path d="m9 18 6-6-6-6" />
        </svg>
    </button>

    <!-- Pagination -->
    <div class="hs-carousel-pagination absolute bottom-3 start-0 end-0 z-10 flex justify-center gap-x-2"></div>
</section>

<!-- Vehicle Cards Section -->
<section class="bg-gray-100 py-16 md:py-24">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">

        <!-- Section Heading -->
        <div class="mb-10 flex flex-col gap-6 md:flex-row md:items-end md:justify-between">
            <div class="max-w-2xl">
                <div class="mb-4 flex items-center gap-3">
                    <!-- <span class="h-0.5 w-10 bg-red-600"></span>
                    <span class="text-xs font-bold uppercase tracking-[0.2em] text-red-600">
                        Our Collection
                    </span> -->
                </div>

                <h2 class="text-3xl font-bold tracking-tight text-gray-950 sm:text-4xl md:text-5xl">
                    Featured Vehicles
                </h2>

                <p class="mt-4 text-base leading-relaxed text-gray-600">
                    Discover our premium selection of Toyota vehicles.
                </p>
            </div>
        </div>

        <!-- Vehicle Grid -->
        <div class="grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-4">
            <?php foreach ($vehicles as $row): ?>
                <article
                    class="group flex h-full flex-col overflow-hidden rounded-2xl border border-gray-200 bg-white transition duration-300 hover:border-gray-300 hover:shadow-xl">

                    <!-- Vehicle Image -->
                    <div class="relative overflow-hidden bg-gray-50 px-4 pt-8 pb-6">
                        <!-- Decorative background -->
                        <div aria-hidden="true"
                            class="absolute inset-x-8 bottom-8 h-20 rounded-full bg-gray-200 opacity-50 blur-2xl">
                        </div>

                        <img src="uploads/img/variants/<?= $row->variant_filename ?>"
                            alt="<?= htmlspecialchars($row->vehicle_title, ENT_QUOTES, 'UTF-8') ?>" loading="lazy"
                            class="relative h-48 w-full object-contain transition-transform duration-500 motion-safe:group-hover:scale-105" />
                    </div>

                    <!-- Vehicle Details -->
                    <div class="flex flex-1 flex-col p-6">

                        <div class="mb-5">
                            <div aria-hidden="true"
                                class="mb-4 h-1 w-8 rounded-fultransition-all duration-300 group-hover:w-14">
                            </div>

                            <h3 class="text-2xl font-bold tracking-tight text-gray-950">
                                <?= $row->vehicle_title ?>
                            </h3>
                        </div>

                        <!-- Pricing / Tagline -->
                        <div class="mb-6">
                            <?php if ($row->variant_isshowprice): ?>
                                <p class="mb-1 text-xs font-medium uppercase tracking-wider text-gray-500">
                                    Starting at
                                </p>

                                <p class="text-xl font-bold tracking-tight text-gray-950">
                                    <span class="text-sm font-medium text-gray-500">PHP</span>
                                    <?= number_format($row->variant_price, 2) ?><sup class="ml-0.5 text-xs">*</sup>
                                </p>

                                <p class="mt-2 text-sm leading-relaxed text-gray-500">
                                    <span class="font-semibold text-gray-700">
                                        PHP <?= number_format($row->variant_price_month, 2) ?><sup>*</sup>
                                    </span>
                                    / month
                                </p>
                            <?php else: ?>
                                <p class="text-sm leading-relaxed text-gray-600">
                                    <?= $row->vehicle_tagline ?>
                                </p>
                            <?php endif; ?>
                        </div>

                        <!-- Specs Button -->
                        <div class="mt-auto border-t border-gray-100 pt-5">
                            <a href="/<?= url_title($row->vehicle_title, '-', true) ?>"
                                aria-label="View full specifications for <?= htmlspecialchars($row->vehicle_title, ENT_QUOTES, 'UTF-8') ?>"
                                class="flex min-h-12 items-center justify-between gap-3 rounded-lg bg-gray-950 px-4 py-3 text-sm font-semibold text-white transition-colors duration-300 hover:bg-red-600 focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-red-600">

                                <span>Full Specs</span>

                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 shrink-0" viewBox="0 0 24 24"
                                    fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M5 12h14m-6-6 6 6-6 6" />
                                </svg>
                            </a>
                        </div>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>

        <!-- Showroom Link -->
        <div class="mt-10 flex flex-col items-center justify-between gap-5 border-t border-gray-300 pt-8 sm:flex-row">
            <p class="text-center text-sm text-gray-600 sm:text-left">
                Your next journey starts with the right vehicle.
            </p>

            <a href="/showroom"
                class="group inline-flex min-h-12 items-center justify-center gap-4 rounded-none bg-red-600 px-6 py-3 text-sm font-semibold text-white transition-colors hover:bg-red-700 focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-red-600">

                <span>View All Vehicles</span>

                <svg xmlns="http://www.w3.org/2000/svg"
                    class="h-5 w-5 transition-transform duration-300 group-hover:translate-x-1" viewBox="0 0 24 24"
                    fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M5 12h14m-6-6 6 6-6 6" />
                </svg>
            </a>
        </div>
    </div>
</section>

<style>
    @keyframes hero-settle {
        from {
            transform: scale(1.08);
        }

        to {
            transform: scale(1);
        }
    }

    @keyframes hero-rise {
        from {
            opacity: 0;
            transform: translateY(24px);
        }

        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    @keyframes hero-line {
        from {
            transform: translateY(105%);
        }

        to {
            transform: translateY(0);
        }
    }

    @media (prefers-reduced-motion: no-preference) {
        .hero-line {
            animation: hero-line 1s cubic-bezier(.22, 1, .36, 1) both;
        }

        .hero-settle {
            animation: hero-settle 2.4s cubic-bezier(.22, 1, .36, 1) both;
        }

        .hero-rise {
            animation: hero-rise .9s cubic-bezier(.22, 1, .36, 1) both;
        }
    }
</style>

<!-- HERO -->
<section aria-labelledby="hero-title"
    class="relative flex min-h-[88svh] items-end overflow-hidden bg-zinc-950 text-white">

    <img src="<?= base_url('static/toyota-bg.jpg') ?>" alt="Toyota vehicle at Toyota Baguio City"
        fetchpriority="high" class="absolute inset-0 h-full w-full object-cover object-center">
    <div class="absolute inset-0 bg-gradient-to-t from-zinc-950 via-zinc-950/50 to-transparent"></div>
    <div class="absolute inset-0 hidden bg-gradient-to-r from-zinc-950/70 to-transparent lg:block"></div>

    <div class="relative mx-auto w-full max-w-7xl px-6 pb-16 pt-32 sm:px-12 lg:pb-24">
        <div x-data="{ shown: false }" x-intersect:enter.once.half="shown = true" :data-shown="shown" class="group/r">
            <h1 id="hero-title" class="max-w-3xl text-4xl font-semibold leading-[1.05] tracking-tight sm:text-6xl xl:text-7xl">
                <span class="block overflow-hidden pb-1"><span class="block transition-transform duration-1000 ease-[cubic-bezier(.22,1,.36,1)] motion-reduce:transition-none motion-safe:translate-y-[105%] group-data-[shown=true]/r:translate-y-0">Driven by Innovation.</span></span>
                <span class="block overflow-hidden pb-1"><span class="block transition-transform duration-1000 delay-150 ease-[cubic-bezier(.22,1,.36,1)] motion-reduce:transition-none motion-safe:translate-y-[105%] group-data-[shown=true]/r:translate-y-0">Powered by Results.</span></span>
            </h1>

            <p class="mt-6 max-w-lg text-base leading-7 text-zinc-200 sm:text-lg transition-all duration-700 delay-300 ease-[cubic-bezier(.22,1,.36,1)] motion-reduce:transition-none motion-safe:translate-y-6 motion-safe:opacity-0 group-data-[shown=true]/r:translate-y-0 group-data-[shown=true]/r:opacity-100">
                Welcome to Toyota Baguio City. Discover a new perspective on every drive.
                Your next chapter begins here.
            </p>

            <div class="mt-9 flex flex-col gap-3 sm:flex-row transition-all duration-700 delay-500 ease-[cubic-bezier(.22,1,.36,1)] motion-reduce:transition-none motion-safe:translate-y-6 motion-safe:opacity-0 group-data-[shown=true]/r:translate-y-0 group-data-[shown=true]/r:opacity-100">
                <a href="<?= base_url('showroom') ?>" class="inline-flex min-h-12 items-center justify-center rounded-md px-7 text-sm font-semibold transition-colors focus:outline-none focus-visible:ring-2 focus-visible:ring-white bg-red-600 hover:bg-red-700">Browse vehicles</a>
                <a href="#services" class="inline-flex min-h-12 items-center justify-center rounded-md px-7 text-sm font-semibold transition-colors focus:outline-none focus-visible:ring-2 focus-visible:ring-white border border-white/40 hover:bg-white hover:text-zinc-950">View service options</a>
            </div>
        </div>
    </div>
</section>

<!-- SERVICE -->
<section id="services" aria-labelledby="service-title" class="scroll-mt-20 bg-zinc-950 text-white">
    <div class="mx-auto grid max-w-7xl items-center gap-8 px-6 py-20 sm:px-12 lg:grid-cols-12 lg:gap-12 lg:py-28">

        <!-- Photo: square corners, all four sides fade to black -->
        <div x-data="{ shown: false }" x-intersect:enter.once="shown = true" :data-shown="shown"
            class="group/r lg:col-span-7">
            <div class="relative overflow-hidden transition-opacity duration-[1400ms] ease-[cubic-bezier(.22,1,.36,1)] motion-reduce:transition-none motion-safe:opacity-0 group-data-[shown=true]/r:opacity-100">
                <img src="<?= base_url('static/maintenance-GiBGTARx.jpg') ?>" alt="Toyota Service Center"
                    loading="lazy"
                    class="aspect-[4/3] w-full object-cover transition-transform duration-[2000ms] ease-[cubic-bezier(.22,1,.36,1)] motion-reduce:transition-none motion-safe:scale-110 group-data-[shown=true]/r:scale-100">
                <div class="absolute inset-0 bg-[linear-gradient(to_right,#09090b,transparent_20%,transparent_80%,#09090b)]"></div>
                <div class="absolute inset-0 bg-[linear-gradient(to_bottom,#09090b,transparent_22%,transparent_78%,#09090b)]"></div>
            </div>
        </div>

        <!-- Text -->
        <div x-data="{ shown: false }" x-intersect:enter.once.half="shown = true" :data-shown="shown" class="group/r lg:col-span-5">
            <h2 id="service-title" class="text-3xl font-semibold leading-[1.1] tracking-tight sm:text-4xl xl:text-5xl">
                <span class="block overflow-hidden pb-1"><span class="block transition-transform duration-1000 ease-[cubic-bezier(.22,1,.36,1)] motion-reduce:transition-none motion-safe:translate-y-[105%] group-data-[shown=true]/r:translate-y-0">Schedule</span></span>
                <span class="block overflow-hidden pb-1"><span class="block transition-transform duration-1000 delay-150 ease-[cubic-bezier(.22,1,.36,1)] motion-reduce:transition-none motion-safe:translate-y-[105%] group-data-[shown=true]/r:translate-y-0">Toyota Service</span></span>
            </h2>

            <p class="mt-6 max-w-md text-base leading-7 text-zinc-300 sm:text-lg transition-all duration-700 delay-300 ease-[cubic-bezier(.22,1,.36,1)] motion-reduce:transition-none motion-safe:translate-y-6 motion-safe:opacity-0 group-data-[shown=true]/r:translate-y-0 group-data-[shown=true]/r:opacity-100">
                Keep your Toyota running at peak performance with our expert maintenance services.
                Schedule your appointment online and experience professional care from certified technicians.
            </p>

            <div class="mt-9 transition-all duration-700 delay-500 ease-[cubic-bezier(.22,1,.36,1)] motion-reduce:transition-none motion-safe:translate-y-6 motion-safe:opacity-0 group-data-[shown=true]/r:translate-y-0 group-data-[shown=true]/r:opacity-100">
                <a href="<?= base_url('schedule') ?>" class="inline-flex min-h-12 items-center justify-center rounded-md px-7 text-sm font-semibold transition-colors focus:outline-none focus-visible:ring-2 focus-visible:ring-white bg-red-600 hover:bg-red-700 group gap-4">Schedule Maintenance
                    <svg class="h-5 w-5 transition-transform duration-300 group-hover:translate-x-1 motion-reduce:transition-none" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M5 12h14m-6-6 6 6-6 6" />
                    </svg>
                </a>
            </div>
        </div>
    </div>
</section>


<!-- Team Section -->
<section id="team" class="bg-white text-black py-16 px-6 scroll-p-24 md:px-16 lg:px-24 xl:px-32">
    <div class="mx-auto w-full flex flex-col items-center gap-8 px-4">

        <div class="flex flex-col items-center gap-3">
            <h2 class="text-center text-2xl md:text-3xl font-semibold tracking-tight text-gray-900">
                Meet our team
            </h2>
            <span class="h-0.5 w-12 rounded-full bg-red-600"></span>
        </div>

        <!-- Carousel -->
        <div data-hs-carousel='{
        "loadingClasses": "opacity-0",
        "isInfiniteLoop": true,
        "isAutoPlay": true,
        "speed": 3500,
        "isDraggable": true,
        "slidesQty": { "xs": 1, "sm": 2, "lg": 4 },
        "dotsItemClasses": "size-2 rounded-full bg-gray-300 cursor-pointer transition-all hs-carousel-active:w-6 hs-carousel-active:bg-red-600"
    }'
            class="hs-carousel relative w-full min-w-0 max-w-72 sm:max-w-xl lg:max-w-6xl">

            <div class="overflow-hidden">
                <div class="hs-carousel-body flex flex-nowrap opacity-0 transition-transform duration-700 ease-in-out cursor-grab">
                    <?php foreach ($agents as $agent): ?>
                        <?php $name = htmlspecialchars("{$agent->agent_fname} {$agent->agent_lname}"); ?>
                        <?php
                        $name = htmlspecialchars("{$agent->agent_fname} {$agent->agent_lname}");
                        $initials = htmlspecialchars(mb_strtoupper(
                            mb_substr($agent->agent_fname ?? '', 0, 1) . mb_substr($agent->agent_lname ?? '', 0, 1)
                        ));
                        ?>
                        <div class="hs-carousel-slide px-2 sm:px-3">
                            <div class="group relative w-full aspect-2/3 overflow-hidden rounded-xl bg-gray-100">
                                <?php $hasPhoto = !empty($agent->agent_photo); ?>

                                <?php if ($hasPhoto): ?>
                                    <img class="absolute inset-0 size-full object-cover object-top pointer-events-none transition-transform duration-500 group-hover:scale-105"
                                        src="/img/agents/<?= htmlspecialchars($agent->agent_photo) ?>"
                                        alt="<?= $name ?>"
                                        onerror="this.nextElementSibling.classList.replace('hidden', 'flex'); this.remove();" />
                                <?php endif; ?>

                                <!-- Fallback: shown only without a working photo -->
                                <div class="<?= $hasPhoto ? 'hidden' : 'flex' ?> absolute inset-0 items-center justify-center bg-gray-100 pb-24">
                                    <span class="text-5xl font-light tracking-widest text-gray-400">
                                        <?= $initials ?>
                                    </span>
                                </div>

                                <div class="absolute inset-x-0 bottom-0 bg-linear-to-t from-black/90 via-black/60 to-transparent p-4 pt-16">
                                    <h3 class="text-white font-semibold text-base"><?= $name ?></h3>
                                    <p class="text-red-400 text-xs font-medium mb-2"><?= $agent->agent_position ?></p>
                                    <div class="space-y-1 text-xs text-gray-300">
                                        <p class="truncate"><?= htmlspecialchars($agent->agent_email) ?></p>
                                        <p><?= htmlspecialchars($agent->agent_contact) ?></p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>

            <!-- Controls -->
            <div class="mt-6 flex items-center justify-center gap-4">
                <button type="button" aria-label="Previous"
                    class="hs-carousel-prev inline-flex size-9 shrink-0 items-center justify-center rounded-full border border-gray-300 text-gray-900 transition hover:border-red-600 hover:bg-red-600 hover:text-white">
                    <svg class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="m15 18-6-6 6-6" />
                    </svg>
                </button>

                <div class="hs-carousel-pagination flex items-center justify-center gap-2"></div>

                <button type="button" aria-label="Next"
                    class="hs-carousel-next inline-flex size-9 shrink-0 items-center justify-center rounded-full border border-gray-300 text-gray-900 transition hover:border-red-600 hover:bg-red-600 hover:text-white">
                    <svg class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="m9 18 6-6-6-6" />
                    </svg>
                </button>
            </div>
        </div>
    </div>

    <!-- Maps Section -->
    <div class="mx-auto mt-12 w-full max-w-7xl overflow-hidden rounded-none border border-gray-200 bg-gray-100">
        <iframe title="Map showing Toyota Dagupan City"
            src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3827.0291181121506!2d120.59169890000001!3d16.4233475!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3391a3df53e2a88f%3A0xd8273179d9eda176!2sToyota%20Baguio%20City!5e0!3m2!1sen!2sph!4v1795673307435!5m2!1sen!2sph"
            class="block h-72 w-full border-0 md:h-96" loading="lazy" referrerpolicy="no-referrer-when-downgrade"
            allowfullscreen>
        </iframe>
    </div>
</section>

<?= $this->endSection() ?>