<?php
/**
 * Template Name: Trip Finder
 */
get_header();

// Build provider data for Alpine.js
$providers_query = get_posts(['post_type' => 'provider', 'posts_per_page' => -1]);
$provider_data = [];
foreach ($providers_query as $p) {
    $cities = wp_get_post_terms($p->ID, 'city', ['fields' => 'slugs']);
    $types  = wp_get_post_terms($p->ID, 'vehicle_type', ['fields' => 'slugs']);
    $type_names = wp_get_post_terms($p->ID, 'vehicle_type', ['fields' => 'names']);
    $city_names = wp_get_post_terms($p->ID, 'city', ['fields' => 'names']);
    $provider_data[] = [
        'id'       => $p->ID,
        'name'     => $p->post_title,
        'excerpt'  => wp_trim_words($p->post_content, 25),
        'cities'   => $cities,
        'types'    => $types,
        'cityNames' => $city_names,
        'typeNames' => $type_names,
        'verified' => get_post_meta($p->ID, '_provider_verified', true) === '1',
        'rating'   => floatval(get_post_meta($p->ID, '_provider_rating', true)),
        'hourly'   => get_post_meta($p->ID, '_provider_hourly', true),
        'airport'  => get_post_meta($p->ID, '_provider_airport', true),
        'url'      => get_permalink($p->ID),
        'vehicles' => limodir_get_vehicle_count($p->ID),
    ];
}
?>

<script>
    const tripFinderData = <?php echo json_encode($provider_data); ?>;
</script>

<div class="min-h-[80vh]" x-data="{
    step: 1,
    selectedCity: '',
    selectedType: '',
    providers: tripFinderData,

    cities: [
        { slug: 'new-york', name: 'New York', desc: 'Manhattan, JFK, LaGuardia, Newark' },
        { slug: 'los-angeles', name: 'Los Angeles', desc: 'LAX, Beverly Hills, Hollywood' },
        { slug: 'miami', name: 'Miami', desc: 'South Beach, MIA, Fort Lauderdale' },
        { slug: 'chicago', name: 'Chicago', desc: 'O\'Hare, Midway, Downtown Loop' },
        { slug: 'dallas', name: 'Dallas', desc: 'DFW, Love Field, Fort Worth' },
    ],

    vehicleTypes: [
        { slug: 'sedan', name: 'Sedan', desc: 'Executive sedans for 1-3 passengers', pax: '1-3' },
        { slug: 'suv', name: 'SUV', desc: 'Luxury SUVs for groups up to 6', pax: '4-6' },
        { slug: 'sprinter', name: 'Sprinter', desc: 'Mercedes Sprinter vans for groups', pax: '7-14' },
        { slug: 'stretch-limo', name: 'Stretch Limo', desc: 'Classic stretch for special occasions', pax: '6-10' },
    ],

    get filteredProviders() {
        return this.providers.filter(p => {
            const matchCity = !this.selectedCity || p.cities.includes(this.selectedCity);
            const matchType = !this.selectedType || p.types.includes(this.selectedType);
            return matchCity && matchType;
        }).sort((a, b) => {
            // Verified first, then by rating
            if (a.verified !== b.verified) return b.verified ? 1 : -1;
            return b.rating - a.rating;
        });
    },

    selectCity(slug) {
        this.selectedCity = slug;
        this.step = 2;
    },

    selectType(slug) {
        this.selectedType = slug;
        this.step = 3;
    },

    reset() {
        this.step = 1;
        this.selectedCity = '';
        this.selectedType = '';
    },

    get selectedCityName() {
        const c = this.cities.find(c => c.slug === this.selectedCity);
        return c ? c.name : '';
    },

    get selectedTypeName() {
        const t = this.vehicleTypes.find(t => t.slug === this.selectedType);
        return t ? t.name : '';
    }
}">

    <!-- Header -->
    <section class="relative overflow-hidden border-b border-white/5">
        <div class="absolute inset-0 bg-gradient-to-b from-primary/5 via-transparent to-transparent"></div>
        <div class="absolute top-0 left-1/2 -translate-x-1/2 w-[600px] h-[400px] bg-primary/3 rounded-full blur-[100px]"></div>

        <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12 text-center">
            <h1 class="text-3xl lg:text-4xl font-display mb-2">Trip Finder</h1>
            <p class="text-[#A8A29E]">Find your ideal black car or limousine provider in three easy steps.</p>

            <!-- Progress Steps -->
            <div class="flex items-center justify-center gap-2 mt-8">
                <template x-for="i in 3">
                    <div class="flex items-center gap-2">
                        <div class="w-8 h-8 rounded-full flex items-center justify-center text-sm font-semibold transition-all duration-300"
                             :class="step >= i ? 'bg-primary text-[#0C0A09]' : 'bg-surface border border-white/10 text-[#78716C]'"
                             x-text="i"></div>
                        <template x-if="i < 3">
                            <div class="w-12 h-px transition-colors duration-300" :class="step > i ? 'bg-primary' : 'bg-white/10'"></div>
                        </template>
                    </div>
                </template>
            </div>
        </div>
    </section>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">

        <!-- ═══ Step 1: Select City ═══ -->
        <div x-show="step === 1" x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0 translate-y-4" x-transition:enter-end="opacity-100 translate-y-0">
            <div class="text-center mb-8">
                <div class="text-xs font-semibold tracking-widest uppercase text-primary mb-2">Step 1</div>
                <h2 class="text-2xl font-display">Where do you need a ride?</h2>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-4 max-w-5xl mx-auto">
                <template x-for="city in cities" :key="city.slug">
                    <button @click="selectCity(city.slug)" class="group text-left p-6 bg-surface border border-white/5 rounded-xl hover:border-primary/30 transition-all duration-300 hover:shadow-lg hover:shadow-primary/5">
                        <div class="text-[#78716C] group-hover:text-primary transition-colors mb-3">
                            <svg class="w-8 h-8" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15 10.5a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" d="M19.5 10.5c0 7.142-7.5 11.25-7.5 11.25S4.5 17.642 4.5 10.5a7.5 7.5 0 1115 0z"/></svg>
                        </div>
                        <h3 class="font-display text-[#FAFAF9] group-hover:text-primary transition-colors" x-text="city.name"></h3>
                        <p class="text-xs text-[#78716C] mt-1" x-text="city.desc"></p>
                    </button>
                </template>
            </div>
        </div>

        <!-- ═══ Step 2: Select Vehicle Type ═══ -->
        <div x-show="step === 2" x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0 translate-y-4" x-transition:enter-end="opacity-100 translate-y-0" style="display: none;">
            <div class="text-center mb-8">
                <div class="text-xs font-semibold tracking-widest uppercase text-primary mb-2">Step 2</div>
                <h2 class="text-2xl font-display">What type of vehicle?</h2>
                <p class="text-sm text-[#78716C] mt-2">
                    Searching in <span class="text-primary" x-text="selectedCityName"></span>
                    &mdash; <button @click="step = 1" class="text-primary/70 hover:text-primary underline">change</button>
                </p>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 max-w-4xl mx-auto">
                <template x-for="type in vehicleTypes" :key="type.slug">
                    <button @click="selectType(type.slug)" class="group text-left p-6 bg-surface border border-white/5 rounded-xl hover:border-primary/30 transition-all duration-300 hover:shadow-lg hover:shadow-primary/5">
                        <div class="text-[#78716C] group-hover:text-primary transition-colors mb-3">
                            <svg class="w-10 h-10" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M8.25 18.75a1.5 1.5 0 01-3 0m3 0a1.5 1.5 0 00-3 0m3 0h6m-9 0H3.375a1.125 1.125 0 01-1.125-1.125V14.25m17.25 4.5a1.5 1.5 0 01-3 0m3 0a1.5 1.5 0 00-3 0m3 0h1.125c.621 0 1.129-.504 1.09-1.124a17.902 17.902 0 00-3.213-9.193 2.056 2.056 0 00-1.58-.86H14.25M16.5 18.75h-2.25m0-11.177v-.958c0-.568-.422-1.048-.987-1.106a48.554 48.554 0 00-10.026 0 1.106 1.106 0 00-.987 1.106v7.635m12-6.677v6.677m0 4.5v-4.5m0 0h-12"/></svg>
                        </div>
                        <h3 class="font-display text-[#FAFAF9] group-hover:text-primary transition-colors" x-text="type.name"></h3>
                        <p class="text-xs text-[#78716C] mt-1" x-text="type.desc"></p>
                        <div class="mt-2 inline-flex items-center gap-1 text-xs text-[#57534E]">
                            <svg class="w-3 h-3" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0zM4.501 20.118a7.5 7.5 0 0114.998 0A17.933 17.933 0 0112 21.75c-2.676 0-5.216-.584-7.499-1.632z"/></svg>
                            <span x-text="type.pax + ' passengers'"></span>
                        </div>
                    </button>
                </template>
            </div>

            <!-- Skip vehicle type -->
            <div class="text-center mt-6">
                <button @click="selectedType = ''; step = 3" class="text-sm text-[#78716C] hover:text-primary transition-colors underline">
                    Show all vehicle types
                </button>
            </div>
        </div>

        <!-- ═══ Step 3: Results ═══ -->
        <div x-show="step === 3" x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0 translate-y-4" x-transition:enter-end="opacity-100 translate-y-0" style="display: none;">
            <div class="text-center mb-8">
                <div class="text-xs font-semibold tracking-widest uppercase text-primary mb-2">Results</div>
                <h2 class="text-2xl font-display">
                    <span x-text="filteredProviders.length"></span> Provider<span x-show="filteredProviders.length !== 1">s</span> Found
                </h2>
                <p class="text-sm text-[#78716C] mt-2">
                    <span x-text="selectedCityName"></span>
                    <template x-if="selectedTypeName">
                        <span> &mdash; <span x-text="selectedTypeName"></span></span>
                    </template>
                    &mdash; <button @click="reset()" class="text-primary/70 hover:text-primary underline">start over</button>
                </p>
            </div>

            <!-- No results -->
            <div x-show="filteredProviders.length === 0" class="text-center py-12">
                <svg class="w-12 h-12 text-[#78716C] mx-auto mb-4" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-5.197-5.197m0 0A7.5 7.5 0 105.196 5.196a7.5 7.5 0 0010.607 10.607z"/></svg>
                <h3 class="font-display text-lg mb-2">No Providers Found</h3>
                <p class="text-sm text-[#78716C] mb-4">Try a different city or vehicle type combination.</p>
                <button @click="reset()" class="px-4 py-2 text-sm text-primary border border-primary/20 rounded-lg hover:bg-primary/5 transition-colors">
                    Start Over
                </button>
            </div>

            <!-- Results Grid -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                <template x-for="provider in filteredProviders" :key="provider.id">
                    <a :href="provider.url" class="group block bg-surface border border-white/5 rounded-xl overflow-hidden hover:border-primary/20 transition-all duration-300 hover:shadow-lg hover:shadow-primary/5">
                        <div class="p-6">
                            <div class="flex items-start justify-between mb-3">
                                <div class="flex-1 min-w-0">
                                    <h3 class="text-lg font-display text-[#FAFAF9] group-hover:text-primary transition-colors truncate" x-text="provider.name"></h3>
                                    <p class="text-sm text-[#78716C] mt-0.5" x-text="provider.cityNames.join(', ')"></p>
                                </div>
                                <template x-if="provider.verified">
                                    <span class="flex-shrink-0 ml-2 inline-flex items-center gap-1 text-xs font-semibold text-primary bg-primary/10 border border-primary/20 rounded-full px-2.5 py-0.5">
                                        <svg class="w-3.5 h-3.5" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M6.267 3.455a3.066 3.066 0 001.745-.723 3.066 3.066 0 013.976 0 3.066 3.066 0 001.745.723 3.066 3.066 0 012.812 2.812c.051.643.304 1.254.723 1.745a3.066 3.066 0 010 3.976 3.066 3.066 0 00-.723 1.745 3.066 3.066 0 01-2.812 2.812 3.066 3.066 0 00-1.745.723 3.066 3.066 0 01-3.976 0 3.066 3.066 0 00-1.745-.723 3.066 3.066 0 01-2.812-2.812 3.066 3.066 0 00-.723-1.745 3.066 3.066 0 010-3.976 3.066 3.066 0 00.723-1.745 3.066 3.066 0 012.812-2.812zm7.44 5.252a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>
                                        Verified
                                    </span>
                                </template>
                            </div>

                            <!-- Rating -->
                            <template x-if="provider.rating">
                                <div class="flex items-center gap-2 mb-3">
                                    <div class="flex items-center gap-0.5">
                                        <template x-for="i in 5">
                                            <svg class="w-4 h-4 fill-current" :class="i <= provider.rating ? 'text-primary' : 'text-[#78716C]'" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                                        </template>
                                    </div>
                                    <span class="text-sm text-[#78716C]" x-text="provider.rating"></span>
                                </div>
                            </template>

                            <p class="text-sm text-[#A8A29E] leading-relaxed line-clamp-2 mb-4" x-text="provider.excerpt"></p>

                            <div class="flex flex-wrap gap-1.5">
                                <template x-for="tname in provider.typeNames" :key="tname">
                                    <span class="px-2 py-0.5 text-xs rounded-md bg-white/5 text-[#A8A29E] border border-white/5" x-text="tname"></span>
                                </template>
                            </div>
                        </div>

                        <div class="px-6 py-3 border-t border-white/5 bg-white/[0.02] flex items-center justify-between">
                            <span class="text-sm text-[#78716C]" x-text="provider.vehicles + ' vehicle' + (provider.vehicles !== 1 ? 's' : '')"></span>
                            <template x-if="provider.hourly">
                                <span class="text-sm font-semibold text-primary" x-text="'From $' + provider.hourly + '/hr'"></span>
                            </template>
                        </div>
                    </a>
                </template>
            </div>
        </div>
    </div>
</div>

<?php get_footer(); ?>
