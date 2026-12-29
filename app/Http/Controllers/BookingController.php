<?php

namespace App\Http\Controllers;

use App\Http\Requests\BookingRequestForm;
use App\Models\Booking;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class BookingController extends Controller
{
    public function index(): View
    {
        $bookings = Booking::query()
            ->with(['creator:id,name', 'requests' => fn ($query) => $query->latest()])
            ->latest('event_date')
            ->paginate(12);

        return view('modules.bookings.index', compact('bookings'));
    }

    public function create(Request $request): View
    {
        abort_unless($request->user()->isOfficer(), 403);

        return view('modules.bookings.create', ['booking' => new Booking]);
    }

    public function store(BookingRequestForm $request): RedirectResponse
    {
        $booking = $request->user()->bookings()->create($request->validated() + ['status' => 'upcoming']);
        $booking->requests()->create(['status' => 'pending']);

        return redirect()->route('bookings.index')->with('success', 'Booking submitted. It is waiting for Admin approval.');
    }

    public function edit(Request $request, Booking $booking): View
    {
        abort_unless($request->user()->isOfficer(), 403);

        return view('modules.bookings.edit', compact('booking'));
    }

    public function update(BookingRequestForm $request, Booking $booking): RedirectResponse
    {
        $booking->update($request->validated());

        if ($booking->requests()->latest()->value('status') !== 'pending') {
            $booking->requests()->create(['status' => 'pending']);
        }

        return redirect()->route('bookings.index')->with('success', 'Booking updated and sent for Admin review.');
    }
}
