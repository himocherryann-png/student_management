<!DOCTYPE html>
<html>
<head>
    <title>Edit Student</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container mt-4">

<h2>Edit Student</h2>

<form action="{{ route('students.update', $student->id) }}" method="POST">
@csrf
@method('PUT')

<input type="text" name="student_id" value="{{ $student->student_id }}" class="form-control mb-2">
<input type="text" name="full_name" value="{{ $student->full_name }}" class="form-control mb-2">
<input type="text" name="course" value="{{ $student->course }}" class="form-control mb-2">
<input type="text" name="year_level" value="{{ $student->year_level }}" class="form-control mb-2">
<input type="email" name="email" value="{{ $student->email }}" class="form-control mb-2">

<button class="btn btn-primary">Update</button>

</form>

</body>
</html>