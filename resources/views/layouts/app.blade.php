<!DOCTYPE html>
<html lang="en" class="h-full bg-gray-50">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>StudManage - Student Management System</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        primary: {
                            50: '#f0f9ff',
                            100: '#e0f2fe',
                            500: '#0ea5e9',
                            600: '#0284c7',
                            700: '#0369a1',
                        },
                        success: '#10b981',
                        warning: '#f59e0b',
                        danger: '#ef4444'
                    },
                    fontFamily: {
                        'sans': ['Inter', 'system-ui', 'sans-serif'],
                    }
                }
            }
        }
    </script>
</head>
<body class="h-full font-sans antialiased">
    <!-- Navigation -->
    <nav class="bg-gradient-to-r from-primary-600 to-primary-700 shadow-xl sticky top-0 z-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center py-4">
                <div class="flex items-center space-x-3">
                    <div class="bg-white/20 p-2 rounded-xl">
                        <i class="fas fa-graduation-cap text-2xl text-white"></i>
                    </div>
                    <div>
                        <span class="text-xl font-bold text-white">StudManage</span>
                        <p class="text-primary-100 text-sm">Student Management System</p>
                    </div>
                </div>
                <div class="flex space-x-1">
                    <a href="{{ route('students.index') }}" 
                       class="px-4 py-2 rounded-lg transition-all duration-200 {{ request()->routeIs('students.*') ? 'bg-white/20 text-white shadow-lg' : 'text-primary-100 hover:bg-white/10 hover:text-white' }} flex items-center space-x-2">
                        <i class="fas fa-users"></i>
                        <span>Students</span>
                    </a>
                    <a href="{{ route('classes.index') }}" 
                       class="px-4 py-2 rounded-lg transition-all duration-200 {{ request()->routeIs('classes.*') ? 'bg-white/20 text-white shadow-lg' : 'text-primary-100 hover:bg-white/10 hover:text-white' }} flex items-center space-x-2">
                        <i class="fas fa-chalkboard"></i>
                        <span>Classes</span>
                    </a>
                    <a href="{{ route('teachers.index') }}" 
                       class="px-4 py-2 rounded-lg transition-all duration-200 {{ request()->routeIs('teachers.*') ? 'bg-white/20 text-white shadow-lg' : 'text-primary-100 hover:bg-white/10 hover:text-white' }} flex items-center space-x-2">
                        <i class="fas fa-user-tie"></i>
                        <span>Teachers</span>
                    </a>
                </div>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <main class="max-w-7xl mx-auto py-6 px-4 sm:px-6 lg:px-8">
        <!-- Notifications -->
        @if(session('success'))
            <div class="mb-6 bg-success/10 border border-success/20 text-success-700 px-4 py-3 rounded-lg flex items-center space-x-2 animate-fade-in">
                <i class="fas fa-check-circle"></i>
                <span>{{ session('success') }}</span>
            </div>
        @endif

        @if($errors->any())
            <div class="mb-6 bg-danger/10 border border-danger/20 text-danger-700 px-4 py-3 rounded-lg animate-fade-in">
                <div class="flex items-center space-x-2 mb-2">
                    <i class="fas fa-exclamation-triangle"></i>
                    <span class="font-semibold">Please fix the following errors:</span>
                </div>
                <ul class="list-disc list-inside space-y-1 text-sm">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @yield('content')
    </main>

    <!-- Footer -->
    <footer class="bg-gradient-to-r from-gray-800 to-gray-900 text-white py-8 mt-12">
        <div class="max-w-7xl mx-auto px-4 text-center">
            <div class="flex justify-center space-x-6 mb-4">
                <a href="#" class="text-gray-300 hover:text-white transition-colors duration-200">
                    <i class="fab fa-github text-xl"></i>
                </a>
                <a href="#" class="text-gray-300 hover:text-white transition-colors duration-200">
                    <i class="fab fa-twitter text-xl"></i>
                </a>
                <a href="#" class="text-gray-300 hover:text-white transition-colors duration-200">
                    <i class="fab fa-linkedin text-xl"></i>
                </a>
            </div>
            <p class="text-gray-400">&copy; 2025 BSIT3B StudManage. All rights reserved.</p>
            <p class="text-gray-500 text-sm mt-2">Built with Laravel & Tailwind CSS</p>
        </div>
    </footer>

    <style>
        .animate-fade-in {
            animation: fadeIn 0.5s ease-in-out;
        }
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(-10px); }
            to { opacity: 1; transform: translateY(0); }
        }
        .card-hover {
            transition: all 0.3s ease;
        }
        .card-hover:hover {
            transform: translateY(-5px);
            box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04);
        }
    </style>
</body>
</html>