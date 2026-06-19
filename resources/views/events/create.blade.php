@php
    if (session()->has('locale')) {
        app()->setLocale(session()->get('locale'));
    }
@endphp
@extends('layouts.app')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card shadow-sm border-0">
            <div class="card-header bg-white">
                <h4 class="mb-0">Post a New Art Show</h4>
            </div>
            @if ($errors->any())
    <div class="alert alert-danger">
        <strong>Whoops! Please fix the errors below:</strong>
        <ul class="mb-0 mt-2">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif
            <div class="card-body">
                <form action="{{ route('events.store') }}" method="POST" enctype="multipart/form-data" novalidate>
                    @csrf 
                    <div class="form-group">
                        <label>Exhibition Title</label>
                        <input type="text" name="title" class="form-control" placeholder="e.g., Modernism in the Baltics" required>
                    </div>
                    <div class="form-group">
                        <label>Venue / Location</label>
                        <input type="text" name="venue" class="form-control" placeholder="e.g., Latvian National Museum of Art" required>
                    </div>
                    <div class="form-group">
                        <label>Date & Time</label>
                        <input type="datetime-local" name="event_date" class="form-control" required>
                    </div>
                    <div class="form-group">
    <label>Upload Exhibition Poster (Optional)</label>
    <input type="file" name="image" class="form-control-file">
</div>
                    <div class="form-group">
                        <label>Description</label>
                        <textarea name="description" rows="4" class="form-control" placeholder="What is the exhibition about?" required></textarea>
                    </div>
                    <div class="form-group mb-3">
    <label for="category_id" class="form-label">Art Category</label>
    <select name="category_id" id="category_id" class="form-control" required>
        <option value="">-- Select a Category --</option>
        @foreach($categories as $category)
            <option value="{{ $category->id }}">{{ $category->name }}</option>
        @endforeach
    </select>
</div>
                    <button type="submit" class="btn btn-dark btn-block">Publish Event</button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection