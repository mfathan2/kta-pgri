<?php

namespace App\Http\Controllers;

use App\Models\UserDocument;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\BinaryFileResponse;
use Symfony\Component\HttpFoundation\StreamedResponse;

class DocumentController extends Controller
{
    /**
     * Serve private document file from UserDocument model
     * Only authenticated users can access their own documents or admins can access any
     */
    public function showUserDocument(Request $request, $userId, $documentType): StreamedResponse
    {
        $user = Auth::user();

        // Check authorization: user can only access their own documents, or admin can access any
        if ($user->id != $userId && ! $user->hasRole(['super_admin', 'admin'])) {
            abort(403, 'Unauthorized access to document');
        }

        // Get document from database
        $document = UserDocument::where('user_id', $userId)
            ->where('document_type', $documentType)
            ->firstOrFail();

        // Check if file exists in local (private) disk
        if (! Storage::exists($document->file_path)) {
            abort(404, 'File not found');
        }

        // Return file response
        return Storage::response($document->file_path, $document->file_name);
    }

    /**
     * Serve private member profile document file (foto, ktp_file, ijazah_file, sertifikat_pendidik)
     * Only authenticated users can access their own documents or admins can access any
     *
     * @param  string  $type  Document type (photos, ktp, ijazah, sertifikat)
     * @param  string  $filename  Filename to retrieve
     */
    public function show(Request $request, string $type, string $filename): BinaryFileResponse
    {
        // Validate document type
        $allowedTypes = ['photos', 'ktp', 'ijazah', 'sertifikat'];
        if (! in_array($type, $allowedTypes)) {
            abort(404, 'Invalid document type');
        }

        // Build file path
        $path = "documents/{$type}/{$filename}";

        // Check if file exists in private storage
        if (! Storage::disk('local')->exists($path)) {
            abort(404, 'File not found');
        }

        // Get authenticated user
        $user = $request->user();

        // Authorization check: User must be authenticated
        if (! $user) {
            abort(403, 'Unauthorized access');
        }

        // Admin can view all documents
        if ($user->hasRole('super_admin')) {
            return response()->file(Storage::disk('local')->path($path));
        }

        // Regular users can only view their own documents
        // Check if the file belongs to the authenticated user
        $memberProfile = $user->memberProfile;
        if (! $memberProfile) {
            abort(403, 'No member profile found');
        }

        // Check if the file path matches any of the user's document fields
        $userFiles = [
            $memberProfile->foto,
            $memberProfile->ktp_file,
            $memberProfile->ijazah_file,
            $memberProfile->sertifikat_pendidik,
        ];

        if (! in_array($path, $userFiles)) {
            abort(403, 'Unauthorized to view this document');
        }

        // Serve the file
        return response()->file(Storage::disk('local')->path($path));
    }
}
