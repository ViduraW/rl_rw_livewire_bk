<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\File;

class FileServeController extends Controller
{
    protected function serve($path)
    {
        $fullPath = storage_path('app/private/' . $path);

        if (!File::exists($fullPath)) {
            abort(404);
        }

        return response()->file($fullPath);
    }

    // Serve driver license image
    public function driverLicense($filename)
    {
        $safePath = str_replace('..', '', $filename);
        return $this->serve($safePath);
    }

    // Serve vehicle image
    public function vehicleImage($filename)
    {
        $safePath = str_replace('..', '', $filename);
        return $this->serve($safePath);
    }

}

