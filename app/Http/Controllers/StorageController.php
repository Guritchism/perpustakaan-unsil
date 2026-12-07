<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class StorageController
{
    public function show(Request $request, string $path)
    {
        // Prevent directory traversal
        if (str_contains($path, '..')) {
            abort(403);
        }

        $filePath = storage_path('app/public/' . $path);
        
        if (!file_exists($filePath) || !is_file($filePath)) {
            abort(404);
        }

        return response()->file($filePath, [
            'Cache-Control' => 'public, max-age=31536000',
        ]);
    }
}
