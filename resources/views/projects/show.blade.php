<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $project->name }} - Task Manager</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            background: linear-gradient(135deg, #f8f4ff 0%, #faf7ff 100%);
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        /* ============= NAVBAR ============= */
        .navbar {
            background: rgba(255, 255, 255, 0.98);
            padding: 1.2rem 0;
            box-shadow: 0 4px 20px rgba(107, 45, 127, 0.1);
        }

        .navbar-brand {
            font-weight: 700;
            color: #6b2d7f !important;
            font-size: 1.5rem;
        }

        .navbar-brand i {
            color: #9b3ba0;
        }

        .nav-link {
            color: #6b2d7f !important;
            transition: all 0.3s ease;
        }

        .nav-link:hover {
            color: #9b3ba0 !important;
        }

        .btn-nav {
            background: linear-gradient(135deg, #9b3ba0 0%, #c66bb3 100%);
            border: none;
            color: white;
            padding: 0.6rem 1.2rem;
            border-radius: 8px;
            margin-left: 0.5rem;
            transition: all 0.3s ease;
        }

        .btn-nav:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(155, 59, 160, 0.3);
            color: white;
        }

        /* ============= PAGE HEADER ============= */
        .page-header {
            background: white;
            padding: 2rem 0;
            margin-bottom: 2rem;
            border-bottom: 3px solid #9b3ba0;
        }

        .header-content {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            flex-wrap: wrap;
            gap: 1rem;
        }

        .project-header-info h1 {
            color: #6b2d7f;
            font-weight: 700;
            font-size: 2rem;
            margin: 0 0 0.5rem;
            display: flex;
            align-items: center;
            gap: 0.75rem;
        }

        .project-header-info h1 i {
            color: #9b3ba0;
        }

        .project-header-info p {
            color: #666;
            font-size: 1rem;
            margin: 0;
        }

        .header-actions {
            display: flex;
            gap: 0.75rem;
            flex-wrap: wrap;
        }

        .btn-header {
            padding: 0.6rem 1.2rem;
            border-radius: 6px;
            font-weight: 600;
            transition: all 0.3s;
            border: none;
            cursor: pointer;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
        }

        .btn-edit {
            background: linear-gradient(135deg, #9b3ba0 0%, #c66bb3 100%);
            color: white;
        }

        .btn-edit:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(155, 59, 160, 0.3);
            color: white;
        }

        .btn-back {
            background: #ecf0f1;
            color: #7f8c8d;
        }

        .btn-back:hover {
            background: #d5dbdb;
            color: #2c3e50;
        }

        /* ============= SUCCESS ALERT ============= */
        .success-alert {
            background: linear-gradient(135deg, #d4edda 0%, #c3e6cb 100%);
            border: 1px solid #c3e6cb;
            color: #155724;
            padding: 1rem 1.5rem;
            border-radius: 8px;
            margin-bottom: 1.5rem;
            display: flex;
            align-items: center;
            gap: 0.75rem;
        }

        /* ============= MAIN CONTENT ============= */
        .main-content {
            display: grid;
            grid-template-columns: 1fr 2fr;
            gap: 2rem;
            margin-bottom: 2rem;
        }

        @media (max-width: 1024px) {
            .main-content {
                grid-template-columns: 1fr;
            }
        }

        /* ============= NEW TASK FORM ============= */
        .new-task-card {
            background: white;
            border-radius: 10px;
            padding: 1.5rem;
            box-shadow: 0 4px 12px rgba(107, 45, 127, 0.08);
            position: sticky;
            top: 100px;
        }

        .new-task-card h3 {
            color: #6b2d7f;
            font-weight: 700;
            margin-bottom: 1.5rem;
            display: flex;
            align-items: center;
            gap: 0.75rem;
        }

        .new-task-card h3 i {
            color: #27ae60;
            font-size: 1.5rem;
        }

        .form-label {
            color: #6b2d7f;
            font-weight: 600;
            margin-bottom: 0.5rem;
        }

        .form-control {
            border: 2px solid #e0c5ff;
            border-radius: 8px;
            padding: 0.75rem;
            transition: all 0.3s;
        }

        .form-control:focus {
            border-color: #9b3ba0;
            box-shadow: 0 0 0 0.2rem rgba(155, 59, 160, 0.25);
            outline: none;
        }

        .form-group {
            margin-bottom: 1rem;
        }

        .btn-add-task {
            background: linear-gradient(135deg, #27ae60 0%, #229954 100%);
            border: none;
            color: white;
            padding: 0.8rem;
            border-radius: 8px;
            font-weight: 600;
            width: 100%;
            transition: all 0.3s;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 0.5rem;
            margin-top: 0.5rem;
        }

        .btn-add-task:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(39, 174, 96, 0.3);
            color: white;
        }

        /* ============= TASKS SECTION ============= */
        .tasks-section h3 {
            color: #6b2d7f;
            font-weight: 700;
            margin-bottom: 1.5rem;
            display: flex;
            align-items: center;
            gap: 0.75rem;
            padding-bottom: 1rem;
            border-bottom: 2px solid #e0c5ff;
        }

        .tasks-section h3 i {
            color: #9b3ba0;
        }

        /* ============= TASK ITEM ============= */
        .task-item {
            background: white;
            border-left: 4px solid #f39c12;
            border-radius: 8px;
            padding: 1.5rem;
            margin-bottom: 1rem;
            box-shadow: 0 4px 12px rgba(107, 45, 127, 0.08);
            transition: all 0.3s;
            animation: slideIn 0.4s ease-out;
        }

        @keyframes slideIn {
            from {
                opacity: 0;
                transform: translateX(-20px);
            }
            to {
                opacity: 1;
                transform: translateX(0);
            }
        }

        .task-item.completed {
            opacity: 0.7;
            border-left-color: #27ae60;
            background: #f8f9fa;
        }

        .task-item:hover {
            box-shadow: 0 8px 20px rgba(107, 45, 127, 0.12);
        }

        .task-header {
            display: flex;
            justify-content: space-between;
            align-items: start;
            margin-bottom: 0.75rem;
            gap: 1rem;
        }

        .task-title {
            color: #6b2d7f;
            font-weight: 700;
            font-size: 1.1rem;
            margin: 0;
        }

        .task-title.completed {
            text-decoration: line-through;
            color: #999;
        }

        .task-status {
            display: inline-block;
            padding: 0.35rem 0.75rem;
            border-radius: 20px;
            font-size: 0.8rem;
            font-weight: 600;
            white-space: nowrap;
        }

        .task-status.pending {
            background: #fff3cd;
            color: #856404;
        }

        .task-status.completed {
            background: #d4edda;
            color: #155724;
        }

        .task-description {
            color: #666;
            font-size: 0.95rem;
            margin-bottom: 1rem;
            line-height: 1.5;
        }

        .task-actions {
            display: flex;
            gap: 0.5rem;
            flex-wrap: wrap;
            margin-top: 1rem;
            padding-top: 1rem;
            border-top: 1px solid #e0c5ff;
        }

        .btn-task {
            padding: 0.5rem 1rem;
            border-radius: 6px;
            font-weight: 600;
            font-size: 0.85rem;
            border: none;
            cursor: pointer;
            text-decoration: none;
            transition: all 0.3s;
            display: inline-flex;
            align-items: center;
            gap: 0.4rem;
        }

        .btn-complete {
            background: linear-gradient(135deg, #27ae60 0%, #229954 100%);
            color: white;
        }

        .btn-complete:hover {
            transform: translateY(-1px);
            box-shadow: 0 4px 12px rgba(39, 174, 96, 0.3);
            color: white;
        }

        .btn-pending {
            background: linear-gradient(135deg, #f39c12 0%, #e67e22 100%);
            color: white;
        }

        .btn-pending:hover {
            transform: translateY(-1px);
            box-shadow: 0 4px 12px rgba(243, 156, 18, 0.3);
            color: white;
        }

        .btn-delete-task {
            background: #ecf0f1;
            color: #e74c3c;
        }

        .btn-delete-task:hover {
            background: #e74c3c;
            color: white;
            transform: translateY(-1px);
        }

        /* ============= EMPTY STATE ============= */
        .empty-tasks {
            background: white;
            border-radius: 8px;
            padding: 2.5rem;
            text-align: center;
            box-shadow: 0 4px 12px rgba(107, 45, 127, 0.08);
        }

        .empty-tasks i {
            font-size: 3rem;
            color: #dcc9e8;
            margin-bottom: 1rem;
        }

        .empty-tasks p {
            color: #666;
            font-size: 1rem;
            margin: 0;
        }

        @media (max-width: 768px) {
            .header-content {
                flex-direction: column;
            }

            .header-actions {
                width: 100%;
            }

            .btn-header {
                flex: 1;
                justify-content: center;
            }

            .new-task-card {
                position: relative;
                top: auto;
            }

            .task-actions {
                flex-direction: column;
            }

            .btn-task {
                width: 100%;
                justify-content: center;
            }
        }
    </style>
</head>
<body>
    <!-- NAVBAR -->
    <nav class="navbar navbar-expand-lg navbar-light sticky-top">
        <div class="container-fluid">
            <a class="navbar-brand" href="{{ route('home') }}">
                <i class="fas fa-tasks"></i> Task Manager
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item"><a class="nav-link" href="{{ route('projects.index') }}">Back to Projects</a></li>
                    <li class="nav-item">
                        <form action="{{ route('logout') }}" method="POST" style="display:inline;">
                            @csrf
                            <button class="btn btn-danger btn-nav" type="submit">
                                <i class="fas fa-sign-out-alt"></i> Logout
                            </button>
                        </form>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- PAGE HEADER -->
    <div class="page-header">
        <div class="container-fluid">
            <div class="header-content">
                <div class="project-header-info">
                    <h1>
                        <i class="fas fa-folder-open"></i> {{ $project->name }}
                    </h1>
                    <p>{{ $project->description ?? 'No description provided' }}</p>
                </div>
                <div class="header-actions">
                    <a href="{{ route('projects.edit', $project) }}" class="btn-header btn-edit">
                        <i class="fas fa-edit"></i> Edit Project
                    </a>
                    <a href="{{ route('projects.index') }}" class="btn-header btn-back">
                        <i class="fas fa-arrow-left"></i> Back
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- MAIN CONTENT -->
    <div class="container-fluid">
        <!-- SUCCESS MESSAGE -->
        @if (session('success'))
            <div class="success-alert">
                <i class="fas fa-check-circle"></i>
                <span>{{ session('success') }}</span>
            </div>
        @endif

        <div class="main-content">
            <!-- NEW TASK FORM (Left Column) -->
            <div class="new-task-card">
                <h3>
                    <i class="fas fa-plus-circle"></i> Add New Task
                </h3>

                <form action="{{ route('tasks.store', $project) }}" method="POST">
                    @csrf

                    <div class="form-group">
                        <label for="title" class="form-label">
                            <i class="fas fa-heading"></i> Task Title
                        </label>
                        <input type="text" 
                               class="form-control @error('title') is-invalid @enderror" 
                               id="title" 
                               name="title" 
                               placeholder="Task title..."
                               required>
                        @error('title')
                            <div style="color: #e74c3c; font-size: 0.85rem; margin-top: 0.25rem;">
                                {{ $message }}
                            </div>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="description" class="form-label">
                            <i class="fas fa-file-alt"></i> Description
                        </label>
                        <textarea class="form-control @error('description') is-invalid @enderror" 
                                  id="description" 
                                  name="description" 
                                  placeholder="Task description..."
                                  rows="4"></textarea>
                        @error('description')
                            <div style="color: #e74c3c; font-size: 0.85rem; margin-top: 0.25rem;">
                                {{ $message }}
                            </div>
                        @enderror
                    </div>

                    <button type="submit" class="btn-add-task">
                        <i class="fas fa-check"></i> Add Task
                    </button>
                </form>
            </div>

            <!-- TASKS LIST (Right Column) -->
            <div class="tasks-section">
                <h3>
                    <i class="fas fa-list"></i> Tasks ({{ count($tasks) }})
                </h3>

                @if ($tasks->isEmpty())
                    <!-- EMPTY STATE -->
                    <div class="empty-tasks">
                        <i class="fas fa-inbox"></i>
                        <p>No tasks yet. Create your first task to get started!</p>
                    </div>
                @else
                    <!-- TASKS LIST -->
                    @foreach ($tasks as $task)
                        <div class="task-item @if($task->status === 'completed') completed @endif">
                            <div class="task-header">
                                <div>
                                    <p class="task-title @if($task->status === 'completed') completed @endif">
                                        <i class="fas fa-circle-notch"></i> {{ $task->title }}
                                    </p>
                                </div>
                                <span class="task-status {{ $task->status }}">
                                    <i class="fas @if($task->status === 'completed') fa-check-circle @else fa-clock @endif"></i>
                                    {{ ucfirst($task->status) }}
                                </span>
                            </div>

                            @if ($task->description)
                                <p class="task-description">{{ $task->description }}</p>
                            @endif

                            <div class="task-actions">
                                @if ($task->status === 'pending')
                                    <form action="{{ route('tasks.completed', [$project, $task]) }}" method="POST" style="display: inline;">
                                        @csrf
                                        @method('PUT')
                                        <button type="submit" class="btn-task btn-complete">
                                            <i class="fas fa-check"></i> Mark Complete
                                        </button>
                                    </form>
                                @else
                                    <form action="{{ route('tasks.pending', [$project, $task]) }}" method="POST" style="display: inline;">
                                        @csrf
                                        @method('PUT')
                                        <button type="submit" class="btn-task btn-pending">
                                            <i class="fas fa-redo"></i> Mark Pending
                                        </button>
                                    </form>
                                @endif

                                <form action="{{ route('tasks.destroy', [$project, $task]) }}" method="POST" style="display: inline;">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn-task btn-delete-task" 
                                            onclick="return confirm('Delete this task?');">
                                        <i class="fas fa-trash-alt"></i> Delete
                                    </button>
                                </form>
                            </div>
                        </div>
                    @endforeach
                @endif
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>