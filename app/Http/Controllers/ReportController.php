<?php

namespace App\Http\Controllers;

use App\Models\AppNotification;
use App\Models\Comment;
use App\Models\Location;
use App\Models\Report;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class ReportController extends Controller
{
    /**
     * Display public feed of all reports.
     */
    public function index(Request $request)
    {
        $query = Report::with(['user', 'location', 'allComments'])->latest();

        // Filter by status
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // Search by title or description
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%")
                  ->orWhereHas('location', function ($q2) use ($search) {
                      $q2->where('name', 'like', "%{$search}%");
                  });
            });
        }

        $reports = $query->paginate(12);

        return view('reports.index', compact('reports'));
    }

    /**
     * Show form to create a new report.
     */
    public function create()
    {
        $locations = Location::orderBy('floor')->orderBy('building')->orderBy('name')->get();

        return view('reports.create', compact('locations'));
    }

    /**
     * Store a new report.
     */
    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'location_id' => 'required|exists:locations,id',
            'description' => 'required|string|min:10',
            'before_photo' => 'required|image|mimes:jpeg,png,jpg,webp|max:5120',
        ], [
            'title.required' => 'Judul laporan wajib diisi.',
            'title.max' => 'Judul laporan tidak boleh lebih dari 255 karakter.',
            'location_id.required' => 'Lokasi kerusakan wajib dipilih.',
            'location_id.exists' => 'Lokasi yang dipilih tidak valid.',
            'description.required' => 'Deskripsi kerusakan wajib diisi.',
            'description.min' => 'Deskripsi kerusakan harus terdiri dari minimal 10 karakter.',
            'before_photo.required' => 'Foto kerusakan wajib diunggah.',
            'before_photo.image' => 'File harus berupa gambar.',
            'before_photo.mimes' => 'Format gambar harus jpeg, png, jpg, atau webp.',
            'before_photo.max' => 'Ukuran gambar maksimal 5MB.',
        ]);

        $photoPath = $request->file('before_photo')->store('reports', 'public');

        $report = Report::create([
            'user_id' => Auth::id(),
            'location_id' => $request->location_id,
            'title' => $request->title,
            'description' => $request->description,
            'before_photo' => $photoPath,
        ]);

        // Notify admin & petugas
        $this->notifyStaff($report, 'new_report', "Laporan baru: {$report->title}");

        return redirect()->route('reports.show', $report)
            ->with('success', 'Laporan berhasil dibuat!');
    }

    /**
     * Show a single report with comments.
     */
    public function show(Report $report)
    {
        $report->load(['user', 'location', 'comments.user', 'comments.replies.user']);

        return view('reports.show', compact('report'));
    }

    /**
     * Update report status (petugas/admin only).
     */
    public function updateStatus(Request $request, Report $report)
    {
        $user = Auth::user();

        if (! $user->isAdmin() && ! $user->isPetugas()) {
            abort(403);
        }

        $request->validate([
            'status' => 'required|in:pending,process,repair,done',
            'repair_note' => 'nullable|string|max:1000',
            'after_photo' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:5120',
        ]);

        $data = ['status' => $request->status];

        if ($request->filled('repair_note')) {
            $data['repair_note'] = $request->repair_note;
        }

        if ($request->hasFile('after_photo')) {
            $data['after_photo'] = $request->file('after_photo')->store('reports', 'public');
        }

        $report->update($data);

        // Notify the report owner
        AppNotification::create([
            'user_id' => $report->user_id,
            'type' => 'status_update',
            'message' => "Status laporan \"{$report->title}\" diubah menjadi {$report->statusLabel()}",
            'link' => route('reports.show', $report),
        ]);

        return back()->with('success', 'Status laporan berhasil diperbarui!');
    }

    /**
     * Notify all admin and petugas users.
     */
    private function notifyStaff(Report $report, string $type, string $message): void
    {
        $staffUsers = \App\Models\User::whereIn('role', ['admin', 'petugas'])->get();

        foreach ($staffUsers as $staff) {
            AppNotification::create([
                'user_id' => $staff->id,
                'type' => $type,
                'message' => $message,
                'link' => route('reports.show', $report),
            ]);
        }
    }

    /**
     * Remove the specified report.
     */
    public function destroy(Report $report)
    {
        $user = Auth::user();

        // Only the owner or admin can delete the report
        if ($user->id !== $report->user_id && ! $user->isAdmin()) {
            abort(403);
        }

        // Delete associated files
        if ($report->before_photo) {
            Storage::disk('public')->delete($report->before_photo);
        }
        if ($report->after_photo) {
            Storage::disk('public')->delete($report->after_photo);
        }

        $report->delete();

        return redirect()->route('home')->with('success', 'Laporan berhasil dihapus!');
    }
}
