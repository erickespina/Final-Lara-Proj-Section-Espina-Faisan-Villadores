<?php

namespace App\Http\Controllers;

use App\Http\Requests\RequiredResourceForm;
use App\Models\Booking;
use App\Models\RequiredResource;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class RequiredResourceController extends Controller
{
    public function index(): View
    {
        $resources = RequiredResource::query()
            ->with(['booking:id,event_name,event_date,venue,user_id', 'booking.creator:id,name', 'reviewer:id,name'])
            ->latest()
            ->paginate(15);

        return view('modules.bookings.resources', compact('resources'));
    }

    public function manage(Request $request, Booking $booking): View
    {
        abort_unless($request->user()->isOfficer(), 403);

        $booking->load(['requiredResources' => fn ($query) => $query->latest()]);

        return view('modules.bookings.manage-resources', compact('booking'));
    }

    public function store(RequiredResourceForm $request, Booking $booking): RedirectResponse
    {
        $booking->requiredResources()->create($request->validated() + ['status' => 'pending']);

        return redirect()->route('bookings.resources.manage', $booking)->with('success', 'Resource request submitted for Admin approval.');
    }

    public function update(RequiredResourceForm $request, Booking $booking, RequiredResource $requiredResource): RedirectResponse
    {
        abort_unless($requiredResource->booking_id === $booking->id, 404);
        $requiredResource->update($request->validated() + [
            'status' => 'pending',
            'reviewed_by' => null,
            'reviewed_at' => null,
            'review_remarks' => null,
        ]);

        return redirect()->route('bookings.resources.manage', $booking)->with('success', 'Resource request updated and sent for Admin approval.');
    }

    public function cancel(Request $request, RequiredResource $requiredResource): RedirectResponse
    {
        abort_unless($request->user()->isOfficer(), 403);
        abort_unless($requiredResource->status === 'pending', 403);
        $requiredResource->update(['status' => 'cancelled']);

        return redirect()->route('bookings.resources.manage', $requiredResource->booking)->with('success', 'Pending resource request cancelled.');
    }

    public function review(Request $request, RequiredResource $requiredResource): RedirectResponse
    {
        abort_unless($request->user()->isAdmin(), 403);

        $validated = $request->validate([
            'status' => ['required', 'in:approved,rejected'],
            'review_remarks' => ['nullable', 'string', 'max:2000'],
        ]);

        $requiredResource->update([
            'status' => $validated['status'],
            'review_remarks' => $validated['review_remarks'] ?? null,
            'reviewed_by' => $request->user()->id,
            'reviewed_at' => now(),
        ]);

        return redirect()->route('bookings.resources.index')->with('success', 'Resource request '.$validated['status'].'.');
    }
}
