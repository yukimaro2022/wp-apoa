<?php get_header(); ?>
<section class="p-single">
    <div class="p-single__inner">
        <?php if (have_posts()) : while (have_posts()) : the_post(); ?>
            <h1 class="p-single__ttl p-title --04"><?php echo esc_html(get_the_title()); ?></h1>
            <div class="p-single__container">
                <div class="p-single__main">
                    <div class="p-single__wrapper">
                        <time class="p-single__time"><?php the_time('Y.m.d'); ?></time>
                        <div class="p-single__content">
                            <?php the_content(); ?>
                        </div>
                    </div>
                </div>
            </div>
        <?php endwhile;
        else : ?>
            <h1 class="p-single__ttl p-title --04">ページが見つかりません</h1>
            <p style="text-align:center;padding:2rem;">指定されたページは存在しないか、移動された可能性があります。</p>
        <?php endif; ?>
    </div>
</section>
<?php get_footer(); ?>