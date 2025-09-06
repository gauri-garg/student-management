@extends('layouts.main')

@section('content')
<div class="container mt-4">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card shadow-sm">
                <div class="card-header bg-primary text-white fw-bold">
                    Add New student
                </div>

                <div class="card-body">
                    @if ($errors->any())
                        <div class="alert alert-danger">
                            <strong>Whoops!</strong> There were some problems with your input.
                            <ul class="mb-0 mt-2">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form action="{{ route('students.store') }}" method="POST">
                        @csrf

                        <div class="mb-3">
                          <label for="name" class="form-label">Student Name</label>
                        <input type="text" name="name" class="form-control" placeholder="Enter student name" required>
                        </div>

                          <div class="mb-3">
                          <label for="email" class="form-label">Student Email</label>
                        <input type="email" name="email" class="form-control" placeholder="Enter student email" required>
                        </div>

                        <div class="mb-3">
                            <label for="student_class_id" class="form-label">studentClass</label>
                            <select name="student_class_id" class="form-select" required>
                                <option value="" >Select a class</option>
                                @foreach ($student_class as $StudentClass)
                                    <option value="{{ $StudentClass->id }}">
                                        {{ $StudentClass->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        
                        <button type="submit" class="btn btn-success w-100">
                            <i class="bi bi-save"></i> Save student
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
