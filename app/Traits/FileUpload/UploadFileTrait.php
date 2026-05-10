<?php

namespace App\Traits\FileUpload;

use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Storage;

trait UploadFileTrait
{
  public function uploadFile($file, $folder)
    {
        if (!$file) {
            return null;
        }

        // Ensure target directory exists
        $destinationPath = public_path($folder);
        if (!File::exists($destinationPath)) {
            File::makeDirectory($destinationPath, 0777, true);
        }

        // Create unique file name
        $fileName = uniqid() . '_' . time() . '.' . $file->getClientOriginalExtension();

        // Move file from tmp to destination
        $file->move($destinationPath, $fileName);

        // Return relative path to store in DB
        return $folder . '/' . $fileName;
    }
}