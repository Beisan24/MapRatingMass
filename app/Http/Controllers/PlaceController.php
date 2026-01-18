<?php
namespace App\Http\Controllers;

use App\Models\Place;
use App\Traits\RateableTrait;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PlaceController extends Controller
{
    use RateableTrait;

    public function create(){
        return view('add_place');
    }

    public function store(Request $request){
        $data  = $request->except('image');

        if($request->hasFile('image')){
            $image = $request->file('image');
            $imageName = time() . '.' . $image->getClientOriginalExtension();
            $image->move(storage_path('app/public/images'), $imageName);
            $data['image'] = $imageName;
        }

        $request->user()->places()->create($data);

        return back();
    }

    public function show(Place $place){
        $place = Place::withCount('reviews')->with(['reviews' => function($query){
            $query->with('user')->withCount('likes');
        }])->find($place->id);

        $avg = $this->averageRating($place);
        return view('details', array_merge(compact('place'), $avg));
    }

    // -------- تعديل المكان --------
    public function edit(Place $place){
        if(Auth::id() !== $place->user_id && Auth::user()->role !== 'admin'){
            abort(403);
        }

        return view('edit_place', compact('place'));
    }

    public function update(Request $request, Place $place){
        if(Auth::id() !== $place->user_id && Auth::user()->role !== 'admin'){
            abort(403);
        }

        $data = $request->except('image');

        if($request->hasFile('image')){
            $image = $request->file('image');
            $imageName = time() . '.' . $image->getClientOriginalExtension();
            $image->move(storage_path('app/public/images'), $imageName);
            $data['image'] = $imageName;
        }

        $place->update($data);

        return redirect()->route('place.show', [$place->id, $place->slug])
                         ->with('success', 'تم تعديل الموقع بنجاح');
    }
public function destroy(Place $place)
{
    if (Auth::id() !== $place->user_id && Auth::user()->role !== 'admin') {
        abort(403);
    }

    if ($place->image && file_exists(storage_path('app/public/images/' . $place->image))) {
        unlink(storage_path('app/public/images/' . $place->image));
    }

    $place->delete();

    return redirect('/')->with('success', 'تم حذف الموقع بنجاح');
}


    
}
