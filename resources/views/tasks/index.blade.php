
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>TaskFlow | My Tasks</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f1f5f9;
            margin: 0;
            padding: 35px 20px;
            color: #1e293b; 
        }

        .container {
            max-width: 1150;
            margin: auto;
        }

        h1 {
            color: #1e293b;
        }

        .task-card {
            background: white;
            padding: 25px;
            margin-bottom: 18px;
            border-radius: 12px;
            border: 1px solid #e2e8f0;
            box-shadow: 0 3px 10px rgba(0,0,0,0.03);
            transition: transform 0.2s ease, box-shadow 0.2s ease;
        }

        .task-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 6px 15px rgba(0,0,0,0.07);
        }

        .task-card h3 {
            color: #0f172a;
            font-size: 19px;
            margin-top: 0;
            margin-bottom: 12px;
        }

        .task-card p {
            color: #475569;
            line-height: 1.6;
        }

        .status {
            color: #2563eb;
            font-weight: bold;
        }

        .edit-btn {
            background: #2563eb;
            color: white;
        }

        .edit-btn:hover {
            background: #1d4ed8;
        }

        .delete-btn {
            background: #ef4444;
            color: white;
        }

        .delete-btn:hover {
            background: #dc2626;
        }

        .complete-btn {
            background: #16a34a;
            color: white;
        }

        .complete-btn:hover {
            background: #15803d;
        }

        .btn {
            display: inline-block;
            padding: 10px 16px;
            border-radius: 7px;
            text-decoration: none;
            border: none;
            cursor: pointer;
            font-size: 13px;
            font-weight: 600;
            transition: background 0.2s ease;
        }

        .create-btn {
            display: inline-block;
            background: #2563eb;
            color: white;
            padding: 11px 18px;
            border-radius: 6px;
            text-decoration: none;
            font-size: 14px;
            font-weight: bold;
            margin: 10px 0 20px;
            transition: background 0.2s ease;
        }

        .create-btn:hover {
            background: #1d4ed8;
        }

        .complete-btn {
            background: #16a34a;
            color: white;
        }

        .complete-btn:hover {
            background: #15803d;
        }

        .filters {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
            margin: 20px 0;
        }

        .filters a {
            text-decoration: none;
            background: white;
            color: #334155;
            padding: 10px 16px;
            border-radius: 6px;
            border: 1px solid #cbd5e1;
        }

        .filters a:hover {
            background: #2563eb;
            color: white;
        }

        .search-form {
            display: flex;
            gap: 10px;
            margin: 20px 0;
            max-width: 500px;
        }

        .search-form input {
            flex: 1;
            padding: 11px;
            border: 1px solid #cbd5e1;
            border-radius: 6px;
            font-size: 14px;
        }

        .search-form button {
            background: #2563eb;
            color: white;
            border: none;
            padding: 10px 18px;
            border-radius: 6px;
            cursor: pointer;
        }

        .search-form button:hover {
            background: #1d4ed8;
        }

        .stats-container {
            display: grid;
            grid-template-columns: repeat(5, 1fr);
            gap: 15px;
            margin: 20px 0;
        }

        .stat-card {
            background: white;
            padding: 24px;
            border-radius: 12px;
            box-shadow: 0 3px 10px rgba(0,0,0,0.04);
            border: 1px solid #e2e8f0;
            transition: transform 0.2s ease, box-shadow 0.2s ease;
        }

        .stat-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 6px 15px rgba(0,0,0,0.08);
        }

        .stat-card h3 {
            color: #64748b;
            font-size: 13px;
            font-weight: 600;
            margin: 0 0 14px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .stat-card p {
            color: #0f172a;
            font-size: 32px;
            font-weight: bold;
            margin: 0;
        }

        @media (max-width: 650px) {
            .stats-container {
                grid-template-columns: repeat(2, 1fr);
            }
        }

        .priority {
            display: inline-block;
            padding: 5px 10px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: bold;
        }

        .priority-high {
            background: #fee2e2;
            color: #dc2626;
        }

        .priority-medium {
            background: #fef3c7;
            color: #d97706;
        }

        .priority-low {
            background: #dcfce7;
            color: #16a34a;
        }

        .dashboard-header {
            background: #0f172a;
            color: white;
            padding: 25px 30px;
            border-radius: 12px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 15px;
            margin-bottom: 25px;
        }

        .dashboard-header h1 {
            color: white;
            margin: 0;
            font-size: 28px;
        }

        .dashboard-header p {
            color: #cbd5e1;
            margin: 8px 0 0;
        }

        .logout-btn {
            background: #ef4444;
            color: white;
            border: none;
            padding: 11px 20px;
            border-radius: 7px;
            cursor: pointer;
            font-weight: bold;
        }

        .logout-btn:hover {
            background: #dc2626;
        }
    </style>
</head>

<body>

    <div class="container">

        <div class="dashboard-header">
            <div>
                <h1>TaskFlow</h1>
                <p>Manage your daily tasks efficiently.</p>
                <p>Welcome, <strong>{{ auth()->user()->name }}</strong>!</p>
            </div>

            <form action="{{ route('logout') }}" method="POST">
                @csrf

                <button type="submit"
                        class="logout-btn">
                    Logout
                </button>
            </form>

        </div>

        @if(session('success'))
            <p style="color: green;">
                {{ session('success') }}
            </p>
        @endif

        <h2>My Tasks</h2>

        <div class="stats-container">

            <div class="stat-card">
                <h3>Total Tasks</h3>
                <p>{{ $totalTasks }}</p>
            </div>

            <div class="stat-card">
                <h3>Pending</h3>
                <p>{{ $pendingTasks }}</p>
            </div>

            <div class="stat-card">
                <h3>In Progress</h3>
                <p>{{ $inProgressTasks }}</p>
            </div>

            <div class="stat-card">
                <h3>Completed</h3>
                <p>{{ $completedTasks }}</p>
            </div>

            <div class="stat-card">
                <h3>Overdue Tasks</h3>
                <p style="color: #dc2626;">
                    {{ $overdueTasks }}
                </p>
            </div>

        </div>
  
        <div class="filters">
            <a href="{{ route('tasks.index') }}">All Tasks</a>

            <a href="{{ route('tasks.index', ['status' => 'pending']) }}">
                Pending
            </a>

            <a href="{{ route('tasks.index', ['status' => 'in progress']) }}">
                In Progress
            </a>

            <a href="{{ route('tasks.index', ['status' => 'completed']) }}">
                Completed
            </a>
        </div>

        <form action="{{ route('tasks.index') }}" method="GET" class="search-form">

            <input
                type="text"
                name="search"
                placeholder="Search tasks..."
                value="{{ request('search') }}"
            >

            @if(request('status'))
                <input type="hidden" name="status" value="{{ request('status') }}">
            @endif

            <button type="submit">Search</button>

        </form>

        <a href="{{ route('tasks.create') }}" class="create-btn">
            Create New Task
        </a>

        @forelse ($tasks as $task)

            <div class="task-card">

                <h3>{{ $task->title }}</h3>

                <p>{{ $task->description }}</p>

                <p class="status">
                    Status: {{ ucfirst($task->status) }}
                </p>

                <p>
                    Priority:

                    <span class="priority priority-{{ $task->priority }}">
                        {{ ucfirst($task->priority) }}
                    </span>
                </p>

                <p>
                    Due Date:
                    {{ $task->due_date ? $task->due_date->format('d M Y') : 'No deadline' }}
                </p>

                @if ($task->isOverdue())
                    <p style="color: #dc2626; font-weight: bold;">
                        ⚠ OVERDUE
                    </p>
                @endif

                <a href="{{ route('tasks.edit', $task->id) }}"
                   class="btn edit-btn">
                    Edit Task
                </a>
                <form action="{{ route('tasks.destroy', $task->id) }}"
                      method="POST"
                      style="display: inline;">

                    @csrf
                    @method('DELETE')

                    <button type="submit"
                            class="btn delete-btn"
                            onclick="return confirm('Are you sure you want to delete this task?')">
                        Delete Task
                    </button>

                </form>

                @if ($task->status !== 'completed')
                    <form action="{{ route('tasks.complete', $task->id) }}"
                          method="POST"
                          style="display: inline;">

                        @csrf
                        @method('PATCH')

                        <button type="submit" class="btn complete-btn">
                            Mark as Completed
                        </button>

                    </form>
                @else
                    <span class="status">Completed ✓</span>
                @endif


            </div>

        @empty

            <p>You haven't created any tasks yet.</p>

        @endforelse

        <div style="margin-top: 25px;">
            {{ $tasks->links() }}
        </div>

    </div>

</body>
</html>
