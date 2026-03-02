<?php get_header(); ?>

<section class="relative overflow-hidden border-b border-white/5">
    <div class="absolute inset-0 bg-gradient-to-b from-primary/5 via-transparent to-transparent"></div>
    <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
        <h1 class="text-3xl lg:text-4xl font-display mb-2">All Providers</h1>
        <p class="text-[#A8A29E]">Browse verified black car and limousine services across the country.</p>
    </div>
</section>

<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12"
     x-data="{
         cityFilter: '',
         typeFilter: '',
         get filteredProviders() {
             return Array.from(document.querySelectorAll('[data-provider]')).forEach(el => {
                 const cities = el.dataset.cities.split(',');
                 const types = el.dataset.types.split(',');
                 const matchCity = !this.cityFilter || cities.includes(this.cityFilter);
                 const matchType = !this.typeFilter || types.includes(this.typeFilter);
                 el.style.display = (matchCity && matchType) ? '' : 'none';
             })
         }
     }"
     x-effect="filteredProviders"
>
    <!-- Filters -->
    <div class="flex flex-wrap items-center gap-3 mb-8">
        <div class="text-sm text-[#78716C]">Filter:</div>

        <!-- City Filter -->
        <select x-model="cityFilter" class="px-3 py-2 bg-surface border border-white/10 rounded-lg text-sm text-[#FAFAF9] focus:border-primary/40 focus:outline-none transition-colors">
            <option value="">All Cities</option>
            <?php
            $cities = get_terms(['taxonomy' => 'city', 'hide_empty' => false]);
            if ($cities && !is_wp_error($cities)) :
                foreach ($cities as $city) : ?>
                    <option value="<?php echo esc_attr($city->slug); ?>"><?php echo esc_html($city->name); ?></option>
                <?php endforeach;
            endif; ?>
        </select>

        <!-- Vehicle Type Filter -->
        <select x-model="typeFilter" class="px-3 py-2 bg-surface border border-white/10 rounded-lg text-sm text-[#FAFAF9] focus:border-primary/40 focus:outline-none transition-colors">
            <option value="">All Vehicle Types</option>
            <?php
            $vtypes = get_terms(['taxonomy' => 'vehicle_type', 'hide_empty' => false]);
            if ($vtypes && !is_wp_error($vtypes)) :
                foreach ($vtypes as $vtype) : ?>
                    <option value="<?php echo esc_attr($vtype->slug); ?>"><?php echo esc_html($vtype->name); ?></option>
                <?php endforeach;
            endif; ?>
        </select>

        <button @click="cityFilter = ''; typeFilter = ''" x-show="cityFilter || typeFilter" class="px-3 py-2 text-xs text-primary hover:text-primary/80 transition-colors">
            Clear filters
        </button>
    </div>

    <!-- Provider Grid -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        <?php
        $providers = new WP_Query([
            'post_type'      => 'provider',
            'posts_per_page' => -1,
            'orderby'        => 'title',
            'order'          => 'ASC',
        ]);

        while ($providers->have_posts()) : $providers->the_post();
            $rating   = get_post_meta(get_the_ID(), '_provider_rating', true);
            $hourly   = get_post_meta(get_the_ID(), '_provider_hourly', true);
            $verified = get_post_meta(get_the_ID(), '_provider_verified', true);
            $pcities  = wp_get_post_terms(get_the_ID(), 'city');
            $ptypes   = wp_get_post_terms(get_the_ID(), 'vehicle_type');
            $vcount   = limodir_get_vehicle_count(get_the_ID());
            $city_slugs = implode(',', wp_list_pluck($pcities, 'slug'));
            $type_slugs = implode(',', wp_list_pluck($ptypes, 'slug'));
        ?>
            <div data-provider data-cities="<?php echo esc_attr($city_slugs); ?>" data-types="<?php echo esc_attr($type_slugs); ?>">
                <a href="<?php the_permalink(); ?>" class="group block bg-surface border border-white/5 rounded-xl overflow-hidden hover:border-primary/20 transition-all duration-300 hover:shadow-lg hover:shadow-primary/5 h-full">
                    <div class="p-6">
                        <div class="flex items-start justify-between mb-3">
                            <div class="flex-1 min-w-0">
                                <h3 class="text-lg font-display text-[#FAFAF9] group-hover:text-primary transition-colors truncate">
                                    <?php the_title(); ?>
                                </h3>
                                <?php if ($pcities) : ?>
                                    <p class="text-sm text-[#78716C] mt-0.5 flex items-center gap-1">
                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15 10.5a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" d="M19.5 10.5c0 7.142-7.5 11.25-7.5 11.25S4.5 17.642 4.5 10.5a7.5 7.5 0 1115 0z"/></svg>
                                        <?php echo esc_html(implode(', ', wp_list_pluck($pcities, 'name'))); ?>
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
            </div>
        <?php endwhile; wp_reset_postdata(); ?>
    </div>
</div>

<?php get_footer(); ?>
