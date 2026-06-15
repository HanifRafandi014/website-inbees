<?php

namespace App\Http\Controllers;

use App\Models\Event;
use App\Models\EventRegistration;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class EventController extends Controller
{
    public function index()
    {
        $events = Event::published()
            ->orderBy('start_date', 'desc')
            ->paginate(12);

        return view('events.index', compact('events'));
    }

    public function show($slug)
    {
        $event = Event::where('slug', $slug)
            ->published()
            ->firstOrFail();

        return view('events.show', compact('event'));
    }

    public function register(Request $request, $slug)
    {
        $event = Event::where('slug', $slug)->firstOrFail();

        // Validasi
        if (!$event->is_registration_open) {
            return back()->with('error', 'Registration is closed for this event.');
        }

        if ($event->isFull()) {
            return back()->with('error', 'This event is already full.');
        }

        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'phone' => 'required|string|max:20',
            'institution' => 'required|string|max:255',
        ]);

        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }

        // Check double registration
        $existingReg = EventRegistration::where('event_id', $event->id)
            ->where('email', $request->email)
            ->first();

        if ($existingReg) {
            return back()->with('error', 'You have already registered for this event.');
        }

        // Create registration
        EventRegistration::create([
            'event_id' => $event->id,
            'name' => $request->name,
            'email' => $request->email,
            'phone' => $request->phone,
            'institution' => $request->institution,
            'status' => 'pending',
        ]);

        return back()->with('success', 'Registration successful! We will contact you soon.');
    }
}