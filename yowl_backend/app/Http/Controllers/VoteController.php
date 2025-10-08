<?php

namespace App\Http\Controllers;

use App\Models\Avis;
use App\Models\Vote;
use Illuminate\Http\Request;
use App\Models\User;

class VoteController extends Controller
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
    public function store(Request $request, Avis $avis)
    {
        $validatedData = $request->validate([
            'vote' => 'required|in:like,dislike',
        ]);

        $userId=auth()->id();

        $vote= $avis->votes()->where('user_id',$userId)->first();

        if($vote)
        {
            $vote->update([
                'vote' => $validatedData['vote'],
            ]);
        } else {

            $avis->votes()->create([
                'vote' => $validatedData['vote'],
                'user_id' => $userId,
            ]);
        }

        return response()->json ([
            'like' => $avis->votes()->where('vote','like')->count(),
            'dislike' => $avis->votes()->where('vote','dislike')->count(),
        ]);
    }

    /**
     * Display the specified resource.
     */


    public function getVotes(Avis $avis)
    {
        return response()->json ([
            'like' => $avis->votes()->where('vote','like')->count(),
            'dislike' => $avis->votes()->where('vote','dislike')->count(),
        ]);
    }

    public function getAllVotes (){

        return  Vote::all()->count();

    }

    public function getVoteByUser(User $user)
    {

        return response()->json($user->avisVotes()
            ->with('avis')
            ->get(), 201);
    }
    public function getUserperVote(Avis $avis)
    {
        return response()->json ([
            'like' => $avis->votes()->where('vote','like')->user(),
            'dislike' => $avis->votes()->where('vote','dislike')->count(),
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Vote $vote)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Vote $vote)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Vote $vote)
    {
        //
    }
}
