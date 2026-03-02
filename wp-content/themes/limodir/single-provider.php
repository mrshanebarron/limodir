<?php get_header(); ?>

<?php while (have_posts()) : the_post();
    $phone    = get_post_meta(get_the_ID(), '_provider_phone', true);
    $email    = get_post_meta(get_the_ID(), '_provider_email', true);
    $website  = get_post_meta(get_the_ID(), '_provider_website', true);
    $hourly   = get_post_meta(get_the_ID(), '_provider_hourly', true);
    $airport  = get_post_meta(get_the_ID(), '_provider_airport', true);
    $rating   = get_post_meta(get_the_ID(), '_provider_rating', true);
    $verified = get_post_meta(get_the_ID(), '_provider_verified', true);
    $cities   = wp_get_post_terms(get_the_ID(), 'city');
    $types    = wp_get_post_terms(get_the_ID(), 'vehicle_type');
    $vehicles = limodir_get_vehicles(get_the_ID());
?>

<!-- ═══════════════════════════════════════════════════════════
     PROVIDER HEADER
     ═══════════════════════════════════════════════════════════ -->
<section class="relative overflow-hidden border-b border-white/5">
    <div class="absolute inset-0 bg-gradient-to-b from-primary/5 via-transparent to-transparent"></div>
    <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12 lg:py-16">
        <!-- Breadcrumb -->
        <nav class="flex items-center gap-2 text-sm text-[#78716C] mb-6">
            <a href="<?php echo home_url('/'); ?>" class="hover:text-[#FAFAF9] transition-colors">Home</a>
            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M8.25 4.5l7.5 7.5-7.5 7.5"/></svg>
            <a href="<?php echo get_post_type_archive_link('provider'); ?>" class="hover:text-[#FAFAF9] transition-colors">Providers</a>
            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M8.25 4.5l7.5 7.5-7.5 7.5"/></svg>
            <span class="text-[#FAFAF9]"><?php the_title(); ?></span>
        </nav>

        <div class="flex flex-col lg:flex-row lg:items-start lg:justify-between gap-6">
            <div>
                <div class="flex items-center gap-3 mb-3">
                    <h1 class="text-3xl lg:text-4xl font-display"><?php the_title(); ?></h1>
                    <?php if ($verified === '1') echo limodir_verified_badge(); ?>
                </div>

                <?php if ($cities) : ?>
                    <div class="flex items-center gap-2 text-[#A8A29E] mb-3">
                        <svg class="w-4 h-4 text-[#78716C]" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15 10.5a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" d="M19.5 10.5c0 7.142-7.5 11.25-7.5 11.25S4.5 17.642 4.5 10.5a7.5 7.5 0 1115 0z"/></svg>
                        <span class="text-sm"><?php echo esc_html(implode(', ', wp_list_pluck($cities, 'name'))); ?></span>
                    </div>
                <?php endif; ?>

                <?php if ($rating) : ?>
                    <div class="flex items-center gap-2">
                        <?php echo limodir_stars($rating); ?>
                        <span class="text-sm text-[#78716C]"><?php echo esc_html($rating); ?> rating</span>
                    </div>
                <?php endif; ?>
            </div>

            <!-- Quick contact -->
            <div class="flex flex-wrap gap-3">
                <?php if ($phone) : ?>
                    <a href="tel:<?php echo esc_attr($phone); ?>" class="inline-flex items-center gap-2 px-4 py-2.5 bg-primary text-[#0C0A09] font-semibold rounded-lg hover:bg-primary/90 transition-all text-sm">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M2.25 6.75c0 8.284 6.716 15 15 15h2.25a2.25 2.25 0 002.25-2.25v-1.372c0-.516-.351-.966-.852-1.091l-4.423-1.106c-.44-.11-.902.055-1.173.417l-.97 1.293c-.282.376-.769.542-1.21.38a12.035 12.035 0 01-7.143-7.143c-.162-.441.004-.928.38-1.21l1.293-.97c.363-.271.527-.734.417-1.173L6.963 3.102a1.125 1.125 0 00-1.091-.852H4.5A2.25 2.25 0 002.25 4.5v2.25z"/></svg>
                        Call Now
                    </a>
                <?php endif; ?>
                <?php if ($email) : ?>
                    <a href="mailto:<?php echo esc_attr($email); ?>" class="inline-flex items-center gap-2 px-4 py-2.5 border border-white/10 text-[#FAFAF9] rounded-lg hover:bg-white/5 transition-all text-sm">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M21.75 6.75v10.5a2.25 2.25 0 01-2.25 2.25h-15a2.25 2.25 0 01-2.25-2.25V6.75m19.5 0A2.25 2.25 0 0019.5 4.5h-15a2.25 2.25 0 00-2.25 2.25m19.5 0v.243a2.25 2.25 0 01-1.07 1.916l-7.5 4.615a2.25 2.25 0 01-2.36 0L3.32 8.91a2.25 2.25 0 01-1.07-1.916V6.75"/></svg>
                        Email
                    </a>
                <?php endif; ?>
                <?php if ($website) : ?>
                    <a href="<?php echo esc_url($website); ?>" target="_blank" rel="noopener" class="inline-flex items-center gap-2 px-4 py-2.5 border border-white/10 text-[#FAFAF9] rounded-lg hover:bg-white/5 transition-all text-sm">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 21a9.004 9.004 0 008.716-6.747M12 21a9.004 9.004 0 01-8.716-6.747M12 21c2.485 0 4.5-4.03 4.5-9S14.485 3 12 3m0 18c-2.485 0-4.5-4.03-4.5-9S9.515 3 12 3m0 0a8.997 8.997 0 017.843 4.582M12 3a8.997 8.997 0 00-7.843 4.582m15.686 0A11.953 11.953 0 0112 10.5c-2.998 0-5.74-1.1-7.843-2.918m15.686 0A8.959 8.959 0 0121 12c0 .778-.099 1.533-.284 2.253m0 0A17.919 17.919 0 0112 16.5c-3.162 0-6.133-.815-8.716-2.247m0 0A9.015 9.015 0 013 12c0-1.605.42-3.113 1.157-4.418"/></svg>
                        Website
                    </a>
                <?php endif; ?>
            </div>
        </div>
    </div>
</section>

<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">

        <!-- Main Content -->
        <div class="lg:col-span-2 space-y-10">

            <!-- About -->
            <div>
                <h2 class="text-xl font-display mb-4 flex items-center gap-2">
                    <span class="w-1 h-5 bg-primary rounded-full"></span>
                    About
                </h2>
                <div class="text-[#A8A29E] leading-relaxed prose prose-invert max-w-none">
                    <?php the_content(); ?>
                </div>
            </div>

            <!-- Fleet Gallery -->
            <?php if ($vehicles) : ?>
            <div>
                <h2 class="text-xl font-display mb-4 flex items-center gap-2">
                    <span class="w-1 h-5 bg-primary rounded-full"></span>
                    Fleet
                    <span class="text-sm font-normal text-[#78716C]">(<?php echo count($vehicles); ?> vehicles)</span>
                </h2>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <?php foreach ($vehicles as $vehicle) :
                        $year   = get_post_meta($vehicle->ID, '_vehicle_year', true);
                        $make   = get_post_meta($vehicle->ID, '_vehicle_make', true);
                        $model  = get_post_meta($vehicle->ID, '_vehicle_model', true);
                        $pax    = get_post_meta($vehicle->ID, '_vehicle_passenger_count', true);
                        $vtypes = wp_get_post_terms($vehicle->ID, 'vehicle_type');
                    ?>
                        <div class="bg-surface border border-white/5 rounded-xl p-5 hover:border-primary/20 transition-all">
                            <div class="flex items-start justify-between mb-3">
                                <div>
                                    <h3 class="font-display text-[#FAFAF9]"><?php echo esc_html($vehicle->post_title); ?></h3>
                                    <?php if ($year || $make || $model) : ?>
                                        <p class="text-sm text-[#78716C] mt-0.5">
                                            <?php echo esc_html(trim("$year $make $model")); ?>
                                        </p>
                                    <?php endif; ?>
                                </div>
                                <?php if ($vtypes) : ?>
                                    <span class="px-2 py-0.5 text-xs rounded-md bg-primary/10 text-primary border border-primary/20">
                                        <?php echo esc_html($vtypes[0]->name); ?>
                                    </span>
                                <?php endif; ?>
                            </div>
                            <?php if ($pax) : ?>
                                <div class="flex items-center gap-1.5 text-sm text-[#A8A29E]">
                                    <svg class="w-4 h-4 text-[#78716C]" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15 19.128a9.38 9.38 0 002.625.372 9.337 9.337 0 004.121-.952 4.125 4.125 0 00-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.106A12.318 12.318 0 018.624 21c-2.331 0-4.512-.645-6.374-1.766l-.001-.109a6.375 6.375 0 0111.964-3.07M12 6.375a3.375 3.375 0 11-6.75 0 3.375 3.375 0 016.75 0zm8.25 2.25a2.625 2.625 0 11-5.25 0 2.625 2.625 0 015.25 0z"/></svg>
                                    Up to <?php echo esc_html($pax); ?> passengers
                                </div>
                            <?php endif; ?>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
            <?php endif; ?>

            <!-- Service Areas -->
            <?php if ($cities) : ?>
            <div>
                <h2 class="text-xl font-display mb-4 flex items-center gap-2">
                    <span class="w-1 h-5 bg-primary rounded-full"></span>
                    Service Areas
                </h2>
                <div class="flex flex-wrap gap-3">
                    <?php foreach ($cities as $city) : ?>
                        <a href="<?php echo get_term_link($city); ?>" class="inline-flex items-center gap-2 px-4 py-2.5 bg-surface border border-white/5 rounded-lg text-sm text-[#A8A29E] hover:text-primary hover:border-primary/20 transition-all">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15 10.5a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" d="M19.5 10.5c0 7.142-7.5 11.25-7.5 11.25S4.5 17.642 4.5 10.5a7.5 7.5 0 1115 0z"/></svg>
                            <?php echo esc_html($city->name); ?>
                        </a>
                    <?php endforeach; ?>
                </div>
            </div>
            <?php endif; ?>

            <!-- Reviews Section -->
            <div>
                <h2 class="text-xl font-display mb-4 flex items-center gap-2">
                    <span class="w-1 h-5 bg-primary rounded-full"></span>
                    Reviews
                </h2>
                <div class="space-y-4">
                    <?php
                    // Static reviews for demo purposes
                    $reviews = [
                        ['initials' => 'AJ', 'name' => 'Andrew J.', 'date' => 'Feb 2026', 'rating' => 5, 'text' => 'Impeccable service from start to finish. The vehicle was spotless, the driver was professional and punctual, and the ride was smooth. Will absolutely book again for our next airport transfer.'],
                        ['initials' => 'SL', 'name' => 'Sarah L.', 'date' => 'Jan 2026', 'rating' => 5, 'text' => 'Used them for a corporate event and they handled everything flawlessly. Multiple vehicles arrived on time, drivers were in proper attire, and our clients were impressed. Exactly what you want from a premium service.'],
                        ['initials' => 'DM', 'name' => 'David M.', 'date' => 'Jan 2026', 'rating' => 4, 'text' => 'Solid service and fair pricing. The booking process was straightforward and the driver knew the city well. Only minor note: the vehicle could have been a slightly newer model. But overall, highly recommended.'],
                    ];
                    foreach ($reviews as $review) : ?>
                        <div class="bg-surface border border-white/5 rounded-xl p-5">
                            <div class="flex items-start justify-between mb-3">
                                <div class="flex items-center gap-3">
                                    <div class="w-9 h-9 rounded-full bg-primary/10 border border-primary/20 flex items-center justify-center text-xs font-semibold text-primary"><?php echo $review['initials']; ?></div>
                                    <div>
                                        <div class="text-sm font-medium text-[#FAFAF9]"><?php echo $review['name']; ?></div>
                                        <div class="text-xs text-[#78716C]"><?php echo $review['date']; ?></div>
                                    </div>
                                </div>
                                <?php echo limodir_stars($review['rating']); ?>
                            </div>
                            <p class="text-sm text-[#A8A29E] leading-relaxed"><?php echo $review['text']; ?></p>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>

        <!-- Sidebar -->
        <div class="space-y-6">

            <!-- Pricing Card -->
            <div class="bg-surface border border-white/5 rounded-xl overflow-hidden sticky top-24">
                <div class="p-5 border-b border-white/5">
                    <h3 class="font-display text-lg mb-1">Pricing</h3>
                    <p class="text-xs text-[#78716C]">Rates subject to availability</p>
                </div>
                <div class="p-5 space-y-4">
                    <?php if ($hourly) : ?>
                        <div class="flex items-center justify-between">
                            <div>
                                <div class="text-sm text-[#FAFAF9]">Hourly Rate</div>
                                <div class="text-xs text-[#78716C]">Minimum 2 hours</div>
                            </div>
                            <div class="text-lg font-display text-primary">$<?php echo esc_html($hourly); ?></div>
                        </div>
                    <?php endif; ?>
                    <?php if ($airport) : ?>
                        <div class="flex items-center justify-between">
                            <div>
                                <div class="text-sm text-[#FAFAF9]">Airport Transfer</div>
                                <div class="text-xs text-[#78716C]">One-way, sedan</div>
                            </div>
                            <div class="text-lg font-display text-primary">$<?php echo esc_html($airport); ?></div>
                        </div>
                    <?php endif; ?>
                    <div class="flex items-center justify-between">
                        <div>
                            <div class="text-sm text-[#FAFAF9]">Point-to-Point</div>
                            <div class="text-xs text-[#78716C]">Custom quote</div>
                        </div>
                        <div class="text-sm text-[#78716C]">Contact us</div>
                    </div>
                </div>

                <!-- Vehicle Types -->
                <?php if ($types) : ?>
                    <div class="p-5 border-t border-white/5">
                        <div class="text-xs font-semibold tracking-widest uppercase text-[#78716C] mb-3">Vehicle Types</div>
                        <div class="flex flex-wrap gap-1.5">
                            <?php foreach ($types as $type) : ?>
                                <span class="px-2.5 py-1 text-xs rounded-md bg-white/5 text-[#A8A29E] border border-white/5">
                                    <?php echo esc_html($type->name); ?>
                                </span>
                            <?php endforeach; ?>
                        </div>
                    </div>
                <?php endif; ?>

                <!-- Contact Info -->
                <div class="p-5 border-t border-white/5 space-y-3">
                    <?php if ($phone) : ?>
                        <div class="flex items-center gap-2.5 text-sm">
                            <svg class="w-4 h-4 text-primary/60 flex-shrink-0" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M2.25 6.75c0 8.284 6.716 15 15 15h2.25a2.25 2.25 0 002.25-2.25v-1.372c0-.516-.351-.966-.852-1.091l-4.423-1.106c-.44-.11-.902.055-1.173.417l-.97 1.293c-.282.376-.769.542-1.21.38a12.035 12.035 0 01-7.143-7.143c-.162-.441.004-.928.38-1.21l1.293-.97c.363-.271.527-.734.417-1.173L6.963 3.102a1.125 1.125 0 00-1.091-.852H4.5A2.25 2.25 0 002.25 4.5v2.25z"/></svg>
                            <a href="tel:<?php echo esc_attr($phone); ?>" class="text-[#A8A29E] hover:text-primary transition-colors"><?php echo esc_html($phone); ?></a>
                        </div>
                    <?php endif; ?>
                    <?php if ($email) : ?>
                        <div class="flex items-center gap-2.5 text-sm">
                            <svg class="w-4 h-4 text-primary/60 flex-shrink-0" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M21.75 6.75v10.5a2.25 2.25 0 01-2.25 2.25h-15a2.25 2.25 0 01-2.25-2.25V6.75m19.5 0A2.25 2.25 0 0019.5 4.5h-15a2.25 2.25 0 00-2.25 2.25m19.5 0v.243a2.25 2.25 0 01-1.07 1.916l-7.5 4.615a2.25 2.25 0 01-2.36 0L3.32 8.91a2.25 2.25 0 01-1.07-1.916V6.75"/></svg>
                            <a href="mailto:<?php echo esc_attr($email); ?>" class="text-[#A8A29E] hover:text-primary transition-colors"><?php echo esc_html($email); ?></a>
                        </div>
                    <?php endif; ?>
                    <?php if ($website) : ?>
                        <div class="flex items-center gap-2.5 text-sm">
                            <svg class="w-4 h-4 text-primary/60 flex-shrink-0" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 21a9.004 9.004 0 008.716-6.747M12 21a9.004 9.004 0 01-8.716-6.747M12 21c2.485 0 4.5-4.03 4.5-9S14.485 3 12 3m0 18c-2.485 0-4.5-4.03-4.5-9S9.515 3 12 3m0 0a8.997 8.997 0 017.843 4.582M12 3a8.997 8.997 0 00-7.843 4.582m15.686 0A11.953 11.953 0 0112 10.5c-2.998 0-5.74-1.1-7.843-2.918m15.686 0A8.959 8.959 0 0121 12c0 .778-.099 1.533-.284 2.253m0 0A17.919 17.919 0 0112 16.5c-3.162 0-6.133-.815-8.716-2.247m0 0A9.015 9.015 0 013 12c0-1.605.42-3.113 1.157-4.418"/></svg>
                            <a href="<?php echo esc_url($website); ?>" target="_blank" rel="noopener" class="text-[#A8A29E] hover:text-primary transition-colors truncate"><?php echo esc_html(str_replace(['https://', 'http://'], '', $website)); ?></a>
                        </div>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Lead / Contact Form -->
            <div class="bg-surface border border-white/5 rounded-xl overflow-hidden">
                <div class="p-5 border-b border-white/5">
                    <h3 class="font-display text-lg">Request a Quote</h3>
                </div>
                <form class="p-5 space-y-4" x-data="{ submitted: false }" @submit.prevent="submitted = true">
                    <div>
                        <label class="block text-xs font-semibold tracking-wider uppercase text-[#78716C] mb-1.5">Name</label>
                        <input type="text" required class="w-full px-3 py-2.5 bg-[#0C0A09] border border-white/10 rounded-lg text-sm text-[#FAFAF9] placeholder-[#57534E] focus:border-primary/40 focus:outline-none transition-colors" placeholder="Your full name">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold tracking-wider uppercase text-[#78716C] mb-1.5">Email</label>
                        <input type="email" required class="w-full px-3 py-2.5 bg-[#0C0A09] border border-white/10 rounded-lg text-sm text-[#FAFAF9] placeholder-[#57534E] focus:border-primary/40 focus:outline-none transition-colors" placeholder="you@email.com">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold tracking-wider uppercase text-[#78716C] mb-1.5">Trip Details</label>
                        <textarea rows="3" required class="w-full px-3 py-2.5 bg-[#0C0A09] border border-white/10 rounded-lg text-sm text-[#FAFAF9] placeholder-[#57534E] focus:border-primary/40 focus:outline-none transition-colors resize-none" placeholder="Date, pickup location, destination..."></textarea>
                    </div>
                    <button type="submit" x-show="!submitted" class="w-full px-4 py-2.5 bg-primary text-[#0C0A09] font-semibold rounded-lg hover:bg-primary/90 transition-all text-sm">
                        Send Request
                    </button>
                    <div x-show="submitted" x-transition class="text-center py-3">
                        <div class="text-primary font-semibold text-sm">Request Sent</div>
                        <p class="text-xs text-[#78716C] mt-1">We'll get back to you shortly.</p>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<?php endwhile; ?>

<?php get_footer(); ?>
