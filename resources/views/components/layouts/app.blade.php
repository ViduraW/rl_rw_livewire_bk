<x-layouts.app.sidebar :title="$title ?? null">
    <flux:main>
        {{ $slot }}
        <livewire:alert.alert-success-agreement-modal />

        @stack('modals')
    </flux:main>
</x-layouts.app.sidebar>
