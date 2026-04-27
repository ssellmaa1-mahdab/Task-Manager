<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create Project - Task Manager</title>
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

        /* ============= PAGE HEADER ============= */
        .page-header {
            background: white;
            padding: 2rem 0;
            margin-bottom: 2rem;
            border-bottom: 3px solid #9b3ba0;
        }

        .page-title {
            color: #6b2d7f;
            font-weight: 700;
            font-size: 2rem;
            margin: 0;
            display: flex;
            align-items: center;
            gap: 0.75rem;
        }

        .page-title i {
            color: #9b3ba0;
        }

        /* ============= FORM CONTAINER ============= */
        .form-container {
            background: white;
            border-radius: 10px;
            padding: 2.5rem;
            box-shadow: 0 4px 12px rgba(107, 45, 127, 0.08);
            max-width: 700px;
            margin: 0 auto 2rem;
            animation: slideUp 0.5s ease-out;
        }

        @keyframes slideUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .form-container h2 {
            color: #6b2d7f;
            font-weight: 700;
            margin-bottom: 2rem;
            display: flex;
            align-items: center;
            gap: 0.75rem;
        }

        .form-container h2 i {
            color: #9b3ba0;
            font-size: 1.8rem;
        }

        .form-label {
            color: #6b2d7f;
            font-weight: 600;
            margin-bottom: 0.75rem;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .form-label i {
            color: #9b3ba0;
            width: 20px;
        }

        .form-control {
            border: 2px solid #e0c5ff;
            border-radius: 8px;
            padding: 0.75rem 1rem;
            font-size: 1rem;
            transition: all 0.3s;
        }

        .form-control:focus {
            border-color: #9b3ba0;
            box-shadow: 0 0 0 0.2rem rgba(155, 59, 160, 0.25);
            background-color: #faf7ff;
            outline: none;
        }

        textarea.form-control {
            resize: vertical;
            min-height: 150px;
        }

        .form-text {
            color: #999;
            font-size: 0.9rem;
            margin-top: 0.5rem;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .form-text i {
            color: #9b3ba0;
            font-size: 0.85rem;
        }

        .field-error {
            color: #e74c3c;
            font-size: 0.85rem;
            margin-top: 0.5rem;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .form-group {
            margin-bottom: 1.5rem;
        }

        /* ============= BUTTON GROUP ============= */
        .button-group {
            display: flex;
            gap: 1rem;
            margin-top: 2rem;
            padding-top: 2rem;
            border-top: 1px solid #e0c5ff;
        }

        .btn-submit {
            background: linear-gradient(135deg, #9b3ba0 0%, #c66bb3 100%);
            border: none;
            color: white;
            padding: 0.8rem 2rem;
            border-radius: 8px;
            font-weight: 600;
            transition: all 0.3s;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            flex: 1;
        }

        .btn-submit:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(155, 59, 160, 0.3);
            color: white;
        }

        .btn-cancel {
            background: #ecf0f1;
            border: none;
            color: #7f8c8d;
            padding: 0.8rem 2rem;
            border-radius: 8px;
            font-weight: 600;
            transition: all 0.3s;
            cursor: pointer;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            flex: 1;
        }

        .btn-cancel:hover {
            background: #d5dbdb;
            color: #2c3e50;
        }

        /* ============= INFO BOX ============= */
        .info-box {
            background: linear-gradient(135deg, #f0e6ff 0%, #e8dff7 100%);
            border-left: 4px solid #9b3ba0;
            border-radius: 8px;
            padding: 1.5rem;
            margin-bottom: 2rem;
            display: flex;
            gap: 1rem;
        }

        .info-box i {
            color: #9b3ba0;
            font-size: 1.5rem;
            flex-shrink: 0;
        }

        .info-box-content h5 {
            color: #6b2d7f;
            font-weight: 700;
            margin-bottom: 0.5rem;
        }

        .info-box-content p {
            color: #666;
            font-size: 0.9rem;
            margin: 0;
            line-height: 1.5;
        }

        .char-count {
            display: flex;
            justify-content: space-between;
            margin-top: 0.5rem;
            font-size: 0.85rem;
            color: #999;
        }

        @media (max-width: 768px) {
            .form-container {
                padding: 1.5rem;
            }

            .page-title {
                font-size: 1.5rem;
            }

            .button-group {
                flex-direction: column;
            }

            .btn-submit,
            .btn-cancel {
                flex: 1;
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
                </ul>
            </div>
        </div>
    </nav>

    <!-- PAGE HEADER -->
    <div class="page-header">
        <div class="container-fluid">
            <h1 class="page-title">
                <i class="fas fa-plus-circle"></i> Create New Project
            </h1>
        </div>
    </div>

    <!-- MAIN CONTENT -->
    <div class="container-fluid">
        <div class="form-container">
            <!-- INFO BOX -->
            <div class="info-box">
                <i class="fas fa-lightbulb"></i>
                <div class="info-box-content">
                    <h5>Pro Tips</h5>
                    <p>Give your project a clear name and description. This helps you organize your tasks better!</p>
                </div>
            </div>

            <!-- FORM -->
            <form action="{{ route('projects.store') }}" method="POST">
                @csrf

                <h2>
                    <i class="fas fa-edit"></i> Project Details
                </h2>

                <!-- Project Name -->
                <div class="form-group">
                    <label for="name" class="form-label">
                        <i class="fas fa-heading"></i> Project Name
                    </label>
                    <input type="text" 
                           class="form-control @error('name') is-invalid @enderror" 
                           id="name" 
                           name="name" 
                           value="{{ old('name') }}"
                           placeholder="e.g., Website Redesign, Mobile App..."
                           maxlength="255"
                           required 
                           autofocus>
                    <div class="form-text">
                        <i class="fas fa-info-circle"></i> Choose a descriptive name for your project
                    </div>
                    @error('name')
                        <div class="field-error">
                            <i class="fas fa-exclamation-circle"></i> {{ $message }}
                        </div>
                    @enderror
                </div>

                <!-- Project Description -->
                <div class="form-group">
                    <label for="description" class="form-label">
                        <i class="fas fa-file-alt"></i> Description
                    </label>
                    <textarea class="form-control @error('description') is-invalid @enderror" 
                              id="description" 
                              name="description" 
                              placeholder="Describe what this project is about..."
                              maxlength="1000">{{ old('description') }}</textarea>
                    <div class="char-count">
                        <span>Add context to help you remember the project goals</span>
                        <span id="charCount">0 / 1000</span>
                    </div>
                    <div class="form-text">
                        <i class="fas fa-info-circle"></i> Optional but recommended
                    </div>
                    @error('description')
                        <div class="field-error">
                            <i class="fas fa-exclamation-circle"></i> {{ $message }}
                        </div>
                    @enderror
                </div>

                <!-- BUTTON GROUP -->
                <div class="button-group">
                    <button type="submit" class="btn-submit">
                        <i class="fas fa-check-circle"></i> Create Project
                    </button>
                    <a href="{{ route('projects.index') }}" class="btn-cancel">
                        <i class="fas fa-times-circle"></i> Cancel
                    </a>
                </div>
            </form>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Character counter
        const descriptionInput = document.getElementById('description');
        const charCount = document.getElementById('charCount');

        descriptionInput.addEventListener('input', function() {
            const count = this.value.length;
            charCount.textContent = count + ' / 1000';
        });

        descriptionInput.dispatchEvent(new Event('input'));
    </script>
</body>
</html>