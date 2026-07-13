/**
 * 路線・小学校区フィルター用のJavaScript
 * タブ切り替え、ひらがなフィルタ、地域セレクト
 */
(function () {
    'use strict';

    function initRouteFilter() {
        var root = document.querySelector('.p-route');
        if (!root) {
            if (document.readyState === 'loading') {
                document.addEventListener('DOMContentLoaded', initRouteFilter);
            }
            return;
        }

        var tabBtns = root.querySelectorAll('.p-route__tab-btn');
        var tabContents = root.querySelectorAll('.p-route__tab-content');

        // ----- タブ切り替え -----
        if (tabBtns.length && tabContents.length) {
            tabBtns.forEach(function (tabBtn) {
                tabBtn.addEventListener('click', function (e) {
                    e.preventDefault();
                    e.stopPropagation();

                    var targetTab = tabBtn.getAttribute('data-tab');

                    tabBtns.forEach(function (btn) {
                        btn.classList.remove('is-active');
                    });
                    tabBtn.classList.add('is-active');

                    tabContents.forEach(function (content) {
                        if (content.getAttribute('data-tab-content') === targetTab) {
                            content.style.display = '';
                            resetTabContent(content);
                        } else {
                            content.style.display = 'none';
                        }
                    });
                });
            });
        }

        // ----- リセット -----
        function resetTabContent(content) {
            var hiraganaBtns = content.querySelectorAll('.p-route__hiragana-btn');
            hiraganaBtns.forEach(function (btn) {
                btn.classList.remove('is-active');
            });

            var regionSelect = content.querySelector('.p-route__region-select');
            if (regionSelect) regionSelect.value = '';

            var currentTab = content.getAttribute('data-tab-content');
            if (currentTab === 'school') {
                resetSchoolTab(content);
            } else {
                resetFlatList(content);
            }
        }

        function resetFlatList(container) {
            var items = container.querySelectorAll('.p-route__item');
            items.forEach(function (item, index) {
                item.style.display = index < 5 ? '' : 'none';
            });
            removeNoResults(container);
        }

        function resetSchoolTab(container) {
            var defaultBlock = container.querySelector('.p-route__school-default');
            var regionBlocks = container.querySelectorAll('.p-route__school-region');

            if (defaultBlock) {
                defaultBlock.style.display = '';
                var items = defaultBlock.querySelectorAll('.p-route__item');
                items.forEach(function (item, index) {
                    item.style.display = index < 5 ? '' : 'none';
                });
            }

            regionBlocks.forEach(function (block) {
                block.style.display = 'none';
            });

            removeNoResults(container);
        }

        function removeNoResults(container) {
            var msgs = container.querySelectorAll('.p-route__no-results--js');
            msgs.forEach(function (msg) {
                msg.remove();
            });
        }

        function showNoResults(container, text) {
            removeNoResults(container);
            var listEl = container.querySelector('.p-route__list');
            if (!listEl) return;
            var msg = document.createElement('p');
            msg.className = 'p-route__no-results p-route__no-results--js';
            msg.textContent = text;
            listEl.appendChild(msg);
        }

        // ----- ひらがなフィルタ（路線 & 小学校区デフォルト共通） -----
        function filterByHiragana(hiragana, container) {
            var currentTab = container.getAttribute('data-tab-content');

            if (currentTab === 'school') {
                var regionSelect = container.querySelector('.p-route__region-select');
                if (regionSelect) regionSelect.value = '';

                var defaultBlock = container.querySelector('.p-route__school-default');
                var regionBlocks = container.querySelectorAll('.p-route__school-region');
                if (defaultBlock) defaultBlock.style.display = '';
                regionBlocks.forEach(function (b) { b.style.display = 'none'; });

                if (!defaultBlock) return;
                var items = defaultBlock.querySelectorAll('.p-route__item');
                filterItemsByHiragana(items, hiragana);
            } else {
                var routeRegionSelect = container.querySelector('.p-route__region-select');
                if (routeRegionSelect) routeRegionSelect.value = '';

                var routeItems = container.querySelectorAll('.p-route__item');
                filterItemsByHiragana(routeItems, hiragana);
            }

            updateNoResultsForHiragana(container, currentTab);
        }

        function filterItemsByHiragana(items, hiragana) {
            if (!hiragana || hiragana === 'all') {
                items.forEach(function (item) {
                    item.style.display = '';
                });
            } else {
                items.forEach(function (item) {
                    var row = item.getAttribute('data-hiragana-row');
                    item.style.display = row === hiragana ? '' : 'none';
                });
            }
        }

        function updateNoResultsForHiragana(container, tab) {
            var visibleCount = 0;
            var scope;
            if (tab === 'school') {
                scope = container.querySelector('.p-route__school-default');
            } else {
                scope = container;
            }
            if (!scope) return;
            scope.querySelectorAll('.p-route__item').forEach(function (item) {
                if (item.style.display !== 'none') visibleCount++;
            });

            removeNoResults(container);
            if (visibleCount === 0) {
                var text = tab === 'school' ? '該当する小学校区がありません。' : '該当する路線がありません。';
                showNoResults(container, text);
            }
        }

        // ----- 路線タブ 地域セレクト -----
        function handleRouteRegionChange(container) {
            var select = container.querySelector('.p-route__region-select');
            if (!select) return;

            select.addEventListener('change', function (e) {
                e.preventDefault();
                e.stopPropagation();

                var selected = this.value;
                var items = container.querySelectorAll('.p-route__item');
                var visibleCount = 0;

                container.querySelectorAll('.p-route__hiragana-btn').forEach(function (btn) {
                    btn.classList.remove('is-active');
                });

                if (!selected) {
                    items.forEach(function (item, index) {
                        item.style.display = index < 5 ? '' : 'none';
                        if (index < 5) visibleCount++;
                    });
                } else {
                    items.forEach(function (item) {
                        var slug = item.getAttribute('data-region-slug');
                        if (slug === selected) {
                            item.style.display = '';
                            visibleCount++;
                        } else {
                            item.style.display = 'none';
                        }
                    });
                }

                removeNoResults(container);
                if (visibleCount === 0) {
                    showNoResults(container, '該当する路線がありません。');
                }

                return false;
            }, true);
        }

        // ----- 小学校区タブ 地域セレクト -----
        function handleSchoolRegionChange(container) {
            var select = container.querySelector('.p-route__region-select');
            if (!select) return;

            select.addEventListener('change', function (e) {
                e.preventDefault();
                e.stopPropagation();

                var selected = this.value;
                var defaultBlock = container.querySelector('.p-route__school-default');
                var regionBlocks = container.querySelectorAll('.p-route__school-region');

                var hiraganaBtns = container.querySelectorAll('.p-route__hiragana-btn');
                hiraganaBtns.forEach(function (btn) {
                    btn.classList.remove('is-active');
                });

                removeNoResults(container);

                if (!selected) {
                    if (defaultBlock) {
                        defaultBlock.style.display = '';
                        var items = defaultBlock.querySelectorAll('.p-route__item');
                        items.forEach(function (item, index) {
                            item.style.display = index < 5 ? '' : 'none';
                        });
                    }
                    regionBlocks.forEach(function (block) {
                        block.style.display = 'none';
                    });
                } else {
                    if (defaultBlock) defaultBlock.style.display = 'none';
                    regionBlocks.forEach(function (block) {
                        if (block.getAttribute('data-school-region') === selected) {
                            block.style.display = '';
                        } else {
                            block.style.display = 'none';
                        }
                    });
                }

                return false;
            }, true);
        }

        // ----- 各タブを初期化 -----
        tabContents.forEach(function (tabContent) {
            var btns = tabContent.querySelectorAll('.p-route__hiragana-btn');
            var currentTab = tabContent.getAttribute('data-tab-content');

            var allForms = tabContent.querySelectorAll('form');
            allForms.forEach(function (form) {
                form.addEventListener('submit', function (e) {
                    e.preventDefault();
                    e.stopPropagation();
                    return false;
                }, true);
            });

            btns.forEach(function (btn) {
                btn.type = 'button';
                btn.addEventListener('click', function (e) {
                    e.preventDefault();
                    e.stopPropagation();
                    e.stopImmediatePropagation();

                    var hiragana = btn.getAttribute('data-hiragana');

                    btns.forEach(function (b) {
                        b.classList.remove('is-active');
                    });
                    btn.classList.add('is-active');

                    if (hiragana) {
                        filterByHiragana(hiragana, tabContent);
                    }
                    return false;
                }, true);

                btn.addEventListener('click', function (e) {
                    e.preventDefault();
                    e.stopPropagation();
                    return false;
                }, false);
            });

            if (currentTab === 'route') {
                handleRouteRegionChange(tabContent);
            } else if (currentTab === 'school') {
                handleSchoolRegionChange(tabContent);
            }
        });

        handleScrollHash();
    }

    // front-page.phpからの遷移用: #js-scroll / #js-scroll-school を検知して
    // スクロール（必要ならschoolタブ起動）後にURLからハッシュを除去する
    function handleScrollHash() {
        var hash = window.location.hash;
        if (hash !== '#js-scroll' && hash !== '#js-scroll-school') return;

        var target = document.getElementById('js-scroll');
        if (!target) return;

        if (hash === '#js-scroll-school') {
            var schoolBtn = document.querySelector('.p-route__tab-btn[data-tab="school"]');
            if (schoolBtn) schoolBtn.click();
            target.scrollIntoView();
        }
        // #js-scrollはブラウザがネイティブにスクロール済みなのでハッシュ削除のみ

        history.replaceState(null, '', location.pathname + location.search);
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', initRouteFilter);
    } else {
        initRouteFilter();
    }
})();
