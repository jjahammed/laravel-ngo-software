@include('partial.front.webpush')

<script>
    window.webPushRoutes = {
        config: @json(route('front.webpush.config')),
        register: @json(route('front.webpush.register')),
        subscribe: @json(route('front.webpush.subscribe')),
        unsubscribe: @json(route('front.webpush.unsubscribe')),
    };
</script>
<script defer src="{{ asset('assets/frontend/assets/js/webpush.js') }}?v=21"></script>
