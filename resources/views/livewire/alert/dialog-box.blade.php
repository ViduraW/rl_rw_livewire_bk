<?php

use Livewire\Volt\Component;
use Livewire\Attributes\On;
use WireUi\Traits\WireUiActions;

new class extends Component {
    use WireUiActions;

    public $type = 'info'; // success, error, warning, info
    public $title = '';
    public $message = '';
    public $position = 'bottom-end';

    #[On('dialogBox')]
    public function dialogBox($title, $message, $type = 'info', $position = 'bottom-end')
    {
        info('dialogBox called with parameters: ' . json_encode(func_get_args()));
        $this->title = $title;
        $this->message = $message;
        $this->type = $type;
        $this->showDialogBox();
    }

    public function showDialogBox(): void
    {
        $this->dialog()->show([
            'icon' => $this->type,
            'title' => ucwords(strtolower($this->title)),
            'description' => $this->message,
        ]);
    }
}; ?>

<div>
    <x-dialog position="{{ $this->position }}" />
</div>
