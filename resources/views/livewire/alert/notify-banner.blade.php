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
    public function notify($title, $message, $type = 'info', $timeout = 3000, $position = 'bottom-end', $redirect = null)
    {
        info('notify called with parameters: ' . json_encode(func_get_args()));
        $this->title = $title;
        $this->message = $message;
        $this->type = $type;
        $this->timeout = $timeout;
        $this->showNotification();

        if ($redirect) {
            $this->dispatch('redirect-to', redirect: $redirect, timeout: $timeout);
        }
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

<script>
    document.addEventListener('livewire:init', () => {
        Livewire.on('redirect-to', ({
            redirect,
            timeout
        }) => {
            console.log('Redirecting to:', redirect, 'in', timeout, 'ms');

            setTimeout(() => {
                window.location.href = redirect;
            }, timeout || 0);
        });
    });
</script>
