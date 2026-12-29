<?php

namespace App\Http\Controllers;

use App\Models\BookingRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class BookingRequestController extends Controller
{
    public function index(): View
    {
        $requests = BookingRequest::query()
            ->with(['booking.creator:id,name', 'reviewer:id,name'])
            ->latest()
            ->paginate(12);

        return view('modules.bookings.requests', compact('requests'));
    }

    public function review(Request $request, BookingRequest $bookingRequest): RedirectResponse
    {
        abort_unless($request->user()->isAdmin(), 403);

        $validated = $request->validate([
            'status' => ['required', 'in:approved,rejected'],
            'remarks' => ['nullable', 'string', 'max:2000'],
        ]);

        $bookingRequest->update([
            'status' => $validated['status'],
            'remarks' => $validated['remarks'] ?? null,
            'reviewed_by' => $request->user()->id,
            'reviewed_at' => now(),
        ]);

        return redirect()->route('bookings.requests.index')->with('success', 'Booking request '.$validated['status'].'.');
    }
}
