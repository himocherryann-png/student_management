<!DOCTYPE html>
<html>
<head>
    <title>Add Student</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container mt-4">

<h2>Add Student</h2>

<form action="{{ route('students.store') }}" method="POST">
@csrf

<input type="text" name="student_id" placeholder="Student ID" class="form-control mb-2">
<input type="text" name="full_name" placeholder="Full Name" class="form-control mb-2">
<input type="text" name="course" placeholder="Course" class="form-control mb-2">
<input type="text" name="year_level" placeholder="Year Level" class="form-control mb-2">
<input type="email" name="email" placeholder="Email" class="form-control mb-2">

<button class="btn btn-success">Save</button>

</form>

</body>
</html>