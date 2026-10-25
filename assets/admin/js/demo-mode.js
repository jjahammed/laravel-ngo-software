(function ($) {
    'use strict';

    if (!window.DEMO_MODE) {
        return;
    }

    var popupMessage = window.DEMO_MODE_POPUP_MESSAGE || window.DEMO_MODE_MESSAGE || 'Demo mode is active. Changes are disabled.';
    var popupShown = false;

    function showDemoPopup(customMessage) {
        var message = customMessage || popupMessage;
        var $modal = $('#demoModeModal');

        if (!$modal.length) {
            alert(message);
            return;
        }

        $('#demoModeModalMessage').text(message);

        if (!popupShown) {
            popupShown = true;
            $modal.one('hidden.bs.modal', function () {
                popupShown = false;
            });
        }

        $modal.modal('show');
    }

    window.showDemoPopup = showDemoPopup;

    function isStrictDemoPage() {
        var path = window.location.pathname.toLowerCase();
        return path.indexOf('license-details') !== -1
            || path.indexOf('/updates') !== -1
            || path.indexOf('license-check') !== -1
            || $('[data-demo-page="license"], [data-demo-page="updates"]').length > 0;
    }

    function normalizeUrl(url) {
        if (!url) {
            return '';
        }

        try {
            if (url.indexOf('http') === 0) {
                return new URL(url).pathname.toLowerCase();
            }
        } catch (e) {
        }

        return String(url).split('?')[0].toLowerCase();
    }

    function isAdminUrl(url) {
        var path = normalizeUrl(url);
        return path.indexOf('/admin') === 0 || path.indexOf('admin/') === 0;
    }

    function isStrictBlockedUrl(url) {
        var path = normalizeUrl(url);

        return path.indexOf('create-backup') !== -1
            || path.indexOf('backup/download') !== -1
            || path.indexOf('updates/download') !== -1
            || path.indexOf('updates/install') !== -1
            || path.indexOf('license-check') !== -1
            || path.indexOf('license/sync') !== -1;
    }

    function isBlockedMutation(url, method) {
        method = (method || 'GET').toUpperCase();
        var path = normalizeUrl(url);

        if (path.indexOf('/admin/login') !== -1 || path.indexOf('/admin/forgot') !== -1) {
            return false;
        }

        if (method !== 'GET' && method !== 'HEAD' && method !== 'OPTIONS' && isAdminUrl(path)) {
            return true;
        }

        if (isStrictDemoPage() && isStrictBlockedUrl(path)) {
            return true;
        }

        return false;
    }

    function isNavigationLink(el) {
        var $el = $(el);
        var href = String($el.attr('href') || '');

        if (!href || href === '#' || href.indexOf('javascript:') === 0) {
            return false;
        }

        if ($el.attr('target') === '_blank') {
            return false;
        }

        if ($el.closest('.sidebar, .side-menu, .navigation, .navbar-nav, .header').length) {
            return true;
        }

        return href.indexOf('/admin') !== -1 && !isStrictBlockedUrl(href) && !$el.is('[data-demo-block="1"], [data-demo-strict-block="1"]');
    }

    function shouldBlockClick(el) {
        var $el = $(el);

        if ($el.closest('#demoModeModal').length) {
            return false;
        }

        if ($el.is('a') && isNavigationLink(el)) {
            return false;
        }

        if ($el.is('[data-demo-block="1"], [data-demo-strict-block="1"], .demo-mode-disabled')) {
            return true;
        }

        if ($el.is('.add-btn, .delete, #add-data, .addProductSubmit-btn, .btn-ok, .submit-btn, .action-btn-danger, button[type="submit"], input[type="submit"]')) {
            return true;
        }

        if (isStrictDemoPage() && $el.closest('[data-demo-page="license"], [data-demo-page="updates"], .cd-pro').length) {
            if ($el.is('button, .cd-btn, .cd-action, .cd-copy-btn, a.cd-btn, a.cd-action')) {
                return true;
            }

            if ($el.is('a') && isStrictBlockedUrl($el.attr('href'))) {
                return true;
            }
        }

        if ($el.is('a')) {
            var href = String($el.attr('href') || '');

            if ($el.hasClass('delete') || href.indexOf('delete') !== -1 || href.indexOf('destroy') !== -1 || href.indexOf('bulkdelete') !== -1) {
                return true;
            }
        }

        if ($el.is('.edit') && !$el.hasClass('delete')) {
            return false;
        }

        return false;
    }

    function markDestructiveLinks(root) {
        $(root).find('a[href*="/delete"], a[href*="/destroy"], a[href*="bulkdelete"], a[href*="bulk-delete"], a.delete').each(function () {
            var href = String($(this).attr('href') || '');

            if ($(this).hasClass('delete') || href.indexOf('delete') !== -1 || href.indexOf('destroy') !== -1) {
                $(this).attr('data-demo-block', '1').addClass('demo-mode-disabled');
            }
        });
    }

    function markStrictPageControls(root) {
        if (!isStrictDemoPage()) {
            return;
        }

        var $root = root ? $(root) : $(document);

        $root.find('[data-demo-page="license"], [data-demo-page="updates"], .cd-pro').find('button, .cd-btn, .cd-action, .cd-copy-btn, a.cd-action--primary').each(function () {
            var $el = $(this);

            if ($el.attr('target') === '_blank') {
                return;
            }

            $el.attr('data-demo-strict-block', '1').addClass('demo-mode-disabled');

            if ($el.is('button, input')) {
                $el.prop('disabled', true);
            }
        });

        $root.find('a[href*="license-check"], a[href*="backup/download"], a[href*="create-backup"]').each(function () {
            $(this).attr('data-demo-strict-block', '1').addClass('demo-mode-disabled');
        });
    }

    function disableActionControls(root) {
        var $root = root ? $(root) : $(document);

        $root.find('.add-btn, .delete, #add-data, .addProductSubmit-btn, .btn-ok, .submit-btn, .action-btn-danger, button[type="submit"], input[type="submit"]').each(function () {
            var $el = $(this);
            $el.addClass('demo-mode-disabled').attr('data-demo-block', '1');

            if ($el.is('button, input')) {
                $el.prop('disabled', true);
            }
        });

        markDestructiveLinks($root);
        markStrictPageControls($root);
    }

    function makeFormsReadOnly(root) {
        var $root = root ? $(root) : $(document);

        $root.find('form').each(function () {
            var $form = $(this);

            if ($form.attr('id') === 'loginform' || String($form.attr('action') || '').indexOf('/admin/login') !== -1) {
                return;
            }

            $form.attr('data-demo-readonly', '1');
            $form.find('input:not([type="hidden"]), textarea').prop('readonly', true);
            $form.find('select').prop('disabled', true);

            $form.on('submit.demoMode', function (event) {
                event.preventDefault();
                event.stopImmediatePropagation();
                showDemoPopup();
                return false;
            });
        });
    }

    function wrapFetchApi() {
        if (!window.fetch || window.__demoModeFetchWrapped) {
            return;
        }

        window.__demoModeFetchWrapped = true;
        var originalFetch = window.fetch.bind(window);

        window.fetch = function (url, options) {
            options = options || {};
            var method = (options.method || 'GET').toUpperCase();
            var urlStr = typeof url === 'string' ? url : (url && url.url ? url.url : '');

            if (isBlockedMutation(urlStr, method)) {
                showDemoPopup();
                return Promise.reject(new Error('Demo mode blocked'));
            }

            return originalFetch(url, options);
        };
    }

    function blockAjaxMutations() {
        $(document).ajaxSend(function (event, jqXHR, settings) {
            var type = (settings.type || 'GET').toUpperCase();
            var url = settings.url || '';

            if (!isBlockedMutation(url, type)) {
                return;
            }

            jqXHR.abort();
            showDemoPopup();
        });
    }

    function applyDemoRestrictions(root) {
        disableActionControls(root);
        makeFormsReadOnly(root);
    }

    $(function () {
        $('body').addClass('demo-mode-active');
        applyDemoRestrictions(document);
        wrapFetchApi();
        blockAjaxMutations();

        $(document).on('click', '[data-demo-block="1"], [data-demo-strict-block="1"], .demo-mode-disabled', function (event) {
            event.preventDefault();
            event.stopImmediatePropagation();
            showDemoPopup();
            return false;
        });

        $(document).on('click', 'button, input[type="submit"], input[type="button"], a', function (event) {
            if (shouldBlockClick(this)) {
                event.preventDefault();
                event.stopImmediatePropagation();
                showDemoPopup();
                return false;
            }
        });

        var observerTarget = document.body;

        if (window.MutationObserver && observerTarget) {
            var observer = new MutationObserver(function (mutations) {
                mutations.forEach(function (mutation) {
                    mutation.addedNodes.forEach(function (node) {
                        if (node.nodeType === 1) {
                            applyDemoRestrictions(node);
                        }
                    });
                });
            });

            observer.observe(observerTarget, { childList: true, subtree: true });
        }

        $(document).ajaxComplete(function () {
            applyDemoRestrictions(document.getElementById('modal1') || document);
        });
    });
}(jQuery));
