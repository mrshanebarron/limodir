<?php get_header(); ?>

<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
    <?php while (have_posts()) : the_post(); ?>
        <h1 class="text-3xl lg:text-4xl font-display mb-6"><?php the_title(); ?></h1>
        <div class="text-[#A8A29E] leading-relaxed prose prose-invert max-w-none
                     prose-headings:font-display prose-headings:text-[#FAFAF9]
                     prose-p:text-[#A8A29E] prose-a:text-primary prose-a:no-underline hover:prose-a:underline
                     prose-strong:text-[#FAFAF9]">
            <?php the_content(); ?>
        </div>
    <?php endwhile; ?>
</div>

<?php get_footer(); ?>
