
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Task | TaskFlow</title>
</head>
<body>

    <h1>Edit Task</h1>

    @if ($errors->any())
        <div style="color: red;">
            @foreach ($errors->all() as $error)
                <p>{{ $error }}</p>
            @endforeach
        </div>
    @endif

    <form action="{{ route('tasks.update', $task->id) }}" method="POST">
        @csrf
        @method('PUT')

        <label>Task Title</label><br>
        <input type="text" name="title"
            value="{{ old('title', $task->title) }}" required>
        <br><br>

        <label>Description</label><br>
        <textarea name="description">{{ old('description', $task->description) }}</textarea>
        <br><br>

        <label>Status</label><br>
        <select name="status" required>
            <option value="pending" {{ old('status', $task->status) == 'pending' ? 'selected' : '' }}>Pending</option>
            <option value="in progress" {{ old('status', $task->status) == 'in progress' ? 'selected' : '' }}>In Progress</option>
            <option value="completed" {{ old('status', $task->status) == 'completed' ? 'selected' : '' }}>Completed</option>
        </select>
        <br><br>

        <div>
            <label for="priority">Task Priority:</label>

            <select name="priority" id="priority" required>
                <option value="low" {{ $task->priority == 'low' ? 'selected' : '' }}>
                    Low
                </option>

                <option value="medium" {{ $task->priority == 'medium' ? 'selected' : '' }}>
                    Medium
                </option>

                <option value="high" {{ $task->priority == 'high' ? 'selected' : '' }}>
                    High
                </option>
            </select>
        </div>
        <br><br>

        <label>Due Date</label><br>
        <input type="date" name="due_date"
            value="{{ old('due_date', $task->due_date ? \Carbon\Carbon::parse($task->due_date)->format('Y-m-d') : '') }}">
        <br><br>

        <button type="submit">Update Task</button>
    </form>

    <br>

    <a href="{{ route('tasks.index') }}">Back to Dashboard</a>

</body>
</html>
