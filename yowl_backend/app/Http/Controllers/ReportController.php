<?php

namespace App\Http\Controllers;

use App\Models\Report;
use App\Models\Avis;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ReportController extends Controller
{

    public function report( $avis_id)
    {

        $me = auth()->id();

        $exists = Report::where('user_id', $me)->where('avis_id', $avis_id)->exists();


        if ($exists) {
            return response()->json(['message' => 'Vous avez déjà signalé cet avis'], 400);
        }


        Report::create([
            'user_id' => $me,
            'avis_id' => $avis_id,
        ]);

        return response()->json(['message' => 'Avis signalé avec succès']);
    }


    public function hasReported($avis_id)
    {
        $me = auth()->id();

        $hasReported = Report::where('user_id', $me)
            ->where('avis_id', $avis_id)
            ->exists();

        return response()->json(['has_reported' => $hasReported]);
    }


    public function index()
    {
        $reports = Report::with(['user', 'avis.user'])->latest()->get();

        return response()->json($reports);
    }
}
