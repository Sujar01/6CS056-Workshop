
<!DOCTYPE html>
<html>
<head>
    <title>Add Course</title>
</head>
<body>
    <h1>Add New Course</h1>

    <form action="{{ route('courses.store') }}" method="POST">
        @csrf

        <label>Course Name:</label><br>
        <input type="text" name="name" value="{{ old('name') }}" required>
        @error('name')
            <p style="color:red;">{{ $message }}</p>
        @enderror
        <br><br>

        <label>Description:</label><br>
        <textarea name="description" required>{{ old('description') }}</textarea>
        @error('description')
            <p style="color:red;">{{ $message }}</p>
        @enderror
        <br><br>

        <label>Duration (Weeks):</label><br>
        <input type="number" name="duration" min="1" value="{{ old('duration') }}" required>
        @error('duration')
            <p style="color:red;">{{ $message }}</p>
        @enderror
        <br><br>

        <label>Course Fee:</label><br>
        <input type="number" name="fee" step="0.01" min="0" value="{{ old('fee') }}" required>
        @error('fee')
            <p style="color:red;">{{ $message }}</p>
        @enderror
        <br><br>

        <label>Difficulty:</label><br>
        <select name="difficulty" required>
            <option value="">Select Difficulty</option>
            <option value="Easy" {{ old('difficulty') == 'Easy' ? 'selected' : '' }}>Easy</option>
            <option value="Medium" {{ old('difficulty') == 'Medium' ? 'selected' : '' }}>Medium</option>
            <option value="Hard" {{ old('difficulty') == 'Hard' ? 'selected' : '' }}>Hard</option>
        </select>
        @error('difficulty')
            <p style="color:red;">{{ $message }}</p>
        @enderror
        <br><br>

        <label>Status:</label><br>
        <select name="is_active" required>
            <option value="1" {{ old('is_active', '1') == '1' ? 'selected' : '' }}>Active</option>
            <option value="0" {{ old('is_active') === '0' ? 'selected' : '' }}>Inactive</option>
        </select>
        @error('is_active')
            <p style="color:red;">{{ $message }}</p>
        @enderror
        <br><br>

        <button type="submit">Save Course</button>
    </form>

    <br>
    <a href="{{ route('courses.index') }}">Back to Course List</a>
</body>
</html>
