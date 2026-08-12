<?php

namespace App\Filament\Resources\Galleries\Pages;

use App\Filament\Resources\Galleries\GalleryResource;
use Filament\Resources\Pages\CreateRecord;
use Illuminate\Support\Facades\Storage;

class CreateGallery extends CreateRecord
{
    protected static string $resource = GalleryResource::class;

    // Property to hold the temporary file paths
    public array $uploadedImages = [];

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        // Check if our custom 'images' field has data
        if (isset($data['images'])) {
            // Because we gave it a directory, this array now contains real file paths (e.g., ['berita/temp/xyz.jpg'])
            $this->uploadedImages = $data['images'];
            
            // Remove 'images' from the data array so Filament doesn't try to insert it into the database
            unset($data['images']);
        }

        return $data;
    }

    protected function afterCreate(): void
    {
        // Process the images after the Berita record has been successfully created
        if (!empty($this->uploadedImages)) {
            $recordId = $this->record->id;
            
            // Define the new permanent folder path using the ID
            $folder = "gallery/{$recordId}";
            
            // Ensure the destination folder exists
            if (!Storage::disk('public')->exists($folder)) {
                Storage::disk('public')->makeDirectory($folder);
            }

            // Loop through the arranged paths
            $order = 1; 
            foreach ($this->uploadedImages as $tempPath) {
                // Double check that the path is a string and the file actually exists in our temp folder
                if (is_string($tempPath) && Storage::disk('public')->exists($tempPath)) {
                    // Extract the extension (e.g., 'jpg', 'png')
                    $extension = pathinfo($tempPath, PATHINFO_EXTENSION);
                    
                    // Set the filename based on the arranged order
                    $newPath = "{$folder}/{$order}.{$extension}";
                    
                    // Physically move the file from 'gallery/temp/...' to 'gallery/{id}/1.jpg'
                    Storage::disk('public')->move($tempPath, $newPath);
                    
                    $order++;
                }
            }
        }
    }
}
