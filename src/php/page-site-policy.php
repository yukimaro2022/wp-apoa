<?php get_header(); ?>
<?php if (have_posts()) : ?>
    <?php while (have_posts()) : the_post(); ?>
        <main>
            <section class="p-policy">
                <div class="p-policy__inner l-inner">
                    <?php get_template_part('template-parts/breadcrumb'); ?>
                    <h1 class="p-policy__ttl p-title --03"><?php the_title(); ?></h1>
                    <div class="p-policy__content">
                        <?php the_content(); ?>
                    </div>
                </div>
            </section>
        </main>
    <?php endwhile; ?>
<?php endif; ?>
<?php get_footer(); ?>