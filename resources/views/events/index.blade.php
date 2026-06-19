<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ __('Art Shows Portal') }}</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
<style>
    body {
        /* Replace the URL below with your image link or local path */
        background-image: url(https://images.unsplash.com/photo-1726355458237-c5917e352529?w=500&auto=format&fit=crop&q=60&ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxzZWFyY2h8MzV8fGxhdHZpYW4lMjB0cmFkaXRpb25hbCUyMGRyZXNzfGVufDB8fDB8fHww); 
        
        /* Ensures the image covers the entire screen beautifully */
        background-size: cover;
        
        /* Keeps the image centered at all times */
        background-position: center;
        
        /* Prevents the image from repeating like a grid tile */
        background-repeat: no-repeat;
        
        /* Keeps the background fixed in place while scrolling */
        background-attachment: fixed;
    }
    
    /* Optional: This adds a clean, subtle tint to your container so text stays readable */
    .container {
        background-color: rgba(255, 255, 255, 0.92);
        padding: 30px;
        border-radius: 12px;
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
    }
</style>
</head>
<body class="bg-light">

<div class="container mt-5">

    <div class="d-flex justify-content-between align-items-center mb-4 pb-3 border-bottom bg-white p-3 rounded shadow-sm">
        <h1 class="h3 mb-0 text-dark fw-bold"><i class="fas fa-palette text-primary me-2"></i>{{ __('Art Shows Portal') }}</h1>
        <div class="d-flex align-items-center gap-2">
            
            
            <span class="text-muted mx-1">|</span>

            @auth
                <form action="{{ route('logout') }}" method="POST" class="d-inline m-0">
                    @csrf
                    <button type="submit" class="btn btn-sm btn-danger fw-bold">
                        {{ __('Logout') }} ({{ auth()->user()->name }})
                    </button>
                </form>
            @else
                <a href="{{ route('login') }}" class="btn btn-sm btn-primary fw-bold">{{ __('Log In') }}</a>
                <a href="{{ route('register') }}" class="btn btn-sm btn-outline-primary fw-bold">{{ __('Register') }}</a>
            @endauth
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ __(session('success')) }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    @if(auth()->check() && auth()->user()->role === 'admin')
        <div class="mb-4 text-start">
            <a href="{{ route('events.create') }}" class="btn btn-success fw-bold px-4 shadow-sm">
                <i class="fas fa-plus-circle me-2"></i>{{ __('Create New Exhibition Show') }}
            </a>
        </div>
    @endif

    <div class="row">
        @forelse($events as $event)
            <div class="col-md-6 col-lg-4 mb-4">
                <div class="card h-100 shadow-sm border-0">
                    
                    @if($event->image)
                        <img src="{{ asset('storage/' . $event->image) }}" class="card-img-top" alt="{{ $event->title }}" style="height: 200px; object-fit: cover;">
                    @else
                        <div class="bg-secondary text-white text-center py-5 small d-flex align-items-center justify-content-center" style="height: 200px;">
                            <div>
                                <i class="far fa-image fa-2x mb-2 d-block text-white-50"></i>
                                {{ __('No Image Uploaded') }}
                            </div>
                        </div>
                    @endif

                    <div class="card-body d-flex flex-column">
                        <div class="mb-2">
                            <span class="badge bg-primary">{{ __($event->category->name ?? 'Uncategorized') }}</span>
                        </div>

                        <h3 class="h5 card-title fw-bold text-dark mb-2">{{ __($event->title) }}</h3>
                        <p class="card-text text-muted small flex-grow-1">{{ __($event->description) }}</p>

                        @if(auth()->check() && auth()->user()->role === 'admin')
                            <div class="mt-3 pt-2 border-top d-flex justify-content-start align-items-center">
                                <a href="{{ route('events.edit', $event->id) }}" class="btn btn-warning btn-sm me-2 fw-bold text-dark">
                                    <i class="fas fa-edit me-1"></i>{{ __('Edit Show') }}
                                </a>
                                
                                <form action="{{ route('events.destroy', $event->id) }}" method="POST" onsubmit="return confirm('{{ __('Are you sure you want to archive this show?') }}');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-sm fw-bold">
                                        <i class="fas fa-archive me-1"></i>{{ __('Delete Show') }}
                                    </button>
                                </form>
                            </div>
                        @endif

                        <div class="mt-3 p-3 bg-light rounded text-start">
                            <h5 class="h6 text-secondary border-bottom pb-2 mb-2"><i class="far fa-comments me-1"></i> {{ __('User Feedback') }}</h5>
                            
                            <div class="comment-list mb-2" style="max-height: 120px; overflow-y: auto;">
                                @forelse($event->comments as $comment)
                                    <div class="mb-2 pb-1 border-bottom border-light">
                                        <span class="fw-bold small d-block text-primary" style="font-size: 0.8rem;">{{ $comment->user->name ?? __('Anonymous') }}</span>
                                        <span class="small text-dark d-block" style="font-size: 0.85rem;">{{ __($comment->content) }}</span>
                                        <span class="text-muted" style="font-size: 0.65rem;">{{ $comment->created_at->diffForHumans() }}</span>
                                    </div>
                                @empty
                                    <p class="text-muted small my-1 fst-italic" style="font-size: 0.8rem;">{{ __('No comments yet.') }}</p>
                                @endforelse
                            </div>

                            @auth
                                <form action="{{ route('comments.store', $event->id) }}" method="POST">
                                    @csrf
                                    <div class="input-group input-group-sm">
                                        <input type="text" name="content" class="form-control" placeholder="{{ __('Write a critique...') }}" required minlength="3">
                                        <button class="btn btn-primary" type="submit">{{ __('Post') }}</button>
                                    </div>
                                </form>
                            @else
                                <p class="small text-muted mb-0" style="font-size: 0.8rem;">
                                    <a href="{{ route('login') }}">{{ __('Log in') }}</a> {{ __('to leave a review.') }}
                                </p>
                            @endauth
                        </div>

                    </div>
                </div>
            </div>
        @empty
            <div class="col-12">
                <div class="alert alert-info text-center py-4 shadow-sm">{{ __('No active exhibitions are currently on display.') }}</div>
            </div>
        @endforelse
    </div>

    <div class="row mt-5 pt-4 border-top mb-5">
        <div class="col-12 mb-3">
            <h3 class="text-muted h4 fw-bold"><i class="fas fa-trash-alt me-2"></i> {{ __('Archived Shows') }}</h3>
            <p class="text-muted small mb-0">{{ __('These items are hidden from the live application but safely preserved in the database via deleted_at timestamps.') }}</p>
        </div>

        @forelse($trashedEvents as $trashed)
            <div class="col-md-6 col-lg-4 mb-3">
                <div class="card bg-white border-secondary opacity-75 h-100 shadow-sm" style="border-style: dashed !important;">
                    <div class="card-body d-flex flex-column justify-content-between">
                        <div>
                            <span class="badge bg-secondary mb-2"><i class="fas fa-history me-1"></i>{{ __('Archived') }}</span>
                            <h4 class="h6 text-muted text-decoration-line-through fw-bold">{{ __($trashed->title) }}</h4>
                            <p class="small text-muted mb-2">{{ __($trashed->description) }}</p>
                        </div>
                        <span class="d-block text-danger font-monospace mt-2" style="font-size: 0.75rem;">{{ __('Deleted:') }} {{ $trashed->deleted_at->diffForHumans() }}</span>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12">
                <p class="text-muted fst-italic small p-3 bg-white rounded border text-center shadow-sm">{{ __('Trash can is empty. Soft delete an active exhibition item to see it populate here instantly.') }}</p>
            </div>
        @endforelse
    </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>