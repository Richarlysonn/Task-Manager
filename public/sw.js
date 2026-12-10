const notificationIcon = '/favicon.ico';

self.addEventListener('push', (event) => {
    if (!event.data) {
        return;
    }

    let payload;

    try {
        payload = event.data.json();
    } catch (error) {
        payload = { title: 'Task Manager', body: 'Você tem uma nova atualização.' };
    }

    event.waitUntil(
        self.registration.showNotification(payload.title || 'Task Manager', {
            body: payload.body || '',
            icon: payload.icon || notificationIcon,
            badge: payload.badge || notificationIcon,
            tag: payload.tag || 'task-manager',
            data: payload.data || { url: '/notifications' },
        }),
    );
});

self.addEventListener('notificationclick', (event) => {
    event.notification.close();

    const targetUrl = event.notification.data?.url || '/notifications';

    event.waitUntil(
        clients.matchAll({ type: 'window', includeUncontrolled: true }).then((windowClients) => {
            const matchingClient = windowClients.find((client) => client.url === targetUrl);

            if (matchingClient) {
                return matchingClient.focus();
            }

            return clients.openWindow(targetUrl);
        }),
    );
});
