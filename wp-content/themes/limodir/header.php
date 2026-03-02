<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo('charset'); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <?php wp_head(); ?>
</head>
<body <?php body_class(); ?> x-data>

<!-- Navigation -->
<nav class="fixed top-0 left-0 right-0 z-50 border-b border-white/5 bg-[#0C0A09]/95 backdrop-blur-md">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex items-center justify-between h-16">
            <!-- Logo -->
            <a href="<?php echo home_url('/'); ?>" class="flex items-center gap-3 group">
                <div class="w-8 h-8 rounded bg-primary/10 border border-primary/20 flex items-center justify-center">
                    <svg class="w-4 h-4 text-primary" fill="currentColor" viewBox="0 0 20 20">
                        <path d="M10 2L3 7v11h14V7l-7-5zm0 2.236L15 8.118V16H5V8.118L10 4.236z"/>
                        <path d="M8 12h4v4H8z"/>
                    </svg>
                </div>
                <span class="text-lg font-display tracking-wide text-[#FAFAF9] group-hover:text-primary transition-colors">
                    Limo<span class="text-primary">Dir</span>
                </span>
            </a>

            <!-- Desktop Nav -->
            <div class="hidden md:flex items-center gap-1">
                <a href="<?php echo home_url('/'); ?>" class="px-3 py-2 text-sm text-[#A8A29E] hover:text-[#FAFAF9] transition-colors">Home</a>
                <a href="<?php echo get_post_type_archive_link('provider'); ?>" class="px-3 py-2 text-sm text-[#A8A29E] hover:text-[#FAFAF9] transition-colors">Providers</a>

                <!-- Cities Dropdown -->
                <div x-data="{ open: false }" @mouseenter="open = true" @mouseleave="open = false" class="relative">
                    <button class="px-3 py-2 text-sm text-[#A8A29E] hover:text-[#FAFAF9] transition-colors flex items-center gap-1">
                        Cities
                        <svg class="w-3.5 h-3.5 transition-transform" :class="open && 'rotate-180'" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19.5 8.25l-7.5 7.5-7.5-7.5"/></svg>
                    </button>
                    <div x-show="open" x-transition:enter="transition ease-out duration-150" x-transition:enter-start="opacity-0 -translate-y-1" x-transition:enter-end="opacity-100 translate-y-0" x-transition:leave="transition ease-in duration-100" x-transition:leave-start="opacity-100 translate-y-0" x-transition:leave-end="opacity-0 -translate-y-1" class="absolute top-full left-0 mt-1 w-48 bg-surface border border-white/10 rounded-lg shadow-xl overflow-hidden" style="display: none;">
                        <?php
                        $cities = get_terms(['taxonomy' => 'city', 'hide_empty' => false]);
                        if ($cities && !is_wp_error($cities)) :
                            foreach ($cities as $city) : ?>
                                <a href="<?php echo get_term_link($city); ?>" class="block px-4 py-2.5 text-sm text-[#A8A29E] hover:text-[#FAFAF9] hover:bg-white/5 transition-colors">
                                    <?php echo esc_html($city->name); ?>
                                </a>
                            <?php endforeach;
                        endif;
                        ?>
                    </div>
                </div>

                <?php
                $trip_finder = get_page_by_path('trip-finder');
                if ($trip_finder) : ?>
                    <a href="<?php echo get_permalink($trip_finder); ?>" class="ml-2 px-4 py-2 text-sm font-semibold text-[#0C0A09] bg-primary hover:bg-primary/90 rounded-lg transition-colors">
                        Trip Finder
                    </a>
                <?php endif; ?>
            </div>

            <!-- Theme Switcher + Mobile Menu -->
            <div class="flex items-center gap-2">
                <!-- Theme Toggle -->
                <button @click="$store.theme.toggle()" class="p-2 text-[#78716C] hover:text-[#FAFAF9] transition-colors" title="Toggle theme">
                    <template x-if="$store.theme.dark">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 3v2.25m6.364.386l-1.591 1.591M21 12h-2.25m-.386 6.364l-1.591-1.591M12 18.75V21m-4.773-4.227l-1.591 1.591M5.25 12H3m4.227-4.773L5.636 5.636M15.75 12a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0z"/></svg>
                    </template>
                    <template x-if="!$store.theme.dark">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M21.752 15.002A9.718 9.718 0 0118 15.75c-5.385 0-9.75-4.365-9.75-9.75 0-1.33.266-2.597.748-3.752A9.753 9.753 0 003 11.25C3 16.635 7.365 21 12.75 21a9.753 9.753 0 009.002-5.998z"/></svg>
                    </template>
                </button>

                <!-- Mobile Hamburger -->
                <button x-data="{ mobileOpen: false }" @click="mobileOpen = !mobileOpen; $dispatch('toggle-mobile', { open: mobileOpen })" class="md:hidden p-2 text-[#78716C] hover:text-[#FAFAF9]">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6.75h16.5M3.75 12h16.5m-16.5 5.25h16.5"/></svg>
                </button>
            </div>
        </div>
    </div>

    <!-- Mobile Menu -->
    <div x-data="{ open: false }" @toggle-mobile.window="open = $event.detail.open" x-show="open" x-transition class="md:hidden border-t border-white/5 bg-[#0C0A09]" style="display: none;">
        <div class="px-4 py-3 space-y-1">
            <a href="<?php echo home_url('/'); ?>" class="block px-3 py-2 text-sm text-[#A8A29E] hover:text-[#FAFAF9]">Home</a>
            <a href="<?php echo get_post_type_archive_link('provider'); ?>" class="block px-3 py-2 text-sm text-[#A8A29E] hover:text-[#FAFAF9]">Providers</a>
            <?php if ($cities && !is_wp_error($cities)) :
                foreach ($cities as $city) : ?>
                    <a href="<?php echo get_term_link($city); ?>" class="block px-3 py-2 text-sm text-[#A8A29E] hover:text-[#FAFAF9] pl-6"><?php echo esc_html($city->name); ?></a>
                <?php endforeach;
            endif; ?>
            <?php if ($trip_finder) : ?>
                <a href="<?php echo get_permalink($trip_finder); ?>" class="block px-3 py-2 text-sm font-semibold text-primary">Trip Finder</a>
            <?php endif; ?>
        </div>
    </div>
</nav>

<!-- Spacer for fixed nav -->
<div class="h-16"></div>
