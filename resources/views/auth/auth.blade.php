<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Knowledge Management Unit - Sign In / Register</title>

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
            align-items: flex-start;
            justify-content: center;
            font-family: 'Segoe UI', Arial, sans-serif;
            padding: 30px 15px;
        }

        .auth-container {
            max-width: 600px;
            width: 100%;
            margin-top: 30px;
        }

        @media (min-width: 1200px) {
            body {
                align-items: center;
            }

            .auth-container {
                margin-top: 0;
            }
        }

        .auth-card {
            background: white;
            border-radius: 12px;
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.3);
            overflow: hidden;
            border: none;
        }

        .auth-header {
            background: white;
            padding: 40px 20px;
            text-align: center;
            color: #1f2937;
            border-bottom: 1px solid #f0f0f0;
        }

        .auth-header h1 {
            font-size: 2.5rem;
            font-weight: 700;
            margin: 0;
            color: #1f2937;
        }

        .auth-subtitle {
            font-size: 0.95rem;
            margin-top: 8px;
            color: #6b7280;
            margin: 0;
            padding-top: 8px;
        }

        .auth-features {
            display: grid;
            grid-template-columns: 1fr 1fr 1fr;
            gap: 20px;
            padding: 40px;
            background: #f9fafb;
            border-bottom: 1px solid #e5e7eb;
        }

        .feature-item {
            text-align: center;
        }

        .feature-item i {
            font-size: 2rem;
            color: var(--primary-color);
            display: block;
            margin-bottom: 12px;
        }

        .feature-item h4 {
            font-size: 0.95rem;
            font-weight: 600;
            color: #1f2937;
            margin: 0 0 8px 0;
        }

        .feature-item p {
            font-size: 0.85rem;
            color: #6b7280;
            margin: 0;
            line-height: 1.4;
        }

        .auth-tabs {
            display: flex;
            border-bottom: 2px solid #e0e0e0;
            padding: 0 40px;
        }

        .auth-tab {
            flex: 1;
            padding: 16px;
            text-align: center;
            cursor: pointer;
            background: none;
            border: none;
            font-size: 1rem;
            font-weight: 600;
            color: #999;
            transition: all 0.3s ease;
            border-bottom: 3px solid transparent;
            position: relative;
            bottom: -2px;
        }

        .auth-tab.active {
            color: #1e40af;
            border-bottom-color: #1e40af;
            background: #eff6ff;
        }

        .auth-body {
            padding: 40px;
            background: white;
        }

        .auth-body .mb-4 {
            margin-bottom: 20px !important;
        }

        .auth-body .mb-3 {
            margin-bottom: 16px !important;
        }

        .auth-form {
            display: none;
        }

        .auth-form.active {
            display: block;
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

        .input-group-text {
            background-color: transparent;
            border: 1.5px solid #e0e0e0;
            color: var(--secondary-light);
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
            cursor: pointer;
            font-size: 0.95rem;
        }

        .form-check-input:focus {
            box-shadow: 0 0 0 0.2rem rgba(52, 152, 219, 0.25);
            border-color: var(--primary-color);
        }

        .btn-primary {
            background: #3498db;
            border: none;
            padding: 12px 24px;
            font-weight: 600;
            font-size: 0.95rem;
            transition: all 0.3s ease;
            border-radius: 8px;
            color: white;
        }

        .btn-primary:hover {
            background: #2980b9;
            box-shadow: 0 10px 20px rgba(52, 152, 219, 0.3);
            transform: translateY(-2px);
            color: white;
        }

        .btn-primary:focus {
            background: #2980b9;
            color: white;
        }

        .mb-3 {
            margin-bottom: 20px !important;
        }

        .mb-4 {
            margin-bottom: 24px !important;
        }

        .auth-footer {
            padding: 20px 40px;
            text-align: center;
            font-size: 0.9rem;
            color: #666;
            background: #f9fafb;
            border-top: 1px solid #e5e7eb;
        }

        .auth-footer a {
            color: var(--primary-color);
            font-weight: 600;
            text-decoration: none;
            transition: color 0.3s ease;
        }

        .auth-footer a:hover {
            color: var(--primary-dark);
        }

        /* Add decorative divider for forms */
        .form-divider {
            display: flex;
            align-items: center;
            margin: 24px 0;
            color: #999;
        }

        .form-divider::before,
        .form-divider::after {
            content: '';
            flex: 1;
            height: 1px;
            background: #e5e7eb;
        }

        .form-divider span {
            padding: 0 12px;
            font-size: 0.85rem;
        }
    </style>
</head>
<body>

    <div class="auth-container">
        <!-- Auth Card -->
        <div class="auth-card">
            <!-- Header -->
            <div class="auth-header">
                <h1>Welcome!</h1>
                <p class="auth-subtitle">Knowledge Management Unit</p>
            </div>

            <!-- Features Section (visible on larger screens) -->
            <div class="auth-features" style="display: none;">
                <div class="feature-item">
                    <i class="bi bi-shield-lock"></i>
                    <h4>Secure</h4>
                    <p>Your documents are protected with encryption</p>
                </div>
                <div class="feature-item">
                    <i class="bi bi-cloud-upload"></i>
                    <h4>Easy Upload</h4>
                    <p>Drag and drop files or browse your computer</p>
                </div>
                <div class="feature-item">
                    <i class="bi bi-search"></i>
                    <h4>Quick Search</h4>
                    <p>Find your documents in seconds</p>
                </div>
            </div>

            <!-- Tabs -->
            <div class="auth-tabs">
                <button class="auth-tab active" onclick="switchTab('login')">Sign In</button>
                <button class="auth-tab" onclick="switchTab('register')">Register</button>
            </div>

            <!-- Body -->
            <div class="auth-body">

                <!-- LOGIN FORM -->
                <form id="login" class="auth-form active" method="POST" action="{{ route('login.store') }}">
                    @csrf

                    <!-- Email Field -->
                    <div class="mb-4">
                        <label for="login-email" class="form-label">
                            <i class="bi bi-envelope"></i> Email Address
                        </label>
                        <input 
                            type="email" 
                            id="login-email" 
                            name="email" 
                            value="{{ old('email') ?? request()->cookie('remembered_email') }}"
                            class="form-control @error('email') is-invalid @enderror"
                            placeholder="your@email.com"
                            required
                            autofocus
                        >
                        @error('email')
                            <span class="invalid-feedback">{{ $message }}</span>
                        @enderror
                    </div>

                    <!-- Password Field -->
                    <div class="mb-4">
                        <label for="login-password" class="form-label">
                            <i class="bi bi-lock"></i> Password
                        </label>
                        <input 
                            type="password" 
                            id="login-password" 
                            name="password" 
                            value="@php
                                try {
                                    echo request()->cookie('remembered_password') ? \Illuminate\Support\Facades\Crypt::decrypt(request()->cookie('remembered_password')) : '';
                                } catch (\Exception $e) {
                                    echo '';
                                }
                            @endphp"
                            class="form-control @error('password') is-invalid @enderror"
                            placeholder="••••••••"
                            required
                        >
                        @error('password')
                            <span class="invalid-feedback">{{ $message }}</span>
                        @enderror
                    </div>

                    <!-- Remember Me -->
                    <div class="mb-4 form-check">
                        <input 
                            type="checkbox" 
                            class="form-check-input" 
                            id="remember" 
                            name="remember"
                            value="1"
                            {{ request()->cookie('remembered_email') ? 'checked' : '' }}
                        >
                        <label class="form-check-label" for="remember">
                            Remember me
                        </label>
                    </div>

                    <!-- Submit Button -->
                    <button type="submit" class="btn btn-primary w-100 mb-3">
                        <i class="bi bi-box-arrow-in-right"></i> Sign In
                    </button>

                    <div class="form-divider">
                        <span>Don't have an account?</span>
                    </div>

                    <p style="text-align: center; margin-top: 16px; color: #666; font-size: 0.9rem;">
                        <button type="button" class="link-button" onclick="switchTab('register')" style="background: none; border: none; color: var(--primary-color); font-weight: 600; cursor: pointer; text-decoration: none;">Click here to register</button>
                    </p>
                </form>

                <!-- REGISTER FORM -->
                <form id="register" class="auth-form" method="POST" action="{{ route('register.store') }}">
                    @csrf

                    <!-- Name Field -->
                    <div class="mb-4">
                        <label for="register-name" class="form-label">
                            <i class="bi bi-person"></i> Full Name
                        </label>
                        <input 
                            type="text" 
                            id="register-name" 
                            name="name" 
                            value="{{ old('name') }}"
                            class="form-control @error('name') is-invalid @enderror"
                            placeholder="John Doe"
                            required
                        >
                        @error('name')
                            <span class="invalid-feedback">{{ $message }}</span>
                        @enderror
                    </div>

                    <!-- Email Field -->
                    <div class="mb-4">
                        <label for="register-email" class="form-label">
                            <i class="bi bi-envelope"></i> Email Address
                        </label>
                        <input 
                            type="email" 
                            id="register-email" 
                            name="email" 
                            value="{{ old('email') }}"
                            class="form-control @error('email') is-invalid @enderror"
                            placeholder="your@email.com"
                            required
                        >
                        @error('email')
                            <span class="invalid-feedback">{{ $message }}</span>
                        @enderror
                    </div>

                    <!-- Password Field -->
                    <div class="mb-4">
                        <label for="register-password" class="form-label">
                            <i class="bi bi-lock"></i> Password
                        </label>
                        <input 
                            type="password" 
                            id="register-password" 
                            name="password" 
                            class="form-control @error('password') is-invalid @enderror"
                            placeholder="••••••••"
                            required
                        >
                        @error('password')
                            <span class="invalid-feedback">{{ $message }}</span>
                        @enderror
                    </div>

                    <!-- Confirm Password Field -->
                    <div class="mb-4">
                        <label for="register-password-confirm" class="form-label">
                            <i class="bi bi-lock"></i> Confirm Password
                        </label>
                        <input 
                            type="password" 
                            id="register-password-confirm" 
                            name="password_confirmation" 
                            class="form-control"
                            placeholder="••••••••"
                            required
                        >
                    </div>

                    <!-- Terms Checkbox -->
                    <div class="mb-4 form-check">
                        <input 
                            type="checkbox" 
                            class="form-check-input" 
                            id="agree_terms" 
                            name="agree_terms"
                            required
                        >
                        <label class="form-check-label" for="agree_terms">
                            I agree to the <a href="#" style="text-decoration: none;">terms and conditions</a>
                        </label>
                        @error('agree_terms')
                            <span class="invalid-feedback" style="display: block;">{{ $message }}</span>
                        @enderror
                    </div>

                    <!-- Submit Button -->
                    <button type="submit" class="btn btn-primary w-100 mb-3">
                        <i class="bi bi-person-plus-fill"></i> Create Account
                    </button>

                    <div class="form-divider">
                        <span>Already have an account?</span>
                    </div>

                    <p style="text-align: center; margin-top: 16px; color: #666; font-size: 0.9rem;">
                        <button type="button" class="link-button" onclick="switchTab('login')" style="background: none; border: none; color: var(--primary-color); font-weight: 600; cursor: pointer; text-decoration: none;">Click here to sign in</button>
                    </p>
                </form>

            </div>
        </div>
    </div>

    <script>
        function switchTab(tab) {
            // Hide all forms
            document.querySelectorAll('.auth-form').forEach(form => {
                form.classList.remove('active');
            });
            document.querySelectorAll('.auth-tab').forEach(t => {
                t.classList.remove('active');
            });

            // Show selected form
            document.getElementById(tab).classList.add('active');
            
            // Activate corresponding tab
            if (tab === 'login') {
                document.querySelectorAll('.auth-tab')[0].classList.add('active');
            } else if (tab === 'register') {
                document.querySelectorAll('.auth-tab')[1].classList.add('active');
            }
        }
    </script>

</body>
</html>
