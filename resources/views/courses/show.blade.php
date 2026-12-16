
<!DOCTYPE html>
<html>
<head>
    <title>Course Details</title>
</head>
<body>
    <h1>Course Details</h1>

    <p><strong>ID:</strong> {{ $course->id }}</p>

    <p><strong>Course Name:</strong> {{ $course->name }}</p>

    <p><strong>Description:</strong> {{ $course->description }}</p>

    <p><strong>Duration:</strong> {{ $course->duration }} weeks</p>

    <p><strong>Fee:</strong> {{ $course->fee }}</p>

    <p><strong>Difficulty:</strong> {{ $course->difficulty }}</p>

    <p><strong>Status:</strong>
        {{ $course->is_active ? 'Active' : 'Inactive' }}
    </p>

    <p><strong>Created At:</strong> {{ $course->created_at }}</p>

    <p><strong>Last Updated:</strong> {{ $course->updated_at }}</p>

    <br>

    <a href="{{ route('courses.edit', $course->id) }}">Edit Course</a>

    <br><br>

    <a href="{{ route('courses.index') }}">Back to Course List</a>
</body>
</html>

