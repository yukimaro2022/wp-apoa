<?php get_header(); ?>
<main>
    <section class="p-contact">
        <?php get_template_part('template-parts/breadcrumb'); ?>
        <div class="p-contact__inner l-inner">
            <h1 class="p-contact__ttl p-title --08">お問い合わせ確認</h1>
            <div class="p-contact__content">
                <p class="p-contact__txt">入力内容をご確認のうえ、「送信する」ボタンを押してください。</p>
            </div>
        </div>
        <?php echo do_shortcode('[contact-form-7 id="4e83791" title="お問い合わせ確認"]'); ?>
    </section>
</main>
<?php get_footer(); ?>