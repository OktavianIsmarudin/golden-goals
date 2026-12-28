<?php

namespace App\Http\Controllers;

use App\Models\AlumniDocument;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\View\View;
use RuntimeException;
use Symfony\Component\HttpFoundation\StreamedResponse;

class AlumniDocumentController extends Controller
{
    public function index(): View
    {
        return view('alumni.documents', [
            'documents' => AlumniDocument::query()->latest()->get(),
        ]);
    }

    public function download(AlumniDocument $document): StreamedResponse
    {
        $disk = Storage::disk('local');
        abort_unless($disk->exists($document->path), 404);

        return $disk->download($document->path, $document->original_name, [
            'Content-Type' => 'application/pdf',
            'X-Content-Type-Options' => 'nosniff',
        ]);
    }

    public function adminIndex(): View
    {
        return view('alumni.admin.documents', [
            'documents' => AlumniDocument::query()->latest()->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:120'],
            'description' => ['nullable', 'string', 'max:2000'],
            'file' => ['required', 'file', 'mimes:pdf', 'max:20480'],
        ]);

        $file = $request->file('file');
        $path = Storage::disk('local')->putFileAs(
            'alumni-documents',
            $file,
            Str::uuid().'.pdf'
        );

        if ($path === false) {
            throw new RuntimeException('Dokumen alumni gagal disimpan ke penyimpanan privat.');
        }

        AlumniDocument::create([
            'uploaded_by' => $request->user('alumni')->id,
            'title' => $data['title'],
            'description' => $data['description'] ?? null,
            'path' => $path,
            'original_name' => $file->getClientOriginalName(),
        ]);

        return redirect()->route('alumni.admin.documents')
            ->with('status', 'Dokumen PDF berhasil diunggah.');
    }

    public function destroy(AlumniDocument $document): RedirectResponse
    {
        $disk = Storage::disk('local');
        if ($disk->exists($document->path) && ! $disk->delete($document->path)) {
            throw new RuntimeException('Dokumen alumni gagal dihapus dari penyimpanan privat.');
        }

        $document->delete();

        return redirect()->route('alumni.admin.documents')
            ->with('status', 'Dokumen berhasil dihapus.');
    }
}
