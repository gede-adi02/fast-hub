<?php

namespace App\Http\Controllers;

use App\Enums\AnnouncementStatus;
use App\Models\Announcement;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\Response;

class AnnouncementAttachmentController extends Controller
{
    public function show(Request $request, Announcement $announcement): Response|RedirectResponse
    {
        $user = $request->user();
        $isPublished = $announcement->status === AnnouncementStatus::PUBLISHED;
        $isActiveAdmin = (bool) ($user?->isAdmin() && $user?->isActive());

        // Kembalikan 404 agar keberadaan pengumuman Draf/Arsip tidak bocor
        if (! $isPublished && ! $isActiveAdmin) {
            abort(404);
        }

        $rawPath = trim((string) $announcement->attachment_url);
        if ($rawPath === '') {
            abort(404);
        }

        // Jika tautan eksternal http/https, arahkan langsung
        $scheme = strtolower((string) parse_url($rawPath, PHP_URL_SCHEME));
        if (in_array($scheme, ['http', 'https'], true)) {
            return redirect()->away($rawPath);
        }

        $path = ltrim($rawPath, '/');
        if (str_contains($path, '..') || str_contains($path, '\\') || str_contains($path, "\0")) {
            abort(404);
        }

        $disk = Storage::disk('local');
        if (! $disk->exists($path)) {
            abort(404);
        }

        $filename = basename($path);
        $mime = $disk->mimeType($path) ?: 'application/octet-stream';
        $headers = [
            'Content-Type' => $mime,
            'X-Content-Type-Options' => 'nosniff',
            'Cache-Control' => $isPublished ? 'private, max-age=300' : 'no-store, private',
        ];

        $inlineMimes = ['application/pdf', 'image/jpeg', 'image/png', 'image/webp'];
        if (in_array($mime, $inlineMimes, true)) {
            return $disk->response($path, $filename, $headers, 'inline');
        }

        return $disk->download($path, $filename, $headers);
    }
}