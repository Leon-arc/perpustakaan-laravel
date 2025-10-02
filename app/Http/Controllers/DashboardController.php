<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Borrowing;
use App\Models\Category;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        // Statistics
        $totalBooks = Book::count();
        $totalCategories = Category::count();
        $totalUsers = User::count();
        $totalBorrowings = Borrowing::count();
        
        // Book statistics
        $totalStock = Book::sum('jumlah');
        $booksByCategory = Category::withCount('books')->orderBy('books_count', 'desc')->take(5)->get();
        $booksByYear = Book::select('tahun_terbit', DB::raw('count(*) as total'))
                           ->groupBy('tahun_terbit')
                           ->orderBy('tahun_terbit', 'desc')
                           ->take(6)
                           ->get();
        
        // Borrowing statistics
        $activeBorrowings = Borrowing::where('status', 'Dipinjam')->count();
        $returnedBorrowings = Borrowing::where('status', 'Dikembalikan')->count();
        $overdueBorrowings = Borrowing::where('status', 'Terlambat')->count();
        
        // Recent borrowings
        $recentBorrowings = Borrowing::with(['user', 'book'])
                                     ->latest()
                                     ->take(5)
                                     ->get();
        
        // Popular books (most borrowed)
        $popularBooks = Book::withCount('borrowings')
                           ->orderBy('borrowings_count', 'desc')
                           ->take(5)
                           ->get();
        
        // User statistics by role
        $usersByRole = User::select('role', DB::raw('count(*) as total'))
                          ->groupBy('role')
                          ->get();
        
        // Latest books
        $latestBooks = Book::with('category')
                          ->latest()
                          ->take(5)
                          ->get();

        return view('dashboard.index', compact(
            'totalBooks',
            'totalCategories',
            'totalUsers',
            'totalBorrowings',
            'totalStock',
            'booksByCategory',
            'booksByYear',
            'activeBorrowings',
            'returnedBorrowings',
            'overdueBorrowings',
            'recentBorrowings',
            'popularBooks',
            'usersByRole',
            'latestBooks'
        ));
    }
}
