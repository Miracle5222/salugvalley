<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo isset($role) && $role ? ucfirst($role) . ' Login' : 'Login'; ?> - SalugValley</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        .input-error {
            border-color: #ef4444 !important;
        }
        .input-error:focus {
            outline: none;
            box-shadow: 0 0 0 3px rgba(239, 68, 68, 0.1);
        }
        .form-input {
            transition: all 0.3s ease;
        }
        .form-input:focus {
            box-shadow: 0 0 0 3px rgba(0, 102, 204, 0.1);
        }
    </style>
</head>
<body class="bg-gradient-to-br from-blue-50 to-indigo-100 min-h-screen flex items-center justify-center p-4">
    <div class="w-full max-w-md">
        <!-- Logo & Brand -->
        <div class="text-center mb-8">
            <div class="inline-flex items-center justify-center w-16 h-16 bg-white rounded-lg shadow-lg mb-4">
                <span class="text-2xl font-bold text-blue-600">SV</span>
            </div>
            <h1 class="text-3xl font-bold text-gray-900">SalugValley</h1>
            <p class="text-gray-600 mt-2">Project Management Portal</p>
        </div>

        <!-- Login Card -->
        <div class="bg-white rounded-xl shadow-lg p-8">
            <!-- Role Selection / Login Form Toggle -->
            <?php if (!isset($role) || !$role): ?>
                <h2 class="text-2xl font-bold text-gray-900 mb-2">Welcome</h2>
                <p class="text-gray-600 mb-8">Select your portal to continue</p>

                <div class="space-y-3">
                    <a href="index.php?page=login&role=owner" 
                       class="block w-full px-4 py-3 bg-gradient-to-r from-blue-600 to-blue-700 text-white rounded-lg font-semibold hover:shadow-lg transition-all duration-300 text-center">
                        👤 Owner Portal
                    </a>
                    <a href="index.php?page=login&role=pm" 
                       class="block w-full px-4 py-3 bg-gradient-to-r from-indigo-600 to-indigo-700 text-white rounded-lg font-semibold hover:shadow-lg transition-all duration-300 text-center">
                        📊 Project Manager Portal
                    </a>
                    <a href="index.php?page=login&role=admin" 
                       class="block w-full px-4 py-3 bg-gradient-to-r from-purple-600 to-purple-700 text-white rounded-lg font-semibold hover:shadow-lg transition-all duration-300 text-center">
                        ⚙️ Admin Portal
                    </a>
                </div>
            <?php else: ?>
                <div class="flex items-center justify-between mb-8">
                    <div>
                        <h2 class="text-2xl font-bold text-gray-900"><?php echo ucfirst($role); ?> Login</h2>
                        <p class="text-gray-600 text-sm mt-1">Enter your credentials</p>
                    </div>
                    <a href="index.php?page=login" 
                       class="text-blue-600 hover:text-blue-700 text-sm font-semibold">← Back</a>
                </div>

                <!-- Error Message -->
                <?php if (!empty($error)): ?>
                    <div class="mb-6 p-4 bg-red-50 border border-red-200 rounded-lg flex gap-3">
                        <span class="text-red-600 font-semibold">⚠️</span>
                        <div>
                            <p class="text-red-800 font-semibold">Login Failed</p>
                            <p class="text-red-700 text-sm mt-1"><?php echo htmlspecialchars($error); ?></p>
                        </div>
                    </div>
                <?php endif; ?>

                <!-- Login Form -->
                <form method="POST" action="index.php?page=login&role=<?php echo htmlspecialchars($role); ?>" id="loginForm" class="space-y-5" novalidate>
                    <!-- Username Field -->
                    <div>
                        <label for="email" class="block text-sm font-semibold text-gray-700 mb-2">Email</label>
                        <input 
                            type="email" 
                            id="email" 
                            name="email" 
                            placeholder="you@example.com"
                            class="form-input w-full px-4 py-3 border border-gray-300 rounded-lg focus:border-blue-600 focus:ring-blue-600"
                            required
                            autocomplete="email"
                        >
                        <p class="text-red-600 text-sm mt-1 hidden" id="emailError">Email is required</p>
                    </div>

                    <!-- Password Field -->
                    <div>
                        <label for="password" class="block text-sm font-semibold text-gray-700 mb-2">Password</label>
                        <input 
                            type="password" 
                            id="password" 
                            name="password" 
                            placeholder="Enter your password"
                            class="form-input w-full px-4 py-3 border border-gray-300 rounded-lg focus:border-blue-600 focus:ring-blue-600"
                            required
                            autocomplete="current-password"
                        >
                        <p class="text-red-600 text-sm mt-1 hidden" id="passwordError">Password is required</p>
                    </div>

                    <!-- Remember Me -->
                    <div class="flex items-center">
                        <input 
                            type="checkbox" 
                            id="remember" 
                            name="remember" 
                            class="w-4 h-4 text-blue-600 rounded"
                        >
                        <label for="remember" class="ml-2 text-sm text-gray-700">Remember me</label>
                    </div>

                    <!-- Submit Button -->
                    <button 
                        type="submit" 
                        class="w-full py-3 mt-6 bg-gradient-to-r from-blue-600 to-blue-700 text-white font-semibold rounded-lg hover:shadow-lg hover:scale-105 transition-all duration-300 disabled:opacity-50 disabled:cursor-not-allowed"
                        id="submitBtn"
                    >
                        Sign In
                    </button>
                </form>

                <!-- Demo credentials removed: login uses database entries only -->
            <?php endif; ?>
        </div>

        <!-- Footer Text -->
        <p class="text-center text-gray-600 text-sm mt-6">
            © 2026 SalugValley. All rights reserved.
        </p>
    </div>

    <script>
        // Form validation
        const form = document.getElementById('loginForm');
        if (form) {
            form.addEventListener('submit', function(e) {
                let isValid = true;
                const username = document.getElementById('email');
                const password = document.getElementById('password');
                const usernameError = document.getElementById('emailError');
                const passwordError = document.getElementById('passwordError');

                // Reset errors
                username.classList.remove('input-error');
                password.classList.remove('input-error');
                usernameError.classList.add('hidden');
                passwordError.classList.add('hidden');

                // Validate username
                if (!username.value.trim()) {
                    username.classList.add('input-error');
                    usernameError.classList.remove('hidden');
                    isValid = false;
                }

                // Validate password
                if (!password.value.trim()) {
                    password.classList.add('input-error');
                    passwordError.classList.remove('hidden');
                    isValid = false;
                }

                if (!isValid) {
                    e.preventDefault();
                }

                // Disable submit button while submitting
                if (isValid) {
                    document.getElementById('submitBtn').disabled = true;
                    document.getElementById('submitBtn').textContent = 'Signing in...';
                }
            });

            // Remove error styling on input
            document.getElementById('email').addEventListener('input', function() {
                this.classList.remove('input-error');
                document.getElementById('emailError').classList.add('hidden');
            });

            document.getElementById('password').addEventListener('input', function() {
                this.classList.remove('input-error');
                document.getElementById('passwordError').classList.add('hidden');
            });
        }
    </script>
</body>
</html>
