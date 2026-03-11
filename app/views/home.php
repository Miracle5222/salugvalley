<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SalugValley - Project Management Portal</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        .hero-gradient {
            background: linear-gradient(135deg, #0066cc 0%, #0052a3 100%);
        }
        .card-hover {
            transition: all 0.3s ease;
        }
        .card-hover:hover {
            transform: translateY(-8px);
            box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.15);
        }
        .feature-icon {
            width: 48px;
            height: 48px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 12px;
            font-size: 24px;
        }
    </style>
</head>
<body class="bg-white">
    <!-- Navigation -->
    <nav class="fixed top-0 w-full bg-white shadow-sm z-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-4">
            <div class="flex justify-between items-center">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 bg-gradient-to-br from-blue-600 to-blue-700 rounded-lg flex items-center justify-center">
                        <span class="text-white font-bold text-lg">SV</span>
                    </div>
                    <span class="text-xl font-bold text-gray-900">SALUG VALLEY ENTERPRISES AND DEVELOPMENT CORP.</span>
                </div>
                <a href="index.php?page=login" class="px-6 py-2 bg-blue-600 text-white rounded-lg font-semibold hover:bg-blue-700 transition-colors">
                    Sign In
                </a>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <section class="hero-gradient text-white pt-32 pb-20 px-4">
        <div class="max-w-4xl mx-auto text-center">
            <h1 class="text-3xl md:text-4xl font-bold mb-6">
               AN ONLINE PROJECT MONITORING AND MANAGEMENT SYSTEM <br><span class="text-blue-200 text-6xl">FOR SALUG VALLEY ENTERPRISES AND DEVELOPMENT CORP.</span>
            </h1>
       
            <div class="flex flex-col sm:flex-row gap-4 justify-center">
                <a href="index.php?page=login" class="px-8 py-3 bg-white text-blue-600 font-semibold rounded-lg hover:bg-blue-50 transition-colors">
                    Get Started
                </a>
              
            </div>
        </div>
    </section>

    <!-- Features Section -->
   
    <!-- Role Section -->
    <section class="py-20 px-4">
        <div class="max-w-6xl mx-auto">
            <div class="text-center mb-16">
                <h2 class="text-4xl font-bold text-gray-900 mb-4">Built for Everyone</h2>
                <p class="text-xl text-gray-600">Tailored experiences for different roles</p>
            </div>

            <div class="grid md:grid-cols-3 gap-8">
                <!-- Admin Role -->
                <div class="bg-gradient-to-br from-purple-50 to-purple-100 rounded-xl p-8 border-2 border-purple-200">
                    <div class="text-4xl mb-4">⚙️</div>
                    <h3 class="text-2xl font-bold text-gray-900 mb-3">Administrators</h3>
                    <p class="text-gray-700 mb-6">
                        Manage system settings, user accounts, and oversee all project operations with complete control.
                    </p>
                    <a href="index.php?page=login&role=admin" class="text-purple-600 font-semibold hover:text-purple-700">
                        Admin Portal →
                    </a>
                </div>

                <!-- PM Role -->
                <div class="bg-gradient-to-br from-indigo-50 to-indigo-100 rounded-xl p-8 border-2 border-indigo-200">
                    <div class="text-4xl mb-4">📊</div>
                    <h3 class="text-2xl font-bold text-gray-900 mb-3">Project Managers</h3>
                    <p class="text-gray-700 mb-6">
                        Plan, execute, and monitor projects efficiently with comprehensive project management tools.
                    </p>
                    <a href="index.php?page=login&role=pm" class="text-indigo-600 font-semibold hover:text-indigo-700">
                        PM Portal →
                    </a>
                </div>

                <!-- Owner Role -->
                <div class="bg-gradient-to-br from-blue-50 to-blue-100 rounded-xl p-8 border-2 border-blue-200">
                    <div class="text-4xl mb-4">👤</div>
                    <h3 class="text-2xl font-bold text-gray-900 mb-3">Project Owners</h3>
                    <p class="text-gray-700 mb-6">
                        View portfolio performance, track budgets, and make informed decisions with executive insights.
                    </p>
                    <a href="index.php?page=login&role=owner" class="text-blue-600 font-semibold hover:text-blue-700">
                        Owner Portal →
                    </a>
                </div>
            </div>
        </div>
    </section>

    <!-- CTA Section -->
 

    <!-- Footer -->
    <footer class="bg-gray-900 text-gray-400 py-12 px-4">
        <div class="max-w-6xl mx-auto">
      
            <div class="border-t border-gray-800 pt-8 text-center text-sm">
                <p>&copy; 2026 SalugValley. All rights reserved.</p>
            </div>
        </div>
    </footer>

    <script>
        // Smooth scroll for anchor links
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function (e) {
                e.preventDefault();
                const target = document.querySelector(this.getAttribute('href'));
                if (target) {
                    target.scrollIntoView({
                        behavior: 'smooth',
                        block: 'start'
                    });
                }
            });
        });
    </script>
</body>
</html>
