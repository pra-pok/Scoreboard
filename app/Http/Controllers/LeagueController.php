<?php

namespace App\Http\Controllers;

use App\Models\League;
use App\Models\Team;
use App\Models\Player;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class LeagueController extends Controller
{
    public function index()
    {
        $leagues = League::with(['teams.players'])->get();
        return response()->json($leagues);
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'duration' => 'nullable|integer|min:1',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $league = League::create([
            'name' => $request->name,
            'duration' => $request->duration,
            'status' => 'not_started'
        ]);

        return response()->json($league->load('teams'), 201);
    }

    public function show($id)
    {
        $league = League::with(['teams.players', 'teams.events'])->findOrFail($id);
        return response()->json($league);
    }

    public function update(Request $request, $id)
    {
        $league = League::findOrFail($id);

        $validator = Validator::make($request->all(), [
            'name' => 'sometimes|string|max:255',
            'duration' => 'nullable|integer|min:1',
            'start_date' => 'nullable|date',
            'end_date' => 'nullable|date|after:start_date',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $league->update($request->only(['name', 'duration', 'start_date', 'end_date']));

        return response()->json($league->load('teams'));
    }

    public function destroy($id)
    {
        $league = League::findOrFail($id);
        $league->delete();
        return response()->json(['message' => 'League deleted successfully']);
    }

    public function start($id)
    {
        $league = League::findOrFail($id);

        if ($league->status === 'ongoing') {
            return response()->json(['error' => 'League is already started'], 400);
        }

        if ($league->status === 'ended') {
            return response()->json(['error' => 'Cannot start an ended league'], 400);
        }

        $league->update([
            'status' => 'ongoing',
            'start_date' => now()
        ]);

        return response()->json($league->load('teams'));
    }

    public function end($id)
    {
        $league = League::findOrFail($id);

        if ($league->status === 'ended') {
            return response()->json(['error' => 'League is already ended'], 400);
        }

        // Calculate wins/losses for teams
        $teams = $league->teams;
        if ($teams->count() === 2) {
            $team1 = $teams->first();
            $team2 = $teams->last();

            if ($team1->final_score > $team2->final_score) {
                $team1->increment('wins');
                $team2->increment('losses');
            } elseif ($team2->final_score > $team1->final_score) {
                $team2->increment('wins');
                $team1->increment('losses');
            }
        }

        // Free players from teams when league ends
        $playerIds = Player::whereHas('team', function($query) use ($league) {
            $query->where('league_id', $league->id);
        })->pluck('id');

        Player::whereIn('id', $playerIds)->update(['team_id' => null]);

        // Reset team scores for this league
        Team::where('league_id', $league->id)->update([
            'final_score' => 0,
            'field_goal_score' => 0
        ]);

        $league->update([
            'status' => 'ended',
            'end_date' => now()
        ]);

        return response()->json($league->load('teams'));
    }

    public function registerTeams(Request $request, $id)
    {
        $league = League::findOrFail($id);

        if ($league->status !== 'not_started') {
            return response()->json(['error' => 'Teams can only be registered when league has not started. Please reset the league first.'], 400);
        }

        $validator = Validator::make($request->all(), [
            'team_ids' => 'required|array|min:1|max:2',
            'team_ids.*' => 'required|exists:teams,id',
            'player_ids' => 'required|array'
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        // Collect all player IDs from all teams
        $allPlayerIds = [];
        foreach ($request->player_ids as $teamId => $teamPlayerIds) {
            if (is_array($teamPlayerIds)) {
                $allPlayerIds = array_merge($allPlayerIds, $teamPlayerIds);
            }
        }

        // Check if players are already assigned to teams
        $assignedPlayers = Player::whereIn('id', $allPlayerIds)
            ->whereNotNull('team_id')
            ->pluck('id');

        if ($assignedPlayers->count() > 0) {
            return response()->json([
                'error' => 'Some players are already assigned to teams',
                'player_ids' => $assignedPlayers
            ], 400);
        }

        // Check for duplicate players across teams
        if (count($allPlayerIds) !== count(array_unique($allPlayerIds))) {
            return response()->json(['error' => 'Duplicate players are not allowed'], 400);
        }

        // Assign teams to league
        Team::whereIn('id', $request->team_ids)->update(['league_id' => $league->id]);

        // Assign players to teams
        // player_ids structure: { team_id: [player_ids] }
        foreach ($request->player_ids as $teamId => $teamPlayerIds) {
            if (in_array($teamId, $request->team_ids) && is_array($teamPlayerIds)) {
                Player::whereIn('id', $teamPlayerIds)->update(['team_id' => $teamId]);
            }
        }

        return response()->json($league->load(['teams.players']));
    }

    public function reset($id)
    {
        $league = League::findOrFail($id);

        // Free all players from teams in this league
        $playerIds = Player::whereHas('team', function($query) use ($league) {
            $query->where('league_id', $league->id);
        })->pluck('id');

        Player::whereIn('id', $playerIds)->update(['team_id' => null]);

        // Remove teams from league
        Team::where('league_id', $league->id)->update(['league_id' => null]);

        // Reset team scores
        Team::whereIn('id', $league->teams->pluck('id'))->update([
            'final_score' => 0,
            'field_goal_score' => 0
        ]);

        // Reset league status
        $league->update([
            'status' => 'not_started',
            'start_date' => null,
            'end_date' => null
        ]);

        return response()->json($league->load('teams'));
    }
}
