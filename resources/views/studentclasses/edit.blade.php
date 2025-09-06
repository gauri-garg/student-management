@extends('layouts.main')

@section('content')
<div class="container mt-4">
    <div class="card shadow-sm">
        <div class="card-header bg-warning text-dark">
            Edit classes
        </div>

           @if ($errors->any())
    <div class="alert alert-danger">
        <ul class="mb-0 mt-2">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
            </ul>
        </div>
    @endif

        <div class="card-body">
            <form action="{{ route('studentclasses.update', $studentclass->id) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label class="form-label">class Name</label>
                    <input type="text" name="name" class="form-control" value="{{ old('name', $studentclass->name ) }}" required>
                </div>
             

                <button type="submit" class="btn btn-primary">Update</button>
                <a href="{{ route('studentclasses.index') }}" class="btn btn-secondary ms-2">Cancel</a>
            </form>
        </div>
    </div>
</div>
@endsection
