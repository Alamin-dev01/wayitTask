@extends('layouts.app')

@section('content')
    <h2>Edit Customer</h2>

    <form action="{{ route('customers.update', $customer) }}" method="POST">
        @csrf
        @method('PUT')
        <div class="mb-3">
            <label for="name" class="form-label">Name *</label>
            <input type="text" name="name" value="{{ old('name', $customer->name) }}" class="form-control" required>
            @error('name')<div class="text-danger">{{ $message }}</div>@enderror
        </div>

        <div class="mb-3">
            <label for="email" class="form-label">Email *</label>
            <input type="email" name="email" value="{{ old('email', $customer->email) }}" class="form-control" required>
            @error('email')<div class="text-danger">{{ $message }}</div>@enderror
        </div>

        <div class="mb-3">
            <label for="phone" class="form-label">Phone</label>
            <input type="text" name="phone" value="{{ old('phone', $customer->phone) }}" class="form-control">
            @error('phone')<div class="text-danger">{{ $message }}</div>@enderror
        </div>

        <div class="mb-3">
            <label for="address" class="form-label">Address</label>
            <textarea name="address" class="form-control">{{ old('address', $customer->address) }}</textarea>
            @error('address')<div class="text-danger">{{ $message }}</div>@enderror
        </div>

        <button class="btn btn-primary" type="submit">Update Customer</button>
        <a href="{{ route('customers.index') }}" class="btn btn-secondary">Cancel</a>
    </form>
@endsection
