<!-- Footer -->
<footer class="border-t border-white/5 bg-[#0C0A09] mt-24">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

        <!-- Main Footer -->
        <div class="py-16 grid grid-cols-1 md:grid-cols-4 gap-12">
            <!-- Brand -->
            <div class="md:col-span-1">
                <a href="<?php echo home_url('/'); ?>" class="flex items-center gap-3 mb-4">
                    <div class="w-8 h-8 rounded bg-primary/10 border border-primary/20 flex items-center justify-center">
                        <svg class="w-4 h-4 text-primary" fill="currentColor" viewBox="0 0 20 20">
                            <path d="M10 2L3 7v11h14V7l-7-5zm0 2.236L15 8.118V16H5V8.118L10 4.236z"/>
                            <path d="M8 12h4v4H8z"/>
                        </svg>
                    </div>
                    <span class="text-lg font-display tracking-wide text-[#FAFAF9]">
                        Limo<span class="text-primary">Dir</span>
                    </span>
                </a>
                <p class="text-sm text-[#78716C] leading-relaxed">
                    The premier directory for black car and limousine services across major U.S. cities. Verified providers, transparent pricing, effortless booking.
                </p>
            </div>

            <!-- Cities -->
            <div>
                <h4 class="text-xs font-semibold tracking-widest uppercase text-[#78716C] mb-4">Cities</h4>
                <ul class="space-y-2.5">
                    <?php
                    $cities = get_terms(['taxonomy' => 'city', 'hide_empty' => false]);
                    if ($cities && !is_wp_error($cities)) :
                        foreach ($cities as $city) : ?>
                            <li>
                                <a href="<?php echo get_term_link($city); ?>" class="text-sm text-[#A8A29E] hover:text-primary transition-colors">
                                    <?php echo esc_html($city->name); ?>
                                </a>
                            </li>
                        <?php endforeach;
                    endif;
                    ?>
                </ul>
            </div>

            <!-- Quick Links -->
            <div>
                <h4 class="text-xs font-semibold tracking-widest uppercase text-[#78716C] mb-4">Directory</h4>
                <ul class="space-y-2.5">
                    <li><a href="<?php echo get_post_type_archive_link('provider'); ?>" class="text-sm text-[#A8A29E] hover:text-primary transition-colors">All Providers</a></li>
                    <?php $trip_finder = get_page_by_path('trip-finder'); if ($trip_finder) : ?>
                        <li><a href="<?php echo get_permalink($trip_finder); ?>" class="text-sm text-[#A8A29E] hover:text-primary transition-colors">Trip Finder</a></li>
                    <?php endif; ?>
                    <?php $about = get_page_by_path('about-us'); if ($about) : ?>
                        <li><a href="<?php echo get_permalink($about); ?>" class="text-sm text-[#A8A29E] hover:text-primary transition-colors">About Us</a></li>
                    <?php endif; ?>
                    <?php $contact = get_page_by_path('contact'); if ($contact) : ?>
                        <li><a href="<?php echo get_permalink($contact); ?>" class="text-sm text-[#A8A29E] hover:text-primary transition-colors">Contact</a></li>
                    <?php endif; ?>
                </ul>
            </div>

            <!-- Contact -->
            <div>
                <h4 class="text-xs font-semibold tracking-widest uppercase text-[#78716C] mb-4">Contact</h4>
                <ul class="space-y-2.5">
                    <li class="flex items-center gap-2 text-sm text-[#A8A29E]">
                        <svg class="w-4 h-4 text-primary/60 flex-shrink-0" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M21.75 6.75v10.5a2.25 2.25 0 01-2.25 2.25h-15a2.25 2.25 0 01-2.25-2.25V6.75m19.5 0A2.25 2.25 0 0019.5 4.5h-15a2.25 2.25 0 00-2.25 2.25m19.5 0v.243a2.25 2.25 0 01-1.07 1.916l-7.5 4.615a2.25 2.25 0 01-2.36 0L3.32 8.91a2.25 2.25 0 01-1.07-1.916V6.75"/></svg>
                        info@limodir.test
                    </li>
                    <li class="flex items-center gap-2 text-sm text-[#A8A29E]">
                        <svg class="w-4 h-4 text-primary/60 flex-shrink-0" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M2.25 6.75c0 8.284 6.716 15 15 15h2.25a2.25 2.25 0 002.25-2.25v-1.372c0-.516-.351-.966-.852-1.091l-4.423-1.106c-.44-.11-.902.055-1.173.417l-.97 1.293c-.282.376-.769.542-1.21.38a12.035 12.035 0 01-7.143-7.143c-.162-.441.004-.928.38-1.21l1.293-.97c.363-.271.527-.734.417-1.173L6.963 3.102a1.125 1.125 0 00-1.091-.852H4.5A2.25 2.25 0 002.25 4.5v2.25z"/></svg>
                        1-800-LIMODIR
                    </li>
                </ul>
            </div>
        </div>

        <!-- Bottom Bar -->
        <div class="py-6 border-t border-white/5 flex flex-col sm:flex-row items-center justify-between gap-4">
            <p class="text-xs text-[#57534E]">
                &copy; <?php echo date('Y'); ?> LimoDir. All rights reserved.
            </p>
            <p class="text-xs text-[#57534E]">
                A <a href="https://sbarron.com" class="text-[#78716C] hover:text-primary transition-colors">TableBook</a> Demo
            </p>
        </div>
    </div>
</footer>

<?php wp_footer(); ?>
</body>
</html>
