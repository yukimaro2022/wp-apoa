jQuery(function($) {

    const setUpAccordion = () => {
        const details = document.querySelectorAll(".js-details");
        const IS_OPENED_CLASS = "is-opened";

        details.forEach((element) => {
            const summary = element.querySelector(".js-summary");
            const content = element.querySelector(".js-content");

            summary.addEventListener("click", (event) => {
                // デフォルトの挙動を無効化
                event.preventDefault();

                // is-openedクラスの有無で判定（detailsのopen属性の判定だと、アニメーション完了を待つ必要がありタイミング的に不安定になるため）
                if (element.classList.contains(IS_OPENED_CLASS)) {
                    // アコーディオンを閉じるときの処理
                    // アイコン操作用クラスを切り替える(クラスを取り除く)
                    element.classList.toggle(IS_OPENED_CLASS);

                    // アニメーション実行
                    closingAnim(content, element).restart();
                } else {
                    // アコーディオンを開くときの処理
                    // アイコン操作用クラスを切り替える(クラスを付与)
                    element.classList.toggle(IS_OPENED_CLASS);
                    // open属性を付与
                    element.setAttribute("open", "true");
                    // アニメーション実行
                    openingAnim(content).restart();
                }
            });
        });
    }
    /**
     * アコーディオンを閉じる時のアニメーション
     */
    const closingAnim = (content, element) => gsap.to(content, {
        height: 0,
        opacity: 0,
        duration: 0.4,
        ease: "power3.out",
        overwrite: true,
        onComplete: () => {
            // アニメーションの完了後にopen属性を取り除く
            element.removeAttribute("open");
        },
    });

    /**
     * アコーディオンを開く時のアニメーション
     */
    const openingAnim = (content) => gsap.fromTo(
        content,
        {
            height: 0,
            opacity: 0,
        },
        {
            height: "auto",
            opacity: 1,
            duration: 0.4,
            ease: "power3.out",
            overwrite: true,
        }
    );


    /* ==========================
      ハンバーガーメニュー（ドロワー）
    ========================== */
    const drawerIcon = document.querySelector('.drawer__icon');
    const drawer = document.querySelector('.drawer');
    const body = document.body;

    const drawerOverlay = document.querySelector('.drawer__overlay');

    if (drawerIcon && drawer) {
        // ハンバーガーアイコンのクリック
        drawerIcon.addEventListener('click', function(e) {
            e.preventDefault();
            e.stopPropagation();
            const isOpen = drawer.classList.contains('js-show');

            if (isOpen) {
                // 閉じる
                drawerIcon.classList.remove('js-show');
                drawer.classList.remove('js-show');
                if (drawerOverlay) drawerOverlay.classList.remove('js-show');
                body.classList.remove('noscroll');
            } else {
                // 開く
                drawerIcon.classList.add('js-show');
                drawer.classList.add('js-show');
                if (drawerOverlay) drawerOverlay.classList.add('js-show');
                body.classList.add('noscroll');
            }
        });

        // オーバーレイをクリックしたら閉じる
        if (drawerOverlay) {
            drawerOverlay.addEventListener('click', function() {
                drawerIcon.classList.remove('js-show');
                drawer.classList.remove('js-show');
                drawerOverlay.classList.remove('js-show');
                body.classList.remove('noscroll');
            });
        }

        // ドロワー内のリンクをクリックしたら閉じる（サブメニューリンクとボタンは除く）
        const drawerLinks = drawer.querySelectorAll('.drawer__link:not(.js-drawer-toggle), .drawer__sublink');
        drawerLinks.forEach(function(link) {
            link.addEventListener('click', function(e) {
                e.stopPropagation();
                drawerIcon.classList.remove('js-show');
                drawer.classList.remove('js-show');
                if (drawerOverlay) drawerOverlay.classList.remove('js-show');
                body.classList.remove('noscroll');
            });
        });

        // 閉じるボタン
        const drawerClose = drawer.querySelector('.drawer__close');
        if (drawerClose) {
            drawerClose.addEventListener('click', function(e) {
                e.preventDefault();
                e.stopPropagation();
                drawerIcon.classList.remove('js-show');
                drawer.classList.remove('js-show');
                if (drawerOverlay) drawerOverlay.classList.remove('js-show');
                body.classList.remove('noscroll');
            });
        }

        // ドロワーメニューのアコーディオン機能
        const drawerToggles = drawer.querySelectorAll('.js-drawer-toggle');
        drawerToggles.forEach(function(toggle) {
            toggle.addEventListener('click', function(e) {
                e.preventDefault();
                e.stopPropagation();

                const item = toggle.closest('.drawer__item');
                const submenu = item ? item.querySelector('.js-drawer-submenu') : null;
                const toggleIcon = toggle.querySelector('.drawer__toggle-icon');

                if (submenu) {
                    const isOpen = submenu.classList.contains('js-show');

                    if (isOpen) {
                        // 閉じる
                        submenu.classList.remove('js-show');
                        if (toggleIcon) toggleIcon.textContent = '+';
                    } else {
                        // 開く
                        submenu.classList.add('js-show');
                        if (toggleIcon) toggleIcon.textContent = '-';
                    }
                }
            });
        });
    }


    /* ==========================
      アコーディオン（slideToggle相当）
    ========================== */
    const accordions = document.querySelectorAll('.js-accordion');

    accordions.forEach(function(accordion) {
        accordion.addEventListener('click', function() {
            const target = accordion.querySelector('ul');
            if (!target) return;

            // 初期スタイル（1回だけ設定してもOK）
            target.style.overflow = 'hidden';
            target.style.transition = 'max-height 0.3s ease, opacity 0.3s ease';

            accordion.classList.toggle('is-active');

            if (target.style.maxHeight && target.style.maxHeight !== '0px') {
                target.style.maxHeight = '0px';
                target.style.opacity = '0';
            } else {
                target.style.display = 'block';
                target.style.maxHeight = target.scrollHeight + 'px';
                target.style.opacity = '1';
            }
        });
    });

    // ページトップボタン
    var topBtn = $(".js-pagetop");
    var lastScrollTop = 0;
    var scrollThreshold = 200; // この値以上スクロールしたら表示

    $(window).scroll(function() {
        var currentScroll = $(this).scrollTop();
        var footer = $("footer");
        var footerTop = footer.length ? footer.offset().top : Infinity;
        var windowBottom = currentScroll + $(window).height();
        var isNearFooter = windowBottom >= footerTop;

        if (currentScroll <= scrollThreshold) {
            // まだ上の方にいる → 非表示
            topBtn.removeClass("is-visible");
        } else if (isNearFooter) {
            // フッター付近 → フワッと消える
            topBtn.removeClass("is-visible");
        } else if (currentScroll < lastScrollTop) {
            // 上にスクロール → フワッと表示
            topBtn.addClass("is-visible");
        } else if (currentScroll > lastScrollTop) {
            // 下にスクロール → 表示（初回表示用）
            topBtn.addClass("is-visible");
        }

        lastScrollTop = currentScroll;
    });

    // ボタンをクリックしたらスクロールして上に戻る
    topBtn.click(function() {
        $("body,html").animate(
            {
                scrollTop: 0
            },
            300,
            "swing"
        );
        return false;
    });


    //ヘッダーがスクロールすると隠れる
    var beforePos = 0;
    var elemTop = 0;

    function ScrollAnime() {
        var scroll = $(window).scrollTop();
        if (scroll == 0) {} else if (elemTop > scroll || 0 > scroll - beforePos) {
            $('.p-header').removeClass('UpMove');
            $('.p-header').addClass('DownMove');
        } else {
            $('.p-header').removeClass('DownMove');
            $('.p-header').addClass('UpMove');
        }
        beforePos = scroll;
    }
    $(window).scroll(function() {
        ScrollAnime();
    });


    // スムーススクロール (絶対パスのリンク先が現在のページであった場合でも作動)

    $(document).on("click", 'a[href*="#"]', function() {
        let time = 400;
        let header = $(".p-header").innerHeight();
        let target = $(this.hash);
        if (!target.length) return;
        let targetY = target.offset().top - header;
        $("html,body").animate({
                scrollTop: targetY,
            },
            time,
            "swing"
        );
        return false;
    });


    //youtube
    $(function() {
        if ($(".js-modal-video").length) {
            $(".js-modal-video").modalVideo({
                channel: "youtube",
                youtube: {
                    controls: 1, // コントロール表示（0は非表示）
                },
            });
        }
    });


    //モーダル複数
    $('.js-modalOpen').click(function() {
        var modalId = $(this).attr('data-modal');
        $('.js-modalBlock').hide();
        $('#' + modalId).fadeIn(500);
        $('.js-modal').fadeIn(500);
    });

    $('.js-modalClose').click(function() {
        $('.js-modal, .js-modalBlock').fadeOut(500);
    });

    $('.js-modal').click(function(event) {
        if (!$(event.target).closest('.js-modalBlock').length) {
            $('.js-modal, .js-modalBlock').fadeOut(500);
        }
    });

    $('.js-modalBlock').click(function(event) {
        event.stopPropagation();
    });


    var swiper = new Swiper(".js-slider", {
        loop: true,
        effect: "fade",
        speed: 2000,
        allowTouchMove: false, // スワイプ無効
        autoplay: {
            delay: 2000,
            disableOnInteraction: false,
        },
        slidesPerView: 1,
        disableOnInteraction: false,
        loopAdditionalSlides: 1,
        centeredSlides: true,
        // 前後の矢印
        navigation: {
            nextEl: '.js-bannerNext',
            prevEl: '.js-bannerPrev',
        },
        pagination: {
            el: ".p-slider__pagination",
            clickable: true,
        },
    });

    // 物件一覧用Swiper
    var propertySwiper = null;

    function initPropertySwiper() {
        const propertySwiperEl = document.querySelector('.js-property-swiper');
        if (!propertySwiperEl) return;

        // 既存のインスタンスを破棄
        if (propertySwiper) {
            propertySwiper.destroy(true, true);
        }

        // スライド数を取得
        const slides = propertySwiperEl.querySelectorAll('.swiper-slide');
        const slideCount = slides.length;

        // 最大5枚横並びで表示
        const slidesPerView = Math.min(5, slideCount);

        propertySwiper = new Swiper(".js-property-swiper", {
            slidesPerView: slidesPerView,
            spaceBetween: 20,
            loop: slideCount > slidesPerView,
            speed: 600,
            autoplay: slideCount > 1 ? {
                delay: 4000,
                disableOnInteraction: false,
                pauseOnMouseEnter: true,
            } : false,
            navigation: {
                nextEl: '.p-property__swiper-button-next',
                prevEl: '.p-property__swiper-button-prev',
            },
            breakpoints: {
                320: {
                    slidesPerView: 1.8,
                    spaceBetween: 10,
                },
                768: {
                    slidesPerView: Math.min(3, slideCount),
                    spaceBetween: 15,
                },
                1024: {
                    slidesPerView: Math.min(5, slideCount),
                    spaceBetween: 20,
                },
            },
        });
    }

    // 初期化
    initPropertySwiper();

    // 物件検索ページのSwiper初期化
    let propertySearchSwiper = null;

    function initPropertySearchSwiper() {
        const propertySearchSwiperEl = document.querySelector('.js-propertySearch-swiper');
        if (!propertySearchSwiperEl) return;

        // 既存のインスタンスを破棄
        if (propertySearchSwiper) {
            propertySearchSwiper.destroy(true, true);
        }

        // スライド数を取得
        const slides = propertySearchSwiperEl.querySelectorAll('.swiper-slide');
        const slideCount = slides.length;

        propertySearchSwiper = new Swiper(".js-propertySearch-swiper", {
            slidesPerView: 1.4,
            spaceBetween: 10,
            centeredSlides: true,
            loop: slideCount > 1,
            speed: 600,
            navigation: {
                nextEl: '.p-propertySearch__swiper-button-next',
                prevEl: '.p-propertySearch__swiper-button-prev',
            },
            on: {
                slideChange: function() {
                    // プログレスバーを更新
                    const progressBar = document.querySelector('.p-propertySearch__swiper-progress-bar');
                    if (progressBar) {
                        let activeIndex = this.activeIndex;
                        // ループモードの場合、realIndexを使用
                        if (this.params.loop) {
                            activeIndex = this.realIndex;
                        }
                        const progress = ((activeIndex + 1) / slideCount) * 100;
                        progressBar.style.width = progress + '%';
                    }
                },
            },
        });

        // 初期プログレスバーを設定
        const progressBar = document.querySelector('.p-propertySearch__swiper-progress-bar');
        if (progressBar) {
            const progress = 1 / slideCount * 100;
            progressBar.style.width = progress + '%';
        }
    }

    // リサイズ時に再初期化
    let resizeTimer;
    window.addEventListener('resize', function() {
        clearTimeout(resizeTimer);
        resizeTimer = setTimeout(function() {
            initPropertySearchSwiper();
        }, 250);
    });

    // 初期化
    initPropertySearchSwiper();

    // カード用Swiper初期化（767px以下）
    let cardSwiper = null;

    function initCardSwiper() {
        const cardSwiperEl = document.querySelector('.js-card-swiper');
        if (!cardSwiperEl) return;

        // 画面幅をチェック
        const isMobile = window.matchMedia("(max-width: 767px)").matches;

        if (isMobile) {
            // 既存のインスタンスを破棄
            if (cardSwiper) {
                cardSwiper.destroy(true, true);
                cardSwiper = null;
            }

            // スライド数を取得
            const slides = cardSwiperEl.querySelectorAll('.swiper-slide');
            const slideCount = slides.length;

            cardSwiper = new Swiper(".js-card-swiper", {
                slidesPerView: 3,
                spaceBetween: 5,
                centeredSlides: true,
                loop: slideCount > 1,
                speed: 600,
                navigation: {
                    nextEl: '.p-card__swiper-button-next',
                    prevEl: '.p-card__swiper-button-prev',
                },
                on: {
                    slideChange: function() {
                        // プログレスバーを更新
                        const progressBar = document.querySelector('.p-card__swiper-progress-bar');
                        if (progressBar) {
                            let activeIndex = this.activeIndex;
                            // ループモードの場合、realIndexを使用
                            if (this.params.loop) {
                                activeIndex = this.realIndex;
                            }
                            const progress = ((activeIndex + 1) / slideCount) * 100;
                            progressBar.style.width = progress + '%';
                        }
                    },
                },
            });

            // 初期プログレスバーを設定
            const progressBar = document.querySelector('.p-card__swiper-progress-bar');
            if (progressBar) {
                const progress = 1 / slideCount * 100;
                progressBar.style.width = progress + '%';
            }
        } else {
            // デスクトップサイズの場合はSwiperを破棄
            if (cardSwiper) {
                cardSwiper.destroy(true, true);
                cardSwiper = null;
            }
        }
    }

    // リサイズ時に再初期化
    let cardResizeTimer;
    window.addEventListener('resize', function() {
        clearTimeout(cardResizeTimer);
        cardResizeTimer = setTimeout(function() {
            initCardSwiper();
        }, 250);
    });

    // 初期化
    initCardSwiper();

    // カード用Swiper初期化（借りるセクション、767px以下）
    let cardSwiperRental = null;

    function initCardSwiperRental() {
        const cardSwiperRentalEl = document.querySelector('.js-card-swiper-rental');
        if (!cardSwiperRentalEl) return;

        // 画面幅をチェック
        const isMobile = window.matchMedia("(max-width: 767px)").matches;

        if (isMobile) {
            // 既存のインスタンスを破棄
            if (cardSwiperRental) {
                cardSwiperRental.destroy(true, true);
                cardSwiperRental = null;
            }

            // スライド数を取得
            const slides = cardSwiperRentalEl.querySelectorAll('.swiper-slide');
            const slideCount = slides.length;

            cardSwiperRental = new Swiper(".js-card-swiper-rental", {
                slidesPerView: 3,
                spaceBetween: 5,
                centeredSlides: true,
                loop: slideCount > 1,
                speed: 600,
                navigation: {
                    nextEl: '.p-card__swiper-button-next--rental',
                    prevEl: '.p-card__swiper-button-prev--rental',
                },
                on: {
                    slideChange: function() {
                        // プログレスバーを更新
                        const progressBar = document.querySelector('.p-card__swiper-progress-bar--rental');
                        if (progressBar) {
                            let activeIndex = this.activeIndex;
                            // ループモードの場合、realIndexを使用
                            if (this.params.loop) {
                                activeIndex = this.realIndex;
                            }
                            const progress = ((activeIndex + 1) / slideCount) * 100;
                            progressBar.style.width = progress + '%';
                        }
                    },
                },
            });

            // 初期プログレスバーを設定
            const progressBar = document.querySelector('.p-card__swiper-progress-bar--rental');
            if (progressBar) {
                const progress = 1 / slideCount * 100;
                progressBar.style.width = progress + '%';
            }
        } else {
            // デスクトップサイズの場合はSwiperを破棄
            if (cardSwiperRental) {
                cardSwiperRental.destroy(true, true);
                cardSwiperRental = null;
            }
        }
    }

    // リサイズ時に再初期化（借りるセクション）
    let cardRentalResizeTimer;
    window.addEventListener('resize', function() {
        clearTimeout(cardRentalResizeTimer);
        cardRentalResizeTimer = setTimeout(function() {
            initCardSwiperRental();
        }, 250);
    });

    // 初期化（借りるセクション）
    initCardSwiperRental();

    // セレクトボックス変更時にページをリロード
    $('.js-property-type').on('change', function() {
        $(this).closest('form').submit();
    });

    // マンションメニュー・一戸建てメニュー（タップ／クリックで開閉）
    // オーバーレイの作成
    if ($('.js-mansion-overlay').length === 0) {
        $('body').append('<div class="js-mansion-overlay p-card__mansion-overlay"></div>');
    }

    // Swiper内のtransformでposition:fixedが壊れるため、
    // メニューをbodyに移動してから表示し、閉じるときに元の位置に戻す
    function moveToBody($menu) {
        if ($menu.parent().is('body')) return;
        $menu.data('original-parent', $menu.parent());
        $menu.data('original-index', $menu.index());
        $('body').append($menu);
    }

    function restorePosition($menu) {
        var $parent = $menu.data('original-parent');
        if ($parent && $parent.length) {
            var idx = $menu.data('original-index');
            var $children = $parent.children();
            if (idx >= $children.length) {
                $parent.append($menu);
            } else {
                $children.eq(idx).before($menu);
            }
            $menu.removeData('original-parent');
            $menu.removeData('original-index');
        }
    }

    function showMenu($menu) {
        if (!$menu.length || $menu.hasClass('is-active')) return;
        var $overlay = $('.js-mansion-overlay');
        moveToBody($menu);
        $menu.addClass('is-active');
        $overlay.addClass('is-active');
    }

    function hideMenu($menu) {
        if (!$menu.length || !$menu.hasClass('is-active')) return;
        var $overlay = $('.js-mansion-overlay');
        $menu.removeClass('is-active');
        $overlay.removeClass('is-active');
        restorePosition($menu);
    }

    function resolveMansionMenu($hover) {
        var $menu = $hover.find('.js-mansion-menu');
        if ($menu.length) {
            $hover.data('mansion-menu', $menu);
            return $menu;
        }
        $menu = $hover.data('mansion-menu');
        return $menu && $menu.length ? $menu : $();
    }

    function resolveHouseMenu($hover) {
        var $menu = $hover.find('.js-house-menu');
        if ($menu.length) {
            $hover.data('house-menu', $menu);
            return $menu;
        }
        $menu = $hover.data('house-menu');
        return $menu && $menu.length ? $menu : $();
    }

    function closeOtherMenus($exceptMenu) {
        $('.p-card__mansion-menu.is-active').not($exceptMenu).each(function() {
            hideMenu($(this));
        });
    }

    $(document).on('click', '.js-mansion-hover', function(e) {
        e.preventDefault();
        e.stopPropagation();
        var $menu = resolveMansionMenu($(this));
        if (!$menu.length) return;
        if ($menu.hasClass('is-active')) {
            hideMenu($menu);
            return;
        }
        closeOtherMenus($menu);
        showMenu($menu);
    });

    $(document).on('click', '.js-house-hover', function(e) {
        e.preventDefault();
        e.stopPropagation();
        var $menu = resolveHouseMenu($(this));
        if (!$menu.length) return;
        if ($menu.hasClass('is-active')) {
            hideMenu($menu);
            return;
        }
        closeOtherMenus($menu);
        showMenu($menu);
    });

    // 閉じるボタンのクリック
    $(document).on('click', '.js-mansion-menu-close, .js-house-menu-close', function(e) {
        e.stopPropagation();
        var $menu = $(this).closest('.p-card__mansion-menu');
        hideMenu($menu);
    });

    // オーバーレイ（背景）をクリックしたときにメニューを閉じる
    $(document).on('click', '.js-mansion-overlay', function() {
        $('.p-card__mansion-menu.is-active').each(function() {
            hideMenu($(this));
        });
    });


    // 物件詳細ページの画像ギャラリー
    function initPropertyGallery() {
        const propertyGalleryThumbs = document.querySelector('.p-propertyGallery__thumbs');
        const propertyGalleryMain = document.querySelector('.p-propertyGallery__main');

        if (propertyGalleryThumbs && propertyGalleryMain) {
            // サムネイルスライダー
            const thumbsSwiper = new Swiper('.p-propertyGallery__thumbs', {
                spaceBetween: 12,
                slidesPerView: 3,
                freeMode: false,
                watchSlidesProgress: true,
                direction: 'vertical',
                allowTouchMove: false,
                breakpoints: {
                    320: {
                        direction: 'horizontal',
                        slidesPerView: 4,
                        spaceBetween: 8,
                        allowTouchMove: true,
                    },
                    768: {
                        direction: 'vertical',
                        slidesPerView: 3,
                        spaceBetween: 28,
                        allowTouchMove: false,
                    }
                }
            });

            // メインスライダー
            const mainSwiper = new Swiper('.p-propertyGallery__main', {
                spaceBetween: 10,
                slidesPerView: 1,
                navigation: {
                    nextEl: '.p-propertyGallery__main .swiper-button-next',
                    prevEl: '.p-propertyGallery__main .swiper-button-prev',
                },
                thumbs: {
                    swiper: thumbsSwiper,
                },
            });
        }
    }

    // 初期化（DOMContentLoaded後に実行）
    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', initPropertyGallery);
    } else {
        initPropertyGallery();
    }

    // サムネイルを中央にスクロールする関数
    function scrollThumbToCenter(thumbElement, containerElement) {
        if (!thumbElement || !containerElement) return;

        // スクロール可能な要素を取得（767px以下では.p-propertyCard__thumbsがスクロール可能）
        const scrollContainer = containerElement;

        const containerRect = scrollContainer.getBoundingClientRect();
        const thumbRect = thumbElement.getBoundingClientRect();
        const containerScrollLeft = scrollContainer.scrollLeft || 0;

        // 横スクロールの場合
        // サムネイルの中心位置を計算（コンテナの左端からの相対位置）
        const thumbLeft = thumbRect.left - containerRect.left + containerScrollLeft;
        const thumbWidth = thumbRect.width;
        const thumbCenterX = thumbLeft + thumbWidth / 2;

        // コンテナの中心位置
        const containerCenterX = containerRect.width / 2;

        // スクロール位置を計算（サムネイルの中心がコンテナの中心に来るように）
        const scrollLeft = thumbCenterX - containerCenterX;

        // スムーズにスクロール
        scrollContainer.scrollTo({
            left: Math.max(0, scrollLeft),
            top: 0,
            behavior: 'smooth'
        });
    }

    // 物件カード用Swiper初期化
    function initPropertyCardSwiper() {
        // すべての物件カードを処理
        const propertyCardContainers = document.querySelectorAll('.p-propertyCard__container');

        propertyCardContainers.forEach((container) => {
            const propertyCardThumbs = container.querySelector('.js-propertyCard-thumbs');
            const propertyCardMain = container.querySelector('.js-propertyCard-main');

            if (propertyCardThumbs && propertyCardMain) {
                // サムネイルスライダー（2x2グリッド表示のため、グリッドレイアウトを使用）
                // Swiperは使用せず、クリックイベントでメインスライダーを制御
                const thumbSlides = propertyCardThumbs.querySelectorAll('.swiper-slide');
                const mainSwiper = new Swiper(propertyCardMain, {
                    spaceBetween: 10,
                    slidesPerView: 1,
                    loop: false,
                });

                // サムネイルクリックでメインスライダーを切り替え
                thumbSlides.forEach((slide, index) => {
                    slide.addEventListener('click', () => {
                        mainSwiper.slideTo(index);
                        // アクティブクラスを更新
                        thumbSlides.forEach(s => s.classList.remove('swiper-slide-thumb-active'));
                        slide.classList.add('swiper-slide-thumb-active');

                        // サムネイルを中央にスクロール
                        scrollThumbToCenter(slide, propertyCardThumbs);
                    });
                });

                // メインスライダーの変更時にサムネイルのアクティブ状態を更新
                mainSwiper.on('slideChange', function() {
                    const activeIndex = mainSwiper.activeIndex;
                    thumbSlides.forEach((slide, index) => {
                        if (index === activeIndex) {
                            slide.classList.add('swiper-slide-thumb-active');
                            // アクティブなサムネイルを中央にスクロール
                            scrollThumbToCenter(slide, propertyCardThumbs);
                        } else {
                            slide.classList.remove('swiper-slide-thumb-active');
                        }
                    });
                });

                // 初期状態で最初のサムネイルをアクティブにする
                if (thumbSlides.length > 0) {
                    thumbSlides[0].classList.add('swiper-slide-thumb-active');
                }
            }
        });
    }

    // 初期化（DOMContentLoaded後に実行）
    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', initPropertyCardSwiper);
    } else {
        initPropertyCardSwiper();
    }

});


//gsap
document.addEventListener("DOMContentLoaded", function(event) {
    const loaderLogo = document.querySelector('.js-loader-logo');
    const loader = document.querySelector('.js-loader');
    // オープニングアニメ === === ==
    if (loaderLogo && loader) {
        const opening = gsap.timeline();
        opening.fromTo(
            '.js-loader-logo', {
                clipPath: "inset(0% 100% 0% 0%)",
            }, {
                clipPath: "inset(0% 0% 0% 0%)",
                autoAlpha: 1,
                ease: Power2.easeOut,
                delay: 0.1,
                duration: 1.2,
            }
        );
        opening.fromTo(
            '.js-loader', {
                clipPath: "inset(0% 0% 0% 0%)",
            }, {
                clipPath: "inset(0% 0% 0% 100%)",
                delay: 0.15,
                duration: 1.2,
                ease: Power2.easeOut,
            }
        )
        opening.to(
            '.js-loader', {
                display: "none",
            },
        )
        window.addEventListener("load", function() {
            opening.play();
        });
    }


    //フェードイン
    const customPosition = $(window).width() < 768 ? 150 : 300;
    const startPosition = "top+=" + customPosition + " bottom";
    const fadeIns = gsap.utils.toArray('.js-fadeIn');
    fadeIns.forEach((fadeIn) => {
        gsap.fromTo(
            fadeIn, {
                y: 30,
                autoAlpha: 0,
            }, {
                y: 0,
                autoAlpha: 1,
                duration: 2,
                ease: Power2.easeOut,
                scrollTrigger: {
                    trigger: fadeIn,
                    start: startPosition,
                },
            }
        )
    });

    //スマホではスクロールして表示、PCではstaggerを使う
    const fadeIns2 = document.querySelectorAll('.js-fadeIn2');
    const fadeIn2Children = document.querySelectorAll('.js-fadeIn2-child');
    // ウィンドウの幅が767px以下かどうかをチェック
    let isMobile = window.matchMedia("(max-width: 767px)").matches;
    if (isMobile) {
        // Mobile (width <= 767px)
        fadeIn2Children.forEach((child) => {
            gsap.fromTo(
                child, {
                    autoAlpha: 0,
                    yPercent: 12,
                }, {
                    yPercent: 0,
                    autoAlpha: 1,
                    duration: 1.6,
                    ease: Power2.easeOut,
                    scrollTrigger: {
                        trigger: child,
                        start: startPosition,
                    }
                }
            );
        });
    } else {
        // Desktop (width > 767px)
        fadeIns2.forEach((fadeIn2) => {
            gsap.fromTo(
                fadeIn2.querySelectorAll('.js-fadeIn2-child'), {
                    autoAlpha: 0,
                    yPercent: 12,
                }, {
                    yPercent: 0,
                    autoAlpha: 1,
                    duration: 1.6,
                    ease: Power2.easeOut,
                    scrollTrigger: {
                        trigger: fadeIn2,
                        start: startPosition,
                    },
                    stagger: {
                        each: 0.4,
                    }
                }
            );
        });
    }
});

//iPhoneハック
if (navigator.userAgent.indexOf('iPhone') > 0) {
    let body = document.getElementsByTagName('body')[0];
    body.classList.add('iPhone');
}

if (navigator.userAgent.indexOf('Android') > 0) {
    let body = document.getElementsByTagName('html')[0];
    body.classList.add('Android');
}

//page-flow ページ切り替えタブ
$('.p-reform__tab button[role="tab"]').on('click', function(e) {
    e.preventDefault();

    // クリックされたタブの情報を取得
    const clickedTab = $(this);
    const panelId = clickedTab.attr('aria-controls');

    // すべてのタブの状態をリセット
    $('.p-reform__tab button[role="tab"]').each(function() {
        $(this).attr('aria-selected', 'false');
        $(this).attr('tabindex', '-1');
    });

    // クリックされたタブをアクティブに
    clickedTab.attr('aria-selected', 'true');
    clickedTab.attr('tabindex', '0');

    // すべてのパネルを非表示
    $('.p-reform__content [role="tabpanel"]').removeClass('js-show');

    // 対応するパネルを表示
    $('#' + panelId).addClass('js-show');

    return false;
});

// SNSバナーの追従機能（footer手前で止まる）
jQuery(function($) {
    const snsBanner = $('.p-sns-banner');
    if (snsBanner.length === 0) return;

    function updateSnsBannerPosition() {
        // 767px以下では処理しない（CSSで非表示になっている）
        if ($(window).width() <= 767) {
            return;
        }

        const scrollTop = $(window).scrollTop();
        const footer = $('footer');
        const bannerHeight = snsBanner.outerHeight();
        const bannerTop = 210; // 上部からの距離

        if (footer.length > 0) {
            const footerTop = footer.offset().top;
            const windowHeight = $(window).height();

            // footerの上端が画面内に入ったかチェック
            // バナーの下端がfooterの上端を超えないようにする
            if (scrollTop + bannerTop + bannerHeight > footerTop) {
                // footer手前で止まる（fixedポジションを維持し、topの値を調整）
                const stopTop = footerTop - scrollTop - bannerHeight;
                snsBanner.css({
                    'position': 'fixed',
                    'top': Math.max(bannerTop, stopTop) + 'px'
                });
            } else {
                // 通常の追従
                snsBanner.css({
                    'position': 'fixed',
                    'top': bannerTop + 'px'
                });
            }
        } else {
            // footerがない場合は通常の追従
            snsBanner.css({
                'position': 'fixed',
                'top': bannerTop + 'px'
            });
        }
    }

    // スクロール時に実行
    $(window).on('scroll', updateSnsBannerPosition);

    // リサイズ時にも実行
    $(window).on('resize', updateSnsBannerPosition);

    // 初期実行
    updateSnsBannerPosition();

    // ページ読み込み完了後にも実行
    $(window).on('load', updateSnsBannerPosition);

    /* ==========================
      SVGのhover時にキャラクター画像を表示
    ========================== */
    const areaWrapper = document.querySelector('.p-area__wrapper');
    if (areaWrapper) {
        // 各path要素と対応するコンテナアイテムのマッピング
        const areaMapping = {
            'iga': '--01',
            'tyuusei': '--02',
            'higasikisyu': '--03',
            'hokusei': '--04',
            'minamiise': '--05'
        };

        // 各path要素にhoverイベントを追加
        Object.keys(areaMapping).forEach(className => {
            const pathElements = areaWrapper.querySelectorAll(`.${className}`);
            pathElements.forEach(path => {
                path.addEventListener('mouseenter', function() {
                    const containerItem = areaWrapper.querySelector(`.p-area__container-items.${areaMapping[className]}`);
                    if (containerItem) {
                        const title = containerItem.querySelector('.p-area__container-ttl');
                        if (title) {
                            title.classList.add('js-show-character');
                        }
                    }
                });
                path.addEventListener('mouseleave', function() {
                    const containerItem = areaWrapper.querySelector(`.p-area__container-items.${areaMapping[className]}`);
                    if (containerItem) {
                        const title = containerItem.querySelector('.p-area__container-ttl');
                        if (title) {
                            title.classList.remove('js-show-character');
                        }
                    }
                });
            });
        });
    }

    /* ==========================
      アーカイブページのソート選択（Ajax）
    ========================== */
    $(document).ready(function() {
        const archiveSortSelect = $('#p-archive__sort-select');
        const archiveList = $('#p-archive-list');

        if (archiveSortSelect.length && archiveList.length) {
            archiveSortSelect.on('change', function() {
                const sortValue = $(this).val();

                // ローディング表示
                archiveList.html('<div class="p-archive__loading" style="text-align: center; padding: 40px;">読み込み中...</div>');

                // Ajaxリクエスト
                $.ajax({
                    url: ajaxurl, // WordPressのAjax URL
                    type: 'POST',
                    data: {
                        action: 'property_sort',
                        sort: sortValue
                    },
                    success: function(response) {
                        if (response.success) {
                            // HTMLを更新
                            archiveList.html(response.data.html);

                            // URLパラメータを更新（履歴に追加）
                            const url = new URL(window.location.href);
                            if (sortValue === 'all') {
                                url.searchParams.delete('sort');
                            } else {
                                url.searchParams.set('sort', sortValue);
                            }
                            window.history.pushState({}, '', url.toString());
                        } else {
                            archiveList.html('<p class="p-archive__no-results">エラーが発生しました。</p>');
                        }
                    },
                    error: function() {
                        archiveList.html('<p class="p-archive__no-results">エラーが発生しました。</p>');
                    }
                });
            });
        }
    });

    /* ==========================
      路線検索ページのひらがなフィルター
    ========================== */
    $(document).ready(function() {
        const hiraganaButtons = $('.p-route__hiragana-btn');

        if (hiraganaButtons.length) {
            hiraganaButtons.on('click', function(e) {
                e.preventDefault();

                const button = $(this);
                const hiragana = button.data('hiragana');
                const isActive = button.hasClass('is-active');

                // すべてのボタンからis-activeクラスを削除
                hiraganaButtons.removeClass('is-active');

                // URLパラメータを更新
                const url = new URL(window.location.href);

                if (isActive) {
                    // 既にアクティブな場合はフィルターを解除
                    url.searchParams.delete('hiragana');
                } else {
                    // 新しいフィルターを適用
                    url.searchParams.set('hiragana', hiragana);
                    button.addClass('is-active');
                }

                // ページをリロード
                window.location.href = url.toString();
            });
        }
    });



    // ページ読み込み時に実行
    initSearchToggle();

    // 動的に追加された要素にも対応（必要に応じて）
    $(document).on('click', '.p-search__toggle-btn', function(e) {
        e.preventDefault();
        e.stopPropagation();

        const targetId = $(this).attr('data-target');
        const targetContent = document.getElementById(targetId);
        const $button = $(this);

        if (targetContent) {
            const isActive = $button.hasClass('active');

            if (isActive) {
                // 閉じる
                $(targetContent).hide();
                $button.removeClass('active');
            } else {
                // 開く
                $(targetContent).show();
                $button.addClass('active');
            }
        }
    });

    /* ==========================
      地域選択トグルメニュー
    ========================== */
    function initRegionSelector() {
        // すべてのトグルヘッダーを取得
        const toggleHeaders = document.querySelectorAll('.p-search__toggle-header');

        // 各ヘッダーにクリックイベントリスナーを追加
        toggleHeaders.forEach(header => {
            header.addEventListener('click', () => {
                // 親要素（toggle-item）を取得
                const toggleItem = header.parentElement;

                // toggle-itemのclosedクラスをトグル
                toggleItem.classList.toggle('closed');

                // ボタンのテキストを更新
                const button = header.querySelector('.p-search__toggle-button');
                if (toggleItem.classList.contains('closed')) {
                    // 閉じる
                    button.textContent = '＋';
                    button.classList.remove('open');
                    button.classList.add('closed');
                } else {
                    // 開く
                    button.textContent = '－';
                    button.classList.remove('closed');
                    button.classList.add('open');
                }
            });
        });

        // チェックボックス関連の処理
        const selectAllCheckbox = document.getElementById('select-all-regions');
        const regionCheckboxes = document.querySelectorAll('.p-search__region-checkbox:not(#select-all-regions)');
        const selectedRegionName = document.getElementById('selected-region-name');
        const selectedRegionCount = document.getElementById('selected-region-count');
        const closeBtn = document.getElementById('region-close-btn');

        // 選択された地域の数を更新
        function updateSelectedCount() {
            const checkedBoxes = document.querySelectorAll('.p-search__region-checkbox:not(#select-all-regions):checked');
            const count = checkedBoxes.length;
            const countText = count.toString().padStart(3, '0') + '件';

            if (selectedRegionCount) {
                selectedRegionCount.textContent = countText;
            }

            // 選択された地域名を更新
            if (count > 0) {
                const firstChecked = checkedBoxes[0];
                const regionName = firstChecked.getAttribute('data-region-name') || '選択中';
                if (selectedRegionName) {
                    selectedRegionName.textContent = regionName;
                }
            } else {
                if (selectedRegionName) {
                    selectedRegionName.textContent = '地域を選択してください';
                }
            }
        }

        // 閉じるボタンのクリック
        if (closeBtn) {
            closeBtn.addEventListener('click', function(e) {
                e.preventDefault();
                e.stopPropagation();
                const toggleItem = closeBtn.closest('.p-search__toggle-item');
                if (toggleItem) {
                    const toggleContent = toggleItem.querySelector('.p-search__toggle-content');
                    if (toggleContent) {
                        toggleContent.classList.remove('is-active');
                    }
                    toggleItem.classList.add('closed');
                    const button = toggleItem.querySelector('.p-search__toggle-button');
                    if (button) {
                        button.textContent = '＋';
                        button.classList.remove('open');
                        button.classList.add('closed');
                    }
                }
            });
        }

        // すべて選択チェックボックス
        if (selectAllCheckbox) {
            selectAllCheckbox.addEventListener('change', function() {
                regionCheckboxes.forEach(checkbox => {
                    checkbox.checked = this.checked;
                });
                updateSelectedCount();
            });
        }

        // 個別チェックボックスの変更
        regionCheckboxes.forEach(checkbox => {
            checkbox.addEventListener('change', function() {
                // すべて選択の状態を更新
                const allChecked = Array.from(regionCheckboxes).every(cb => cb.checked);
                if (selectAllCheckbox) {
                    selectAllCheckbox.checked = allChecked;
                }
                updateSelectedCount();
            });
        });

        // 初期状態の更新
        updateSelectedCount();
    }

    // ページ読み込み時に実行
    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', initRegionSelector);
    } else {
        initRegionSelector();
    }



});

// トグル

document.addEventListener('DOMContentLoaded', () => {

    // すべてのdata-area-accordionを取得（複数のセクションに対応）
    const accords = document.querySelectorAll('[data-area-accordion]');
    if (!accords || accords.length === 0) return;

    // 各アコーディオンセクションを処理
    accords.forEach(accord => {
        const items = [...accord.querySelectorAll('[data-area-filter]')];

        // 初期状態：全て閉じる（ここ重要）
        items.forEach(item => {
            const panel = item.querySelector('[data-area-filter-panel]');
            const toggle = item.querySelector('[data-area-filter-toggle]');

            if (!panel || !toggle) return;

            // CSSで制御するため、displayは使わない
            toggle.setAttribute('aria-expanded', 'false');
            item.classList.remove('is-open');
            panel.setAttribute('aria-hidden', 'true');
        });

        const closeItem = (item) => {
            const panel = item.querySelector('[data-area-filter-panel]');
            const toggle = item.querySelector('[data-area-filter-toggle]');

            if (!panel || !toggle) return;

            // アニメーションのためにmax-heightを0に設定
            panel.style.maxHeight = panel.scrollHeight + 'px';
            panel.style.opacity = '1';

            // 次のフレームで0に変更（アニメーション開始）
            requestAnimationFrame(() => {
                requestAnimationFrame(() => {
                    panel.style.maxHeight = '0';
                    panel.style.opacity = '0';
                });
            });

            item.classList.remove('is-open');
            toggle.setAttribute('aria-expanded', 'false');
            panel.setAttribute('aria-hidden', 'true');
        };

        const openItem = (item) => {
            const panel = item.querySelector('[data-area-filter-panel]');
            const toggle = item.querySelector('[data-area-filter-toggle]');

            if (!panel || !toggle) return;

            // 実際の高さを取得してmax-heightを設定（よりスムーズなアニメーション）
            panel.style.maxHeight = '0';
            panel.style.opacity = '0';
            item.classList.add('is-open');
            toggle.setAttribute('aria-expanded', 'true');
            panel.setAttribute('aria-hidden', 'false');

            // 次のフレームで実際の高さを設定
            requestAnimationFrame(() => {
                const height = panel.scrollHeight;
                panel.style.maxHeight = height + 'px';
                panel.style.opacity = '1';
            });
        };

        items.forEach(item => {

            const toggle = item.querySelector('[data-area-filter-toggle]');
            const closeBtn = item.querySelector('[data-area-filter-close]');

            toggle.addEventListener('click', () => {

                const isOpen = item.classList.contains('is-open');

                // 同じアコーディオンセクション内の他は閉じる（アコーディオン）
                items.forEach(i => {
                    if (i !== item) closeItem(i);
                });

                isOpen ? closeItem(item) : openItem(item);
            });

            if (closeBtn) {
                closeBtn.addEventListener('click', () => closeItem(item));
            }

            // 「すべて選択」チェックボックスの処理
            const checkAll = item.querySelector('[data-area-filter-checkall]');
            if (checkAll) {
                const checkboxes = item.querySelectorAll('input[type="checkbox"]:not([data-area-filter-checkall])');

                checkAll.addEventListener('change', function() {
                    checkboxes.forEach(checkbox => {
                        checkbox.checked = this.checked;
                    });
                });

                // 個別チェックボックスの変更時に「すべて選択」の状態を更新
                checkboxes.forEach(checkbox => {
                    checkbox.addEventListener('change', function() {
                        const allChecked = Array.from(checkboxes).every(cb => cb.checked);
                        checkAll.checked = allChecked;
                    });
                });
            }

        });
    });

    // 検索条件の変更を監視して件数を更新
    const updateSearchResultCount = () => {
        const countElement = document.getElementById('search-result-count');
        if (!countElement) return;

        // AJAX用の設定が存在するか確認
        if (typeof searchAjax === 'undefined') {
            countElement.textContent = '0';
            return;
        }

        // すべての検索条件を取得
        const formData = new FormData();

        // チェックボックス
        const checkboxes = document.querySelectorAll('input[type="checkbox"]:checked');
        const checkboxGroups = {};
        checkboxes.forEach(cb => {
            if (cb.name && !cb.classList.contains('p-searchAreaFilter__checkall')) {
                if (cb.name.endsWith('[]')) {
                    const name = cb.name.replace('[]', '');
                    if (!checkboxGroups[name]) {
                        checkboxGroups[name] = [];
                    }
                    checkboxGroups[name].push(cb.value);
                } else {
                    formData.append(cb.name, cb.value);
                }
            }
        });
        // 配列のチェックボックスを追加（PHP側で配列として受け取れるように）
        Object.keys(checkboxGroups).forEach(name => {
            checkboxGroups[name].forEach(value => {
                formData.append(name + '[]', value);
            });
        });

        // ラジオボタン
        const radios = document.querySelectorAll('input[type="radio"]:checked');
        radios.forEach(radio => {
            if (radio.name) {
                formData.append(radio.name, radio.value);
            }
        });

        // セレクトボックス
        const selects = document.querySelectorAll('select');
        selects.forEach(select => {
            if (select.name && select.value !== '') {
                formData.append(select.name, select.value);
            }
        });

        // nonceを追加
        formData.append('action', 'get_property_count');
        formData.append('nonce', searchAjax.nonce);

        // AJAXリクエストを送信
        fetch(searchAjax.ajaxurl, {
                method: 'POST',
                body: formData,
            })
            .then(response => response.json())
            .then(data => {
                if (data.success && data.data && typeof data.data.count !== 'undefined') {
                    countElement.textContent = data.data.count.toLocaleString();
                } else {
                    countElement.textContent = '0';
                }
            })
            .catch(error => {
                console.error('Error fetching property count:', error);
                countElement.textContent = '0';
            });
    };

    // 検索条件の変更を監視
    document.addEventListener('change', (e) => {
        if (e.target.matches('input[type="checkbox"], input[type="radio"], select')) {
            updateSearchResultCount();
        }
    });

    // 初期表示時にも件数を更新
    updateSearchResultCount();

    // 検索フォーム送信時にすべての検索条件をhidden inputとして追加
    const searchForm = document.getElementById('search-form');
    if (searchForm) {
        searchForm.addEventListener('submit', function(e) {
            // hidden inputコンテナをクリア
            const hiddenContainer = document.getElementById('search-hidden-inputs');
            if (hiddenContainer) {
                hiddenContainer.innerHTML = '';
            }

            // チェックボックス（チェック済みのみ）
            const checkedBoxes = document.querySelectorAll('input[type="checkbox"]:checked');
            checkedBoxes.forEach(cb => {
                if (cb.name && !cb.classList.contains('p-searchAreaFilter__checkall')) {
                    const input = document.createElement('input');
                    input.type = 'hidden';
                    input.name = cb.name;
                    input.value = cb.value;
                    hiddenContainer.appendChild(input);
                }
            });

            // ラジオボタン（選択済みのもの、「指定しない」以外）
            const checkedRadios = document.querySelectorAll('input[type="radio"]:checked');
            checkedRadios.forEach(radio => {
                if (radio.name && radio.value !== '指定しない') {
                    const input = document.createElement('input');
                    input.type = 'hidden';
                    input.name = radio.name;
                    input.value = radio.value;
                    hiddenContainer.appendChild(input);
                }
            });

            // セレクトボックス（空でないもの）
            const selects = document.querySelectorAll('.p-search__container select');
            selects.forEach(select => {
                if (select.name && select.value !== '') {
                    const input = document.createElement('input');
                    input.type = 'hidden';
                    input.name = select.name;
                    input.value = select.value;
                    hiddenContainer.appendChild(input);
                }
            });
        });
    }

    // 路線フィルターの処理は route-filter.js に移動しました

});