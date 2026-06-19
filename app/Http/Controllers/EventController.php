<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Event;
use App\Models\Category;
use Illuminate\Support\Str;

class EventController extends Controller
{
    /**
     * Display a listing of active and soft-deleted events (READ).
     */
    public function index()
    {
        /** @var \App\Models\Event|\Illuminate\Database\Eloquent\Builder $eventModel */
        $events = Event::with(['category', 'comments.user'])->get(); 
        $trashedEvents = Event::onlyTrashed()->get(); 

        return view('events.index', compact('events', 'trashedEvents'));
    }

    /**
     * Show the form for creating a new event.
     */
    public function create()
    {
        $categories = Category::all();
        return view('events.create', compact('categories'));
    }

    /**
     * Store a newly created event in storage (CREATE).
     */
    public function store(Request $request)
    {
        if (!auth()->check() || auth()->user()->role !== 'admin') {
            abort(403, 'Unauthorized action.');
        }

        $request->validate([
            'title' => 'required|min:3|max:255',
            'description' => 'required|min:10',
            'venue' => 'required|string|max:255',
            'event_date' => 'required',
            'category_id' => 'nullable|exists:categories,id',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048'
        ]);

        $data = $request->all();
        $data['user_id'] = auth()->id();

        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('events', 'public');
        }

        Event::create($data);

        return redirect()->route('events.index')->with('success', 'Art show created successfully!');
    }

    /**
     * Show the form for editing the specified event.
     */
    public function edit($id)
    {
        if (!auth()->check() || auth()->user()->role !== 'admin') {
            abort(403, 'Unauthorized action.');
        }

        $event = Event::findOrFail($id);
        $categories = Category::all();

        return view('events.edit', compact('event', 'categories'));
    }

    /**
     * Update the specified event in storage (UPDATE).
     */
    public function update(Request $request, $id)
    {
        if (!auth()->check() || auth()->user()->role !== 'admin') {
            abort(403, 'Unauthorized action.');
        }

        $request->validate([
            'title' => 'required|min:3|max:255',
            'description' => 'required|min:10',
            'venue' => 'required|string|max:255',
            'event_date' => 'required',
            'category_id' => 'nullable|exists:categories,id',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048'
        ]);

        $event = Event::findOrFail($id);
        $data = $request->all();

        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('events', 'public');
        }

        $event->update($data);

        return redirect()->route('events.index')->with('success', 'Art show updated successfully!');
    }

    /**
     * Remove the specified event using Soft Deletes (DELETE).
     */
    public function destroy($id)
    {
        if (!auth()->check() || auth()->user()->role !== 'admin') {
            abort(403, 'Unauthorized action.');
        }

        $event = Event::findOrFail($id);
        $event->delete(); 

        return redirect()->route('events.index')->with('success', 'Art show successfully moved to archives!');
    }
}