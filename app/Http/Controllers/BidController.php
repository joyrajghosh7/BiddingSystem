<?php

namespace App\Http\Controllers;

use App\Models\Bid;
use App\Models\Item;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class BidController extends Controller
{
    public function store(Request $request, Item $item)
    {
        // Basic checks
        if (!$item->isActive()) {
            return back()->withErrors(['amount' => 'This auction has ended or is inactive.']);
        }

        // Calculate minimum allowed bid
        $min = $item->min_next_bid;

        $data = $request->validate([
            'amount'       => ['required', 'numeric', "gt:$min"],
            'bidder_name'  => ['nullable', 'string', 'max:100'],
            'bidder_email' => ['nullable', 'email', 'max:150'],
        ], [
            "amount.gt"    => "Your bid must be greater than $min.",
        ]);

        DB::transaction(function () use ($request, $item, $data) {
            // Lock the row to avoid race conditions
            $freshItem = Item::where('id', $item->id)->lockForUpdate()->first();

            $currentMin = $freshItem->min_next_bid;
            if ($data['amount'] <= $currentMin) {
                abort(400, "Bid must be greater than $currentMin.");
            }

            // Create bid (supports guest or authenticated user)
            Bid::create([
                'item_id'      => $freshItem->id,
                'user_id'      => auth()->id(),
                'bidder_name'  => $data['bidder_name'] ?? (auth()->check() ? auth()->user()->name : null),
                'bidder_email' => $data['bidder_email'] ?? (auth()->check() ? auth()->user()->email : null),
                'amount'       => $data['amount'],
                'ip_address'   => $request->ip(),
            ]);

            // Update current_price on item
            $freshItem->update(['current_price' => $data['amount']]);
        });

        return back()->with('success', 'Your bid was placed successfully!');
    }
}
