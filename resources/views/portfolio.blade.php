<div>
    <script>
        import Echo from 'laravel-echo';
        window.Echo = new Echo({
            broadcaster: 'pusher',
            key: import.meta.env.VITE_PUSHER_APP_KEY,
            wsHost: window.location.hostname,
            wsPort: 6001,
            forceTLS: false,
            disableStats: true,
        });
        Echo.channel("chat-room").listen("messageSent", (e) => {
            console.log("New message: ",e);
        });
    </script>
</div>