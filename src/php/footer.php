<footer>
    <div class="p-footer">
        <div class="p-footer__inner l-inner">
            <div class="p-footer__top">
                <div class="p-footer__left">
                    <div class="p-footer__logo">
                        <img src="<?php echo get_template_directory_uri(); ?>/img/logo/logo.png" alt="MIESMA" width="200" height="50" loading="lazy" decoding="async">
                    </div>
                    <div class="p-footer__info">
                        <div class="p-footer__tel">
                            <a href="<?php echo esc_url('mailto:miesma.realestate@gmail.com'); ?>" class="p-footer__telNumber">miesma.realestate@gmail.com</a>
                        </div>
                        <!-- <p class="p-footer__time">(受付時間 9:00~17:00)</p> -->
                    </div>
                </div>
                <nav class="p-footer__nav">
                    <ul class="p-footer__navItems">
                        <li class="p-footer__navItem">
                            <a href="<?php echo home_url('/'); ?>" class="p-footer__navLink">トップ</a>
                        </li>
                        <li class="p-footer__navItem">
                            <a href="<?php echo home_url('/propertysearch'); ?>" class="p-footer__navLink">物件種別で探す</a>
                        </li>
                        <li class="p-footer__navItem">
                            <a href="<?php echo home_url('/area'); ?>" class="p-footer__navLink">地域で探す</a>
                        </li>
                        <li class="p-footer__navItem">
                            <a href="<?php echo home_url('/flow'); ?>" class="p-footer__navLink">購入・売却の流れ</a>
                        </li>
                        <li class="p-footer__navItem">
                            <a href="<?php echo home_url('/news'); ?>" class="p-footer__navLink">お知らせ</a>
                        </li>
                        <li class="p-footer__navItem">
                            <a href="<?php echo home_url('/company'); ?>" class="p-footer__navLink">会社情報</a>
                        </li>
                        <li class="p-footer__navItem">
                            <a href="<?php echo home_url('/contact'); ?>" class="p-footer__navLink">お問い合わせ</a>
                        </li>
                    </ul>
                </nav>
            </div>
            <div class="p-footer__bottom">
                <div class="p-footer__menu u-pc">
                    <ul class="p-footer__items">
                        <li class="p-footer__item">
                            <a href="<?php echo home_url('/privacy-policy'); ?>" class="p-footer__link">プライバシーポリシー</a>
                        </li>
                        <li class="p-footer__item">
                            <a href="<?php echo home_url('/site-policy'); ?>" class="p-footer__link">サイトポリシー</a>
                        </li>
                    </ul>
                </div>
                <div class="p-footer__right">
                    <div class="p-footer__sns p-sns">
                        <ul class="p-sns__items">
                            <li class="p-sns__item">
                                <a href="https://lin.ee/1Lm4cc64">
                                    <img src="<?php echo get_template_directory_uri(); ?>/img/icon/sns-icon2.png" alt="SNS" width="30" height="30" loading="lazy" decoding="async">
                                </a>
                            </li>
                            <li class="p-sns__item">
                                <a href="https://www.instagram.com/miesma2026/?hl=ja">
                                    <img src="<?php echo get_template_directory_uri(); ?>/img/icon/sns-icon1.png" alt="SNS" width="30" height="30" loading="lazy" decoding="async">
                                </a>
                            </li>
                        </ul>
                        <div class="p-footer__menu">
                            <ul class="p-footer__items u-sp">
                                <li class="p-footer__item">
                                    <a href="<?php echo home_url('/privacy-policy'); ?>" class="p-footer__link">プライバシーポリシー</a>
                                </li>
                                <li class="p-footer__item">
                                    <a href="<?php echo home_url('/site-policy'); ?>" class="p-footer__link">サイトポリシー</a>
                                </li>
                            </ul>
                        </div>
                    </div>
                    <div class="p-footer__copyRight">
                        <p class="p-footer__copyRightText">2026 mie-sma.com All rights reserved. Powered by <a href="https://asakura-mie.com/" class="p-footer__copyRightLink">ASAKURA Inc.</a></p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</footer>
<!-- SNSバナー（右側追従） -->
<?php get_template_part('template-parts/sns-banner'); ?>
<!-- ページトップボタン -->
<div class="p-pageTop js-pagetop" aria-label="ページの先頭へ戻る">
    <span class="p-pageTop__arrow">↑</span>
</div>
<?php wp_footer(); ?>
</body>

</html>