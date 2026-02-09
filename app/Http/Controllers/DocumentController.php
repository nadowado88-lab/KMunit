<?php

namespace App\Http\Controllers;

use App\Models\Document;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class DocumentController extends Controller
{
    /**
     * Get all documents for authenticated user
     */
    public function index()
    {
        $documents = Auth::user()->documents()->latest()->get();
        return response()->json($documents);
    }

    /**
     * Upload a new document
     */
    public function upload(Request $request)
    {
        $request->validate([
            'file' => 'required|file|max:10240|mimes:pdf,docx,doc,xlsx,xls,png,jpg,jpeg',
        ]);

        try {
            $file = $request->file('file');
            $originalName = $file->getClientOriginalName();
            $filename = time() . '_' . $file->hashName();
            
            // Store file
            $path = $file->storeAs('documents', $filename, 'public');

            // Create database record
            $document = Auth::user()->documents()->create([
                'original_name' => $originalName,
                'filename' => $filename,
                'file_path' => $path,
                'file_size' => $file->getSize(),
                'mime_type' => $file->getMimeType(),
            ]);

            return response()->json([
                'success' => true,
                'message' => 'File uploaded successfully',
                'document' => $document,
            ], 201);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Upload failed: ' . $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Soft delete a document
     */
    public function delete($id)
    {
        $document = Auth::user()->documents()->findOrFail($id);
        $document->delete(); // Soft delete

        return response()->json([
            'success' => true,
            'message' => 'Document moved to trash',
        ]);
    }

    /**
     * Update document (rename)
     */
    public function update(Request $request, $id)
    {
        $request->validate([
            'name' => 'required|string|max:255',
        ]);

        $document = Auth::user()->documents()->findOrFail($id);
        $document->update([
            'original_name' => $request->input('name'),
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Document renamed successfully',
            'document' => $document,
        ]);
    }

    /**
     * Permanently delete a document
     */
    public function destroy($id)
    {
        $document = Auth::user()->documents()->withTrashed()->findOrFail($id);

        // Delete file from storage
        if (Storage::disk('public')->exists($document->file_path)) {
            Storage::disk('public')->delete($document->file_path);
        }

        // Delete from database
        $document->forceDelete();

        return response()->json([
            'success' => true,
            'message' => 'Document permanently deleted',
        ]);
    }

    /**
     * Restore a soft-deleted document
     */
    public function restore($id)
    {
        $document = Auth::user()->documents()->withTrashed()->findOrFail($id);
        $document->restore();

        return response()->json([
            'success' => true,
            'message' => 'Document restored from trash',
            'document' => $document,
        ]);
    }

    /**
     * Get trashed documents
     */
    public function trashed()
    {
        $documents = Auth::user()->documents()->onlyTrashed()->latest()->get();
        return response()->json($documents);
    }

    /**
     * Download a document
     */
    public function download($id)
    {
        $document = Auth::user()->documents()->findOrFail($id);

        if (!Storage::disk('public')->exists($document->file_path)) {
            return response()->json(['error' => 'File not found'], 404);
        }

        return Storage::disk('public')->download($document->file_path, $document->original_name);
    }
}
