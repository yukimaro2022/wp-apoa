<?php get_header(); ?>
<main>
    <section class="p-contact">
        <?php get_template_part('template-parts/breadcrumb'); ?>
        <div class="p-contact__inner l-inner">
            <h1 class="p-contact__ttl p-title --08">送信完了</h1>
            <div class="p-contact__content">
                <div class="p-contact__complete">
                    <p class="p-contact__complete-text">お問い合わせいただきありがとうございます。<br>内容を確認のうえ、担当者よりご連絡いたします。</p>
                    <div class="p-contact__complete-btn">
                        <a href="<?php echo esc_url(home_url('/')); ?>" class="p-contact__complete-link">トップページへ戻る</a>
                    </div>
                </div>
            </div>
        </div>
    </section>
</main>
<?php get_footer(); ?>