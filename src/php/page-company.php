<?php get_header(); ?>
<section class="p-company">
    <div class="p-company__inner l-inner">
        <?php get_template_part('template-parts/breadcrumb'); ?>
        <div class="p-company__wrapper">
            <h1 class="p-company__ttl p-title --03">会社紹介</h1>
            <div class="p-company__table-wrapper">
                <h2 class="p-company__subTtl p-titleSub">会社データ</h2>
                <table class="p-company__table">
                    <tr>
                        <td class="p-company__table-label">会社名</td>
                        <td class="p-company__table-value">Belive株式会社</td>
                    </tr>
                    <tr>
                        <td class="p-company__table-label">代表者名</td>
                        <td class="p-company__table-value">濵田 強</td>
                    </tr>
                    <tr>
                        <td class="p-company__table-label">創立年</td>
                        <td class="p-company__table-value">1984年8月</td>
                    </tr>
                    <tr>
                        <td class="p-company__table-label">従業員数</td>
                        <td class="p-company__table-value">35名</td>
                    </tr>
                    <tr>
                        <td class="p-company__table-label">資本金</td>
                        <td class="p-company__table-value">8,000,000円</td>
                    </tr>
                    <tr>
                        <td class="p-company__table-label">住所</td>
                        <td class="p-company__table-value">〒514-0815 三重県津市藤方1704-2</td>
                    </tr>
                    <tr>
                        <td class="p-company__table-label">TEL</td>
                        <td class="p-company__table-value"><a href="tel:059-222-7776">059-222-7776</a></td>
                    </tr>
                    <tr>
                        <td class="p-company__table-label">宅地建物取引業免許番号</td>
                        <td class="p-company__table-value">三重県知事第3032号</td>
                    </tr>
                    <!-- <tr>
                        <td class="p-company__table-label">事業内容</td>
                        <td class="p-company__table-value">土地建物販売業、土地建物賃貸業、仲介斡旋業</td>
                    </tr> -->
                </table>
            </div>
            <!-- <div class="p-company__map">
                <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3280.551577227395!2d136.51568407648966!3d34.691265372923034!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x600472b373d1610f%3A0xab1ce96f92105da0!2z44Ki44Od44Ki5rSl5bqX!5e0!3m2!1sja!2sjp!4v1770531760916!5m2!1sja!2sjp" width="712" height="532" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
            </div> -->
        </div>
    </div>
</section>
<!-- <section class="p-president">
    <div class="p-president__inner l-inner">
        <div class="p-president__wrapper">
            <h2 class="p-president__subTtl p-titleSub">代表者挨拶</h2>
            <div class="p-president__content">
                <figure>
                    <?php the_webp_image('company.png', '代表者挨拶', ['width' => 340, 'height' => 340, 'loading' => 'lazy', 'decoding' => 'async']); ?>
                </figure>
                <div class="p-president__textArea">
                    <p class="p-president__text">
                        APOA不動産をご覧いただきありがとうございます
                    </p>
                    <p class="p-president__text">
                        三重県四日市市、津市にモデルルーム、事務所を運営しております。<br>住宅用地、店舗用地を地域に密着した形で、様々な土地の提案をしております。<br>店舗改装、新築、リフォーム、ガーデン、エクステリアなどの工事につきましても 設計部、工事部がございます。<br>一級建築士など専門に知識のあるものが、より良い住まい提案をさせていただくことができます。<br>また、専属職人による丁寧な施工と安心できる対応をさせていただいております。
                    </p>
                    <ul class="p-president__items">
                        <li class="p-president__item">
                            <h3 class="p-president__itemTtl">資金の提案</h3>
                            <p class="p-president__itemText">フラット３５などの新築、リフォーム。店舗融資提案や杞憂期間をご紹介しております。</p>
                        </li>
                        <li class="p-president__item">
                            <h3 class="p-president__itemTtl">・補助金についての提案</h3>
                            <p class="p-president__itemText">各種補助金について提案させていただけます。</p>
                        </li>
                        <li class="p-president__item">
                            <h3 class="p-president__itemTtl">・繁盛店づくり提案</h3>
                            <p class="p-president__itemText">意匠性、運営、広告、看板、名刺などで いかに人気店をつくり出すかの提案をさせていただいています。</p>
                        </li>
                        <li class="p-president__item">
                            <h3 class="p-president__itemTtl">・癒しの提案</h3>
                            <p class="p-president__itemText">植物、雑貨を使ったインテリア。植物の特性を生かしたエクステリアの提案をさせていただいています。</p>
                        </li>
                    </ul>
                    <p class="p-president__text">お気軽にスタッフにお問い合わせください。</p>
                    <p class="p-president__text">株式会社アポア<br>代表取締役 濵田 強</p>
                </div>
            </div>
        </div>
    </div>
</section> -->
<?php get_template_part('template-parts/flow-section'); ?>
<?php get_footer(); ?>