<?php

namespace App\Http\Controllers\Api\V2;

use App\Http\Controllers\Controller;
use App\Models\Joke;
use App\Models\Vote;
use Illuminate\Http\Request;

class VoteController extends Controller
{
    public function like(Joke $joke, Request $request)
    {
        return $this->handleVote($joke, 1, $request->user()->id);
    }

    public function dislike(Joke $joke, Request $request)
    {
        return $this->handleVote($joke, -1, $request->user()->id);
    }

    private function handleVote(Joke $joke, int $newVote, int $userId)
    {
        $vote = Vote::where('joke_id', $joke->id)
            ->where('user_id', $userId)
            ->first();

        $previousVote = $vote?->vote ?? 0;

        if ($vote) {
            $vote->update(['vote' => $newVote]);
        } else {
            $vote = $joke->votes()->create([
                'user_id' => $userId,
                'vote' => $newVote,
            ]);
        }

        $likes = $joke->votes()->where('vote', 1)->count();
        $dislikes = $joke->votes()->where('vote', -1)->count();

        return response()->json([
            'message' => 'Vote updated',
            'previous_vote' => $previousVote,
            'current_vote' => $vote->vote,
            'likes' => $likes,
            'dislikes' => $dislikes,
        ]);
    }
}
