@extends('layouts.main')

@section('content')
<div class="container mt-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="fw-bold text-dark">🏫 Classes</h2>
        <a href="{{ route('studentclasses.create') }}" class="btn btn-primary">+ Add Class</a>
    </div>

    @if($classes->count())
        <div class="table-responsive">
            <table class="table table-bordered shadow-sm">
                <thead class="table-light">
                    <tr>
                        <th scope="col">ID</th>
                        <th scope="col">Class Name</th>
                        <th scope="col" style="width: 180px;">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($classes as $class)
                    <tr>
                        <td>{{ $class->id }}</td>
                        <td class="fw-semibold">{{ $class->name }}</td>
                        <td>
                            <a href="{{ route('studentclasses.edit', $class->id) }}" class="btn btn-sm btn-warning me-1">
                                ✏️ Edit
                            </a>
                            <form action="{{ route('studentclasses.destroy', $class->id) }}" method="POST" class="d-inline">
                                @csrf
                                @method('DELETE')
                                <button onclick="return confirm('Are you sure you want to delete this class?')" class="btn btn-sm btn-danger">
                                    🗑️ Delete
                                </button>
                            </form>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @else
        <div class="alert alert-secondary text-center">
            No classes found. Please add a new class.
        </div>
    @endif
</div>
@endsection
