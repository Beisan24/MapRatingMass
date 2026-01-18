<?php

namespace App\Http\Controllers;

use App\Http\Requests\ReviewFormRequest;
use App\Models\Review;
use Illuminate\Http\Request;

class ReviewController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(ReviewFormRequest $request)
    {
        if ($request->user()->reviews()->wherePlace_id($request->place_id)->exists()) {
            return redirect(url()->previous() . "#review-div")->with('fail', 'لقد قيّمت هذا الموقع مسبقًا');
        }
        $review = Review::create($request->all() + ['user_id' => auth()->id()]);
        return redirect(url()->previous() . "#review-div")->with('success', 'تم بنجاح إضافة مراجعة');
    }

    /**
     * Display the specified resource.
     */
    public function show(Review $review)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Review $review)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Review $review)
    {
        if ($review->user_id !== auth()->id()) {
            abort(403);
        }

        $review->update([
            'service_rating' => $request->service_rating,
            'quality_rating' => $request->quality_rating,
            'cleanliness_rating' => $request->cleanliness_rating,
            'pricing_rating' => $request->pricing_rating,
            'review' => $request->review,
        ]);

        return redirect(url()->previous() . "#review-div")
            ->with('success', 'تم تعديل التقييم بنجاح');
    }



    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Review $review)
    { {
            if ($review->user_id !== auth()->id() && auth()->user()->role !== 'admin') {
                abort(403);
            }

            $review->delete();

            return redirect(url()->previous() . "#review-div")
                ->with('success', 'تم حذف التقييم بنجاح');
        }
    }
}
