self.addEventListener('activate', function (event) {
    event.waitUntil(self.clients.claim());
});

self.addEventListener('message', function (event) {
    if (event.data && event.data.type === 'SKIP_WAITING') {
        self.skipWaiting();
    }
});

self.addEventListener('push', function (event) {
    var payload = {
        title: 'নতুন নিউজ',
        body: '',
        icon: '',
        badge: '',
        data: {},
        tag: 'news-update',
    };

    if (event.data) {
        try {
            var parsed = event.data.json();
            if (parsed && typeof parsed === 'object') {
                payload = Object.assign(payload, parsed);
            }
        } catch (error) {
            try {
                payload.body = event.data.text() || payload.body;
            } catch (textError) {
                // keep defaults
            }
        }
    }

    var title = payload.title || 'নতুন নিউজ';
    var postId = payload.data && payload.data.post_id ? String(payload.data.post_id) : '';
    var newsImage = payload.image || (payload.data && payload.data.image) || '';
    var siteIcon = payload.badge || payload.icon || undefined;
    var options = {
        body: payload.body || '',
        icon: newsImage || siteIcon,
        badge: siteIcon,
        image: newsImage || undefined,
        data: payload.data || {},
        tag: payload.tag || (postId ? 'news-post-' + postId : 'news-update'),
        renotify: true,
        requireInteraction: false,
    };

    if (Array.isArray(payload.actions) && payload.actions.length) {
        options.actions = payload.actions;
    }

    event.waitUntil(
        Promise.all([
            self.registration.showNotification(title, options).catch(function () {
                return self.registration.showNotification(title, {
                    body: options.body,
                    icon: options.icon,
                    image: options.image,
                    tag: options.tag,
                    renotify: true,
                    data: options.data,
                });
            }),
            self.clients.matchAll({ type: 'window', includeUncontrolled: true }).then(function (clientList) {
                clientList.forEach(function (client) {
                    client.postMessage({
                        type: 'WEBPUSH_RECEIVED',
                        title: title,
                        body: options.body || '',
                        url: (options.data && options.data.url) ? options.data.url : '',
                        image: options.image || (options.data && options.data.image) || '',
                    });
                });
            }),
        ])
    );
});

self.addEventListener('notificationclick', function (event) {
    event.notification.close();

    var targetUrl = '/';

    if (event.notification.data && event.notification.data.url) {
        targetUrl = event.notification.data.url;
    }

    if (targetUrl.charAt(0) === '/') {
        targetUrl = self.location.origin + targetUrl;
    }

    event.waitUntil(
        clients.matchAll({ type: 'window', includeUncontrolled: true }).then(function (clientList) {
            for (var i = 0; i < clientList.length; i++) {
                var client = clientList[i];

                try {
                    var clientPath = new URL(client.url).pathname;
                    var targetPath = new URL(targetUrl).pathname;

                    if (clientPath === targetPath && 'focus' in client) {
                        return client.focus();
                    }
                } catch (error) {
                    if (client.url === targetUrl && 'focus' in client) {
                        return client.focus();
                    }
                }
            }

            if (clients.openWindow) {
                return clients.openWindow(targetUrl);
            }
        })
    );
});
