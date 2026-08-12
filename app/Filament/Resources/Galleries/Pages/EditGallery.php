<?php

namespace App\Filament\Resources\Galleries\Pages;

use App\Filament\Resources\Galleries\GalleryResource;
use Filament\Actions;
use Filament\Actions\DeleteAction;
use Filament\Actions\ViewAction;
use Filament\Resources\Pages\EditRecord;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class EditGallery extends EditRecord
{
    protected static string $resource = GalleryResource::class;

    // Property to hold the temporary file paths during the edit process
    public array $uploadedImages = [];
    
    // We need to keep track of the original files to know what to delete
    public array $originalImages = [];

    protected function getHeaderActions(): array
    {
        return [
            ViewAction::make(),
            DeleteAction::make(),
        ];
    }
  
    protected function mutateFormDataBeforeFill(array $data): array
    {
        $recordId = $this->record->id;
        $folder = "gallery/{$recordId}";
        
        // Check if the folder exists
        if (Storage::disk('public')->exists($folder)) {
            // Get all files in the folder
            $files = Storage::disk('public')->files($folder);
            
            // Sort files to ensure 1.jpg comes before 2.jpg, etc.
            sort($files, SORT_NATURAL);
            
            $imagesData = [];
            foreach ($files as $file) {
                // Filament's FileUpload component expects the array keys to be unique identifiers (often UUIDs)
                // and the values to be the file paths relative to the disk root.
                $uuid = (string) Str::uuid();
                $imagesData[$uuid] = $file;
            }
            
            // Seed the 'images' field with the existing files
            $data['images'] = $imagesData;
            
            // Keep a record of the original files so we can clean up if the user deletes them
            $this->originalImages = array_values($imagesData);
        } else {
            $data['images'] = [];
        }

        return $data;
    }

    protected function mutateFormDataBeforeSave(array $data): array
    {
        // Check if our custom 'images' field has data
        if (isset($data['images'])) {
            // Capture the currently submitted images (both old ones kept and new ones uploaded to temp)
            $this->uploadedImages = $data['images'];
            
            // Remove 'images' from the data array so Filament doesn't try to insert it into the database
            unset($data['images']);
        } else {
            $this->uploadedImages = [];
        }

        return $data;
    }

    protected function afterSave(): void
    {
        $recordId = $this->record->id;
        $folder = "gallery/{$recordId}";
        $tempFolder = "gallery/temp";

        // Ensure the destination folder exists
        if (!Storage::disk('public')->exists($folder)) {
            Storage::disk('public')->makeDirectory($folder);
        }

        // 1. Identify which files need to be kept and which are new
        $filesToKeep = [];
        $newFiles = [];
        
        // Sort the uploaded images to respect the order the user arranged them in
        $orderedImages = array_values($this->uploadedImages);

        foreach ($orderedImages as $path) {
            // Check if the path starts with our permanent folder (meaning it's an existing file kept)
            if (Str::startsWith((string) $path, $folder)) {
                $filesToKeep[] = $path;
            } 
            // Check if it starts with the temp folder (meaning it's a newly uploaded file)
            elseif (Str::startsWith((string) $path, $tempFolder)) {
                $newFiles[] = $path;
            }
        }

        // 2. Delete any original files that were removed by the user
        $filesToDelete = array_diff($this->originalImages, $filesToKeep);
        foreach ($filesToDelete as $fileToDelete) {
            if (Storage::disk('public')->exists($fileToDelete)) {
                Storage::disk('public')->delete($fileToDelete);
            }
        }

        // 3. Rename all remaining files (both kept and new) to ensure continuous sequential numbering
        $order = 1;
        
        // We need a temporary holding array for the final paths to avoid naming collisions 
        // during the rename process (e.g., renaming 2.jpg to 1.jpg while 1.jpg still exists)
        $finalPaths = [];
        
        foreach ($orderedImages as $currentPath) {
            $extension = pathinfo($currentPath, PATHINFO_EXTENSION);
            
            // We append a temporary suffix to guarantee uniqueness during the move/rename phase
            $tempSafePath = "{$folder}/temp_{$order}_{$recordId}.{$extension}";
            
            if (Storage::disk('public')->exists($currentPath)) {
                Storage::disk('public')->move($currentPath, $tempSafePath);
                $finalPaths[$order] = $tempSafePath;
                $order++;
            }
        }
        
        // 4. Finally, rename the temporary safe paths to their final sequential names (1.jpg, 2.jpg)
        foreach ($finalPaths as $finalOrder => $safePath) {
             $extension = pathinfo($safePath, PATHINFO_EXTENSION);
             $finalPath = "{$folder}/{$finalOrder}.{$extension}";
             Storage::disk('public')->move($safePath, $finalPath);
        }
    }
}
