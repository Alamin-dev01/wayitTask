@extends('layouts.app')

@section('content')
    <h2>Notes for {{ ucfirst($type) }} #{{ $model->id }}</h2>

    <a href="{{ $type === 'sales' ? route('sales.index') : route('products.index') }}" class="btn btn-secondary mb-3">Back</a>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <form action="{{ route('notes.store', ['type' => $type, 'id' => $model->id]) }}" method="POST" class="mb-4">
        @csrf
        <div class="mb-3">
            <label for="note" class="form-label">Add Note</label>
            <textarea name="note" id="note" rows="3" class="form-control" required></textarea>
            @error('note')<div class="text-danger">{{ $message }}</div>@enderror
        </div>
        <button class="btn btn-primary" type="submit">Add Note</button>
    </form>

    <h4>Existing Notes</h4>
    @if($notes->isEmpty())
        <p>No notes found.</p>
    @else
        <ul class="list-group">
            @foreach($notes as $note)
                <li class="list-group-item">
                    {{ $note->note }} <small class="text-muted float-end">{{ $note->created_at->format('Y-m-d H:i') }}</small>
                </li>
            @endforeach
        </ul>
    @endif
@endsection
