<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\EventResource;
use App\Models\Event;
use App\Helpers\ApiResponse;

class EventController extends Controller
{
    public function index()
    {
        $events = Event::orderBy('event_date', 'desc')->get();

        return ApiResponse::sendResponse(
            200,
            'Fetched successfully',
            EventResource::collection($events)
        );
    }

    public function show($slug)
    {
        $event = Event::where('slug', $slug)->first();

        if (!$event) {
            return ApiResponse::sendResponse(404, 'Event not found');
        }

        return ApiResponse::sendResponse(
            200,
            'Fetched successfully',
            new EventResource($event)
        );
    }
}
