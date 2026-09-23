self.addEventListener('push', function (event) {

    let data = {};

    if (event.data) {
        try {
            data = event.data.json();
        } catch (error) {
            data = {
                title: 'Sistem Antrean',
                body: event.data.text()
            };
        }
    }

    const title = data.title || 'Sistem Antrean';

    const options = {
        body: data.body || 'Ada pembaruan antrean.',
        icon: data.icon || undefined,
        badge: data.badge || undefined,
        image: data.image || undefined,
        actions: data.actions || [],
        data: data.data || {},
        tag: data.tag || 'antrean',
        renotify: data.renotify ?? true,
        requireInteraction: data.requireInteraction ?? true,
        vibrate: data.vibrate || [200, 100, 200, 100, 400]
    };

    event.waitUntil(
        self.registration.showNotification(
            title,
            options
        )
    );
});


self.addEventListener('notificationclick', function (event) {

    event.notification.close();

    const url =
        event.notification.data?.url || '/';

    event.waitUntil(

        clients.matchAll({
            type: 'window',
            includeUncontrolled: true
        }).then(function (clientList) {

            for (const client of clientList) {

                if ('focus' in client) {
                    client.navigate(url);
                    return client.focus();
                }

            }

            if (clients.openWindow) {
                return clients.openWindow(url);
            }

        })

    );

});