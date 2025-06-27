<?php

namespace App\Traits;
use Livewire\WithFileUploads;

trait ImageUploadTrait
{
    use WithFileUploads;
    public function saveDriverLicenseImage($image, $disk = 'local')
    {
        return $image->store('drivers/licenses', $disk);
    }

    public function saveVehicleImage($image, $disk = 'local')
    {
        return $image->store('vehicles', $disk);
    }

    public function saveImage($image, $folder = 'uploads', $disk = 'local')
    {
        return $image->store($folder, $disk);
    }
}
