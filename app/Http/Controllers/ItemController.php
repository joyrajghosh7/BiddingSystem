<?php

namespace App\Http\Controllers;

use App\Models\Item;
use Illuminate\Http\Request;

class ItemController extends Controller
{
    /**
     * Homepage - show featured, ending soon, and newest items.
     */
    public function home()
    {
        $featured = Item::inRandomOrder()->take(3)->get();
        $endingSoon = Item::where('ends_at', '>', now())
            ->orderBy('ends_at')
            ->take(3)
            ->get();
        $newest = Item::latest()->take(3)->get();

        return view('home', compact('featured', 'endingSoon', 'newest'));
    }

    /**
     * Item listing page with search.
     */
    public function index(Request $request)
    {
        $q = $request->input('q');

        $items = Item::query()
            ->when($q, function ($query) use ($q) {
                $query->where(function ($inner) use ($q) {
                    $inner->where('title', 'like', "%{$q}%")
                          ->orWhere('description', 'like', "%{$q}%");
                });
            })
            ->where('status', 'active')
            ->orderByRaw('CASE WHEN ends_at IS NULL THEN 1 ELSE 0 END, ends_at ASC') // ending soon first
            ->paginate(12)
            ->withQueryString();

        return view('items.index', compact('items', 'q'));
    }

    /**
     * Single item details + bids.
     */
    public function show(Item $item)
    {
        abort_unless($item->status === 'active', 404);

        $bids = $item->bids()->latest()->paginate(10);

        return view('items.show', compact('item', 'bids'));
    }
}
