<?php

namespace App\Http\Controllers;

use App\Models\Team;
use App\Models\League;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class TeamController extends Controller
{
    public function index()
    {
        $teams = Team::with(['league', 'players'])->get();
        return response()->json($teams);
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'field_side' => 'required|in:home,away',
            'league_id' => 'nullable|exists:leagues,id',
            'halftime_alert_duration' => 'nullable|integer|min:1',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $team = Team::create($request->only([
            'name',
            'field_side',
            'league_id',
            'halftime_alert_duration'
        ]));

        return response()->json($team->load(['league', 'players']), 201);
    }

    public function show($id)
    {
        $team = Team::with(['league', 'players', 'events.player'])->findOrFail($id);
        return response()->json($team);
    }

    public function update(Request $request, $id)
    {
        $team = Team::findOrFail($id);

        $validator = Validator::make($request->all(), [
            'name' => 'sometimes|string|max:255',
            'field_side' => 'sometimes|in:home,away',
            'halftime_alert_duration' => 'nullable|integer|min:1',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $team->update($request->only(['name', 'field_side', 'halftime_alert_duration']));

        return response()->json($team->load(['league', 'players']));
    }

    public function destroy($id)
    {
        $team = Team::findOrFail($id);
        $team->delete();
        return response()->json(['message' => 'Team deleted successfully']);
    }

    public function changeFieldSide($id)
    {
        $team = Team::findOrFail($id);
        $team->field_side = $team->field_side === 'home' ? 'away' : 'home';
        $team->save();

        return response()->json($team);
    }

    public function updateScore(Request $request, $id)
    {
        $team = Team::findOrFail($id);

        $validator = Validator::make($request->all(), [
            'field_goal_score' => 'sometimes|integer|min:0',
            'final_score' => 'sometimes|integer|min:0',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $team->update($request->only(['field_goal_score', 'final_score']));

        return response()->json($team);
    }
}
