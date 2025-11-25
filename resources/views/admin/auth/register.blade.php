<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar - Sistem Pelaporan Sampah & Lingkungan</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        primary: {
                            50: '#eff6ff',
                            100: '#dbeafe',
                            500: '#3b82f6',
                            600: '#2563eb',
                            700: '#1d4ed8',
                            800: '#1e40af',
                            900: '#1e3a8a',
                        }
                    },
                    fontFamily: {
                        'inter': ['Inter', 'sans-serif']
                    }
                }
            }
        }
    </script>
    <style>
        * {
            font-family: 'Inter', sans-serif;
        }
        .form-container {
            transition: all 0.3s ease;
        }
        .password-toggle {
            cursor: pointer;
            transition: color 0.2s;
        }
        .password-toggle:hover {
            color: #2563eb;
        }
        .input-field:focus {
            box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.1);
        }
        .btn-primary {
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
        }
        .btn-primary:active {
            transform: scale(0.98);
        }
        .btn-loading .btn-text {
            opacity: 0;
        }
        .btn-loading::after {
            content: "";
            position: absolute;
            width: 20px;
            height: 20px;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            margin: auto;
            border: 2px solid transparent;
            border-top-color: #ffffff;
            border-radius: 50%;
            animation: button-loading-spinner 1s ease infinite;
        }
        @keyframes button-loading-spinner {
            from {
                transform: rotate(0turn);
            }
            to {
                transform: rotate(1turn);
            }
        }
        .admin-icon {
            background: linear-gradient(135deg, #3b82f6 0%, #1e40af 100%);
        }
        .floating-icon {
            animation: float 3s ease-in-out infinite;
        }
        @keyframes float {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(-10px); }
        }
        .pulse-dot {
            animation: pulse 2s infinite;
        }
        @keyframes pulse {
            0% { transform: scale(1); opacity: 1; }
            50% { transform: scale(1.2); opacity: 0.7; }
            100% { transform: scale(1); opacity: 1; }
        }
        .strength-meter {
            height: 4px;
            border-radius: 2px;
            transition: all 0.3s ease;
            background-color: #e5e7eb;
            width: 0%;
        }
        .strength-weak { background-color: #ef4444; width: 25%; }
        .strength-fair { background-color: #f59e0b; width: 50%; }
        .strength-good { background-color: #3b82f6; width: 75%; }
        .strength-strong { background-color: #10b981; width: 100%; }
        .card {
            background: white;
            border-radius: 12px;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05), 0 2px 4px -1px rgba(0, 0, 0, 0.03);
            transition: all 0.3s ease;
        }
        .card:hover {
            box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.08), 0 4px 6px -2px rgba(0, 0, 0, 0.05);
        }
    </style>
</head>
<body class="bg-gradient-to-br from-gray-50 to-blue-50 min-h-screen flex items-center justify-center p-4">
    <!-- Register Form -->
    <div id="registerForm" class="form-container card p-8 w-full max-w-md border-t-4 border-primary-600">
        <div class="text-center mb-8">
            <div class="w-20 h-20 admin-icon rounded-full flex items-center justify-center mx-auto mb-4 shadow-lg floating-icon">
                <i class="fas fa-user-plus text-white text-2xl"></i>
                <div class="absolute -top-1 -right-1 w-4 h-4 bg-yellow-400 rounded-full pulse-dot"></div>
            </div>
            <h1 class="text-2xl font-bold text-gray-800 mb-2">Daftar Akun Admin</h1>
            <p class="text-gray-600 text-sm">Bergabung dengan sistem pelaporan lingkungan</p>
        </div>
        
        @if($errors->any())
            <div class="card p-4 mb-6 border-l-4 border-red-500 bg-gradient-to-r from-red-50 to-white">
                <div class="flex items-start">
                    <div class="flex-shrink-0">
                        <div class="w-8 h-8 rounded-full bg-red-100 flex items-center justify-center">
                            <i class="fas fa-exclamation text-red-600"></i>
                        </div>
                    </div>
                    <div class="ml-3">
                        <h3 class="text-sm font-medium text-red-800">Terjadi Kesalahan</h3>
                        <p class="text-sm text-red-700 mt-1 mb-2">Terdapat kesalahan dalam pengisian form:</p>
                        <ul class="list-disc list-inside text-red-600 text-sm">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                </div>
            </div>
        @endif

        <form method="POST" action="{{ route('admin.register') }}" id="registerFormElement">
            @csrf
            <div class="mb-5">
                <label class="block text-gray-700 text-sm font-semibold mb-2" for="name">
                    <i class="fas fa-user text-primary-600 mr-1"></i> Nama Lengkap
                </label>
                <div class="relative">
                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                        <i class="fas fa-id-card text-gray-400"></i>
                    </div>
                    <input type="text" name="name" id="name" 
                           class="w-full pl-10 pr-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-primary-500 focus:border-transparent input-field"
                           value="{{ old('name') }}" placeholder="Masukkan nama lengkap" required>
                </div>
            </div>

            <div class="mb-5">
                <label class="block text-gray-700 text-sm font-semibold mb-2" for="email">
                    <i class="fas fa-envelope text-primary-600 mr-1"></i> Email
                </label>
                <div class="relative">
                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                        <i class="fas fa-at text-gray-400"></i>
                    </div>
                    <input type="email" name="email" id="email" 
                           class="w-full pl-10 pr-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-primary-500 focus:border-transparent input-field"
                           value="{{ old('email') }}" placeholder="admin@lingkunganbersih.id" required>
                </div>
            </div>

            <div class="mb-5">
                <label class="block text-gray-700 text-sm font-semibold mb-2" for="password">
                    <i class="fas fa-key text-primary-600 mr-1"></i> Password
                </label>
                <div class="relative">
                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                        <i class="fas fa-lock text-gray-400"></i>
                    </div>
                    <input type="password" name="password" id="password" 
                           class="w-full pl-10 pr-10 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-primary-500 focus:border-transparent input-field"
                           placeholder="Buat password yang kuat" required>
                    <div class="absolute inset-y-0 right-0 pr-3 flex items-center">
                        <i class="fas fa-eye password-toggle" id="togglePassword"></i>
                    </div>
                </div>
                <div class="mt-2">
                    <div class="strength-meter" id="passwordStrength"></div>
                    <p class="text-xs text-gray-500 mt-1" id="passwordStrengthText">Kekuatan password: -</p>
                </div>
            </div>

            <div class="mb-6">
                <label class="block text-gray-700 text-sm font-semibold mb-2" for="password_confirmation">
                    <i class="fas fa-key text-primary-600 mr-1"></i> Konfirmasi Password
                </label>
                <div class="relative">
                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                        <i class="fas fa-lock text-gray-400"></i>
                    </div>
                    <input type="password" name="password_confirmation" id="password_confirmation" 
                           class="w-full pl-10 pr-10 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-primary-500 focus:border-transparent input-field"
                           placeholder="Ulangi password Anda" required>
                    <div class="absolute inset-y-0 right-0 pr-3 flex items-center">
                        <i class="fas fa-eye password-toggle" id="togglePasswordConfirmation"></i>
                    </div>
                </div>
                <p class="text-xs text-gray-500 mt-1" id="passwordMatchText"></p>
            </div>

            <button type="submit" id="registerButton" 
                    class="w-full bg-primary-600 text-white py-3 px-4 rounded-lg hover:bg-primary-700 focus:outline-none focus:ring-2 focus:ring-primary-500 focus:ring-offset-2 btn-primary shadow-md">
                <span class="btn-text">
                    <i class="fas fa-user-plus mr-2"></i> Daftar Akun
                </span>
            </button>
        </form>
            
        <div class="text-center mt-6">
            <p class="text-gray-600 text-sm">
                Sudah punya akun? 
                <a href="{{ route('admin.login') }}" class="text-primary-600 hover:text-primary-800 font-medium ml-1">
                    Login di sini
                </a>
            </p>
        </div>
    </div>

    <script>
        // Toggle password visibility
        document.getElementById('togglePassword').addEventListener('click', function() {
            const passwordInput = document.getElementById('password');
            const type = passwordInput.getAttribute('type') === 'password' ? 'text' : 'password';
            passwordInput.setAttribute('type', type);
            
            // Toggle icon
            this.classList.toggle('fa-eye');
            this.classList.toggle('fa-eye-slash');
        });

        // Toggle password confirmation visibility
        document.getElementById('togglePasswordConfirmation').addEventListener('click', function() {
            const passwordInput = document.getElementById('password_confirmation');
            const type = passwordInput.getAttribute('type') === 'password' ? 'text' : 'password';
            passwordInput.setAttribute('type', type);
            
            // Toggle icon
            this.classList.toggle('fa-eye');
            this.classList.toggle('fa-eye-slash');
        });

        // Form submission loading state
        document.getElementById('registerFormElement').addEventListener('submit', function(e) {
            const button = document.getElementById('registerButton');
            const password = document.getElementById('password').value;
            const confirmPassword = document.getElementById('password_confirmation').value;
            
            // Validasi sederhana sebelum submit
            if (password !== confirmPassword) {
                e.preventDefault();
                alert('Password dan konfirmasi password tidak cocok!');
                return;
            }
            
            button.disabled = true;
            button.classList.add('btn-loading');
        });

        // Password strength indicator (hanya visual, tidak memblokir tombol)
        const passwordInput = document.getElementById('password');
        const passwordStrength = document.getElementById('passwordStrength');
        const passwordStrengthText = document.getElementById('passwordStrengthText');
        const passwordConfirmationInput = document.getElementById('password_confirmation');
        const passwordMatchText = document.getElementById('passwordMatchText');

        // Initialize password strength meter to empty state
        function initializePasswordStrength() {
            passwordStrength.className = 'strength-meter';
            passwordStrengthText.textContent = "Kekuatan password: -";
            passwordStrengthText.className = "text-xs text-gray-500 mt-1";
        }

        // Initialize on page load
        initializePasswordStrength();

        passwordInput.addEventListener('input', function() {
            checkPasswordStrength(this.value);
        });

        passwordConfirmationInput.addEventListener('input', function() {
            checkPasswordMatch();
        });

        function checkPasswordStrength(password) {
            if (password.length === 0) {
                initializePasswordStrength();
                return;
            }

            let strength = 0;

            // Check password length
            if (password.length >= 8) strength++;
            
            // Check for mixed case
            if (password.match(/([a-z].*[A-Z])|([A-Z].*[a-z])/)) strength++;
            
            // Check for numbers
            if (password.match(/([0-9])/)) strength++;
            
            // Check for special characters
            if (password.match(/([!,%,&,@,#,$,^,*,?,_,~])/)) strength++;

            // Update strength meter
            passwordStrength.className = 'strength-meter';
            
            if (strength < 2) {
                passwordStrength.classList.add('strength-weak');
                passwordStrengthText.textContent = "Kekuatan password: Lemah";
                passwordStrengthText.className = "text-xs text-red-500 mt-1";
            } else if (strength === 2) {
                passwordStrength.classList.add('strength-fair');
                passwordStrengthText.textContent = "Kekuatan password: Cukup";
                passwordStrengthText.className = "text-xs text-yellow-500 mt-1";
            } else if (strength === 3) {
                passwordStrength.classList.add('strength-good');
                passwordStrengthText.textContent = "Kekuatan password: Baik";
                passwordStrengthText.className = "text-xs text-blue-500 mt-1";
            } else {
                passwordStrength.classList.add('strength-strong');
                passwordStrengthText.textContent = "Kekuatan password: Kuat";
                passwordStrengthText.className = "text-xs text-green-500 mt-1";
            }
        }

        function checkPasswordMatch() {
            const password = passwordInput.value;
            const confirmPassword = passwordConfirmationInput.value;

            if (confirmPassword.length === 0) {
                passwordMatchText.textContent = "";
                passwordMatchText.className = "text-xs text-gray-500 mt-1";
                return;
            }

            if (password === confirmPassword) {
                passwordMatchText.textContent = "✓ Password cocok";
                passwordMatchText.className = "text-xs text-green-500 mt-1 font-medium";
            } else {
                passwordMatchText.textContent = "✗ Password tidak cocok";
                passwordMatchText.className = "text-xs text-red-500 mt-1 font-medium";
            }
        }

        // Add some interactive elements
        document.addEventListener('DOMContentLoaded', function() {
            // Add subtle animation to form on load
            const form = document.getElementById('registerForm');
            form.style.transform = 'translateY(20px)';
            form.style.opacity = '0';
            
            setTimeout(() => {
                form.style.transition = 'all 0.5s ease';
                form.style.transform = 'translateY(0)';
                form.style.opacity = '1';
            }, 100);

            // Initialize form state
            initializePasswordStrength();
        });
    </script>
</body>
</html>