<?php

use Illuminate\Support\Str;
use Livewire\Volt\Component;
use Illuminate\Support\Facades\Storage;
use Livewire\WithFileUploads;

new class extends Component {
    use WithFileUploads;
    public $signature = '';
    public $signatureKey; // Unique identifier for each signature pad
    public $path = 'default'; // Default path, can be overridden

    public function mount($signatureKey, $path = 'default')
    {
        $this->signatureKey = $signatureKey;
        $this->path = $path;
    }

    public function saveSignature()
    {
        $imageData = Str::of($this->signature)->after(',');
        $decodedImage = base64_decode($imageData);
        if ($decodedImage === false) {
            info('Invalid base64 string');
        }
        $filename = $this->path . '/' . uniqid('signature_', true) . '.png';

        // Emit the event to parent component with the signature key
        $this->dispatch('signatureSaved', [
            'key' => $this->signatureKey,
            'path' => $filename
        ]);
        Storage::disk('public')->put($filename, $decodedImage);
        $this->signature = ''; // Clear the signature pad
        session()->flash('status', 'Signature saved successfully!');
    }
}; ?>

<div x-data="signaturePad(@entangle('signature'))" class="">
    {{-- <h1 class="text-xl font-semibold  flex items-center justify-between">
        <span>Signature Pad</span>
    </h1> --}}
    <div class="">
        <canvas x-ref="signature_canvas" wire:ignore class="border rounded shadow"></canvas>
    </div>
    <div class="flex gap-4 items-center mt-2">
        <flux:button variant="danger" @click="clearPad()">Clear</flux:button>
        <flux:button variant="primary" wire:click="saveSignature">Save Signature</flux:button>
    </div>
    @if(session('status'))
        <div x-data="{ show: true }" x-show="show"
            class="flex relative justify-between bg-green-500 p-2 mt-2 rounded-lg duration-1000" x-transition.opacity>
            <flux:heading> {{ session('status') }}</flux:heading>

            <flux:button size="sm" icon="x-mark" variant="ghost" inset @click="show = false" />
        </div>
    @endif
</div>

<script src="https://cdn.jsdelivr.net/npm/signature_pad@4.0.0/dist/signature_pad.umd.min.js"></script>

<script>
    document.addEventListener('alpine:init', () => {
        Alpine.data('signaturePad', (value) => ({
            signaturePadInstance: null,
            value: value,
            init() {
                const canvas = this.$refs.signature_canvas;

                // Set custom width & height
                canvas.width = 600;  // Adjust as needed
                canvas.height = 300; // Adjust as needed

                this.signaturePadInstance = new SignaturePad(this.$refs.signature_canvas);

                this.signaturePadInstance.addEventListener("endStroke", () => {
                    this.value = this.signaturePadInstance.toDataURL('image/png');
                });
            },
            clearPad() {
                this.signaturePadInstance.clear();
                this.value = '';
            }
        }));
    });
</script>
