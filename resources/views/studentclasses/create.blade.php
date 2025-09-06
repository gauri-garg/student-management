@extends('layouts.main')

@section('content')
<div class="container mt-4">
    <div class="card shadow-sm">
        <div class="card-header bg-success text-white">
            Add New class
        </div>

        <div class="card-body">
            <form action="{{ route('studentclasses.store') }}" method="POST">
                @csrf

                <div class="mb-3">
                    <label class="form-label">class Name</label>
                    <input type="text" name="name" class="form-control" placeholder="Enter class name" required>
                </div>


                <button type="submit" class="btn btn-success">Save class</button>
                <a href="{{ route('studentclasses.index') }}" class="btn btn-secondary ms-2">Back</a>
            </form>
        </div>
    </div>
</div>
@endsection
