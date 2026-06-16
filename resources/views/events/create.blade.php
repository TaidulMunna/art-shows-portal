@extends('layouts.app')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card shadow-sm border-0">
            <div class="card-header bg-white">
                <h4 class="mb-0">Post a New Art Show</h4>
            </div>
            <div class="card-body">
                <form action="/events" method="POST" enctype="multipart/form-data">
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
                    <button type="submit" class="btn btn-dark btn-block">Publish Event</button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection