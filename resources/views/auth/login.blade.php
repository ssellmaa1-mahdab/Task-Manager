<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Task Manager</title>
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
            overflow: hidden;
        }

        /* ANIMATED BACKGROUND - MOUNTAINS & CLOUDS */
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

        .mountain-center {
            width: 0;
            height: 0;
            border-left: 180px solid transparent;
            border-right: 180px solid transparent;
            border-bottom: 250px solid rgba(120, 60, 180, 0.3);
            left: 50%;
            transform: translateX(-50%);
            bottom: 50px;
            opacity: 0.5;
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
        .dot5 { width: 10px; height: 10px; top: 35%; left: 50%; animation-delay: 1.5s; }
        .dot6 { width: 14px; height: 14px; bottom: 30%; left: 20%; animation-delay: 2.5s; }

        /* MAIN CONTAINER */
        .login-wrapper {
            position: relative;
            z-index: 10;
            width: 100%;
            max-width: 500px;
            padding: 2rem;
        }

        .login-header {
            text-align: center;
            color: white;
            margin-bottom: 2rem;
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
            margin-bottom: 1rem;
            opacity: 0.9;
        }

        .login-header h1 {
            font-size: 3rem;
            font-weight: 300;
            font-style: italic;
            color: white;
            margin-bottom: 1rem;
            letter-spacing: 1px;
        }

        .login-header p {
            font-size: 1rem;
            opacity: 0.95;
            line-height: 1.6;
            color: rgba(255, 255, 255, 0.8);
        }

        /* FORM CARD */
        .login-card {
            background: rgba(255, 255, 255, 0.95);
            border-radius: 20px;
            padding: 3rem 2.5rem;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
            animation: slideUp 0.8s ease-out;
            backdrop-filter: blur(10px);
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

        .login-title {
            text-align: center;
            color: #4b3a8f;
            font-size: 1.8rem;
            font-weight: 700;
            margin-bottom: 2rem;
            letter-spacing: 2px;
        }

        .form-group {
            margin-bottom: 1.5rem;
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
        }

        .form-control {
            width: 100%;
            background: rgba(245, 240, 250, 0.8);
            border: none;
            border-radius: 50px;
            padding: 1rem 1rem 1rem 60px;
            font-size: 1rem;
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
            border-bottom: 2px solid #b745d1;
        }

        .form-control.is-invalid {
            background: rgba(255, 200, 200, 0.8);
            border: 2px solid #e74c3c;
        }

        /* ERROR MESSAGE */
        .error-alert {
            background: rgba(231, 76, 60, 0.1);
            border: 1px solid rgba(231, 76, 60, 0.3);
            color: #c0392b;
            padding: 1rem;
            border-radius: 10px;
            margin-bottom: 1.5rem;
            text-align: center;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 0.5rem;
        }

        .error-alert i {
            font-size: 1.2rem;
        }

        /* CHECKBOX & FORGOT PASSWORD */
        .form-options {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin: 1.5rem 0;
            font-size: 0.9rem;
        }

        .form-check {
            display: flex;
            align-items: center;
            gap: 0.5rem;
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
        }

        .forgot-link {
            color: #4b3a8f;
            text-decoration: none;
            font-weight: 600;
            transition: color 0.3s;
        }

        .forgot-link:hover {
            color: #b745d1;
            text-decoration: underline;
        }

        /* SUBMIT BUTTON */
        .btn-login {
            width: 60%;
            margin: 2rem auto;
            display: block;
            background: linear-gradient(135deg, #b745d1 0%, #9c3bc4 100%);
            border: none;
            color: white;
            padding: 0.9rem 2rem;
            border-radius: 50px;
            font-size: 1rem;
            font-weight: 700;
            letter-spacing: 1px;
            cursor: pointer;
            transition: all 0.3s ease;
            box-shadow: 0 8px 25px rgba(183, 69, 209, 0.3);
            text-transform: uppercase;
        }

        .btn-login:hover {
            transform: translateY(-3px);
            box-shadow: 0 12px 35px rgba(183, 69, 209, 0.5);
            color: white;
        }

        .btn-login:active {
            transform: translateY(-1px);
        }

        /* SIGNUP LINK */
        .signup-link {
            text-align: center;
            margin-top: 1.5rem;
            color: #666;
            font-size: 0.95rem;
        }

        .signup-link a {
            color: #b745d1;
            text-decoration: none;
            font-weight: 700;
            transition: color 0.3s;
        }

        .signup-link a:hover {
            color: #4b3a8f;
            text-decoration: underline;
        }

        /* FOOTER */
        .footer-text {
            text-align: center;
            color: rgba(255, 255, 255, 0.6);
            font-size: 0.85rem;
            margin-top: 3rem;
            position: relative;
            z-index: 10;
        }

        @media (max-width: 768px) {
            .login-header h1 {
                font-size: 2rem;
            }

            .login-card {
                padding: 2rem 1.5rem;
            }

            .form-control {
                padding: 0.85rem 1rem 0.85rem 50px;
            }

            .btn-login {
                width: 100%;
            }

            .mountain-left, .mountain-right, .mountain-center {
                display: none;
            }
        }
    </style>
</head>
<body>
    <!-- ANIMATED BACKGROUND -->
    <div class="animated-bg">
        <div class="mountain mountain-left"></div>
        <div class="mountain mountain-right"></div>
        <div class="mountain mountain-center"></div>
        
        <div class="cloud cloud1"></div>
        <div class="cloud cloud2"></div>
        <div class="cloud cloud3"></div>
        
        <div class="floating-dot dot1"></div>
        <div class="floating-dot dot2"></div>
        <div class="floating-dot dot3"></div>
        <div class="floating-dot dot4"></div>
        <div class="floating-dot dot5"></div>
        <div class="floating-dot dot6"></div>
    </div>

    <!-- LOGIN FORM -->
    <div class="login-wrapper">
        <!-- HEADER -->
        <div class="login-header">
            <div class="logo-text">Task Manager</div>
            <h1>Welcome</h1>
            <p>Sign in to your account to manage your projects and tasks efficiently</p>
        </div>

        <!-- FORM CARD -->
        <div class="login-card">
            <h2 class="login-title">USER LOGIN</h2>

            <!-- ERROR MESSAGE -->
            @if ($errors->has('email'))
                <div class="error-alert">
                    <i class="fas fa-exclamation-circle"></i>
                    <span>Invalid email or password</span>
                </div>
            @endif

            <form action="{{ route('login') }}" method="POST">
                @csrf

                <!-- EMAIL FIELD -->
                <div class="form-group">
                    <div class="input-wrapper">
                        <i class="fas fa-user input-icon"></i>
                        <input type="email" 
                               class="form-control @error('email') is-invalid @enderror" 
                               id="email" 
                               name="email" 
                               value="{{ old('email') }}"
                               placeholder="Email Address"
                               required 
                               autofocus>
                    </div>
                    @error('email')
                        <small style="color: #e74c3c; margin-top: 0.5rem; display: block;">{{ $message }}</small>
                    @enderror
                </div>

                <!-- PASSWORD FIELD -->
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
                        <small style="color: #e74c3c; margin-top: 0.5rem; display: block;">{{ $message }}</small>
                    @enderror
                </div>

                <!-- REMEMBER & FORGOT PASSWORD -->
                <div class="form-options">
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" id="remember" name="remember">
                        <label class="form-check-label" for="remember">
                            Remember
                        </label>
                    </div>
                    <a href="#" class="forgot-link">Forgot password?</a>
                </div>

                <!-- LOGIN BUTTON -->
                <button type="submit" class="btn-login">LOGIN</button>
            </form>

            <!-- SIGNUP LINK -->
            <div class="signup-link">
                Don't have an account? <a href="{{ route('register') }}">Sign Up</a>
            </div>
        </div>
    </div>

    <!-- FOOTER -->
    <div class="footer-text">
      
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>