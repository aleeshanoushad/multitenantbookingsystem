<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\BookingStoreRequest;
use App\Http\Requests\BookingUpdateRequest;
use App\Models\Booking;
use App\Models\BookingAnalytics;
use App\Models\Tenant;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Symfony\Component\HttpFoundation\Response;

class BookingController extends Controller
{
    protected function resolveTenantOrFail(Request $request): Tenant
    {
        $slug = $request->get('tenant_slug') ?? $request->header('X-Tenant');

        $tenant = Tenant::query()
            ->where('slug', $slug)
            ->where('active', true)
            ->first();

        if (! $tenant) {
            abort(Response::HTTP_BAD_REQUEST, 'Invalid or inactive tenant.');
        }

        return $tenant;
    }

    protected function logAnalytics(?Tenant $tenant, ?Booking $booking, string $operation, Request $request, array $payload = []): void
    {
        BookingAnalytics::create([
            'tenant_id' => $tenant?->id,
            'booking_id' => $booking?->id,
            'operation' => $operation,
            'payload' => $payload,
            'performed_at' => now(),
            'performed_by' => optional($request->user())->id,
            'ip_address' => $request->ip(),
            'user_agent' => $request->userAgent(),
        ]);
    }

    public function store(BookingStoreRequest $request)
    {
        $tenant = $this->resolveTenantOrFail($request);

        $data = $request->validated();

        $booking = Booking::create([
            'tenant_id' => $tenant->id,
            'user_id' => optional($request->user())->id,
            'reference' => Str::uuid()->toString(),
            'customer_name' => $data['customer_name'],
            'customer_email' => $data['customer_email'] ?? null,
            'customer_phone' => $data['customer_phone'] ?? null,
            'resource_type' => $data['resource_type'] ?? null,
            'resource_id' => $data['resource_id'] ?? null,
            'start_at' => $data['start_at'],
            'end_at' => $data['end_at'],
            'status' => $data['status'] ?? 'pending',
            'meta' => $data['meta'] ?? null,
        ]);

        $this->logAnalytics($tenant, $booking, 'created', $request, [
            'booking' => $booking->toArray(),
        ]);

        return response()->json([
            'data' => $booking,
        ], Response::HTTP_CREATED);
    }

    public function index(Request $request)
    {
        $tenant = $this->resolveTenantOrFail($request);

        $query = Booking::query()->where('tenant_id', $tenant->id);

        if ($status = $request->query('status')) {
            $query->where('status', $status);
        }

        if ($from = $request->query('from')) {
            $query->where('start_at', '>=', $from);
        }

        if ($to = $request->query('to')) {
            $query->where('end_at', '<=', $to);
        }

        if ($reference = $request->query('reference')) {
            $query->where('reference', $reference);
        }

        $perPage = (int) $request->query('per_page', 15);

        $bookings = $query->orderByDesc('start_at')->paginate($perPage);

        $this->logAnalytics($tenant, null, 'listed', $request, [
            'filters' => $request->query(),
            'page' => $bookings->currentPage(),
        ]);

        return response()->json($bookings);
    }

    public function show(Request $request, int $id)
    {
        $tenant = $this->resolveTenantOrFail($request);

        $booking = Booking::where('tenant_id', $tenant->id)->findOrFail($id);

        $this->logAnalytics($tenant, $booking, 'viewed', $request);

        return response()->json([
            'data' => $booking,
        ]);
    }

    public function update(BookingUpdateRequest $request, int $id)
    {
        $tenant = $this->resolveTenantOrFail($request);

        $booking = Booking::where('tenant_id', $tenant->id)->findOrFail($id);

        $data = $request->validated();

        $booking->fill($data);
        $booking->save();

        $this->logAnalytics($tenant, $booking, 'updated', $request, [
            'changes' => $data,
        ]);

        return response()->json([
            'data' => $booking,
        ]);
    }

    public function destroy(Request $request, int $id)
    {
        $tenant = $this->resolveTenantOrFail($request);

        $booking = Booking::where('tenant_id', $tenant->id)->findOrFail($id);

        $booking->status = 'cancelled';
        $booking->save();

        $this->logAnalytics($tenant, $booking, 'cancelled', $request);

        return response()->json([
            'message' => 'Booking cancelled successfully.',
            'data' => $booking,
        ]);
    }
}

