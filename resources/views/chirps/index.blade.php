<!DOCTYPE html>
<html>
<head>
    <title>Chirper - All Chirps</title>
    <style>
        body { font-family: sans-serif; margin: 40px; }
        ul { line-height: 1.8; }
    </style>
</head>
<body>
    <h1>Chirper Feed</h1>

    <form method="POST" action="{{ route('chirps.store') }}">
        @csrf
        <textarea
            name="message"
            placeholder="What's on your mind?"
            rows="3"
        >{{ old('message') }}</textarea>

        @error('message')
            <div style="color: red;">{{ $message }}</div>
        @enderror

        <br />
        <button type="submit">Chirp</button>
    </form>

    <hr />

    <div>
        @foreach ($chirps as $chirp)
            <div>
                <strong>{{ $chirp->user->name ?? 'Anonymous' }}</strong>
                <small> · {{ $chirp->created_at->diffForHumans() }}</small>
                <p>{{ $chirp->message }}</p>
            </div>
        @endforeach
    </div>
</body>
</html>