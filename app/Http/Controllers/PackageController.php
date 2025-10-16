<?php

namespace App\Http\Controllers;

use App\Models\Package;
use App\Models\Destination;
use Illuminate\Http\Request;

class PackageController extends Controller
{
    public function home(Request $request)
    {
        $popular = Package::with('coverImage')->latest()->take(6)->get();
        $destinations = Destination::orderBy('name')->get();
        return view('home', compact('popular','destinations'));
    }

    public function index(Request $request)
    {
        $q = Package::with('coverImage','destination');

        if ($request->filled('destination')) {
            $q->whereHas('destination', fn($qq)=>$qq->where('slug',$request->destination));
        }
        if ($request->filled('min_price')) $q->where('price','>=',(int)$request->min_price);
        if ($request->filled('max_price')) $q->where('price','<=',(int)$request->max_price);
        if ($request->filled('duration'))  $q->where('duration_days',(int)$request->duration);
        if ($request->filled('s'))         $q->where('title','like','%'.$request->s.'%');

        $packages = $q->paginate(9)->withQueryString();
        $destinations = Destination::orderBy('name')->get();

        return view('packages.index', compact('packages','destinations'));
    }

    public function show($slug)
    {
        $package = Package::with(['images','destination','reviews.user'])->where('slug',$slug)->firstOrFail();
        $similar = Package::with('coverImage')->where('destination_id',$package->destination_id)
                    ->where('id','!=',$package->id)->take(3)->get();
        return view('packages.show', compact('package','similar'));
    }
}
