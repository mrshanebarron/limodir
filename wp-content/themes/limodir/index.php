<?php get_header(); ?>

<?php if (is_front_page()) : ?>

<!-- ═══════════════════════════════════════════════════════════
     HERO
     ═══════════════════════════════════════════════════════════ -->
<section class="relative overflow-hidden">
    <!-- Ambient background -->
    <div class="absolute inset-0 bg-gradient-to-b from-primary/5 via-transparent to-transparent"></div>
    <div class="absolute top-0 left-1/2 -translate-x-1/2 w-[800px] h-[600px] bg-primary/3 rounded-full blur-[120px]"></div>

    <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-20 pb-24 lg:pt-32 lg:pb-36">
        <div class="max-w-3xl mx-auto text-center">
            <!-- Eyebrow -->
            <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full border border-primary/20 bg-primary/5 mb-8">
                <span class="w-1.5 h-1.5 rounded-full bg-primary animate-pulse"></span>
                <span class="text-xs tracking-widest uppercase text-primary">Black Car & Limousine Directory</span>
            </div>

            <h1 class="text-4xl sm:text-5xl lg:text-6xl font-display leading-tight tracking-tight mb-6">
                Your Ride,
                <span class="text-primary">Elevated</span>
            </h1>

            <p class="text-lg text-[#A8A29E] leading-relaxed max-w-xl mx-auto mb-10">
                Find verified black car and limousine providers across the nation's top cities. Compare fleets, pricing, and reviews &mdash; all in one place.
            </p>

            <div class="flex flex-col sm:flex-row items-center justify-center gap-4">
                <?php $trip_finder = get_page_by_path('trip-finder'); ?>
                <?php if ($trip_finder) : ?>
                    <a href="<?php echo get_permalink($trip_finder); ?>" class="inline-flex items-center gap-2 px-6 py-3 bg-primary text-[#0C0A09] font-semibold rounded-lg hover:bg-primary/90 transition-all hover:shadow-lg hover:shadow-primary/20">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-5.197-5.197m0 0A7.5 7.5 0 105.196 5.196a7.5 7.5 0 0010.607 10.607z"/></svg>
                        Find Your Ride
                    </a>
                <?php endif; ?>
                <a href="<?php echo get_post_type_archive_link('provider'); ?>" class="inline-flex items-center gap-2 px-6 py-3 border border-white/10 text-[#FAFAF9] font-semibold rounded-lg hover:bg-white/5 transition-all">
                    Browse Providers
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3"/></svg>
                </a>
            </div>
        </div>

        <!-- Stats bar -->
        <div class="mt-20 grid grid-cols-2 md:grid-cols-4 gap-6 max-w-2xl mx-auto">
            <?php
            $provider_count = wp_count_posts('provider')->publish;
            $vehicle_count = wp_count_posts('vehicle')->publish;
            $city_count = wp_count_terms(['taxonomy' => 'city', 'hide_empty' => false]);
            ?>
            <div class="text-center">
                <div class="text-2xl font-display text-primary"><?php echo $provider_count; ?>+</div>
                <div class="text-xs text-[#78716C] mt-1 tracking-wider uppercase">Providers</div>
            </div>
            <div class="text-center">
                <div class="text-2xl font-display text-primary"><?php echo $vehicle_count; ?>+</div>
                <div class="text-xs text-[#78716C] mt-1 tracking-wider uppercase">Vehicles</div>
            </div>
            <div class="text-center">
                <div class="text-2xl font-display text-primary"><?php echo $city_count; ?></div>
                <div class="text-xs text-[#78716C] mt-1 tracking-wider uppercase">Cities</div>
            </div>
            <div class="text-center">
                <div class="text-2xl font-display text-primary">24/7</div>
                <div class="text-xs text-[#78716C] mt-1 tracking-wider uppercase">Availability</div>
            </div>
        </div>
    </div>
</section>

<!-- ═══════════════════════════════════════════════════════════
     FEATURED PROVIDERS
     ═══════════════════════════════════════════════════════════ -->
<section class="py-20">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex items-end justify-between mb-12">
            <div>
                <h2 class="text-3xl font-display">Featured Providers</h2>
                <p class="text-[#78716C] mt-2">Verified operators with proven track records.</p>
            </div>
            <a href="<?php echo get_post_type_archive_link('provider'); ?>" class="hidden sm:inline-flex items-center gap-1.5 text-sm text-primary hover:text-primary/80 transition-colors">
                View all
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3"/></svg>
            </a>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <?php
            $featured = new WP_Query([
                'post_type'      => 'provider',
                'posts_per_page' => 6,
                'meta_query'     => [
                    ['key' => '_provider_verified', 'value' => '1'],
                ],
            ]);

            while ($featured->have_posts()) : $featured->the_post();
                $rating    = get_post_meta(get_the_ID(), '_provider_rating', true);
                $hourly    = get_post_meta(get_the_ID(), '_provider_hourly', true);
                $verified  = get_post_meta(get_the_ID(), '_provider_verified', true);
                $cities    = wp_get_post_terms(get_the_ID(), 'city');
                $types     = wp_get_post_terms(get_the_ID(), 'vehicle_type');
                $vcount    = limodir_get_vehicle_count(get_the_ID());
            ?>
                <a href="<?php the_permalink(); ?>" class="group block bg-surface border border-white/5 rounded-xl overflow-hidden hover:border-primary/20 transition-all duration-300 hover:shadow-lg hover:shadow-primary/5">
                    <!-- Card Header -->
                    <div class="p-6">
                        <div class="flex items-start justify-between mb-3">
                            <div class="flex-1 min-w-0">
                                <h3 class="text-lg font-display text-[#FAFAF9] group-hover:text-primary transition-colors truncate">
                                    <?php the_title(); ?>
                                </h3>
                                <?php if ($cities) : ?>
                                    <p class="text-sm text-[#78716C] mt-0.5">
                                        <?php echo esc_html(implode(', ', wp_list_pluck($cities, 'name'))); ?>
                                    </p>
                                <?php endif; ?>
                            </div>
                            <?php if ($verified === '1') : ?>
                                <span class="flex-shrink-0 ml-2"><?php echo limodir_verified_badge(); ?></span>
                            <?php endif; ?>
                        </div>

                        <?php if ($rating) : ?>
                            <div class="flex items-center gap-2 mb-4">
                                <?php echo limodir_stars($rating); ?>
                                <span class="text-sm text-[#78716C]"><?php echo esc_html($rating); ?></span>
                            </div>
                        <?php endif; ?>

                        <p class="text-sm text-[#A8A29E] leading-relaxed line-clamp-2 mb-4">
                            <?php echo wp_trim_words(get_the_content(), 20); ?>
                        </p>

                        <!-- Tags -->
                        <div class="flex flex-wrap gap-1.5">
                            <?php foreach ($types as $type) : ?>
                                <span class="px-2 py-0.5 text-xs rounded-md bg-white/5 text-[#A8A29E] border border-white/5">
                                    <?php echo esc_html($type->name); ?>
                                </span>
                            <?php endforeach; ?>
                        </div>
                    </div>

                    <!-- Card Footer -->
                    <div class="px-6 py-3 border-t border-white/5 bg-white/[0.02] flex items-center justify-between">
                        <span class="text-sm text-[#78716C]">
                            <?php echo $vcount; ?> vehicle<?php echo $vcount !== 1 ? 's' : ''; ?>
                        </span>
                        <?php if ($hourly) : ?>
                            <span class="text-sm font-semibold text-primary">From $<?php echo esc_html($hourly); ?>/hr</span>
                        <?php endif; ?>
                    </div>
                </a>
            <?php endwhile; wp_reset_postdata(); ?>
        </div>
    </div>
</section>

<!-- ═══════════════════════════════════════════════════════════
     CITY SELECTOR
     ═══════════════════════════════════════════════════════════ -->
<section class="py-20 border-t border-white/5">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-12">
            <h2 class="text-3xl font-display">Browse by City</h2>
            <p class="text-[#78716C] mt-2">Premium ground transportation in major metro areas.</p>
        </div>

        <div class="grid grid-cols-2 md:grid-cols-5 gap-4">
            <?php
            $cities = get_terms(['taxonomy' => 'city', 'hide_empty' => false, 'orderby' => 'name']);
            if ($cities && !is_wp_error($cities)) :
                foreach ($cities as $city) :
                    $count = $city->count;
            ?>
                <a href="<?php echo get_term_link($city); ?>" class="group relative flex flex-col items-center gap-3 p-6 bg-surface border border-white/5 rounded-xl hover:border-primary/20 transition-all duration-300 hover:shadow-lg hover:shadow-primary/5 text-center">
                    <div class="text-[#78716C] group-hover:text-primary transition-colors">
                        <?php echo limodir_city_icon($city->slug); ?>
                    </div>
                    <div>
                        <h3 class="font-display text-[#FAFAF9] group-hover:text-primary transition-colors"><?php echo esc_html($city->name); ?></h3>
                        <p class="text-xs text-[#78716C] mt-0.5"><?php echo $count; ?> provider<?php echo $count !== 1 ? 's' : ''; ?></p>
                    </div>
                </a>
            <?php endforeach;
            endif; ?>
        </div>
    </div>
</section>

<!-- ═══════════════════════════════════════════════════════════
     HOW IT WORKS
     ═══════════════════════════════════════════════════════════ -->
<section class="py-20 border-t border-white/5">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-16">
            <h2 class="text-3xl font-display">How It Works</h2>
            <p class="text-[#78716C] mt-2">Three steps to your next ride.</p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-8 max-w-4xl mx-auto">
            <!-- Step 1 -->
            <div class="relative text-center">
                <div class="w-14 h-14 mx-auto mb-5 rounded-xl bg-primary/10 border border-primary/20 flex items-center justify-center">
                    <svg class="w-6 h-6 text-primary" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-5.197-5.197m0 0A7.5 7.5 0 105.196 5.196a7.5 7.5 0 0010.607 10.607z"/></svg>
                </div>
                <div class="text-xs font-semibold tracking-widest uppercase text-primary mb-2">Step 1</div>
                <h3 class="text-lg font-display mb-2">Search</h3>
                <p class="text-sm text-[#78716C] leading-relaxed">Tell us your city and vehicle preference. Our Trip Finder matches you with qualified providers.</p>
            </div>

            <!-- Step 2 -->
            <div class="relative text-center">
                <div class="w-14 h-14 mx-auto mb-5 rounded-xl bg-primary/10 border border-primary/20 flex items-center justify-center">
                    <svg class="w-6 h-6 text-primary" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 13.125C3 12.504 3.504 12 4.125 12h2.25c.621 0 1.125.504 1.125 1.125v6.75C7.5 20.496 6.996 21 6.375 21h-2.25A1.125 1.125 0 013 19.875v-6.75zM9.75 8.625c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125v11.25c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 01-1.125-1.125V8.625zM16.5 4.125c0-.621.504-1.125 1.125-1.125h2.25C20.496 3 21 3.504 21 4.125v15.75c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 01-1.125-1.125V4.125z"/></svg>
                </div>
                <div class="text-xs font-semibold tracking-widest uppercase text-primary mb-2">Step 2</div>
                <h3 class="text-lg font-display mb-2">Compare</h3>
                <p class="text-sm text-[#78716C] leading-relaxed">Review fleet details, pricing, ratings, and verified status. Make an informed decision.</p>
            </div>

            <!-- Step 3 -->
            <div class="relative text-center">
                <div class="w-14 h-14 mx-auto mb-5 rounded-xl bg-primary/10 border border-primary/20 flex items-center justify-center">
                    <svg class="w-6 h-6 text-primary" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 012.25-2.25h13.5A2.25 2.25 0 0121 7.5v11.25m-18 0A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75m-18 0v-7.5A2.25 2.25 0 015.25 9h13.5A2.25 2.25 0 0121 11.25v7.5m-9-6h.008v.008H12v-.008zM12 15h.008v.008H12V15zm0 2.25h.008v.008H12v-.008zM9.75 15h.008v.008H9.75V15zm0 2.25h.008v.008H9.75v-.008zM7.5 15h.008v.008H7.5V15zm0 2.25h.008v.008H7.5v-.008zm6.75-4.5h.008v.008h-.008v-.008zm0 2.25h.008v.008h-.008V15zm0 2.25h.008v.008h-.008v-.008zm2.25-4.5h.008v.008H16.5v-.008zm0 2.25h.008v.008H16.5V15z"/></svg>
                </div>
                <div class="text-xs font-semibold tracking-widest uppercase text-primary mb-2">Step 3</div>
                <h3 class="text-lg font-display mb-2">Book</h3>
                <p class="text-sm text-[#78716C] leading-relaxed">Contact your chosen provider directly. No middlemen, no markups, no surprises.</p>
            </div>
        </div>
    </div>
</section>

<!-- ═══════════════════════════════════════════════════════════
     TESTIMONIALS
     ═══════════════════════════════════════════════════════════ -->
<section class="py-20 border-t border-white/5">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-12">
            <h2 class="text-3xl font-display">What Clients Say</h2>
            <p class="text-[#78716C] mt-2">From corporate travel managers to wedding planners.</p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <!-- Testimonial 1 -->
            <div class="bg-surface border border-white/5 rounded-xl p-6">
                <div class="flex items-center gap-1 mb-4">
                    <?php echo limodir_stars(5); ?>
                </div>
                <p class="text-sm text-[#A8A29E] leading-relaxed mb-4">
                    "LimoDir cut our corporate travel booking time in half. We found a verified provider in Chicago within minutes and they've been flawless for six months running."
                </p>
                <div class="flex items-center gap-3">
                    <div class="w-9 h-9 rounded-full bg-primary/10 border border-primary/20 flex items-center justify-center text-xs font-semibold text-primary">RK</div>
                    <div>
                        <div class="text-sm font-medium text-[#FAFAF9]">Rachel Kim</div>
                        <div class="text-xs text-[#78716C]">VP Operations, Meridian Corp</div>
                    </div>
                </div>
            </div>

            <!-- Testimonial 2 -->
            <div class="bg-surface border border-white/5 rounded-xl p-6">
                <div class="flex items-center gap-1 mb-4">
                    <?php echo limodir_stars(5); ?>
                </div>
                <p class="text-sm text-[#A8A29E] leading-relaxed mb-4">
                    "As an event planner, I need reliable transportation for VIP guests across multiple cities. LimoDir's verified badge actually means something &mdash; every provider I've booked has delivered."
                </p>
                <div class="flex items-center gap-3">
                    <div class="w-9 h-9 rounded-full bg-primary/10 border border-primary/20 flex items-center justify-center text-xs font-semibold text-primary">MT</div>
                    <div>
                        <div class="text-sm font-medium text-[#FAFAF9]">Marcus Torres</div>
                        <div class="text-xs text-[#78716C]">Founder, Atlas Events</div>
                    </div>
                </div>
            </div>

            <!-- Testimonial 3 -->
            <div class="bg-surface border border-white/5 rounded-xl p-6">
                <div class="flex items-center gap-1 mb-4">
                    <?php echo limodir_stars(5); ?>
                </div>
                <p class="text-sm text-[#A8A29E] leading-relaxed mb-4">
                    "I run a limo service in Dallas and joining LimoDir brought us 30% more bookings in the first quarter. The directory attracts serious clients who value quality over discount fares."
                </p>
                <div class="flex items-center gap-3">
                    <div class="w-9 h-9 rounded-full bg-primary/10 border border-primary/20 flex items-center justify-center text-xs font-semibold text-primary">JW</div>
                    <div>
                        <div class="text-sm font-medium text-[#FAFAF9]">James Wheeler</div>
                        <div class="text-xs text-[#78716C]">Owner, Lone Star Limos</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ═══════════════════════════════════════════════════════════
     CTA
     ═══════════════════════════════════════════════════════════ -->
<section class="py-20 border-t border-white/5">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
        <div class="max-w-2xl mx-auto">
            <h2 class="text-3xl font-display mb-4">Ready to Ride?</h2>
            <p class="text-[#A8A29E] mb-8">Use our Trip Finder to match with the right provider in under 60 seconds.</p>
            <?php if ($trip_finder) : ?>
                <a href="<?php echo get_permalink($trip_finder); ?>" class="inline-flex items-center gap-2 px-8 py-4 bg-primary text-[#0C0A09] font-semibold rounded-lg hover:bg-primary/90 transition-all text-lg hover:shadow-lg hover:shadow-primary/20">
                    Launch Trip Finder
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3"/></svg>
                </a>
            <?php endif; ?>
        </div>
    </div>
</section>

<?php else : ?>

<!-- Generic index/blog listing -->
<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
    <h1 class="text-3xl font-display mb-8">Latest Posts</h1>

    <?php if (have_posts()) : while (have_posts()) : the_post(); ?>
        <article class="mb-8 pb-8 border-b border-white/5">
            <h2 class="text-xl font-display mb-2">
                <a href="<?php the_permalink(); ?>" class="hover:text-primary transition-colors"><?php the_title(); ?></a>
            </h2>
            <div class="text-sm text-[#78716C] mb-3"><?php echo get_the_date(); ?></div>
            <div class="text-[#A8A29E] text-sm leading-relaxed"><?php the_excerpt(); ?></div>
        </article>
    <?php endwhile; else : ?>
        <p class="text-[#78716C]">No posts found.</p>
    <?php endif; ?>
</div>

<?php endif; ?>

<?php get_footer(); ?>
