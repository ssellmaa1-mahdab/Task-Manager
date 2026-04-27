<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Projects - Task Manager</title>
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
            letter-spacing: 1px;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .navbar-brand i {
            color: #9b3ba0;
        }

        .nav-link {
            color: #6b2d7f !important;
            transition: all 0.3s ease;
            font-weight: 500;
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
            font-weight: 700;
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
            padding: 3rem 0;
            margin-bottom: 2rem;
            border-bottom: 3px solid #9b3ba0;
            position: relative;
            overflow: hidden;
        }

        .page-header::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 4px;
            background: linear-gradient(90deg, #6b2d7f, #9b3ba0, #c66bb3, #6b2d7f);
            background-size: 200% 100%;
            animation: gradient 3s ease infinite;
        }

        @keyframes gradient {
            0%, 100% { background-position: 0% center; }
            50% { background-position: 100% center; }
        }

        .header-content {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 1rem;
        }

        .header-title {
            color: #6b2d7f;
            font-weight: 700;
            font-size: 2rem;
            margin: 0;
            display: flex;
            align-items: center;
            gap: 0.75rem;
        }

        .header-title i {
            color: #9b3ba0;
            font-size: 2.2rem;
        }

        .header-badge {
            background: linear-gradient(135deg, #9b3ba0 0%, #c66bb3 100%);
            color: white;
            padding: 0.5rem 1rem;
            border-radius: 20px;
            font-size: 0.9rem;
            font-weight: 600;
            margin-left: 0.5rem;
        }

        .btn-create-project {
            background: linear-gradient(135deg, #9b3ba0 0%, #c66bb3 100%);
            border: none;
            color: white;
            padding: 0.75rem 1.5rem;
            border-radius: 8px;
            font-weight: 600;
            transition: all 0.3s ease;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
        }

        .btn-create-project:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 25px rgba(155, 59, 160, 0.3);
            color: white;
        }

        /* ============= SUCCESS MESSAGE ============= */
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
            animation: slideDown 0.4s ease-out;
        }

        @keyframes slideDown {
            from {
                opacity: 0;
                transform: translateY(-20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        /* ============= SEARCH BAR ============= */
        .search-container {
            margin-bottom: 2rem;
        }

        .search-input {
            border: 2px solid #e0c5ff;
            border-radius: 8px;
            padding: 0.75rem 1rem;
            font-size: 1rem;
            transition: all 0.3s ease;
            max-width: 400px;
        }

        .search-input:focus {
            border-color: #9b3ba0;
            box-shadow: 0 0 0 0.2rem rgba(155, 59, 160, 0.25);
            outline: none;
        }

        /* ============= PROJECT CARD ============= */
        .project-card {
            background: white;
            border-left: 5px solid #9b3ba0;
            border-radius: 10px;
            padding: 1.5rem;
            margin-bottom: 1.5rem;
            box-shadow: 0 4px 12px rgba(107, 45, 127, 0.08);
            transition: all 0.3s ease;
            animation: fadeIn 0.5s ease-out;
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(10px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .project-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 24px rgba(107, 45, 127, 0.12);
            border-left-color: #c66bb3;
        }

        .project-title {
            color: #6b2d7f;
            font-weight: 700;
            font-size: 1.3rem;
            margin-bottom: 0.5rem;
            display: flex;
            align-items: center;
            gap: 0.75rem;
        }

        .project-title i {
            color: #9b3ba0;
            font-size: 1.5rem;
        }

        .project-description {
            color: #666;
            font-size: 0.95rem;
            margin-bottom: 1rem;
            line-height: 1.5;
        }

        .project-meta {
            display: flex;
            gap: 1.5rem;
            margin-bottom: 1rem;
            flex-wrap: wrap;
            font-size: 0.9rem;
        }

        .meta-item {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            color: #999;
        }

        .meta-item i {
            color: #9b3ba0;
            width: 20px;
        }

        .task-badge {
            background: linear-gradient(135deg, #9b3ba0 0%, #c66bb3 100%);
            color: white;
            padding: 0.25rem 0.75rem;
            border-radius: 20px;
            font-size: 0.85rem;
            font-weight: 600;
        }

        .project-actions {
            display: flex;
            gap: 0.75rem;
            flex-wrap: wrap;
            margin-top: 1rem;
            border-top: 1px solid #f0e6ff;
            padding-top: 1rem;
        }

        .btn-action {
            padding: 0.6rem 1.2rem;
            border-radius: 6px;
            font-weight: 600;
            font-size: 0.9rem;
            transition: all 0.3s ease;
            text-decoration: none;
            border: none;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
        }

        .btn-view {
            background: linear-gradient(135deg, #9b3ba0 0%, #c66bb3 100%);
            color: white;
        }

        .btn-view:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(155, 59, 160, 0.3);
            color: white;
        }

        .btn-delete {
            background: #ecf0f1;
            color: #e74c3c;
        }

        .btn-delete:hover {
            background: #e74c3c;
            color: white;
            transform: translateY(-2px);
        }

        /* ============= EMPTY STATE ============= */
        .empty-state {
            text-align: center;
            padding: 3rem 2rem;
            background: white;
            border-radius: 10px;
            box-shadow: 0 4px 12px rgba(107, 45, 127, 0.08);
        }

        .empty-state i {
            font-size: 4rem;
            color: #dcc9e8;
            margin-bottom: 1rem;
        }

        .empty-state h3 {
            color: #6b2d7f;
            margin-bottom: 0.5rem;
            font-weight: 700;
        }

        .empty-state p {
            color: #999;
            margin-bottom: 1.5rem;
        }

        .btn-empty {
            background: linear-gradient(135deg, #9b3ba0 0%, #c66bb3 100%);
            border: none;
            color: white;
            padding: 0.75rem 1.5rem;
            border-radius: 8px;
            font-weight: 600;
            transition: all 0.3s ease;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
        }

        .btn-empty:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 25px rgba(155, 59, 160, 0.3);
            color: white;
        }

        @media (max-width: 768px) {
            .header-content {
                flex-direction: column;
                align-items: flex-start;
            }

            .header-title {
                font-size: 1.5rem;
            }

            .project-actions {
                flex-direction: column;
            }

            .btn-action {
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
                    <li class="nav-item"><a class="nav-link" href="{{ route('home') }}">Home</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{ route('projects.index') }}">Projects</a></li>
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
                <div>
                    <h1 class="header-title">
                        <i class="fas fa-folder-open"></i>
                        My Projects
                        <span class="header-badge">{{ count($projects) }}</span>
                    </h1>
                </div>
                <a href="{{ route('projects.create') }}" class="btn-create-project">
                    <i class="fas fa-plus-circle"></i> Create New Project
                </a>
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

        <!-- SEARCH BAR -->
        <div class="search-container">
            <input type="text" 
                   id="searchInput" 
                   class="search-input" 
                   placeholder="🔍 Search projects...">
        </div>

        <!-- PROJECTS LIST -->
        @if ($projects->isEmpty())
            <!-- EMPTY STATE -->
            <div class="empty-state">
                <i class="fas fa-inbox"></i>
                <h3>No Projects Yet</h3>
                <p>Create your first project to get started managing your tasks</p>
                <a href="{{ route('projects.create') }}" class="btn-empty">
                    <i class="fas fa-plus-circle"></i> Create Your First Project
                </a>
            </div>
        @else
            <!-- PROJECTS CARDS -->
            <div class="projects-list">
                @foreach ($projects as $project)
                    <div class="project-card" data-project="{{ strtolower($project->name) }}">
                        <div class="project-title">
                            <i class="fas fa-folder"></i>
                            {{ $project->name }}
                        </div>
                        
                        <p class="project-description">
                            {{ $project->description ?? 'No description provided' }}
                        </p>

                        <div class="project-meta">
                            <div class="meta-item">
                                <i class="fas fa-tasks"></i>
                                <span>Tasks: <span class="task-badge">{{ $project->tasks()->count() }}</span></span>
                            </div>
                            <div class="meta-item">
                                <i class="fas fa-calendar-alt"></i>
                                <span>{{ $project->created_at->format('M d, Y') }}</span>
                            </div>
                            <div class="meta-item">
                                <i class="fas fa-clock"></i>
                                <span>{{ $project->created_at->diffForHumans() }}</span>
                            </div>
                        </div>

                        <div class="project-actions">
                            <a href="{{ route('projects.show', $project) }}" class="btn-action btn-view">
                                <i class="fas fa-eye"></i> View & Edit Tasks
                            </a>
                            <form action="{{ route('projects.destroy', $project) }}" method="POST" style="display: inline;">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn-action btn-delete" 
                                        onclick="return confirm('Are you sure you want to delete this project?');">
                                    <i class="fas fa-trash-alt"></i> Delete
                                </button>
                            </form>
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Search functionality
        document.getElementById('searchInput').addEventListener('keyup', function() {
            const searchTerm = this.value.toLowerCase();
            const projectCards = document.querySelectorAll('.project-card');
            
            projectCards.forEach(card => {
                const projectName = card.getAttribute('data-project');
                if (projectName.includes(searchTerm)) {
                    card.style.display = '';
                    card.style.animation = 'fadeIn 0.3s ease-out';
                } else {
                    card.style.display = 'none';
                }
            });
        });
    </script>
</body>
</html>