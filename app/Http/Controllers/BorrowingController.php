<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Borrowing;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class BorrowingController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = Borrowing::with(['user', 'book']);

        // Filter by status
        if ($request->has('status') && $request->status != '') {
            $query->where('status', $request->status);
        }

        // Filter by date range
        if ($request->has('tanggal_dari') && $request->tanggal_dari != '') {
            $query->whereDate('tanggal_pinjam', '>=', $request->tanggal_dari);
        }

        if ($request->has('tanggal_sampai') && $request->tanggal_sampai != '') {
            $query->whereDate('tanggal_pinjam', '<=', $request->tanggal_sampai);
        }

        $borrowings = $query->orderBy('created_at', 'desc')->paginate(10);

        return view('borrowings.index', compact('borrowings'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $users = User::where('role', 'Siswa')->get();
        $books = Book::where('jumlah', '>', 0)->get();
        return view('borrowings.create', compact('users', 'books'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'user_id' => 'required|exists:users,id',
            'book_id' => 'required|exists:books,id',
            'tanggal_pinjam' => 'required|date',
            'tanggal_jatuh_tempo' => 'required|date|after:tanggal_pinjam',
            'catatan' => 'nullable|string',
        ]);

        // Check book availability
        $book = Book::find($validated['book_id']);
        if ($book->jumlah <= 0) {
            return back()->with('error', 'Buku tidak tersedia!')->withInput();
        }

        // Create borrowing
        Borrowing::create($validated);

        // Decrease book stock
        $book->decrement('jumlah');

        return redirect()->route('borrowings.index')
                        ->with('success', 'Peminjaman berhasil dicatat!');
    }

    /**
     * Display the specified resource.
     */
    public function show(Borrowing $borrowing)
    {
        $borrowing->load(['user', 'book']);
        return view('borrowings.show', compact('borrowing'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Borrowing $borrowing)
    {
        $users = User::where('role', 'Siswa')->get();
        $books = Book::all();
        return view('borrowings.edit', compact('borrowing', 'users', 'books'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Borrowing $borrowing)
    {
        $validated = $request->validate([
            'user_id' => 'required|exists:users,id',
            'book_id' => 'required|exists:books,id',
            'tanggal_pinjam' => 'required|date',
            'tanggal_jatuh_tempo' => 'required|date|after:tanggal_pinjam',
            'catatan' => 'nullable|string',
        ]);

        $borrowing->update($validated);

        return redirect()->route('borrowings.index')
                        ->with('success', 'Peminjaman berhasil diperbarui!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Borrowing $borrowing)
    {
        // Return book stock if not returned yet
        if ($borrowing->status === 'Dipinjam') {
            $borrowing->book->increment('jumlah');
        }

        $borrowing->delete();

        return redirect()->route('borrowings.index')
                        ->with('success', 'Data peminjaman berhasil dihapus!');
    }

    /**
     * Return a borrowed book
     */
    public function return(Borrowing $borrowing)
    {
        if ($borrowing->status !== 'Dipinjam') {
            return back()->with('error', 'Buku sudah dikembalikan!');
        }

        $borrowing->update([
            'tanggal_kembali' => now(),
            'status' => now()->gt($borrowing->tanggal_jatuh_tempo) ? 'Terlambat' : 'Dikembalikan',
        ]);

        // Increase book stock
        $borrowing->book->increment('jumlah');

        return redirect()->route('borrowings.index')
                        ->with('success', 'Buku berhasil dikembalikan!');
    }

    /**
     * Display borrowing report
     */
    public function report(Request $request)
    {
        $query = Borrowing::with(['user', 'book']);

        // Filter by date range
        if ($request->has('tanggal_dari') && $request->tanggal_dari != '') {
            $query->whereDate('tanggal_pinjam', '>=', $request->tanggal_dari);
        }

        if ($request->has('tanggal_sampai') && $request->tanggal_sampai != '') {
            $query->whereDate('tanggal_pinjam', '<=', $request->tanggal_sampai);
        }

        // Filter by status
        if ($request->has('status') && $request->status != '') {
            $query->where('status', $request->status);
        }

        $borrowings = $query->orderBy('tanggal_pinjam', 'desc')->get();

        // Statistics
        $totalPeminjaman = $borrowings->count();
        $totalDipinjam = $borrowings->where('status', 'Dipinjam')->count();
        $totalDikembalikan = $borrowings->whereIn('status', ['Dikembalikan', 'Terlambat'])->count();
        $totalTerlambat = $borrowings->where('status', 'Terlambat')->count();

        return view('borrowings.report', compact(
            'borrowings',
            'totalPeminjaman',
            'totalDipinjam',
            'totalDikembalikan',
            'totalTerlambat'
        ));
    }
}
