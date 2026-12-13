<?php

namespace App\Http\Controllers;

use App\Models\{Book, Borrowing, User};
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function __invoke(Request $request)
    {
        $me = $request->user();
        $admin = $me->isAdmin();

        // User: sariling records lang. Admin: lahat.
        $mine = fn () => Borrowing::query()->when(! $admin, fn ($q) => $q->where('user_id', $me->id));

        $copies = (int) Book::sum('copies');
        $out = Borrowing::whereIn('status', ['pending', 'borrowed'])->count();

        $stats = [
            'titles'  => Book::count(),
            'onShelf' => max(0, $copies - $out),
            'active'  => $mine()->whereIn('status', ['pending', 'borrowed'])->count(),
            'overdue' => $mine()->where('status', 'borrowed')->whereDate('due_date', '<', today())->count(),
            'pending' => $admin ? Borrowing::where('status', 'pending')->count() : null,
            'readers' => $admin ? User::count() : null,
        ];

        $categories = Book::query()->selectRaw('category, count(*) as n')
            ->groupBy('category')->orderByDesc('n')->limit(5)->get();

        $recent = $mine()->with(['book:id,title', 'user:id,name'])->latest()->limit(6)->get();

        return view('dashboard', compact('stats', 'categories', 'recent'));
    }
}
