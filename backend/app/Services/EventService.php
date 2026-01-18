<?php

namespace App\Services;

use App\Models\Event;
use Illuminate\Support\Facades\DB;

class EventService
{
    public function createEvent(array $data): array
    {
        $event = Event::firstOrCreate(
            ['idempotency_key' => $data['idempotency_key']],
            [
                'type' => $data['type'],
                'ts' => $data['ts'],
                'session_id' => $data['session_id'],
            ]
        );

        return [
            'event' => $event,
            'created' => $event->wasRecentlyCreated,
        ];
    }

    public function getTodayStats(): array
    {
        // UTC time
        $today = now('UTC')->startOfDay();

        $stats = DB::table('events')
            ->select('type', DB::raw('count(*) as count'))
            ->where('ts', '>=', $today)
            ->groupBy('type')
            ->pluck('count', 'type')
            ->toArray();

        $counts = [
            'page_view' => $stats['page_view'] ?? 0,
            'cta_click' => $stats['cta_click'] ?? 0,
            'form_submit' => $stats['form_submit'] ?? 0,
        ];

        return [
            'date' => $today->toDateString(),
            'counts' => $counts,
            'total' => array_sum($counts),
        ];
    }
}
