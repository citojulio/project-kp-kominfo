<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Document;
use App\Models\DocumentLog;
use Illuminate\Support\Facades\Auth;

class DocumentLogController extends Controller
{
    /**
     * Catat log untuk dokumen.
     */
    public function logEvent(Request $request)
    {
        $request->validate([
            'document_id' => 'required|exists:documents,id',
            'event' => 'required|string|max:255',
            'keterangan' => 'nullable|string',
            'status_sebelumnya' => 'nullable|string',
            'status_sekarang' => 'nullable|string',
        ]);

        $log = DocumentLog::create([
            'document_id' => $request->document_id,
            'user_id' => Auth::id(),
            'event' => $request->event,
            'status_sebelumnya' => $request->status_sebelumnya,
            'status_sekarang' => $request->status_sekarang,
            'keterangan' => $request->keterangan,
        ]);

        return response()->json([
            'message' => 'Log berhasil dicatat',
            'data' => $log
        ], 201);
    }

    /**
     * Tampilkan semua log berdasarkan document_id.
     */
    public function getLogsByDocument($document_id)
    {
        $logs = DocumentLog::where('document_id', $document_id)
            ->orderBy('created_at', 'desc')
            ->get();

        return response()->json([
            'message' => 'Log ditemukan',
            'data' => $logs
        ]);
    }

    /**
     * Tampilkan semua log dalam tampilan view admin/log.
     */
    public function index()
    {
        $logs = DocumentLog::with(['user', 'document'])
            ->latest()
            ->paginate(20); // bisa diubah ke get() jika tidak ingin paginate

        return view('admin.log', [
    'recentDocumentLogs' => $logs
]);
    }
}
