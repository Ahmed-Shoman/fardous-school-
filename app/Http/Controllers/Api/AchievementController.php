<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\AchievementResource;
use App\Models\Achievement;
use App\Helpers\ApiResponse;

class AchievementController extends Controller
{
    public function index()
    {
        $achievements = Achievement::latest()->get();

        return ApiResponse::sendResponse(
            200,
            'Fetched successfully',
            AchievementResource::collection($achievements)
        );
    }

    public function show($slug)
    {
        $achievement = Achievement::where('slug', $slug)->first();

        if (!$achievement) {
            return ApiResponse::sendResponse(404, 'Achievement not found');
        }

        return ApiResponse::sendResponse(
            200,
            'Fetched successfully',
            new AchievementResource($achievement)
        );
    }
}
