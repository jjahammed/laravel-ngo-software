(function () {
    var STORAGE_UUID_KEY = 'webpush_subscriber_uuid';
    var STORAGE_SUBSCRIBED_KEY = 'webpush_subscribed';
    var STORAGE_BLOCKED_KEY = 'webpush_blocked';
    var STORAGE_DISMISSED_KEY = 'webpush_prompt_dismissed_at';
    var STORAGE_VAPID_KEY = 'webpush_vapid_public_key';
    var STORAGE_WELCOME_SHOWN_KEY = 'webpush_welcome_shown';
    var PROMPT_DELAY_MS = 1800;
    var PROMPT_RESURFACE_MS = 7 * 24 * 60 * 60 * 1000;
    var ANIM_MS = 320;

    var promptEl = null;
    var backdropEl = null;
    var newsEl = null;
    var manageEl = null;
    var bellEl = null;
    var rootEl = null;
    var configData = null;
    var newsPopupUrl = '';

    function getCsrfToken() {
        var meta = document.querySelector('meta[name="csrf-token"]');
        return meta ? meta.getAttribute('content') : '';
    }

    function postJson(url, payload) {
        return fetch(url, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json',
                'X-CSRF-TOKEN': getCsrfToken(),
                'X-Requested-With': 'XMLHttpRequest',
            },
            body: JSON.stringify(payload),
        }).then(function (response) {
            return response.json().then(function (data) {
                if (!response.ok) {
                    throw new Error(data.message || 'Request failed');
                }
                return data;
            });
        });
    }

    function getContentEncoding() {
        if (window.PushManager && typeof PushManager.supportedContentEncodings !== 'undefined') {
            return PushManager.supportedContentEncodings.length
                ? PushManager.supportedContentEncodings[0]
                : 'aes128gcm';
        }

        return 'aes128gcm';
    }

    function syncSubscriptionToServer(subscriberUuid, subscription) {
        var json = subscription.toJSON();

        return postJson(window.webPushRoutes.subscribe, {
            subscriber_uuid: subscriberUuid,
            endpoint: json.endpoint,
            keys: json.keys,
            contentEncoding: getContentEncoding(),
        });
    }

    function registerServiceWorker() {
        return navigator.serviceWorker.register('/sw.js', { scope: '/', updateViaCache: 'none' }).then(function (registration) {
            if (registration.waiting) {
                registration.waiting.postMessage({ type: 'SKIP_WAITING' });
            }

            return registration.update().catch(function () {
                return registration;
            }).then(function () {
                return navigator.serviceWorker.ready;
            });
        });
    }

    function clearBrowserSubscription(registration) {
        if (!registration) {
            return Promise.resolve(null);
        }

        return registration.pushManager.getSubscription().then(function (subscription) {
            if (!subscription) {
                return null;
            }

            return subscription.unsubscribe().then(function () {
                return subscription;
            });
        });
    }

    function vapidKeyChanged() {
        var saved = localStorage.getItem(STORAGE_VAPID_KEY) || '';
        var current = (configData && configData.vapid_public_key) ? configData.vapid_public_key : '';

        return saved !== '' && current !== '' && saved !== current;
    }

    function rememberVapidKey() {
        if (configData && configData.vapid_public_key) {
            localStorage.setItem(STORAGE_VAPID_KEY, configData.vapid_public_key);
        }
    }

    function urlBase64ToUint8Array(base64String) {
        var padding = '='.repeat((4 - (base64String.length % 4)) % 4);
        var base64 = (base64String + padding).replace(/-/g, '+').replace(/_/g, '/');
        var rawData = window.atob(base64);
        var outputArray = new Uint8Array(rawData.length);

        for (var i = 0; i < rawData.length; ++i) {
            outputArray[i] = rawData.charCodeAt(i);
        }

        return outputArray;
    }

    function hasBrowserPermission() {
        return typeof Notification !== 'undefined' && Notification.permission === 'granted';
    }

    function isSubscribed() {
        return localStorage.getItem(STORAGE_SUBSCRIBED_KEY) === '1';
    }

    function getPushSubscription() {
        if (!('serviceWorker' in navigator)) {
            return Promise.resolve(null);
        }

        return navigator.serviceWorker.ready.then(function (registration) {
            return registration.pushManager.getSubscription();
        }).catch(function () {
            return null;
        });
    }

    function hideManagePopup() {
        if (!manageEl) {
            return;
        }

        manageEl.classList.remove('is-visible');

        if (backdropEl && (!promptEl || !promptEl.classList.contains('is-visible')) && (!newsEl || newsEl.hidden || !newsEl.classList.contains('is-visible'))) {
            backdropEl.classList.remove('is-visible');
            document.body.classList.remove('wp-push-open');

            window.setTimeout(function () {
                if (backdropEl && (!promptEl || !promptEl.classList.contains('is-visible')) && (!newsEl || newsEl.hidden) && (!manageEl || manageEl.hidden)) {
                    backdropEl.hidden = true;
                }
            }, ANIM_MS);
        }

        window.setTimeout(function () {
            if (manageEl) {
                manageEl.hidden = true;
            }
        }, ANIM_MS);
    }

    function showManagePopup() {
        if (!manageEl) {
            return;
        }

        hidePrompt();
        hideNewsPopup();

        if (backdropEl) {
            backdropEl.hidden = false;
        }

        manageEl.hidden = false;
        document.body.classList.add('wp-push-open');

        window.requestAnimationFrame(function () {
            if (backdropEl) {
                backdropEl.classList.add('is-visible');
            }
            manageEl.classList.add('is-visible');
        });
    }

    function hideNewsPopup() {
        if (newsEl) {
            newsEl.classList.remove('is-visible');
        }

        if (backdropEl && (!promptEl || !promptEl.classList.contains('is-visible'))) {
            backdropEl.classList.remove('is-visible');
            document.body.classList.remove('wp-push-open');

            window.setTimeout(function () {
                if (backdropEl && (!promptEl || !promptEl.classList.contains('is-visible')) && (!newsEl || newsEl.hidden)) {
                    backdropEl.hidden = true;
                }
            }, ANIM_MS);
        }

        window.setTimeout(function () {
            if (newsEl) {
                newsEl.hidden = true;
            }
            newsPopupUrl = '';
        }, ANIM_MS);
    }

    function isPostNewsImage(url) {
        if (!url || typeof url !== 'string') {
            return false;
        }

        if (configData && configData.site_logo && url === configData.site_logo) {
            return false;
        }

        return url.indexOf('/assets/images/post/') !== -1
            || url.indexOf('prothomalo.com') !== -1
            || url.indexOf('media.') !== -1;
    }

    function showNewsPopup(title, body, url, image) {
        if (!newsEl) {
            return;
        }

        newsPopupUrl = url || '';

        var titleEl = document.getElementById('wpNewsTitle');
        var descEl = document.getElementById('wpNewsDesc');
        var iconWrap = document.getElementById('wpNewsIcon');
        var thumbEl = newsEl.querySelector('.wp-perm__thumb');
        var headline = body || '';

        if (!headline && title) {
            headline = title.replace(/^[^:]+:\s*/, '').trim() || title;
        }

        if (!headline) {
            headline = 'নতুন নিউজ';
        }

        var siteNameEl = newsEl.querySelector('.wp-perm__site');
        if (siteNameEl && headline === siteNameEl.textContent.trim()) {
            headline = 'নতুন নিউজ প্রকাশ হয়েছে';
        }

        if (titleEl) {
            titleEl.textContent = headline;
        }

        if (descEl) {
            descEl.textContent = '';
            descEl.hidden = true;
        }

        if (iconWrap && thumbEl) {
            if (isPostNewsImage(image)) {
                thumbEl.src = image;
                thumbEl.hidden = false;
                iconWrap.classList.add('has-thumb');
            } else {
                thumbEl.hidden = true;
                thumbEl.removeAttribute('src');
                iconWrap.classList.remove('has-thumb');
            }
        }

        hidePrompt();
        hideManagePopup();

        if (backdropEl) {
            backdropEl.hidden = false;
        }

        newsEl.hidden = false;
        document.body.classList.add('wp-push-open');

        window.requestAnimationFrame(function () {
            if (backdropEl) {
                backdropEl.classList.add('is-visible');
            }
            newsEl.classList.add('is-visible');
        });

        window.clearTimeout(showNewsPopup._timer);
        showNewsPopup._timer = window.setTimeout(hideNewsPopup, 15000);
    }

    function showOnPageToast(title, body, url, image) {
        showNewsPopup(title, body, url, image);
    }

    function showLocalTestNotification(title, body) {
        if (!hasBrowserPermission()) {
            return Promise.reject(new Error('Browser notification permission নেই।'));
        }

        title = title || 'নোটিফিকেশন চালু!';
        body = body || 'এই alert দেখলে Windows notification কাজ করছে।';

        showNewsPopup(
            'নোটিফিকেশন চালু!',
            'Subscribe সফল — নতুন নিউজ এলে popup দেখাবে।',
            ''
        );

        try {
            var notification = new Notification(title, {
                body: body,
                icon: (configData && configData.site_logo) ? configData.site_logo : undefined,
                tag: 'webpush-local-test',
            });

            notification.onclick = function () {
                window.focus();
                notification.close();
            };

            return Promise.resolve(notification);
        } catch (error) {
            return Promise.reject(new Error('Windows/Chrome notification বন্ধ আছে। Settings → System → Notifications → Google Chrome → On করুন।'));
        }
    }

    function isBlocked() {
        return localStorage.getItem(STORAGE_BLOCKED_KEY) === '1';
    }

    function updateBellUi() {
        if (!bellEl) {
            return;
        }

        var subscribed = isSubscribed();
        bellEl.classList.toggle('is-active', subscribed);
        bellEl.setAttribute('aria-pressed', subscribed ? 'true' : 'false');
        bellEl.setAttribute('title', subscribed ? 'নোটিফিকেশন চালু — বন্ধ করতে ক্লিক করুন' : 'নোটিফিকেশন চালু করুন');
    }

    function setSubscribedState(subscribed) {
        localStorage.setItem(STORAGE_SUBSCRIBED_KEY, subscribed ? '1' : '0');

        if (subscribed) {
            localStorage.removeItem(STORAGE_BLOCKED_KEY);
            localStorage.removeItem(STORAGE_DISMISSED_KEY);
            if (rootEl) {
                rootEl.classList.remove('is-blocked');
            }
        }

        updateBellUi();
    }

    function refreshSubscriptionSilently() {
        if (!configData || !configData.enabled || !configData.vapid_public_key) {
            return Promise.resolve(null);
        }

        if (!hasBrowserPermission()) {
            if (!localStorage.getItem(STORAGE_SUBSCRIBED_KEY)) {
                setSubscribedState(false);
            }
            return Promise.resolve(null);
        }

        hidePrompt();
        setSubscribedState(true);

        return getPushSubscription().then(function (subscription) {
            if (!subscription) {
                return subscribeUser({ silent: true });
            }

            return ensureSubscriberUuid().then(function (subscriberUuid) {
                return syncSubscriptionToServer(subscriberUuid, subscription).then(function () {
                    rememberVapidKey();
                    setSubscribedState(true);
                    return subscription;
                });
            });
        }).catch(function () {
            return getPushSubscription().then(function (subscription) {
                if (subscription) {
                    setSubscribedState(true);
                    return null;
                }

                setSubscribedState(false);
                return null;
            });
        });
    }

    function hidePrompt() {
        if (promptEl) {
            promptEl.classList.remove('is-visible');
        }

        if (backdropEl) {
            backdropEl.classList.remove('is-visible');
        }

        document.body.classList.remove('wp-push-open');

        window.setTimeout(function () {
            if (promptEl) {
                promptEl.hidden = true;
            }
            if (backdropEl) {
                backdropEl.hidden = true;
            }
        }, ANIM_MS);
    }

    function showPrompt() {
        if (!promptEl || isBlocked()) {
            return;
        }

        if (hasBrowserPermission()) {
            refreshSubscriptionSilently();
            return;
        }

        if (isSubscribed()) {
            return;
        }

        if (!configData || !configData.enabled || !configData.vapid_public_key) {
            return;
        }

        if (backdropEl) {
            backdropEl.hidden = false;
        }

        promptEl.hidden = false;
        document.body.classList.add('wp-push-open');

        window.requestAnimationFrame(function () {
            if (backdropEl) {
                backdropEl.classList.add('is-visible');
            }
            promptEl.classList.add('is-visible');
        });
    }

    function dismissPrompt() {
        localStorage.setItem(STORAGE_DISMISSED_KEY, String(Date.now()));
        hidePrompt();
    }

    function blockPrompt() {
        localStorage.setItem(STORAGE_BLOCKED_KEY, '1');
        if (rootEl) {
            rootEl.classList.add('is-blocked');
        }
        hidePrompt();
    }

    function shouldAutoShowPrompt() {
        if (isBlocked() || hasBrowserPermission()) {
            return false;
        }

        if (localStorage.getItem(STORAGE_SUBSCRIBED_KEY) === '1') {
            return false;
        }

        var dismissedAt = parseInt(localStorage.getItem(STORAGE_DISMISSED_KEY) || '0', 10);

        if (!dismissedAt) {
            return true;
        }

        return (Date.now() - dismissedAt) > PROMPT_RESURFACE_MS;
    }

    function ensureSubscriberUuid() {
        var existing = localStorage.getItem(STORAGE_UUID_KEY);

        if (existing) {
            return Promise.resolve(existing);
        }

        return postJson(window.webPushRoutes.register, {}).then(function (data) {
            localStorage.setItem(STORAGE_UUID_KEY, data.subscriber_uuid);
            return data.subscriber_uuid;
        });
    }

    function subscribeUser(options) {
        options = options || {};
        var silent = options.silent === true;

        if (!configData || !configData.enabled || !configData.vapid_public_key) {
            return Promise.reject(new Error('Web push configured নেই।'));
        }

        if (!('serviceWorker' in navigator) || !('PushManager' in window)) {
            return Promise.reject(new Error('এই ব্রাউজার push notification সাপোর্ট করে না।'));
        }

        if (Notification.permission !== 'granted') {
            return Promise.reject(new Error('নোটিফিকেশন অনুমতি দেওয়া হয়নি।'));
        }

        return ensureSubscriberUuid().then(function (subscriberUuid) {
            return registerServiceWorker().then(function (registration) {
                var resetSubscription = vapidKeyChanged();

                return (resetSubscription ? clearBrowserSubscription(registration) : Promise.resolve(null))
                    .then(function () {
                        return registration.pushManager.getSubscription();
                    })
                    .then(function (existingSubscription) {
                        if (existingSubscription && !resetSubscription) {
                            return existingSubscription;
                        }

                        return registration.pushManager.subscribe({
                            userVisibleOnly: true,
                            applicationServerKey: urlBase64ToUint8Array(configData.vapid_public_key),
                        });
                    })
                    .then(function (subscription) {
                        return syncSubscriptionToServer(subscriberUuid, subscription).then(function () {
                            rememberVapidKey();
                            setSubscribedState(true);
                            hidePrompt();

                            if (silent || localStorage.getItem(STORAGE_WELCOME_SHOWN_KEY) === '1') {
                                return subscription;
                            }

                            localStorage.setItem(STORAGE_WELCOME_SHOWN_KEY, '1');

                            return showLocalTestNotification(
                                'নোটিফিকেশন চালু!',
                                'Subscribe সফল — নতুন নিউজ এলে popup দেখাবে।'
                            ).then(function () {
                                return subscription;
                            });
                        });
                    });
            });
        });
    }

    function unsubscribeUser() {
        return ensureSubscriberUuid().then(function (subscriberUuid) {
            return navigator.serviceWorker.getRegistration('/').then(function (registration) {
                if (!registration) {
                    setSubscribedState(false);
                    return null;
                }

                return registration.pushManager.getSubscription().then(function (subscription) {
                    if (!subscription) {
                        setSubscribedState(false);
                        return null;
                    }

                    return postJson(window.webPushRoutes.unsubscribe, {
                        subscriber_uuid: subscriberUuid,
                        endpoint: subscription.endpoint,
                    }).then(function () {
                        return subscription.unsubscribe();
                    }).then(function () {
                        setSubscribedState(false);
                        localStorage.removeItem(STORAGE_VAPID_KEY);
                        localStorage.removeItem(STORAGE_WELCOME_SHOWN_KEY);
                    });
                });
            });
        });
    }

    function requestSubscription() {
        if (Notification.permission === 'granted') {
            setSubscribedState(true);
            hidePrompt();
            return subscribeUser();
        }

        if (Notification.permission === 'denied') {
            alert('Browser settings থেকে notification Allow করুন।');
            return Promise.reject(new Error('Permission denied'));
        }

        return Notification.requestPermission().then(function (permission) {
            if (permission !== 'granted') {
                blockPrompt();
                throw new Error('নোটিফিকেশন অনুমতি দেওয়া হয়নি।');
            }

            setSubscribedState(true);
            hidePrompt();

            return subscribeUser();
        });
    }

    function handleBellClick() {
        if (isSubscribed()) {
            showManagePopup();
            return;
        }

        if (isBlocked()) {
            localStorage.removeItem(STORAGE_BLOCKED_KEY);
            if (rootEl) {
                rootEl.classList.remove('is-blocked');
            }
        }

        showPrompt();
    }

    function bindEvents() {
        if (bellEl) {
            bellEl.addEventListener('click', function (event) {
                event.preventDefault();
                event.stopPropagation();
                handleBellClick();
            });
        }

        if (backdropEl) {
            backdropEl.addEventListener('click', function () {
                if (manageEl && manageEl.classList.contains('is-visible')) {
                    hideManagePopup();
                    return;
                }

                if (newsEl && newsEl.classList.contains('is-visible')) {
                    hideNewsPopup();
                    return;
                }

                dismissPrompt();
            });
        }

        document.querySelectorAll('[data-webpush-allow]').forEach(function (button) {
            button.addEventListener('click', function (event) {
                event.preventDefault();
                requestSubscription().catch(function (error) {
                    if (error && error.message) {
                        alert(error.message);
                    }
                });
            });
        });

        document.querySelectorAll('[data-webpush-block]').forEach(function (button) {
            button.addEventListener('click', function (event) {
                event.preventDefault();
                blockPrompt();
            });
        });

        document.querySelectorAll('[data-webpush-dismiss]').forEach(function (button) {
            button.addEventListener('click', function (event) {
                event.preventDefault();
                dismissPrompt();
            });
        });

        document.querySelectorAll('[data-webpush-news-close]').forEach(function (button) {
            button.addEventListener('click', function (event) {
                event.preventDefault();
                hideNewsPopup();
            });
        });

        document.querySelectorAll('[data-webpush-manage-close]').forEach(function (button) {
            button.addEventListener('click', function (event) {
                event.preventDefault();
                hideManagePopup();
            });
        });

        document.querySelectorAll('[data-webpush-unsubscribe]').forEach(function (button) {
            button.addEventListener('click', function (event) {
                event.preventDefault();
                hideManagePopup();
                unsubscribeUser().catch(function (error) {
                    alert(error.message || 'আনসাবস্ক্রাইব ব্যর্থ হয়েছে।');
                });
            });
        });

        document.querySelectorAll('[data-webpush-news-read]').forEach(function (button) {
            button.addEventListener('click', function (event) {
                event.preventDefault();
                var target = newsPopupUrl;
                hideNewsPopup();
                if (target) {
                    window.location.href = target;
                }
            });
        });

        document.addEventListener('keydown', function (event) {
            if (event.key !== 'Escape') {
                return;
            }

            if (manageEl && manageEl.classList.contains('is-visible')) {
                hideManagePopup();
                return;
            }

            if (newsEl && newsEl.classList.contains('is-visible')) {
                hideNewsPopup();
                return;
            }

            if (promptEl && promptEl.classList.contains('is-visible')) {
                dismissPrompt();
            }
        });
    }

    function initWebPush(config) {
        configData = config || window.webPushConfig || {};
        promptEl = document.getElementById('webpush-permission');
        backdropEl = document.getElementById('webpush-backdrop');
        newsEl = document.getElementById('webpush-news');
        manageEl = document.getElementById('webpush-manage');
        bellEl = document.getElementById('webpush-bell');
        rootEl = document.getElementById('webpush-root');

        if (!rootEl) {
            return;
        }

        bindEvents();

        if (isBlocked() && rootEl) {
            rootEl.classList.add('is-blocked');
        }

        updateBellUi();

        if (isBlocked()) {
            return;
        }

        if (Notification.permission === 'denied') {
            setSubscribedState(false);
            hidePrompt();
            return;
        }

        if ('serviceWorker' in navigator) {
            navigator.serviceWorker.addEventListener('message', function (event) {
                if (!event.data || event.data.type !== 'WEBPUSH_RECEIVED') {
                    return;
                }

                showNewsPopup(event.data.title, event.data.body, event.data.url, event.data.image);
            });
        }

        if (hasBrowserPermission()) {
            getPushSubscription().then(function (subscription) {
                if (subscription) {
                    setSubscribedState(true);
                    refreshSubscriptionSilently();
                    return;
                }

                setSubscribedState(false);
                subscribeUser({ silent: true }).catch(function (error) {
                    if (error && error.message) {
                        console.warn('Web push subscribe failed:', error.message);
                    }
                });
            });
            return;
        }

        if (isSubscribed()) {
            setSubscribedState(false);
        }

        if (shouldAutoShowPrompt() && configData.enabled && configData.vapid_public_key) {
            window.setTimeout(showPrompt, PROMPT_DELAY_MS);
        }
    }

    document.addEventListener('DOMContentLoaded', function () {
        if (!window.webPushRoutes || !window.webPushConfig) {
            return;
        }

        initWebPush(window.webPushConfig || {});
    });
})();
