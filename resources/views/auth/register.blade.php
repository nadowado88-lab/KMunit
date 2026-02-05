<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Knowledge Management Unit - Register</title>

    @vite([
        'resources/css/app.css',
        'resources/js/app.js'
    ])

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">

    <style>
        :root {
            --primary-color: #3498db;
            --primary-dark: #2980b9;
            --primary-light: #5dade2;
            --secondary-color: #2c3e50;
            --secondary-light: #34495e;
            --accent-blue: #007bff;
            --accent-yellow: #ffc107;
            --gray-900: #0f172a;
            --gray-800: #1e293b;
        }

        body {
            background: white;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: 'Segoe UI', Arial, sans-serif;
            padding: 30px 15px;
        }

        .register-container {
            max-width: 480px;
            width: 100%;
            margin-top: 30px;
        }

        .register-card {
            background: white;
            border-radius: 12px;
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.3);
            overflow: hidden;
            border: none;
        }

        .register-header {
            background: white;
            padding: 40px 20px;
            text-align: center;
            color: #1f2937;
        }

        .register-header h1 {
            font-size: 2.5rem;
            font-weight: 700;
            margin: 0;
            color: #1f2937;
        }

        .register-header .subtitle {
            font-size: 0.95rem;
            margin-top: 8px;
            opacity: 0.7;
            color: #6b7280;
        }

        .register-body {
            padding: 40px;
            background: white;
        }

        .form-label {
            font-weight: 600;
            color: var(--secondary-color);
            margin-bottom: 10px;
            font-size: 0.95rem;
        }

        .form-control {
            border: 1.5px solid #e0e0e0;
            border-radius: 8px;
            padding: 12px 16px;
            font-size: 0.95rem;
            transition: all 0.3s ease;
            background-color: #f8f9fa;
        }

        .form-control:focus {
            border-color: var(--primary-color);
            box-shadow: 0 0 0 0.2rem rgba(52, 152, 219, 0.15);
            background-color: white;
        }

        .form-control::placeholder {
            color: #999;
        }

        .form-control.is-invalid {
            border-color: #dc3545;
        }

        .form-control.is-invalid:focus {
            border-color: #dc3545;
            box-shadow: 0 0 0 0.2rem rgba(220, 53, 69, 0.15);
        }

        .invalid-feedback {
            display: block;
            color: #dc3545;
            font-size: 0.85rem;
            margin-top: 5px;
        }

        .form-check-input {
            border: 1.5px solid #ddd;
            border-radius: 4px;
            cursor: pointer;
        }

        .form-check-input:checked {
            background-color: var(--primary-color);
            border-color: var(--primary-color);
        }

        .form-check-label {
            color: var(--secondary-color);
            font-size: 0.9rem;
            cursor: pointer;
            margin-left: 8px;
        }

        .form-check-label a {
            color: var(--primary-color);
            text-decoration: none;
            font-weight: 500;
        }

        .form-check-label a:hover {
            text-decoration: underline;
        }

        .btn-register {
            background: linear-gradient(135deg, var(--primary-color) 0%, var(--primary-dark) 100%);
            border: none;
            color: white;
            font-weight: 600;
            padding: 12px 20px;
            border-radius: 8px;
            transition: all 0.3s ease;
            font-size: 0.95rem;
            width: 100%;
        }

        .btn-register:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(52, 152, 219, 0.4);
            color: white;
            background: linear-gradient(135deg, var(--primary-dark) 0%, var(--primary-color) 100%);
        }

        .btn-register:active {
            transform: translateY(0);
        }

        .btn-social {
            background-color: #f8f9fa;
            border: 1.5px solid #e0e0e0;
            color: var(--secondary-color);
            font-weight: 500;
            padding: 10px;
            border-radius: 8px;
            transition: all 0.3s ease;
            font-size: 0.9rem;
        }

        .btn-social:hover {
            background-color: #e9ecef;
            border-color: var(--primary-color);
            color: var(--primary-color);
        }

        .divider {
            position: relative;
            margin: 30px 0;
            text-align: center;
            color: #999;
            font-size: 0.9rem;
        }

        .divider::before {
            content: '';
            position: absolute;
            left: 0;
            top: 50%;
            width: 100%;
            height: 1px;
            background-color: #e0e0e0;
            z-index: 0;
        }

        .divider span {
            position: relative;
            background: white;
            padding: 0 15px;
            z-index: 1;
        }

        .register-footer {
            background-color: #f8f9fa;
            padding: 20px;
            border-top: 1px solid #e0e0e0;
            text-align: center;
        }

        .register-footer p {
            margin: 0;
            color: var(--secondary-color);
            font-size: 0.95rem;
        }

        .register-footer a {
            color: var(--primary-color);
            text-decoration: none;
            font-weight: 600;
            transition: color 0.3s ease;
        }

        .register-footer a:hover {
            color: var(--primary-dark);
            text-decoration: underline;
        }

        .security-badge {
            margin-top: 30px;
            text-align: center;
            color: rgba(255, 255, 255, 0.8);
            font-size: 0.9rem;
        }

        .security-badge i {
            margin-right: 5px;
            color: var(--accent-yellow);
        }

        .error-message {
            display: flex;
            align-items: center;
            gap: 8px;
        }

        @media (max-width: 576px) {
            .register-header {
                padding: 30px 15px;
            }

            .register-header h1 {
                font-size: 2rem;
            }

            .register-body {
                padding: 25px;
            }

            .btn-social {
                font-size: 0.8rem;
                padding: 8px;
            }

            body {
                align-items: flex-start;
            }

            .register-container {
                margin-top: 20px;
            }
        }
    </style>
</head>
<body>

    <div class="register-container">
        <!-- Register Card -->
        <div class="card register-card">
            <!-- Header -->
            <div class="register-header">
                <h1>Welcome!</h1>
                <div class="subtitle">Create Your Account</div>
            </div>

            <!-- Form -->
            <div class="register-body">
                <form method="POST" action="{{ route('register.store') }}">
                    @csrf

                    <!-- Name Field -->
                    <div class="mb-4">
                        <label for="name" class="form-label">
                            <i class="bi bi-person"></i> Full Name
                        </label>
                        <input 
                            type="text" 
                            id="name" 
                            name="name" 
                            value="{{ old('name') }}"
                            class="form-control @error('name') is-invalid @enderror"
                            placeholder="John Doe"
                            required
                            autofocus
                        >
                        @error('name')
                            <div class="invalid-feedback">
                                <div class="error-message">
                                    <i class="bi bi-exclamation-circle"></i> {{ $message }}
                                </div>
                            </div>
                        @enderror
                    </div>

                    <!-- Email Field -->
                    <div class="mb-4">
                        <label for="email" class="form-label">
                            <i class="bi bi-envelope"></i> Email Address
                        </label>
                        <input 
                            type="email" 
                            id="email" 
                            name="email" 
                            value="{{ old('email') }}"
                            class="form-control @error('email') is-invalid @enderror"
                            placeholder="your@email.com"
                            required
                        >
                        @error('email')
                            <div class="invalid-feedback">
                                <div class="error-message">
                                    <i class="bi bi-exclamation-circle"></i> {{ $message }}
                                </div>
                            </div>
                        @enderror
                    </div>

                    <!-- Password Field -->
                    <div class="mb-4">
                        <label for="password" class="form-label">
                            <i class="bi bi-lock"></i> Password
                        </label>
                        <input 
                            type="password" 
                            id="password" 
                            name="password"
                            class="form-control @error('password') is-invalid @enderror"
                            placeholder="••••••••"
                            required
                        >
                        @error('password')
                            <div class="invalid-feedback">
                                <div class="error-message">
                                    <i class="bi bi-exclamation-circle"></i> {{ $message }}
                                </div>
                            </div>
                        @enderror
                    </div>

                    <!-- Confirm Password Field -->
                    <div class="mb-4">
                        <label for="password_confirmation" class="form-label">
                            <i class="bi bi-lock-check"></i> Confirm Password
                        </label>
                        <input 
                            type="password" 
                            id="password_confirmation" 
                            name="password_confirmation"
                            class="form-control"
                            placeholder="••••••••"
                            required
                        >
                    </div>

                    <!-- Terms & Conditions -->
                    <div class="mb-5">
                        <div class="form-check">
                            <input 
                                type="checkbox" 
                                class="form-check-input" 
                                id="agree_terms" 
                                name="agree_terms"
                                required
                            >
                            <label class="form-check-label" for="agree_terms">
                                I agree to the
                                <a href="#">Terms & Conditions</a>
                                and
                                <a href="#">Privacy Policy</a>
                            </label>
                        </div>
                    </div>

                    <!-- Register Button -->
                    <button 
                        type="submit" 
                        class="btn btn-register mb-4"
                    >
                        <i class="bi bi-person-plus"></i> Create Account
                    </button>

                    <!-- Divider -->
                    <div class="divider">
                        <span>Or sign up with</span>
                    </div>

                    <!-- Social Register -->
                    <div class="row g-2">
                        <div class="col-6">
                            <button 
                                type="button" 
                                class="btn btn-social w-100"
                            >
                                <i class="bi bi-google"></i> Google
                            </button>
                        </div>
                        <div class="col-6">
                            <button 
                                type="button" 
                                class="btn btn-social w-100"
                            >
                                <i class="bi bi-microsoft"></i> Microsoft
                            </button>
                        </div>
                    </div>
                </form>
            </div>

            <!-- Footer -->
            <div class="register-footer">
                <p>
                    Already have an account?
                    <a href="{{ route('login') }}">Sign in</a>
                </p>
            </div>
        </div>

        <!-- Security Badge -->
        <div class="security-badge">
            <i class="bi bi-shield-check"></i>
            Your data is encrypted and secure
        </div>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
                </div>
            </div>
        </div>
    </div>

</body>
</html>
