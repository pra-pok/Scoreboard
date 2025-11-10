<?php

namespace App\Http\Controllers;

use App\Models\Event;
use App\Models\Player;
use App\Models\Team;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class EventController extends Controller
{
    public function index()
    {
        $events = Event::with(['team', 'player'])->orderBy('created_at', 'desc')->get();
        return response()->json($events);
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'team_id' => 'required|exists:teams,id',
            'player_id' => 'nullable|exists:players,id',
            'type' => 'required|in:goal,foul,half_time,field_goal',
            'value' => 'nullable|integer|min:1',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $event = Event::create([
            'team_id' => $request->team_id,
            'player_id' => $request->player_id,
            'type' => $request->type,
            'value' => $request->value ?? 1
        ]);

        // Update player stats if it's a goal or foul
        if ($request->player_id) {
            $player = Player::find($request->player_id);
            if ($request->type === 'goal') {
                $player->increment('goals', $request->value ?? 1);
            } elseif ($request->type === 'foul') {
                $player->increment('fouls', $request->value ?? 1);
            }
        }

        // Update team scores
        $team = Team::find($request->team_id);
        if ($request->type === 'goal') {
            $team->increment('final_score', $request->value ?? 1);
        } elseif ($request->type === 'field_goal') {
            $team->increment('field_goal_score', $request->value ?? 1);
        }

        return response()->json($event->load(['team', 'player']), 201);
    }

    public function show($id)
    {
        $event = Event::with(['team', 'player'])->findOrFail($id);
        return response()->json($event);
    }

    public function destroy($id)
    {
        $event = Event::findOrFail($id);
        
        // Reverse the effects
        if ($event->player_id) {
            $player = Player::find($event->player_id);
            if ($event->type === 'goal') {
                $player->decrement('goals', $event->value);
            } elseif ($event->type === 'foul') {
                $player->decrement('fouls', $event->value);
            }
        }

        $team = Team::find($event->team_id);
        if ($event->type === 'goal') {
            $team->decrement('final_score', $event->value);
        } elseif ($event->type === 'field_goal') {
            $team->decrement('field_goal_score', $event->value);
        }

        $event->delete();
        return response()->json(['message' => 'Event deleted successfully']);
    }
}
