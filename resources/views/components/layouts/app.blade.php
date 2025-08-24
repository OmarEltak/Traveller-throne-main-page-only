<x-layouts.app.sidebar :title="$title ?? null">
    <flux:main>
        {{ $slot }}

        <script>
            window.translations = @json(trans('messages'));
        </script>
    </flux:main>
</x-layouts.app.sidebar>
