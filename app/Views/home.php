<?= $this->extend("layout/default"); ?>
<?= $this->section("mainContent"); ?>

<!-- CAROUSEL -->
<section id="home" aria-label="Featured promotions"
    data-hs-carousel='{
        "loadingClasses": "opacity-0",
        "dotsItemClasses": "hs-carousel-active:bg-red-600 hs-carousel-active:border-red-600 size-3 border border-white/70 rounded-full cursor-pointer transition-colors",
        "isAutoPlay": true,
        "isInfiniteLoop": true
    }'
    class="relative bg-black">

    <div class="hs-carousel relative h-[320px] w-full overflow-hidden sm:h-[440px] md:h-[520px] lg:h-[640px]">

        <!-- Carousel Body -->
        <div class="hs-carousel-body absolute top-0 bottom-0 start-0 flex flex-nowrap opacity-0 transition-transform duration-700">

            <?php foreach ($banners as $i => $row): ?>
                <div class="hs-carousel-slide">
                    <div class="relative h-full">
                        <img src="/uploads/img/banners/<?= esc($row->banner_photo) ?>"
                            alt="Banner <?= $i + 1 ?>"
                            <?= $i === 0 ? 'fetchpriority="high"' : 'loading="lazy"' ?>
                            class="h-full w-full object-cover" />
                    </div>
                </div>
            <?php endforeach; ?>

        </div>
        <!-- End Carousel Body -->
    </div>

    <!-- Previous -->
    <button type="button" aria-label="Previous slide"
        class="hs-carousel-prev hs-carousel-disabled:opacity-50 hs-carousel-disabled:cursor-default absolute start-3 top-1/2 z-10 inline-flex size-10 -translate-y-1/2 items-center justify-center rounded-full border border-white/30 bg-black/30 text-white backdrop-blur-sm transition-colors hover:bg-red-600 focus:outline-hidden focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-white sm:start-6 sm:size-12">
        <svg class="size-5 shrink-0" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"
            fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"
            aria-hidden="true">
            <path d="m15 18-6-6 6-6" />
        </svg>
    </button>

    <!-- Next -->
    <button type="button" aria-label="Next slide"
        class="hs-carousel-next hs-carousel-disabled:opacity-50 hs-carousel-disabled:cursor-default absolute end-3 top-1/2 z-10 inline-flex size-10 -translate-y-1/2 items-center justify-center rounded-full border border-white/30 bg-black/30 text-white backdrop-blur-sm transition-colors hover:bg-red-600 focus:outline-hidden focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-white sm:end-6 sm:size-12">
        <svg class="size-5 shrink-0" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"
            fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"
            aria-hidden="true">
            <path d="m9 18 6-6-6-6" />
        </svg>
    </button>

    <!-- Pagination -->
    <div class="hs-carousel-pagination absolute start-0 end-0 bottom-4 z-10 flex justify-center gap-x-2"></div>
</section>

<!-- Vehicle Cards Section -->
<section aria-labelledby="featured-vehicles-heading" class="bg-white py-16 text-gray-950 md:py-24">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">

        <header class="mb-8 pl-5 sm:mb-10 sm:pl-6">
            <h2 id="featured-vehicles-heading" class="text-3xl font-bold tracking-tight sm:text-4xl md:text-5xl">
                Featured Vehicles
            </h2>
        </header>

        <div class="grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
            <?php $isFirstVehicle = true; ?>

            <?php foreach ($vehicles as $row): ?>
                <?php
                $isFeatured = $isFirstVehicle;
                $isFirstVehicle = false;
                $title = htmlspecialchars($row->vehicle_title, ENT_QUOTES, 'UTF-8');
                ?>

                <article class="group overflow-hidden rounded-none border border-gray-200
                    <?= $isFeatured
                        ? 'grid bg-gray-950 text-white sm:col-span-2 lg:col-span-3 lg:grid-cols-5'
                        : 'flex flex-col bg-white text-gray-950' ?>">

                    <!-- Vehicle photo -->
                    <div class="flex items-center justify-center bg-gray-100
                        <?= $isFeatured ? 'p-5 sm:p-8 lg:col-span-3' : 'p-4' ?>">
                        <img src="uploads/img/variants/<?= htmlspecialchars($row->variant_filename, ENT_QUOTES, 'UTF-8') ?>"
                            alt="<?= $title ?>" loading="lazy" class="w-full object-contain motion-safe:transition-transform
                                   motion-safe:duration-500 motion-safe:group-hover:scale-[1.03]
                                   <?= $isFeatured ? 'h-56 sm:h-72 lg:h-80' : 'h-48 sm:h-52' ?>">
                    </div>

                    <!-- Vehicle details -->
                    <div class="flex min-w-0 flex-1 flex-col
                        <?= $isFeatured ? 'justify-center p-7 sm:p-9 lg:col-span-2' : 'p-6' ?>">

                        <h3 class="break-words font-bold leading-tight tracking-tight
                            <?= $isFeatured ? 'text-4xl sm:text-5xl' : 'text-2xl' ?>">
                            <?= $title ?>
                        </h3>

                        <div class="mt-5">
                            <?php if ($row->variant_isshowprice): ?>
                                <p class="text-xs font-semibold uppercase tracking-widest
                                    <?= $isFeatured ? 'text-gray-300' : 'text-gray-500' ?>">
                                    Starting at
                                </p>

                                <p class="mt-1 text-2xl font-bold tracking-tight">
                                    <span class="text-sm font-medium">PHP</span>
                                    <?= number_format($row->variant_price, 2) ?><sup class="text-xs">*</sup>
                                </p>

                                <p class="mt-1 text-sm <?= $isFeatured ? 'text-gray-300' : 'text-gray-600' ?>">
                                    PHP <?= number_format($row->variant_price_month, 2) ?><sup>*</sup> / month
                                </p>
                            <?php else: ?>
                                <p class="text-sm leading-7 <?= $isFeatured ? 'text-gray-300' : 'text-gray-600' ?>">
                                    <?= htmlspecialchars($row->vehicle_tagline ?? '', ENT_QUOTES, 'UTF-8') ?>
                                </p>
                            <?php endif; ?>
                        </div>

                        <div class="<?= $isFeatured ? 'pt-7' : 'mt-auto pt-6' ?>">
                            <a href="/<?= url_title($row->vehicle_title, '-', true) ?>"
                                aria-label="View full specifications for <?= $title ?>" class="inline-flex min-h-11 items-center gap-3 rounded-none text-sm font-semibold
                                       focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-red-600
                                       <?= $isFeatured
                                            ? 'bg-red-600 px-5 text-white hover:bg-red-700'
                                            : 'text-gray-950 hover:text-red-600' ?>">
                                Full Specs
                                <span aria-hidden="true">→</span>
                            </a>
                        </div>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>

        <div class="mt-8 flex flex-col items-start gap-4 border-t border-gray-200 pt-6
                    sm:flex-row sm:items-center sm:justify-between">

            <a href="/showroom" class="inline-flex min-h-12 items-center gap-3 rounded-none bg-red-600 px-6
                      text-sm font-semibold text-white hover:bg-red-700
                      focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-red-600">
                View All Vehicles <span aria-hidden="true">→</span>
            </a>
        </div>
    </div>
</section>

<!-- HERO SECTION -->
<section aria-labelledby="hero-title" class="bg-zinc-950 text-white">
    <div x-data="{ shown: false }" x-intersect:enter.once="shown = true" :data-shown="shown"
        class="group/r relative isolate flex min-h-[32rem] items-end overflow-hidden sm:min-h-[36rem] lg:min-h-[clamp(36rem,82vh,52rem)]">

        <img src="/static/toyota-bg.png" alt="" fetchpriority="high"
            class="absolute inset-0 -z-20 h-full w-full object-cover object-[65%_center] transition-transform duration-[2400ms] ease-out motion-reduce:transition-none motion-safe:scale-105 group-data-[shown=true]/r:scale-100 lg:object-center">
        <div aria-hidden="true" class="absolute inset-0 -z-10 bg-gradient-to-t from-zinc-950 via-zinc-950/40 to-transparent"></div>
        <div aria-hidden="true" class="absolute inset-0 -z-10 bg-gradient-to-b from-zinc-950/70 via-zinc-950/20 to-transparent"></div>

        <div class="mx-auto w-full max-w-7xl px-6 pb-14 pt-24 transition-all duration-1000 ease-out motion-reduce:transition-none motion-safe:translate-y-4 motion-safe:opacity-0 group-data-[shown=true]/r:translate-y-0 group-data-[shown=true]/r:opacity-100 sm:px-10 lg:px-12 lg:pb-20">
            <h1 id="hero-title" class="text-4xl font-semibold tracking-tight sm:text-5xl">
                The power is yours.
            </h1>
            <p class="mt-4 max-w-md text-base leading-7 text-zinc-300">
                Discover a new perspective on every drive.
                Your next chapter begins with Toyota Dagupan.
            </p>
        </div>
    </div>
</section>

<!-- SERVICE SECTION -->
<section id="services" aria-labelledby="services-heading"
    class="relative isolate scroll-mt-24 overflow-hidden bg-zinc-950 text-white">

    <!-- Workshop photo -->
    <div x-data="{ shown: false }" x-intersect:enter.once="shown = true" :data-shown="shown"
        class="group/r relative h-56 w-full overflow-hidden sm:h-72 lg:absolute lg:inset-y-0 lg:right-0 lg:h-full lg:w-[58%]">
        <img src="/static/toyota-maintenance.png" alt="Toyota Service Center" loading="lazy"
            class="h-full w-full object-cover object-center transition-all duration-[1600ms] ease-[cubic-bezier(.22,1,.36,1)] motion-reduce:transition-none motion-safe:scale-110 motion-safe:opacity-0 group-data-[shown=true]/r:scale-100 group-data-[shown=true]/r:opacity-100">
        <!-- Soft blend into the band above -->
        <div aria-hidden="true" class="absolute inset-x-0 top-0 h-24 bg-gradient-to-b from-zinc-950 to-transparent"></div>
    </div>

    <!-- Angled edge between the text and photo on desktop -->
    <div aria-hidden="true"
        class="pointer-events-none absolute inset-y-0 left-0 hidden w-[53%] bg-zinc-950 lg:block lg:[clip-path:polygon(0_0,100%_0,82%_100%,0_100%)]"></div>

    <!-- Service details -->
    <div class="relative mx-auto max-w-7xl px-5 py-10 sm:px-8 sm:py-14 lg:grid lg:min-h-[30rem] lg:grid-cols-12 lg:items-center lg:py-20">
        <div x-data="{ shown: false }" x-intersect:enter.once.half="shown = true" :data-shown="shown"
            class="group/r lg:col-span-5 lg:pr-8">
            <h2 id="services-heading" class="text-4xl font-bold leading-tight tracking-tight sm:text-5xl">
                <span class="block overflow-hidden pb-1">
                    <span class="block transition-transform duration-1000 ease-[cubic-bezier(.22,1,.36,1)] motion-reduce:transition-none motion-safe:translate-y-[105%] group-data-[shown=true]/r:translate-y-0">Schedule</span>
                </span>
                <span class="block overflow-hidden pb-1">
                    <span class="block transition-transform delay-150 duration-1000 ease-[cubic-bezier(.22,1,.36,1)] motion-reduce:transition-none motion-safe:translate-y-[105%] group-data-[shown=true]/r:translate-y-0">Toyota Service</span>
                </span>
            </h2>

            <p class="mt-5 max-w-md text-base leading-7 text-zinc-300 transition-all delay-300 duration-700 motion-reduce:transition-none motion-safe:translate-y-6 motion-safe:opacity-0 group-data-[shown=true]/r:translate-y-0 group-data-[shown=true]/r:opacity-100">
                Keep your Toyota running at peak performance with our expert
                maintenance services. Schedule your appointment online and
                experience professional care from certified technicians.
            </p>

            <div class="mt-7 transition-all delay-500 duration-700 motion-reduce:transition-none motion-safe:translate-y-6 motion-safe:opacity-0 group-data-[shown=true]/r:translate-y-0 group-data-[shown=true]/r:opacity-100">
                <a href="/schedule"
                    class="group inline-flex min-h-12 w-full items-center justify-center gap-4 bg-red-600 px-6 py-3 text-sm font-semibold text-white transition-colors hover:bg-red-700 focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-white sm:w-auto">
                    Schedule Maintenance
                    <svg aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"
                        class="size-5 shrink-0 motion-safe:transition-transform motion-safe:group-hover:translate-x-1">
                        <path d="M5 12h14m-6-6 6 6-6 6" stroke-linecap="round" stroke-linejoin="round" />
                    </svg>
                </a>
            </div>
        </div>
    </div>
</section>

<!-- Team Section -->
<?php $agents ??= []; // filled by your controller 
?>
<?php if (! empty($agents)): ?>
    <style>
        #team .team-card {
            scale: .82;
            transition: scale .5s, border-color .5s;
        }

        #team .team-photo {
            border-color: #e4e4e7;
        }

        /* Center card = first ".active" slide */
        #team .hs-carousel-slide.active .team-card {
            scale: 1;
            border-color: #eb0a1e;
        }

        #team .hs-carousel-slide.active .team-photo {
            border-color: #eb0a1e;
        }

        /* Preline also marks the slides after it as ".active", so reset those */
        #team .hs-carousel-slide.active~.hs-carousel-slide.active .team-card {
            scale: .82;
            border-color: transparent;
        }

        #team .hs-carousel-slide.active~.hs-carousel-slide.active .team-photo {
            border-color: #e4e4e7;
        }

        @media (prefers-reduced-motion: reduce) {
            #team .team-card {
                transition: none;
            }
        }
    </style>
    <section id="team" aria-labelledby="team-title" class="scroll-mt-24 overflow-hidden bg-zinc-100 px-6 py-16 lg:py-24">
        <div class="mx-auto max-w-5xl">
            <h2 id="team-title" class="text-center text-3xl font-bold tracking-tight text-zinc-950 sm:text-4xl">
                Meet the Dagupan team
            </h2>

            <div data-hs-carousel='{
                "loadingClasses": "opacity-0",
                "slidesQty": { "xs": 1, "sm": 3 },
                "currentIndex": <?= intdiv(count($agents), 2) ?>,
                "isCentered": true,
                "isDraggable": true,
                "isAutoPlay": true,
                "speed": 4000,
                "isInfiniteLoop": true
            }' class="relative mt-10">

                <div class="hs-carousel relative min-h-[31rem] w-full overflow-hidden">
                    <div class="hs-carousel-body absolute inset-y-0 start-0 flex flex-nowrap opacity-0 transition-transform duration-700 hs-carousel:dragging:transition-none motion-reduce:transition-none">

                        <?php foreach ($agents as $agent): ?>
                            <?php $name = trim("{$agent->agent_fname} {$agent->agent_lname}"); ?>
                            <div class="hs-carousel-slide flex cursor-grab items-center justify-center px-1 lg:px-3">
                                <article class="flex w-full max-w-72 team-card flex-col items-center rounded-[2rem] border-2 border-transparent bg-white px-3 py-8 text-center lg:px-6 lg:py-10 shadow-[0_18px_40px_-12px_rgba(0,0,0,0.14)]">

                                    <!-- Photo with thin ring -->
                                    <?php $photo = basename((string) $agent->agent_photo); ?>
                                    <?php if ($photo !== '' && is_file(FCPATH . 'img/agents/' . $photo)): ?>
                                        <img src="<?= esc('/img/agents/' . rawurlencode($photo), 'attr') ?>" alt="<?= esc($name, 'attr') ?>"
                                            draggable="false" loading="lazy"
                                            class="size-28 rounded-full border-2 team-photo bg-zinc-100 object-cover object-top p-1 lg:size-36">
                                    <?php else: ?>
                                        <div role="img" aria-label="<?= esc($name, 'attr') ?>"
                                            class="team-photo flex size-28 shrink-0 items-center justify-center rounded-full border-2 bg-zinc-100 text-3xl font-semibold uppercase text-zinc-500 lg:size-36">
                                            <?= esc(mb_substr(trim((string) $agent->agent_fname), 0, 1) . mb_substr(trim((string) $agent->agent_lname), 0, 1)) ?>
                                        </div>
                                    <?php endif; ?>

                                    <h3 class="mt-7 flex items-center justify-center gap-2 text-lg font-extrabold text-black">
                                        <?= esc($name) ?>
                                        <?php if (! empty($agent->agent_verified)): ?>
                                            <svg class="size-5 shrink-0" viewBox="0 0 24 24" role="img" aria-label="Verified">
                                                <path fill="currentColor" d="m12 1 3 2.3 3.8-.1 1.1 3.6L23 9l-1.3 3L23 15l-3.1 2.2-1.1 3.6-3.8-.1-3 2.3-3-2.3-3.8.1-1.1-3.6L1 15l1.3-3L1 9l3.1-2.2 1.1-3.6 3.8.1z" />
                                                <path fill="none" stroke="#fff" stroke-width="2.2" d="m8 12 3 3 5-6" />
                                            </svg>
                                        <?php endif; ?>
                                    </h3>
                                    <p class="mt-4 text-sm text-gray-400">Marketing Professional</p>

                                    <span aria-hidden="true" class="mt-5 h-px w-full bg-gray-200"></span>

                                    <!-- Contact details -->
                                    <ul class="mt-5 w-full space-y-2 text-left text-xs leading-4 text-gray-700">
                                        <li>
                                            <a href="tel:<?= esc($agent->agent_contact, 'attr') ?>" class="flex items-start gap-2 hover:text-[#eb0a1e]">
                                                <svg class="size-4 shrink-0 text-[#eb0a1e]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                                    <path d="M5 3h4l2 5-2.5 1.5a11 11 0 0 0 6 6L16 13l5 2v4a2 2 0 0 1-2 2A16 16 0 0 1 3 5a2 2 0 0 1 2-2Z" />
                                                </svg>
                                                <span class="min-w-0 break-all"><?= esc($agent->agent_contact) ?></span>
                                            </a>
                                        </li>
                                        <li>
                                            <a href="mailto:<?= esc($agent->agent_email, 'attr') ?>" class="flex items-start gap-2 hover:text-[#eb0a1e]">
                                                <svg class="size-4 shrink-0 text-[#eb0a1e]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                                    <path d="M3 6h18v12H3zM3 7l9 6 9-6" />
                                                </svg>
                                                <span class="min-w-0 [overflow-wrap:anywhere]"><?= str_replace('@', '<wbr>@', esc($agent->agent_email)) ?></span>
                                            </a>
                                        </li>
                                    </ul>
                                </article>
                            </div>
                        <?php endforeach; ?>

                    </div>
                </div>

                <!-- Controls -->
                <div class="mt-6 flex items-center justify-center gap-5">
                    <button type="button" aria-label="Previous team member"
                        class="hs-carousel-prev inline-flex size-10 shrink-0 items-center justify-center rounded-full bg-white text-zinc-950 shadow"><svg class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M19 12H5m6-6-6 6 6 6" />
                        </svg></button>

                    <div class="hs-carousel-pagination flex items-center gap-3">
                        <?php foreach ($agents as $agent): ?>
                            <span class="hs-carousel-pagination-item size-2.5 cursor-pointer rounded-full bg-zinc-300 transition-all [&.active]:w-10 [&.active]:bg-[#eb0a1e]"></span>
                        <?php endforeach; ?>
                    </div>

                    <button type="button" aria-label="Next team member"
                        class="hs-carousel-next inline-flex size-10 shrink-0 items-center justify-center rounded-full bg-white text-zinc-950 shadow"><svg class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M5 12h14m-6-6 6 6-6 6" />
                        </svg></button>
                </div>
            </div>
        </div>
    </section>
<?php endif; ?>

<!-- Maps Section -->
<div class="mx-auto mt-12 mb-12 w-full max-w-7xl overflow-hidden rounded-none border border-gray-200 bg-gray-100">
    <iframe title="Map showing Toyota Dagupan City"
        src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d4708.682025810466!2d120.35196117588455!3d16.021087840723517!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x339142aa96efffff%3A0x65e74340954e7a4a!2sTOYOTA%20DAGUPAN%20CITY%20Inc!5e1!3m2!1sen!2sph!4v1795151057079!5m2!1sen!2sph"
        class="block h-72 w-full border-0 md:h-96" loading="lazy" referrerpolicy="no-referrer-when-downgrade"
        allowfullscreen>
    </iframe>
</div>

<?= $this->endSection() ?>