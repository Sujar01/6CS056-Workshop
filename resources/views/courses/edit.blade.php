
<!DOCTYPE html>
<html>
<head>
    <title>Edit Course</title>
</head>
<body>
    <h1>Edit Course</h1>

    <form action="{{ route('courses.update', $course->id) }}" method="POST">
        @csrf
        @method('PUT')

        <label>Course Name:</label><br>
        <input type="text" name="name"
               value="{{ old('name', $course->name) }}" required>
        @error('name')
            <p style="color:red;">{{ $message }}</p>
        @enderror
        <br><br>

        <label>Description:</label><br>
        <textarea name="description" required>{{ old('description', $course->description) }}</textarea>
        @error('description')
            <p style="color:red;">{{ $message }}</p>
        @enderror
        <br><br>

        <label>Duration (Weeks):</label><br>
        <input type="number" name="duration" min="1"
               value="{{ old('duration', $course->duration) }}" required>
        @error('duration')
            <p style="color:red;">{{ $message }}</p>
        @enderror
        <br><br>

        <label>Course Fee:</label><br>
        <input type="number" name="fee" step="0.01" min="0"
               value="{{ old('fee', $course->fee) }}" required>
        @error('fee')
            <p style="color:red;">{{ $message }}</p>
        @enderror
        <br><br>

        <label>Difficulty:</label><br>
        <select name="difficulty" required>
            <option value="Easy" {{ old('difficulty', $course->difficulty) == 'Easy' ? 'selected' : '' }}>Easy</option>
            <option value="Medium" {{ old('difficulty', $course->difficulty) == 'Medium' ? 'selected' : '' }}>Medium</option>
            <option value="Hard" {{ old('difficulty', $course->difficulty) == 'Hard' ? 'selected' : '' }}>Hard</option>
        </select>
        @error('difficulty')
            <p style="color:red;">{{ $message }}</p>
        @enderror
        <br><br>

        <label>Status:</label><br>
        <select name="is_active" required>
            <option value="1" {{ (string) old('is_active', $course->is_active) === '1' ? 'selected' : '' }}>Active</option>
            <option value="0" {{ (string) old('is_active', $course->is_active) === '0' ? 'selected' : '' }}>Inactive</option>
        </select>
        @error('is_active')
            <p style="color:red;">{{ $message }}</p>
        @enderror
        <br><br>

        <button type="submit">Update Course</button>
    </form>

    <br>
    <a href="{{ route('courses.index') }}">Back to Course List</a>
</body>
</html>

