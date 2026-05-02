<?php

namespace App\Http\Controllers;

use App\Models\Review;
use App\Models\Lawyer;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ReviewController extends Controller
{
    public function store(Request $request)
    {
        $validated = $request->validate([
            'lawyer_id' => 'required|exists:lawyers,id',
            'rating' => 'required|integer|min:1|max:5',
            'comment' => 'required|string'
        ]);

        $validated['customer_id'] = Auth::id();

        Review::updateOrCreate(
            ['customer_id' => $validated['customer_id'], 'lawyer_id' => $validated['lawyer_id']],
            ['rating' => $validated['rating'], 'comment' => $validated['comment']]
        );

        // Update lawyer average rating
        $lawyerId = $validated['lawyer_id'];
        $avgRating = Review::where('lawyer_id', $lawyerId)->avg('rating');
        Lawyer::where('id', $lawyerId)->update(['rating' => $avgRating]);

        return redirect()->back()->with('success', 'Review submitted successfully.');
    }
}
