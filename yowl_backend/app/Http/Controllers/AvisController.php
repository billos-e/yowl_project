<?php

namespace App\Http\Controllers;

use App\Models\Avis;
use Illuminate\Http\Request;
use Embed\Embed;
use App\Models\User;

class AvisController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {

        $query=Avis::with('user', 'replies' )
                           ->whereNull('parent_id');

            if ($request->filled('search')) {
                            $request->validate([
                            'search' => 'string',
                               ]);
                           $search = $request->input('search');

                           return $query
                               ->where(function ($query) use ($search) {
                                   $query->where('title', 'LIKE', "%{$search}%")
                                        ->orWhere('content', 'LIKE', "%{$search}%");
                               })

                               ->latest()
                             ->get();
             }

         if ($request->filled('order')) {

             if ($request->input('order') === '1') {

             $query
             ->orderBy('title');
             }
             else {

             $query
                          ->orderByDesc('title');
             }
         }

         if ($request->filled('by_title')) {

            $query
                         ->where('site_title', '=',  $request->input('by_title'));

         }


        $query->latest();

          return $query->get();

    }

    public function getAvisByUser(User $user)
    {

        return response()->json($user->avis()
            ->with( 'user', 'replies.user')
            ->whereNull('parent_id')
            ->latest()
            ->get(), 201);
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
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title'     => 'nullable|string',
            'content'     => 'required|string',
            'site_url' => 'nullable|url',
            'parent_id'   => 'nullable|integer'
        ]);
        $embed = new Embed();

        if($request->site_url) {
            $info = $embed->get($request->site_url);
            $urle= $info->image;
        }


        $avis = Avis::create([
            'user_id'     => auth()->id(), // qui a posté
            'title' => $validated['title'] ?? null,
            'content'     => $validated['content'],
            'site_url' => $validated['site_url'] ?? null,
            'site_title' => $info->title ?? null,
            'site_image' => $info->image ?? null,
            'parent_id'   => $validated['parent_id'] ?? null,
        ]);

        return response()->json($avis, 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(Avis $avis)
    {
        return response()->json($avis->load('user', 'replies'), 201);

    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Avis $avis)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Avis $avis)
    {

        if ($avis->user_id !== auth()->id()) {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        $validated = $request->validate([
            'content' => 'required|string'
        ]);

        $avis->update($validated);

        return response()->json($avis);

    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Avis $avis)
    {
        if ($avis->user_id !== auth()->id() && !boolval(auth()->user()->is_admin) ) {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        $avis->delete();
         if (!$avis->parent_id) {
                 return response()->json(['message' => 'Deleted successfully']);

         }
    }
}
