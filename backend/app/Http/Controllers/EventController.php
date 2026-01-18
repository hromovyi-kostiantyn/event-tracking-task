<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreEventRequest;
use App\Http\Resources\EventResource;
use App\Services\EventService;
use Illuminate\Http\JsonResponse;

class EventController extends Controller
{
    public function __construct(
        private readonly EventService $eventService
    ) {}

    public function store(StoreEventRequest $request): JsonResponse
    {
        $result = $this->eventService->createEvent($request->validated());

        return (new EventResource($result['event']))
            ->response()
            ->setStatusCode($result['created'] ? 201 : 200);
    }

    public function todayStats(): JsonResponse
    {
        return response()->json(
            $this->eventService->getTodayStats()
        );
    }
}
