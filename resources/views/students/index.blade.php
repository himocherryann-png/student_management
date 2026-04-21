<!DOCTYPE html>
<html>
<head>
    <title>Students</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container mt-4">

<h2>Student List</h2>

<a href="{{ route('students.create') }}" class="btn btn-primary mb-3">Add Student</a>

@if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
@endif

<table class="table table-bordered">
    <tr>
        <th>ID</th>
        <th>Name</th>
        <th>Course</th>
        <th>Year</th>
        <th>Email</th>
        <th>Actions</th>
    </tr>

    @foreach($students as $student)
    <tr>
        <td>{{ $student->student_id }}</td>
        <td>{{ $student->full_name }}</td>
        <td>{{ $student->course }}</td>
        <td>{{ $student->year_level }}</td>
        <td>{{ $student->email }}</td>
        <td>
            <a href="{{ route('students.edit', $student->id) }}" class="btn btn-warning btn-sm">Edit</a>

            <form action="{{ route('students.destroy', $student->id) }}" method="POST" style="display:inline;">
                @csrf
                @method('DELETE')
                <button class="btn btn-danger btn-sm">Delete</button>
            </form>
        </td>
    </tr>
    @endforeach
</table>

</body>
</html>