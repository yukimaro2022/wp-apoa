<?php get_header(); ?>
<main>
    <section class="p-contact">
        <div class="p-contact__inner l-inner">
            <?php get_template_part('template-parts/breadcrumb'); ?>
            <h1 class="p-contact__ttl p-title --08">お問い合わせ</h1>
            <div class="p-contact__content">
                <p class="p-contact__txt">全般についての、ご意見・ご感想・ご質問は、専用のお問い合わせフォーム、<br>またはメールにて受け付けております。</p>
                <div class="p-contact__wrapper">
                    <!-- <div class="p-contact__body --01">
                        <a href="tel:0555-72-2239">
                            <figure>
                                <img src="<?php echo get_template_directory_uri(); ?>/img/icon/icon-contact01.svg" alt="住宅アイコン" width="80" height="80" loading="lazy" decoding="async">
                            </figure>
                            <h2 class="p-contact__left-ttl p-title">大家様向けのお問い合わせ</h2>
                            <p class="p-contact__left-tel">0555-72-2239</p>
                        </a>
                    </div> -->
                    <div class="p-contact__body --02">
                        <a href="<?php echo esc_url('mailto:miesma.realestate@gmail.com'); ?>">
                            <figure>
                                <img src="<?php echo get_template_directory_uri(); ?>/img/icon/icon-contact02.svg" alt="ゼロ不動産へお問い合わせ" width="80" height="80" loading="lazy" decoding="async">
                            </figure>
                            <h2 class="p-contact__right-ttl">ゼロ不動産のお問い合わせ<br><span>miesma.realestate@gmail.com</span></h2>
                        </a>
                    </div>
                </div>
            </div>
        </div>
        <?php echo do_shortcode('[contact-form-7 id="1096ffd" title="お問い合わせ"]'); ?>
    </section>
</main>
<?php get_footer(); ?>