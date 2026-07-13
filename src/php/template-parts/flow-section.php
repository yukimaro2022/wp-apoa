<section class="p-flow">
    <div class="p-flow__inner l-inner">
        <h2 class="p-flow__ttl p-ttl">LINEで物件紹介を受け取る<span class="p-flow__ttlSpan">LINE</span></span></h2>
        <div class="p-flow__wrapper">
            <ul class="p-flow__items">
                <li class="p-flow__item">
                    <span class="p-flow__number">1</span>
                    <figure>
                        <?php the_webp_image('icon/Icon-Container.png', 'スマホタップアイコン', ['width' => 116, 'height' => 122, 'loading' => 'lazy', 'decoding' => 'async']); ?>
                    </figure>
                    <p class="p-flow__text">友達追加でLINEから<br>
                        物件お問い合わせできる。</p>
                </li>
                <li class="p-flow__item">
                    <span class="p-flow__number">2</span>
                    <figure>
                        <?php the_webp_image('icon/Icon-Container-1.png', 'メールアイコン', ['width' => 122, 'height' => 122, 'loading' => 'lazy', 'decoding' => 'async']); ?>
                    </figure>
                    <p class="p-flow__text">LINEで条件にマッチした<br>
                        物件の情報を受け取れる。</p>
                </li>
                <li class="p-flow__item">
                    <span class="p-flow__number">3</span>
                    <figure>
                        <?php the_webp_image('icon/Icon-Container-2.png', 'メッセージアイコン', ['width' => 122, 'height' => 122, 'loading' => 'lazy', 'decoding' => 'async']); ?>
                    </figure>
                    <p class="p-flow__text">LINEでメッセージの<br>
                        やりとりができる。</p>
                </li>
            </ul>
            <div class="p-flow__qrcode u-pc">
                <figure class="p-flow__figure">
                    <img src="<?php echo get_template_directory_uri(); ?>/img/line-url.svg" alt="ラインQRコード" width="150" height="151" loading="lazy" decoding="async">
                </figure>
                <p class="p-flow__qrcodeText">スマホからQRコードを読み取ることで、簡単に友だちを追加することができます。</p>
            </div>
            <div class="p-flow__btn p-btn --02 --black u-sp">
                <a href="https://lin.ee/1Lm4cc64" class="btn__link">
                    <span>お友達追加する</span>
                </a>
            </div>
        </div>
    </div>
</section>