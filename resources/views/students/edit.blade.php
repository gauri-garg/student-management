@extends('layouts.main')

@section('content')
<div class="container mt-5">
    <div class="card shadow-sm">
        <div class="card-header bg-warning text-dark fw-bold">
            Edit student
        </div>

        <div class="card-body">
            @if($errors->any())
                <div class="alert alert-danger">
                    <ul class="mb-0">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('students.update', $student) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label for="name" class="form-label">Student Name</label>
                    <input type="text" id="name" name="name" value="{{ $student->name }}" class="form-control" required>
                </div>

                  <div class="mb-3">
                    <label for="name" class="form-label">Student Email</label>
                    <input type="email" id="email" name="email" value="{{ old('email',$student->email) }}" class="form-control" disabled>
                </div>

                <div class="mb-3">
                    <label for="class" class="form-label">Class</label>
                            <select name="student_class_id" class="form-select" required>
                             <option value="">-- All Classes --</option>
                            @foreach($classes as $class)
                                <option value="{{ $class->id }}" {{ $student->student_class_id == $class->id ? 'selected' : '' }}>{{ $class->name }}</option>
                            @endforeach
                    </select>          
                </div>

                   <button type="submit" class="btn btn-primary">Update</button>
                <a href="{{ route('students.index') }}" class="btn btn-secondary ms-2">Cancel</a>
            </form>
        </div>
    </div>
</div>
@endsection
