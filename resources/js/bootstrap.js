import Echo from 'laravel-echo';
import Pusher from 'pusher-js';

window.Pusher = Pusher;

const wsHost = import.meta.env.VITE_PUSHER_HOST;
const wsPort = Number(import.meta.env.VITE_PUSHER_PORT ?? 6001);

window.Echo = new Echo({
    broadcaster: 'pusher',
    key: import.meta.env.VITE_PUSHER_APP_KEY,
    cluster: import.meta.env.VITE_PUSHER_APP_CLUSTER,
    disableStats: true,
    ...(wsHost ? {
        wsHost: wsHost,
        wsPort: wsPort,
        wssPort: wsPort,
        forceTLS: (import.meta.env.VITE_PUSHER_SCHEME ?? 'http') === 'https',
        enabledTransports: ['ws', 'wss'],
    } : {}),
});
