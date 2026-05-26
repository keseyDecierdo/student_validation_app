<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Students</title>
</head>
<body>
<div class="container">
    <h1 class="mb-4">Students</h1>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <form method="POST" action="{{ route('students.store') }}" class="mb-4">
        @csrf
        <div class="mb-3">
        Name <input type="text" name="name">

    @error('name') <div>{{ $message }}</div>
    @enderror
        </div>
        email <input type="text" email="email">

    @error('email') <div>{{ $message }}</div>
    @enderror
        </div>
        <div class="mb-3">
            Age <input type="text" age="age">

    @error('age') <div>{{ $message }}</div>
    @enderror
        </div>
        <button class="btn btn-primary" type="submit">Save Student</button>
    </form>

    <h2 class="mb-3">All Students</h2>
    <table class="table table-striped">
        <thead>
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Email</th>
                <th>Age</th>
                <th>Created</th>
            </tr>
        </thead>
        <tbody>
            @forelse($students as $student)
                <tr>
                    <td>{{ $student->id }}</td>
                    <td>{{ $student->name }}</td>
                    <td>{{ $student->email }}</td>
                    <td>{{ $student->age }}</td>
                    <td>{{ optional($student->created_at)->format('Y-m-d') }}</td>
                </tr>
            @empty
                <tr><td colspan="5">No students yet.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
</body>
</html>
