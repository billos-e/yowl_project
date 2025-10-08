<?php

namespace App\Http\Controllers;

use App\Models\Follow;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class FollowController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
    }

    public function follow($id)
    {
        $me = auth()->id();

        if ($me == $id) {
            return response()->json(['message' => 'You cannot follow yourself'], 400);
        }

        DB::table('follows')->updateOrInsert([
            'follower_id' => $me,
            'followed_id' => $id
        ]);

        return response()->json(['message' => "Tu suis maintenant l’utilisateur $id"]);
    }

    public function unfollow($id)
    {
        $me = auth()->id();

        DB::table('follows')
            ->where('follower_id', $me)
            ->where('followed_id', $id)
            ->delete();

        return response()->json(['message' => "You do not follow anymore $id"]);
    }

   public function isFollowing($id)
   {
       $me = auth()->id();


       $exists = DB::table('follows')
           ->where('follower_id', $me)
           ->where('followed_id', $id)
           ->exists();

       return response()->json(['is_following' => $exists]);
   }





    public function followers($id)
    {
        $followers = DB::table('follows')
            ->join('users', 'follows.follower_id', '=', 'users.id')
            ->where('followed_id', $id)
            ->select('users.*')
            ->get();

        return response()->json($followers);
    }

    // Voir les personnes que l’utilisateur suit
    public function followings($id)
    {
        $followings = DB::table('follows')
            ->join('users', 'follows.followed_id', '=', 'users.id')
            ->where('follower_id', $id)
            ->select('users.*')
            ->get();

        return response()->json($followings);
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
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(Follow $follow)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Follow $follow)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Follow $follow)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Follow $follow)
    {
        //
    }
}
