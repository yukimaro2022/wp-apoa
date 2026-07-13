<?php get_header(); ?>
<section class="p-reform">
    <div class="p-reform__inner l-inner">
        <?php get_template_part('template-parts/breadcrumb'); ?>
        <div class="p-reform__wrapper">
            <h1 class="p-reform__ttl p-title --03">購入・売却・リフォームの流れ</h1>
            <h2 class="p-reform__subTtl">やること・進め方が一目でわかる</h2>
            <p class="p-reform__txt">購入・売却・リフォームは、手順がわかれば不安なく進められます。<br>このページでは、購入の流れ・売却の流れ・リフォームの進め方を、それぞれステップごとに解説。<br>初めての方も、下記から知りたい項目を選んで全体像をつかんでいただけます。<br>MIESMAが最初から最後までお手伝いします。</p>
        </div>
        <div class="p-reform__container">
            <div class="p-reform__tab" role="tablist">
                <button class="" role="tab" id="tab1" aria-controls="panel1" aria-selected="true" tabindex="0">
                    <span class="p-reform__tab-icon">
                        <?php the_webp_image('icon/icon-search--03.png', '', ['width' => 54, 'height' => 54, 'class' => 'p-reform__tab-icon--normal', 'loading' => 'lazy', 'decoding' => 'async']); ?>
                        <img src="<?php echo get_template_directory_uri(); ?>/img/icon/icon6.svg" alt="" width="20" height="20" class="p-reform__tab-icon--active" loading="lazy" decoding="async">
                    </span>
                    購入の流れ
                </button>
                <button class="" role="tab" id="tab2" aria-controls="panel2" aria-selected="false" tabindex="-1">
                    <span class="p-reform__tab-icon">
                        <?php the_webp_image('icon/icon-search--03.png', '', ['width' => 54, 'height' => 54, 'class' => 'p-reform__tab-icon--normal', 'loading' => 'lazy', 'decoding' => 'async']); ?>
                        <img src="<?php echo get_template_directory_uri(); ?>/img/icon/icon6.svg" alt="" width="20" height="20" class="p-reform__tab-icon--active" loading="lazy" decoding="async">
                    </span>
                    売却の流れ
                </button>
                <button class="" role="tab" id="tab3" aria-controls="panel3" aria-selected="false" tabindex="-1">
                    <span class="p-reform__tab-icon">
                        <?php the_webp_image('icon/icon-search--03.png', '', ['width' => 54, 'height' => 54, 'class' => 'p-reform__tab-icon--normal', 'loading' => 'lazy', 'decoding' => 'async']); ?>
                        <img src="<?php echo get_template_directory_uri(); ?>/img/icon/icon6.svg" alt="" width="20" height="20" class="p-reform__tab-icon--active" loading="lazy" decoding="async">
                    </span>
                    リフォーム
                </button>
            </div>
            <div class="p-reform__content">
                <div class="js-show" role="tabpanel" id="panel1" aria-labelledby="tab1" tabindex="0">
                    <ul class="p-reform__items">
                        <li class="p-reform__item">
                            <div class="p-reform__body">
                                <span class="p-p-reform__span">STEP01</span>
                                <h4 class="p-reform__body--ttl">ご希望条件の整理</h4>
                                <p class="p-reform__body--txt">ご希望条件の整理
                                    ご希望条件・諸条件をお伺いします。お悩みやご要望をお気軽にご相談ください。</p>
                                <a href="" class="p-reform__link">来店予約 オンライン相談ご予約</a>
                            </div>
                            <figure class="p-reform__img">
                                <?php the_webp_image('flow/flow-buy1.png', '', ['width' => 400, 'height' => 300, 'loading' => 'lazy', 'decoding' => 'async']); ?>
                            </figure>
                        </li>
                        <li class="p-reform__item">
                            <div class="p-reform__body">
                                <span class="p-p-reform__span">STEP02</span>
                                <h4 class="p-reform__body--ttl">理物件資料・資金計画のご提案</h4>
                                <p class="p-reform__body--txt">資金計画書の確認をして気になる物件があれば、積極的に見に行きましょう。
                                    不動産は高価な買い物です。私たちは住まいの専門家として、精一杯アドバイスさせていただきます。(目安日数：～7日)</p>
                            </div>
                            <figure class="p-reform__img">
                                <?php the_webp_image('flow/flow-buy2.png', '', ['width' => 400, 'height' => 300, 'loading' => 'lazy', 'decoding' => 'async']); ?>
                            </figure>
                        </li>
                        <li class="p-reform__item">
                            <div class="p-reform__body">
                                <span class="p-p-reform__span">STEP03</span>
                                <h4 class="p-reform__body--ttl">物件のご案内・申し込み</h4>
                                <p class="p-reform__body--txt">売主さんと交渉・承諾、住宅ローン事前審査、物件の調査、登記簿で権利関係確認法的規制の調査、建築基準法の調査、現地調査、重要事項説明書の作成、契約書の作成、重要事項の事前説明(目安日数：～14日)</p>
                            </div>
                            <figure class="p-reform__img">
                                <?php the_webp_image('flow/flow-buy3.png', '', ['width' => 400, 'height' => 300, 'loading' => 'lazy', 'decoding' => 'async']); ?>
                            </figure>
                        </li>
                        <li class="p-reform__item">
                            <div class="p-reform__body">
                                <span class="p-p-reform__span">STEP04</span>
                                <h4 class="p-reform__body--ttl">ご契約</h4>
                                <p class="p-reform__body--txt">手付金を引いた物件価格＋諸費用の残金をお支払いして、所有権を移します。<br>(目安日数：～45日)</p>
                            </div>
                            <figure class="p-reform__img">
                                <?php the_webp_image('flow/flow-buy4.png', '', ['width' => 400, 'height' => 300, 'loading' => 'lazy', 'decoding' => 'async']); ?>
                            </figure>
                        </li>
                        <li class="p-reform__item">
                            <div class="p-reform__body">
                                <span class="p-p-reform__span">STEP05</span>
                                <h4 class="p-reform__body--ttl">銀行契約</h4>
                                <p class="p-reform__body--txt">銀行とローン契約を結びます。(目安日数：～35日)</p>
                            </div>
                            <figure class="p-reform__img">
                                <?php the_webp_image('flow/flow-buy5.png', '', ['width' => 400, 'height' => 300, 'loading' => 'lazy', 'decoding' => 'async']); ?>
                            </figure>
                        </li>
                        <li class="p-reform__item">
                            <div class="p-reform__body">
                                <span class="p-p-reform__span">STEP06</span>
                                <h4 class="p-reform__body--ttl">物件代金の精算</h4>
                                <p class="p-reform__body--txt">手付金支払い、ローン申請の必要書類お知らせ、ローン申請書類を準備(目安日数：～30日)</p>
                            </div>
                            <figure class="p-reform__img">
                                <?php the_webp_image('flow/flow-buy6.png', '', ['width' => 400, 'height' => 300, 'loading' => 'lazy', 'decoding' => 'async']); ?>
                            </figure>
                        </li>
                        <li class="p-reform__item">
                            <div class="p-reform__body">
                                <span class="p-p-reform__span">STEP07</span>
                                <h4 class="p-reform__body--ttl">物件引渡し</h4>
                                <p class="p-reform__body--txt">リフォーム工事に着手できるのは、物件の引き渡しを受けてからになります。リフォーム工事が終わって実際に入居できるまでの期間をできるだけ短くするには物件購入の手続きと並行して、リフォームプランの検討を進めておく必要があります。<br>(目安日数：～50日)</p>
                            </div>
                            <figure class="p-reform__img">
                                <?php the_webp_image('flow/flow-buy7.png', '', ['width' => 400, 'height' => 300, 'loading' => 'lazy', 'decoding' => 'async']); ?>
                            </figure>
                        </li>
                    </ul>
                </div>
                <div class="" role="tabpanel" id="panel2" aria-labelledby="tab2" tabindex="-1">
                    <ul class="p-reform__items">
                        <li class="p-reform__item --002">
                            <div class="p-reform__body">
                                <span class="p-p-reform__span">STEP01</span>
                                <h4 class="p-reform__body--ttl">売却のご相談</h4>
                                <p class="p-reform__body--txt --002">まず始めに、お客様の不動産売却についての理由をお伺いします。<br>ご自身の資産内容について、他人に詳しくお話される方はあまりいらっしゃいませんがアポア不動産はお客様ひとりひとりの状況に応じた最適な手段をご提案することを信条としておりますので是非この段階でなるべく詳しくお話をお聞かせください。<br>また、この段階で不動産売却にまつわる法律や税金のこと、具体的な手順についてもご説明いたします。</p>
                            </div>
                            <figure class="p-reform__img">
                                <?php the_webp_image('flow/flow-sell1.png', '', ['width' => 400, 'height' => 300, 'loading' => 'lazy', 'decoding' => 'async']); ?>
                            </figure>
                        </li>
                        <li class="p-reform__item --002">
                            <div class="p-reform__body">
                                <span class="p-p-reform__span">STEP02</span>
                                <h4 class="p-reform__body--ttl">物件調査・査定報告書のご提出</h4>
                                <p class="p-reform__body--txt --002">売却物件をプロが調査させていただき、査定報告書をご提出します。<br>実際いくらで不動産を売却できるのか、これは不動産売却をお考えのお客様にとって最大の関心事です。<br>アポア不動産では売却希望物件をあらゆる角度からチェックするとともに最新の価格動向をベースに適正価格を無料でご提示いたします。</p>
                            </div>
                            <figure class="p-reform__img">
                                <?php the_webp_image('flow/flow-sell2.png', '', ['width' => 400, 'height' => 300, 'loading' => 'lazy', 'decoding' => 'async']); ?>
                            </figure>
                        </li>
                        <li class="p-reform__item --002">
                            <div class="p-reform__body">
                                <span class="p-p-reform__span">STEP03</span>
                                <h4 class="p-reform__body--ttl">ご契約</h4>
                                <p class="p-reform__body--txt --002">不動産会社に依頼する契約の種類は3つあります。<br>不動産売却のご相談、価格査定を経てお客様が不動産売却をご決断いただいた段階でいよいよ実際の不動産売却に向けて手続きを進めます。まず、アポア不動産と媒介契約を結んでいただきます。<br>媒介契約の形態は「専属専任媒介契約」「専任媒介契約」「一般媒介契約」の3つがありそれぞれの特徴をご理解いただいたうえで、お客様にお選びいただきます。</p>
                            </div>
                            <figure class="p-reform__img">
                                <?php the_webp_image('flow/flow-sell3.png', '', ['width' => 400, 'height' => 300, 'loading' => 'lazy', 'decoding' => 'async']); ?>
                            </figure>
                        </li>
                        <li class="p-reform__item --002">
                            <div class="p-reform__body">
                                <span class="p-p-reform__span">STEP04</span>
                                <h4 class="p-reform__body--ttl">売却活動　営業活動報告</h4>
                                <p class="p-reform__body--txt --002">各種広告媒体を最大限に利用した売却活動を行ないます。<br>ご契約いただいた媒介契約の内容にのっとり、物件の売却活動を行ないます。アポア不動産では、物件それぞれの特徴に応じて広告を展開します。<br>広告手段は不動産情報雑誌・ホームページへの掲載、広告チラシなど多岐に渡りますが物件の特徴を把握し、実際に購入されるお客様を想定したうえで、不動産売却活動を行なうことが的確で迅速な手段と考えております。</p>
                            </div>
                            <figure class="p-reform__img">
                                <?php the_webp_image('flow/flow-sell4.png', '', ['width' => 400, 'height' => 300, 'loading' => 'lazy', 'decoding' => 'async']); ?>
                            </figure>
                        </li>
                        <li class="p-reform__item --002">
                            <div class="p-reform__body">
                                <span class="p-p-reform__span">STEP05</span>
                                <h4 class="p-reform__body--ttl">不動産売買契約の締結</h4>
                                <p class="p-reform__body--txt --002">売買契約書の内容を理解した上で契約いたします。不動産購入を希望されるお客様が見つかり、売却条件、引渡しの時期などについて合意に達した時点で不動産売買契約のお手続きを進めます。<br>アポア不動産は売主様、買主様双方の間に立って連絡や調整を行い買主様への重要事項説明、契約の締結、手付金の受領などの諸手続きを法律に基づいて処理を進めます。契約が締結された時点で、売主様・買主様双方の権利・義務が確定し以降その権利・義務を遂行する準備に移ります</p>
                            </div>
                            <figure class="p-reform__img">
                                <?php the_webp_image('flow/flow-sell5.png', '', ['width' => 400, 'height' => 300, 'loading' => 'lazy', 'decoding' => 'async']); ?>
                            </figure>
                        </li>
                        <li class="p-reform__item --002">
                            <div class="p-reform__body">
                                <span class="p-p-reform__span">STEP06</span>
                                <h4 class="p-reform__body--ttl">残代金決済　引渡し</h4>
                                <p class="p-reform__body--txt --002">残代金の受領と同時に物件の引渡しを行い、売買契約は全て完了！<br>アポア不動産が売主様、買主様との間に立ってお引渡し日を設定し、お引渡しのお手続きを行ないます。<br>主なお手続きとしては、抵当権の抹消登記手続き（司法書士代行）残代金（物件の売買価格から手付金を引いた残りの代金）受取、固定資産税の精算仲介手数料の支払い、登記費用の支払い、鍵のお引渡しな どがあり、これらが完了するとお引渡しとなります。</p>
                            </div>
                            <figure class="p-reform__img">
                                <?php the_webp_image('flow/flow-sell6.png', '', ['width' => 400, 'height' => 300, 'loading' => 'lazy', 'decoding' => 'async']); ?>
                            </figure>
                        </li>
                    </ul>
                </div>
                <div class="" role="tabpanel" id="panel3" aria-labelledby="tab3" tabindex="1">
                    <ul class="p-reform__items">
                        <li class="p-reform__item --002">
                            <div class="p-reform__body">
                                <span class="p-p-reform__span">STEP01</span>
                                <h4 class="p-reform__body--ttl">理想の生活を低価格で実現できる</h4>
                                <p class="p-reform__body--txt --002">中古住宅を購入してリフォームする人が、最近とても増えています。<br>新築物件と中古物件の価格を比較した場合、同様の立地や広さならば中古物件の方が一般的には低価格になります。<br>さらに中古物件の場合、実際に建物を確認できるので建物まわりの状況や景色などそこで暮らすイメージがつかみやすいのも魅力です。<br>また、その物件に手を加えることにより、新築では実現できなかった低価格で理想の住まいを手に入れることができます。</p>
                            </div>
                            <figure class="p-reform__img">
                                <?php the_webp_image('flow/flow-reform1.png', '', ['width' => 400, 'height' => 300, 'loading' => 'lazy', 'decoding' => 'async']); ?>
                            </figure>
                        </li>
                        <li class="p-reform__item --002">
                            <div class="p-reform__body">
                                <span class="p-p-reform__span">STEP02</span>
                                <h4 class="p-reform__body--ttl">アポア不動産で『中古住宅購入＋リフォーム』するメリット</h4>
                                <p class="p-reform__body--txt --002">「自分の思い通りのリフォームができるのか？」「構造は大丈夫か？」「いつごろ、どこに、どれくらいのお金がかかるのか？」など中古住宅探しにはいろいろな不安がつきものです。<br>『アポア不動産』では、現地見学にスタッフが同行し、物件資料だけではわからない建物の状態や室内、日当たり、周辺環境など具体的にご説明いたします。<br>「対面キッチンにできるの？」や「間取りを変更したい！」などご希望のリフォームができるのかが確認できるだけでなく数年後に必要なメンテナンスもアドバイスいたします。<br>必要な費用を事前に確認しておくことで、資金計画が立てやすくなります。</p>
                            </div>
                            <figure class="p-reform__img">
                                <?php the_webp_image('flow/flow-reform2.png', '', ['width' => 400, 'height' => 300, 'loading' => 'lazy', 'decoding' => 'async']); ?>
                            </figure>
                        </li>
                        <li class="p-reform__item --002">
                            <div class="p-reform__body">
                                <span class="p-p-reform__span">STEP03</span>
                                <h4 class="p-reform__body--ttl">『賢く購入』をサポート！</h4>
                                <p class="p-reform__body--txt --002">中古住宅を購入してリフォームを考える場合には購入時にリフォームも行なってしまうのがお勧めです。<br>この場合には、購入代金に加えてリフォーム代も一緒に住宅ローンで借入れをすることができます。一括で借入れしてしまえば、審査も総額で受けられ、抵当権の設定等の手続きも一度ですみます。<br>※ご融資に際しましては金融機関の審査があります。審査結果によってはご希望に添えない場合もございます。</p>
                            </div>
                            <figure class="p-reform__img">
                                <?php the_webp_image('flow/flow-reform3.png', '', ['width' => 400, 'height' => 300, 'loading' => 'lazy', 'decoding' => 'async']); ?>
                            </figure>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</section>
<?php get_template_part('template-parts/flow-section'); ?>
<?php get_footer(); ?>