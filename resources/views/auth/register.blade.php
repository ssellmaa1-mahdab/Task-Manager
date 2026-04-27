<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register - Task Manager</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #b745d1 0%, #6b3fa0 50%, #4b3a8f 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            position: relative;
            overflow-x: hidden;
        }

        /* ANIMATED BACKGROUND */
        .animated-bg {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            z-index: -1;
        }

        .cloud {
            position: absolute;
            background: radial-gradient(ellipse at center, rgba(200, 150, 220, 0.3) 0%, transparent 70%);
            border-radius: 100px;
            opacity: 0.3;
        }

        .cloud1 {
            width: 200px;
            height: 80px;
            top: 10%;
            left: 5%;
            animation: float 20s infinite;
        }

        .cloud2 {
            width: 150px;
            height: 60px;
            top: 60%;
            right: 5%;
            animation: float 25s infinite reverse;
        }

        .cloud3 {
            width: 250px;
            height: 100px;
            bottom: 10%;
            left: 10%;
            animation: float 30s infinite;
        }

        @keyframes float {
            0%, 100% { transform: translateX(0px); }
            50% { transform: translateX(30px); }
        }

        .mountain {
            position: absolute;
            bottom: 0;
        }

        .mountain-left {
            width: 0;
            height: 0;
            border-left: 200px solid transparent;
            border-right: 0px solid transparent;
            border-bottom: 300px solid rgba(100, 50, 150, 0.4);
            left: -50px;
            bottom: 0;
            opacity: 0.3;
        }

        .mountain-right {
            width: 0;
            height: 0;
            border-left: 0px solid transparent;
            border-right: 250px solid transparent;
            border-bottom: 350px solid rgba(80, 30, 120, 0.3);
            right: -50px;
            bottom: 0;
            opacity: 0.4;
        }

        /* FLOATING DOTS */
        .floating-dot {
            position: absolute;
            background: rgba(255, 255, 255, 0.4);
            border-radius: 50%;
            animation: float-dot 6s infinite ease-in-out;
        }

        @keyframes float-dot {
            0%, 100% { transform: translateY(0px); }
            50% { transform: translateY(-20px); }
        }

        .dot1 { width: 10px; height: 10px; top: 15%; left: 10%; animation-delay: 0s; }
        .dot2 { width: 15px; height: 15px; top: 25%; right: 15%; animation-delay: 1s; }
        .dot3 { width: 8px; height: 8px; top: 50%; left: 5%; animation-delay: 2s; }
        .dot4 { width: 12px; height: 12px; bottom: 20%; right: 10%; animation-delay: 3s; }

        /* MAIN CONTAINER */
        .register-wrapper {
            position: relative;
            z-index: 10;
            width: 100%;
            max-width: 550px;
            padding: 2rem;
        }

        .register-header {
            text-align: center;
            color: white;
            margin-bottom: 1.5rem;
            animation: slideDown 0.8s ease-out;
        }

        @keyframes slideDown {
            from {
                opacity: 0;
                transform: translateY(-30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .logo-text {
            font-size: 0.9rem;
            font-weight: 300;
            letter-spacing: 2px;
            margin-bottom: 0.5rem;
            opacity: 0.9;
        }

        .register-header h1 {
            font-size: 2.5rem;
            font-weight: 300;
            font-style: italic;
            color: white;
            margin-bottom: 0.5rem;
            letter-spacing: 1px;
        }

        .register-header p {
            font-size: 0.95rem;
            opacity: 0.95;
            line-height: 1.6;
            color: rgba(255, 255, 255, 0.8);
        }

        /* FORM CARD */
        .register-card {
            background: rgba(255, 255, 255, 0.95);
            border-radius: 20px;
            padding: 2.5rem;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
            animation: slideUp 0.8s ease-out;
            backdrop-filter: blur(10px);
            max-height: 90vh;
            overflow-y: auto;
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

        .register-title {
            text-align: center;
            color: #4b3a8f;
            font-size: 1.6rem;
            font-weight: 700;
            margin-bottom: 1.5rem;
            letter-spacing: 2px;
        }

        .form-group {
            margin-bottom: 1rem;
            position: relative;
        }

        .input-wrapper {
            position: relative;
            display: flex;
            align-items: center;
        }

        .input-icon {
            position: absolute;
            left: 20px;
            color: rgba(200, 150, 220, 0.6);
            font-size: 1.3rem;
            width: 30px;
            text-align: center;
            z-index: 5;
        }

        .form-control {
            width: 100%;
            background: rgba(245, 240, 250, 0.8);
            border: none;
            border-radius: 50px;
            padding: 0.85rem 1rem 0.85rem 55px;
            font-size: 0.95rem;
            color: #333;
            transition: all 0.3s ease;
            outline: none;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
        }

        .form-control::placeholder {
            color: rgba(150, 100, 180, 0.6);
        }

        .form-control:focus {
            background: rgba(220, 200, 240, 0.5);
            box-shadow: 0 6px 20px rgba(107, 63, 160, 0.3);
        }

        .form-control.is-invalid {
            background: rgba(255, 200, 200, 0.8);
            border: 2px solid #e74c3c;
        }

        /* FORM ROW - TWO COLUMNS */
        .form-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 1rem;
        }

        @media (max-width: 600px) {
            .form-row {
                grid-template-columns: 1fr;
            }
        }

        /* ERROR MESSAGE */
        .field-error {
            color: #e74c3c;
            font-size: 0.8rem;
            margin-top: 0.3rem;
            display: block;
        }

        /* PASSWORD REQUIREMENTS */
        .password-requirements {
            background: linear-gradient(135deg, rgba(183, 69, 209, 0.08) 0%, rgba(107, 63, 160, 0.08) 100%);
            border-left: 3px solid #b745d1;
            border-radius: 8px;
            padding: 1rem;
            margin: 1rem 0;
            font-size: 0.85rem;
        }

        .requirement {
            color: #666;
            margin: 0.4rem 0;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .requirement i {
            color: #bdc3c7;
            width: 16px;
        }

        .requirement.valid {
            color: #27ae60;
        }

        .requirement.valid i {
            color: #27ae60;
        }

        /* CHECKBOX */
        .form-check {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            margin: 1rem 0;
        }

        .form-check-input {
            width: 18px;
            height: 18px;
            cursor: pointer;
            border: 2px solid #b745d1;
            border-radius: 4px;
            accent-color: #b745d1;
        }

        .form-check-label {
            color: #666;
            cursor: pointer;
            margin: 0;
            font-size: 0.9rem;
        }

        /* SUBMIT BUTTON */
        .btn-register {
            width: 100%;
            background: linear-gradient(135deg, #b745d1 0%, #9c3bc4 100%);
            border: none;
            color: white;
            padding: 1rem;
            border-radius: 50px;
            font-size: 1rem;
            font-weight: 700;
            letter-spacing: 1px;
            cursor: pointer;
            transition: all 0.3s ease;
            box-shadow: 0 8px 25px rgba(183, 69, 209, 0.3);
            text-transform: uppercase;
            margin-top: 1rem;
        }

        .btn-register:hover {
            transform: translateY(-3px);
            box-shadow: 0 12px 35px rgba(183, 69, 209, 0.5);
            color: white;
        }

        .btn-register:active {
            transform: translateY(-1px);
        }

        /* LOGIN LINK */
        .login-link {
            text-align: center;
            margin-top: 1rem;
            color: #666;
            font-size: 0.9rem;
        }

        .login-link a {
            color: #b745d1;
            text-decoration: none;
            font-weight: 700;
            transition: color 0.3s;
        }

        .login-link a:hover {
            color: #4b3a8f;
            text-decoration: underline;
        }

        @media (max-width: 768px) {
            .register-header h1 {
                font-size: 1.8rem;
            }

            .register-card {
                padding: 1.5rem;
            }

            .mountain-left, .mountain-right {
                display: none;
            }
        }

        /* SCROLLBAR */
        .register-card::-webkit-scrollbar {
            width: 6px;
        }

        .register-card::-webkit-scrollbar-track {
            background: rgba(0, 0, 0, 0.05);
            border-radius: 10px;
        }

        .register-card::-webkit-scrollbar-thumb {
            background: rgba(183, 69, 209, 0.4);
            border-radius: 10px;
        }

        .register-card::-webkit-scrollbar-thumb:hover {
            background: rgba(183, 69, 209, 0.6);
        }
    </style>
</head>
<body>
    <!-- ANIMATED BACKGROUND -->
    <div class="animated-bg">
        <div class="mountain mountain-left"></div>
        <div class="mountain mountain-right"></div>
        
        <div class="cloud cloud1"></div>
        <div class="cloud cloud2"></div>
        <div class="cloud cloud3"></div>
        
        <div class="floating-dot dot1"></div>
        <div class="floating-dot dot2"></div>
        <div class="floating-dot dot3"></div>
        <div class="floating-dot dot4"></div>
    </div>

    <!-- REGISTER FORM -->
    <div class="register-wrapper">
        <!-- HEADER -->
        <div class="register-header">
            <div class="logo-text">Task Manager</div>
            <h1>Join Us</h1>
            <p>Create your account to start managing projects and tasks</p>
        </div>

        <!-- FORM CARD -->
        <div class="register-card">
            <h2 class="register-title">CREATE ACCOUNT</h2>

            <form action="{{ route('register') }}" method="POST">
                @csrf

                <!-- NAME FIELD -->
                <div class="form-group">
                    <div class="input-wrapper">
                        <i class="fas fa-user input-icon"></i>
                        <input type="text" 
                               class="form-control @error('name') is-invalid @enderror" 
                               id="name" 
                               name="name" 
                               value="{{ old('name') }}"
                               placeholder="Full Name"
                               required 
                               autofocus>
                    </div>
                    @error('name')
                        <small class="field-error">{{ $message }}</small>
                    @enderror
                </div>

                <!-- EMAIL FIELD -->
                <div class="form-group">
                    <div class="input-wrapper">
                        <i class="fas fa-envelope input-icon"></i>
                        <input type="email" 
                               class="form-control @error('email') is-invalid @enderror" 
                               id="email" 
                               name="email" 
                               value="{{ old('email') }}"
                               placeholder="Email Address"
                               required>
                    </div>
                    @error('email')
                        <small class="field-error">{{ $message }}</small>
                    @enderror
                </div>

                <!-- PASSWORD & CONFIRM - TWO COLUMNS -->
                <div class="form-row">
                    <div class="form-group">
                        <div class="input-wrapper">
                            <i class="fas fa-lock input-icon"></i>
                            <input type="password" 
                                   class="form-control @error('password') is-invalid @enderror" 
                                   id="password" 
                                   name="password"
                                   placeholder="Password"
                                   required>
                        </div>
                        @error('password')
                            <small class="field-error">{{ $message }}</small>
                        @enderror
                    </div>
                    <div class="form-group">
                        <div class="input-wrapper">
                            <i class="fas fa-lock input-icon"></i>
                            <input type="password" 
                                   class="form-control" 
                                   id="password_confirmation" 
                                   name="password_confirmation"
                                   placeholder="Confirm Password"
                                   required>
                        </div>
                    </div>
                </div>

                <!-- PASSWORD REQUIREMENTS -->
                <div class="password-requirements">
                    <strong style="color: #4b3a8f;">Password must contain:</strong>
                    <div class="requirement">
                        <i class="fas fa-times"></i>
                        <span>At least 8 characters</span>
                    </div>
                    <div class="requirement">
                        <i class="fas fa-times"></i>
                        <span>An uppercase letter</span>
                    </div>
                    <div class="requirement">
                        <i class="fas fa-times"></i>
                        <span>A lowercase letter</span>
                    </div>
                    <div class="requirement">
                        <i class="fas fa-times"></i>
                        <span>A number</span>
                    </div>
                </div>

                <!-- TERMS CHECKBOX -->
                <div class="form-check">
                    <input class="form-check-input" type="checkbox" id="terms" required>
                    <label class="form-check-label" for="terms">
                        I agree to the <strong>Terms of Service</strong> and <strong>Privacy Policy</strong>
                    </label>
                </div>

                <!-- REGISTER BUTTON -->
                <button type="submit" class="btn-register">CREATE ACCOUNT</button>
            </form>

            <!-- LOGIN LINK -->
            <div class="login-link">
                Already have an account? <a href="{{ route('login') }}">Sign In</a>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Real-time password validation
        const passwordInput = document.getElementById('password');
        const requirements = document.querySelectorAll('.requirement');

        function validatePassword() {
            const pwd = passwordInput.value;
            const checks = [
                pwd.length >= 8,
                /[A-Z]/.test(pwd),
                /[a-z]/.test(pwd),
                /[0-9]/.test(pwd)
            ];

            checks.forEach((check, index) => {
                const icon = requirements[index].querySelector('i');
                if (check) {
                    requirements[index].classList.add('valid');
                    icon.classList.remove('fa-times');
                    icon.classList.add('fa-check');
                } else {
                    requirements[index].classList.remove('valid');
                    icon.classList.remove('fa-check');
                    icon.classList.add('fa-times');
                }
            });
        }

        passwordInput.addEventListener('input', validatePassword);
    </script>
</body>
</html>