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
    public $label = 'signature'; // Label for the signature pad
    public $signatreSave = false; // Flag to check if the signature is saved

    public function mount($signatureKey, $path = 'default', $label = 'signature')
    {
        $this->signatureKey = $signatureKey;
        $this->path = $path;
        $this->label = $label;
    }

    public function saveSignature()
    {
        $imageData = Str::of($this->signature)->after(',');
        $decodedImage = base64_decode($imageData);
        if ($decodedImage === false) {
            info('Invalid base64 string');
        }
        // Create an image from base64
        $srcImage = imagecreatefromstring($decodedImage);

        // Define the default size
        $newWidth = 300;
        $newHeight = 150;

        // Create a blank image with new size
        $dstImage = imagecreatetruecolor($newWidth, $newHeight);

        // Preserve transparency for PNG
        imagealphablending($dstImage, false);
        imagesavealpha($dstImage, true);

        // Resize the image
        imagecopyresampled(
            $dstImage,
            $srcImage,
            0,
            0,
            0,
            0,
            $newWidth,
            $newHeight,
            imagesx($srcImage),
            imagesy($srcImage)
        );

        // Capture the resized image
        ob_start();
        imagepng($dstImage, null, 6); // Compression level 6 (0-9)
        $compressedImage = ob_get_clean();

        // Cleanup memory
        imagedestroy($srcImage);
        imagedestroy($dstImage);

        // Save the resized signature
        $filename = $this->path . '/' . uniqid('signature_', true) . '.png';
        Storage::disk('public')->put($filename, $compressedImage);
        // Emit the event to parent component with the signature key
        $this->dispatch('signatureSaved', [
            'key' => $this->signatureKey,
            'path' => $filename
        ]);
        // $this->signature = ''; // Clear the signature pad
        session()->flash('status', 'Signature saved successfully!');
    }
}; ?>

<div x-data="signaturePad(@entangle('signature'))" class="flex flex-col items-center justify-center w-full! h-full">
    <flux:label for="{{ $signatureKey }}" class="mt-2">
        {{ $label }}
    </flux:label>
    <div class="">
        <canvas x-ref="signature_canvas" wire:ignore class="border rounded shadow"></canvas>
    </div>
    <div class="flex gap-4 items-center mt-2">
        <flux:button variant="danger" @click="clearPad()">Clear</flux:button>
        <flux:button variant="primary" wire:click="saveSignature">Save Signature</flux:button>
        @if(session('status'))
        <div x-data="{ show: true }" x-show="show"
            class="flex relative justify-between bg-green-500 p-2  rounded-lg duration-1000" x-transition.opacity>
            <flux:heading> {{ session('status') }}</flux:heading>

            <flux:button size="sm" icon="x-mark" variant="ghost" inset @click="show = false" />
        </div>
        @endif
    </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/signature_pad@4.0.0/dist/signature_pad.umd.min.js"></script>

<script>
    document.addEventListener('alpine:init', () => {
        Alpine.data('signaturePad', (value) => ({
            signaturePadInstance: null,
            value: value,
            init() {
                const canvas = this.$refs.signature_canvas;

                    const isMobile = window.innerWidth <= 768;  // You can adjust the 768px threshold if needed

                if (isMobile) {
                    // If it's a mobile device, set a specific smaller size (you can adjust this as needed)
                    canvas.width = 320;  // Example: Set width to 640px for mobile
                    canvas.height = 180; // Example: Set height to 360px for mobile (16:9 aspect ratio)
                } else {
                    // If it's not a mobile device, use a larger size (you can adjust these values)
                    canvas.width = 1280;  // Set to a larger width for desktop/tablet
                    canvas.height = 720;  // Set to a larger height for desktop/tablet
                }

                this.signaturePadInstance = new SignaturePad(this.$refs.signature_canvas);

                this.signaturePadInstance.addEventListener("endStroke", () => {
                    this.value = this.signaturePadInstance.toDataURL('image/png');
                });
            },
            // Function to check if the pen position is inside the canvas
            checkCanvasBoundary() {
                const canvas = this.$refs.signature_canvas;
                const width = canvas.width;
                const height = canvas.height;

                const position = this.signaturePadInstance.penPosition;

                // Check if the current position is outside the canvas bounds
                if (position.x < 0 || position.x > width || position.y < 0 || position.y > height) {
                    this.signaturePadInstance.clear(); // Clear if outside
                    alert('You can only draw inside the canvas.');
                }
            },
            clearPad() {
                this.signaturePadInstance.clear();
                this.value = '';
            }
        }));
    });

    // Event listener for handling the saved signature
    document.addEventListener('signatureSaved', event => {
        console.log('Signature saved:', event.detail.path);
        // You can handle the saved signature path here if needed
    });
</script>