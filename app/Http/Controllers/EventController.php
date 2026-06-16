<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Event;
use Illuminate\Support\Facades\Auth;

class EventController extends Controller
{
    public function destroy($id)
{
    // Find the show by its ID
    $event = \App\Models\Event::findOrFail($id);
    
    // This will automatically TRIGGER a Soft Delete because of our model setup!
    $event->delete(); 

    // Send the user back to the main list with a success message
    return redirect()->route('events.index')->with('success', 'Show hidden successfully.');
}
    public function index()
    {
        $events = Event::orderBy('event_date', 'asc')->get();
        return view('events.index', compact('events'));
    }

    public function create()
    {
        return view('events.create');
    }

    public function store(Request $request)
    {
        // 1. We added an image rule to the validation
        $request->validate([
            'title' => 'required|max:255',
            'description' => 'required',
            'venue' => 'required',
            'event_date' => 'required|date',
            'image' => 'nullable|image|mimes:jpeg,png,jpg|max:2048' // Max 2MB
        ]);

        // 2. Check if they uploaded an image, and if so, save it
        $path = null;
        if ($request->hasFile('image')) {
            // Saves it into a folder called "posters" on your server
            $path = $request->file('image')->store('posters', 'public');
        }

        // 3. Save to database
        Event::create([
            'title' => $request->title,
            'description' => $request->description,
            'venue' => $request->venue,
            'event_date' => $request->event_date,
            'image_path' => $path, // Save the file path
            'user_id' => 1
        ]);

        return redirect('/events')->with('success', 'Art show with poster posted successfully!');
    }
}