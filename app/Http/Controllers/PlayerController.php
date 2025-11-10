<?php

namespace App\Http\Controllers;

use App\Models\Player;
use App\Models\Team;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class PlayerController extends Controller
{
    public function index(Request $request)
    {
        $query = Player::with('team');

        // Get available players (not assigned to any team)
        if ($request->has('available') && $request->available) {
            $query->whereNull('team_id');
        }

        $players = $query->get();
        return response()->json($players);
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'team_id' => 'nullable|exists:teams,id',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $player = Player::create([
            'name' => $request->name,
            'team_id' => $request->team_id,
            'goals' => 0,
            'fouls' => 0
        ]);

        return response()->json($player->load('team'), 201);
    }

    public function show($id)
    {
        $player = Player::with(['team', 'events'])->findOrFail($id);
        return response()->json($player);
    }

    public function update(Request $request, $id)
    {
        $player = Player::findOrFail($id);

        $validator = Validator::make($request->all(), [
            'name' => 'sometimes|string|max:255',
            'goals' => 'sometimes|integer|min:0',
            'fouls' => 'sometimes|integer|min:0',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $player->update($request->only(['name', 'goals', 'fouls']));

        return response()->json($player->load('team'));
    }

    public function destroy($id)
    {
        $player = Player::findOrFail($id);
        $player->delete();
        return response()->json(['message' => 'Player deleted successfully']);
    }

    public function addGoal($id)
    {
        $player = Player::findOrFail($id);
        $player->increment('goals');
        return response()->json($player->load('team'));
    }

    public function addFoul($id)
    {
        $player = Player::findOrFail($id);
        $player->increment('fouls');
        return response()->json($player->load('team'));
    }
}
