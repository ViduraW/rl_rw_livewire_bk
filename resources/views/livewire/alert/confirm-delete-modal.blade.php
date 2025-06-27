<?php

use Livewire\Volt\Component;
use Livewire\Attributes\On;
use Illuminate\Support\Facades\Log;

new class extends Component {
    public $modal_message = '';
    public $modal_id = null;
    public $modal_name = null;
    public $modal_title = '';
    public $alert_message = '';

    public $show_alert_box = false;

    #[On('showConfirmDelete')]
    public function showConfirmDelete($id, $name, $message, $title, $alert_message)
    {
        Log::info('showConfirmDelete called');
        $this->modal_id = $id;
        $this->modal_name = $name;
        $this->modal_message = $message;
        $this->modal_title = $title;
        $this->alert_message = $alert_message;

        Flux::modal('delete-modal')->show();
    }

    public function handleOnClose()
    {
        $this->reset();
    }

    public function delete()
    {
        Log::info('Deleting ' . $this->modal_name . ' with ID: ' . $this->modal_id);
        $this->dispatch($this->modal_name, ['id' => $this->modal_id]);
    }

    #[On('showSuccessDelete')]
    public function showSuccessDelete($show, $message)
    {
        $this->show_alert_box = $show;
        Log::info('showSuccessDelete called');
        Flux::modal('delete-modal')->close();
    }
}; ?>

<div>
    <flux:modal name="delete-modal" class="min-w-[22rem]">
        <div class="space-y-6">
            <div>
                <flux:heading size="lg">{{ $modal_title }}</flux:heading>
                <flux:text class="mt-2">
                    <p>{{ $modal_message }}</p>
                </flux:text>
            </div>
            <div class="flex gap-2">
                <flux:spacer />
                <flux:modal.close>
                    <flux:button variant="ghost">Cancel</flux:button>
                </flux:modal.close>
                <flux:button wire:click="delete" variant="danger">Delete</flux:button>
            </div>
        </div>
    </flux:modal>

    @if ($show_alert_box)
        <div class="fixed top-10 right-4 width-96" x-data="{ show: true }" x-init="setTimeout(() => { show = false;
            $wire.set('show_alert_box', false); }, 3000)" x-show="show"
            x-transition.opacity>
            <x-alert title="{{ $alert_message }}" positive squared />
        </div>
    @endif

</div>
