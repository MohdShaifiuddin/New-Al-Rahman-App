<?php get_header(); ?>

<main id="primary" class="site-main py-24 section-padding min-h-screen">
    <?php
    while ( have_posts() ) :
        the_post();
        ?>
        <article id="post-<?php the_ID(); ?>" <?php post_class('glass-card p-12 rounded-[2.5rem] mt-12'); ?>>
            <header class="entry-header mb-12 text-center">
                <?php if ( has_post_thumbnail() ) : ?>
                    <div class="mb-12 rounded-[2rem] overflow-hidden shadow-xl aspect-video">
                        <?php the_post_thumbnail('full', ['class' => 'w-full h-full object-cover']); ?>
                    </div>
                <?php endif; ?>
                
                <span class="micro-label mx-auto">Page</span>
                <?php the_title( '<h1 class="text-5xl md:text-6xl font-bold leading-tight">', '</h1>' ); ?>
            </header><!-- .entry-header -->

            <div class="entry-content prose prose-lg prose-headings:font-display prose-headings:text-ink max-w-4xl mx-auto font-light leading-relaxed text-ink/80">
                <?php
                the_content();
                ?>
            </div><!-- .entry-content -->
        </article><!-- #post-<?php the_ID(); ?> -->
        <?php
    endwhile; // End of the loop.
    ?>
</main><!-- #main -->

<?php get_footer(); ?>
