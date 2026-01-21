<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\BookingAnalytics;
use App\Models\Tenant;
use Illuminate\Http\Request;

class AnalyticsController extends Controller
{
    public function bookings(Request $request)
    {
        $slug = $request->get('tenant_slug') ?? $request->header('X-Tenant');

        $tenant = Tenant::query()
            ->where('slug', $slug)
            ->where('active', true)
            ->first();

        $query = BookingAnalytics::query()->where('operation', 'created');

        if ($tenant) {
            $query->where('tenant_id', $tenant->id);
        }

        if ($from = $request->query('from')) {
            $query->where('performed_at', '>=', $from);
        }

        if ($to = $request->query('to')) {
            $query->where('performed_at', '<=', $to);
        }

        $totalBookings = (clone $query)->count();

        $byStatus = (clone $query)
            ->selectRaw('JSON_UNQUOTE(JSON_EXTRACT(payload, "$.booking.status")) as status, COUNT(*) as total')
            ->groupBy('status')
            ->pluck('total', 'status');

        $byDay = (clone $query)
            ->selectRaw('DATE(performed_at) as day, COUNT(*) as total')
            ->groupBy('day')
            ->orderBy('day')
            ->pluck('total', 'day');

        return response()->json([
            'data' => [
                'tenant' => $tenant ? $tenant->only(['id', 'name', 'slug']) : null,
                'total_bookings' => $totalBookings,
                'by_status' => $byStatus,
                'by_day' => $byDay,
            ],
        ]);
    }

    public function ListOfTenants(Request $request){
        $tenants = Tenant::query()
            ->where('active', true)
            ->get(['id', 'name', 'slug']);

        return response()->json([
            'data' => $tenants,
        ]);

    }
}

