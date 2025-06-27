<?php

use Livewire\Volt\Component;
use Livewire\Attributes\On;
use WireUi\Traits\WireUiActions;

new class extends Component {
    use WireUiActions;

    public $type = 'info'; // success, error, warning, info
    public $title = '';
    public $message = '';
    public $timeout = 3000;
    public $position = 'bottom-end';

    #[On('notify')]
    public function notify($title, $message, $type = 'info', $timeout = 3000, $position = 'bottom-end')
    {
        info('notify called with parameters: ' . json_encode(func_get_args()));
        $this->title = $title;
        $this->message = $message;
        $this->type = $type;
        $this->timeout = $timeout;
        $this->showNotification();
    }

    public function showNotification(): void
    {
        $this->notification()->send([
            'icon' => $this->type,
            'title' => ucwords(strtolower($this->title)),
            'description' => $this->message,
            'timeout' => $this->timeout,
        ]);
    }
}; ?>

<x-notifications position="{{ $this->position }}" />

{{-- <script>
    window.addEventListener('notify', event => {
        const {
            title,
            message,
            type,
            timeout
        } = event.detail;
        $wireui.notify({
            title: title.charAt(0).toUpperCase() + title.slice(1),
            description: message,
            icon: type,
            timeout: timeout ?? 3000,
        });
    });
</script> --}}
