<?php

namespace App\Http\Controllers;

use App\Models\League;
use Illuminate\Http\Request;

class ScoreboardController extends Controller
{
    public function show($id = null)
    {
        // Get the current active league or the specified one
        if ($id) {
            $league = League::with([
                'teams' => function($query) {
                    $query->with(['players', 'events' => function($q) {
                        $q->with('player')->orderBy('created_at', 'desc');
                    }]);
                }
            ])->findOrFail($id);
        } else {
            $league = League::with([
                'teams' => function($query) {
                    $query->with(['players', 'events' => function($q) {
                        $q->with('player')->orderBy('created_at', 'desc');
                    }]);
                }
            ])->where('status', 'ongoing')->first();

            if (!$league) {
                $league = League::with([
                    'teams' => function($query) {
                        $query->with(['players', 'events' => function($q) {
                            $q->with('player')->orderBy('created_at', 'desc');
                        }]);
                    }
                ])->latest()->first();
            }
        }

        if (!$league) {
            return response()->json(['message' => 'No league found'], 404);
        }

        return response()->json($league);
    }

    public function current()
    {
        $league = League::with([
            'teams' => function($query) {
                $query->with(['players', 'events' => function($q) {
                    $q->with('player')->orderBy('created_at', 'desc')->limit(10);
                }]);
            }
        ])->where('status', 'ongoing')->first();

        if (!$league) {
            return response()->json(['message' => 'No active league'], 404);
        }

        return response()->json($league);
    }
}

