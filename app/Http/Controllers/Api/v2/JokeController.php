<?php

namespace App\Http\Controllers\Api\v2;

use App\Http\Controllers\Controller;
use App\Models\Joke;
use App\Responses\ApiResponse;
use Illuminate\Http\Request;

class JokeController extends Controller
{
    /**
     * Display a listing of the Jokess.
     *
     * @return \Illuminate\Http\JsonResponse
     */
    public function index()
    {
        $jokes = Joke::all();
        return ApiResponse::success($jokes, "Jokes retrieved");
    }

    /**
     * Store a newly created Joke in storage.
     *
     * 
     * @param Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => ['string', 'required', 'min:4'],
            
        'content',
        'user_id',
        'published_at',
        ]);

        $joke = Joke::create($validated);

        return ApiResponse::success($joke, 'Joke created', 201);
    }

    /**
     * Display the specified Joke.
     *
     * @param string $id
     * @return \Illuminate\Http\JsonResponse
     */
    public function show(string $id)
    {
        $joke = Joke::whereId($id)->get();

        if (count($joke) === 0) {
            return ApiResponse::error($joke, "Joke not found", 404);
        }
        return ApiResponse::success($joke, "Joke retrieved");
    }

    /**
     * Update the specified Joke in storage.
     *
     * @param Request $request
     * @param string $id
     * @return void
     */
    public function update(Request $request, string $id)
    {
        $joke = Joke::find($id);
        if (!$joke) {
            return ApiResponse::error(null, "Joke not found", 404);
        }
        $joke->update($validated);
        return ApiResponse::success($joke, 'Joke updated');

    }

    /**
     * Remove the specified Joke from storage.
     *
     * @param string $id
     * @return void
     */
    public function destroy(string $id)
    {
        $joke = Joke::find($id);
        if (!$joke) {
            return ApiResponse::error(null, "Joke not found", 404);
        }
        $joke->delete(); // soft delete
        return ApiResponse::success(null, 'Joke deleted');

    }

    /**
     * Show all soft deleted Categories
     *
     * @param Request $request
     * @return void
     */
    public function trash(Request $request)
    {
        $trashed = Joke::onlyTrashed()->get();
        return ApiResponse::success($trashed, 'Trashed categories retrieved');
    }

    /**
     * Recover all soft deleted categories from trash
     *
     * @return void
     */
    public function recoverAll()
    {
        $categories = Joke::onlyTrashed()->restore();
        return ApiResponse::success($categories, 'All categories recovered');
    }

    /**
     * Remove all soft deleted categories from trash
     *
     * @return void
     */
    public function removeAll()
    {
        $categories = Joke::onlyTrashed()->forceDelete();
    
        return ApiResponse::success($categories, 'All categories permanently deleted');
    }

    /** 
     * Recover specified soft deleted joke from trash
     *
     * @param string $id
     * @return void
     */
    public function recoverOne(string $id)
    {
        $joke = Joke::onlyTrashed()->whereId($id);
        if (!$joke) {
            return ApiResponse::error(null, 'Joke not found', 404);
        }
        $joke->restore();
        return ApiResponse::success($joke, 'Joke recovered');
    }

    /**
     * Remove specified soft deleted joke from trash
     *
     * @param string $id
     * @return void
     */
    public function removeOne(string $id)
    {
        $joke = Joke::onlyTrashed()->whereId($id);
        if (!$joke) {
            return ApiResponse::error(null, 'Joke not found', 404);
        }
        $joke->forceDelete();
        return ApiResponse::success($joke, 'Joke permanently deleted');
    }
}
