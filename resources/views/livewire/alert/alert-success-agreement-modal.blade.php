<?php

use Livewire\Volt\Component;
use Livewire\Attributes\On;

new class extends Component {

    public $message = '';
    public $agreement = null;

    #[On('showSuccessAlert')]
    public function showSuccessAlert($message, $agreement)
    {
        $this->agreement = $agreement;
        $this->message = $message;

        Flux::modal('alert-modal')->show();

    }

    public function handleOnClose()
    {
        $this->dispatch('alertClosed');
    }

    public function generateAgreement()
    {
        info('Generating agreement for');
        $this->dispatch('generateAgreement');
    }

    public function generateDdr()
    {
        info('Generating DDR for');
        $this->dispatch('generateDDR');
    }


}; ?>

<div>
    <flux:modal name="alert-modal" class="w-full " :dismissible="false" x-on:close="$wire.call('handleOnClose')">
        <div class="flex flex-col items-center justify-center p-6 space-y-6">
            <div class="flex items-center justify-center">
                <lord-icon src="https://cdn.lordicon.com/oqdmuxru.json" trigger="in" colors="primary:#109121"
                    style="width:150px;height:150px">
                </lord-icon>
            </div>
            <div class="text-center">
                <flux:heading size="xl">Success</flux:heading>
                <flux:text class="mt-2">
                    <p class="text-lg">{{ $this->message }}</p>
                </flux:text>
            </div>

            <div class="flex items-center justify-center gap-2">
                <flux:spacer />

                <flux:modal.close>
                    <flux:button variant="ghost">Close</flux:button>
                </flux:modal.close>

                <flux:button type="submit" wire:click="generateAgreement" class="bg-black" spinner>Generate
                    Agreement
                </flux:button>
                <div wire:loading wire:target="generateAgreement">

                    <span>
                        <lord-icon class="mt-1" src="https://cdn.lordicon.com/fjvfsqea.json" trigger="loop" delay="500"
                            state="morph-check-in-1" colors="primary:#109121"></lord-icon>
                    </span>
                </div>

                <flux:button type="submit" wire:click="generateDdr" class="bg-black" spinner>Generate
                    DDR
                </flux:button>
                <div wire:loading wire:target="generateDdr">

                    <span>
                        <lord-icon class="mt-1" src="https://cdn.lordicon.com/fjvfsqea.json" trigger="loop" delay="500"
                            state="morph-check-in-1" colors="primary:#109121"></lord-icon>
                    </span>
                </div>
            </div>
        </div>
    </flux:modal>

</div>
