<?php get_header();
$city = get_queried_object();
?>

<!-- City Hero -->
<section class="relative overflow-hidden border-b border-white/5">
    <div class="absolute inset-0 bg-gradient-to-b from-primary/5 via-transparent to-transparent"></div>
    <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12 lg:py-16">
        <nav class="flex items-center gap-2 text-sm text-[#78716C] mb-6">
            <a href="<?php echo home_url('/'); ?>" class="hover:text-[#FAFAF9] transition-colors">Home</a>
            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M8.25 4.5l7.5 7.5-7.5 7.5"/></svg>
            <span class="text-[#FAFAF9]"><?php echo esc_html($city->name); ?></span>
        </nav>

        <div class="flex items-center gap-4 mb-4">
            <div class="text-primary">
                <?php echo limodir_city_icon($city->slug); ?>
            </div>
            <div>
                <h1 class="text-3xl lg:text-4xl font-display"><?php echo esc_html($city->name); ?></h1>
                <p class="text-[#A8A29E] mt-1">Black car and limousine providers serving the <?php echo esc_html($city->name); ?> metro area.</p>
            </div>
        </div>
    </div>
</section>

<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">

    <!-- Available Vehicle Types in This City -->
    <?php
    $city_providers = new WP_Query([
        'post_type' => 'provider',
        'posts_per_page' => -1,
        'tax_query' => [
            ['taxonomy' => 'city', 'field' => 'slug', 'terms' => $city->slug],
        ],
    ]);

    // Collect all vehicle types from providers in this city
    $available_types = [];
    if ($city_providers->have_posts()) {
        while ($city_providers->have_posts()) {
            $city_providers->the_post();
            $types = wp_get_post_terms(get_the_ID(), 'vehicle_type');
            foreach ($types as $type) {
                $available_types[$type->slug] = $type;
            }
        }
        $city_providers->rewind_posts();
    }
    ?>

    <?php if (!empty($available_types)) : ?>
        <div class="mb-10">
            <h2 class="text-lg font-display mb-4 flex items-center gap-2">
                <span class="w-1 h-5 bg-primary rounded-full"></span>
                Available Vehicle Types
            </h2>
            <div class="flex flex-wrap gap-2">
                <?php foreach ($available_types as $type) : ?>
                    <span class="inline-flex items-center gap-2 px-4 py-2 bg-surface border border-white/5 rounded-lg text-sm text-[#A8A29E]">
                        <?php echo esc_html($type->name); ?>
                    </span>
                <?php endforeach; ?>
            </div>
        </div>
    <?php endif; ?>

    <!-- Providers -->
    <h2 class="text-lg font-display mb-6 flex items-center gap-2">
        <span class="w-1 h-5 bg-primary rounded-full"></span>
        Providers in <?php echo esc_html($city->name); ?>
        <span class="text-sm font-normal text-[#78716C]">(<?php echo $city_providers->found_posts; ?>)</span>
    </h2>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        <?php while ($city_providers->have_posts()) : $city_providers->the_post();
            $rating   = get_post_meta(get_the_ID(), '_provider_rating', true);
            $hourly   = get_post_meta(get_the_ID(), '_provider_hourly', true);
            $verified = get_post_meta(get_the_ID(), '_provider_verified', true);
            $ptypes   = wp_get_post_terms(get_the_ID(), 'vehicle_type');
            $vcount   = limodir_get_vehicle_count(get_the_ID());
        ?>
            <a href="<?php the_permalink(); ?>" class="group block bg-surface border border-white/5 rounded-xl overflow-hidden hover:border-primary/20 transition-all duration-300 hover:shadow-lg hover:shadow-primary/5 h-full">
                <div class="p-6">
                    <div class="flex items-start justify-between mb-3">
                        <h3 class="text-lg font-display text-[#FAFAF9] group-hover:text-primary transition-colors truncate flex-1 min-w-0">
                            <?php the_title(); ?>
                        </h3>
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

                    <div class="flex flex-wrap gap-1.5">
                        <?php foreach ($ptypes as $type) : ?>
                            <span class="px-2 py-0.5 text-xs rounded-md bg-white/5 text-[#A8A29E] border border-white/5">
                                <?php echo esc_html($type->name); ?>
                            </span>
                        <?php endforeach; ?>
                    </div>
                </div>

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

<?php get_footer(); ?>
