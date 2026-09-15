<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Election Results Portal') - Delta State</title>
    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        brand: {
                            50: '#f0fdf4',
                            100: '#dcfce7',
                            500: '#22c55e',
                            600: '#16a34a',
                            700: '#15803d',
                            800: '#166534',
                            900: '#14532d',
                        }
                    }
                }
            }
        }
    </script>
</head>
<body class="bg-slate-50 text-slate-800 min-h-screen flex flex-col font-sans">
    <!-- Top Navigation -->
    <header class="bg-white border-b border-slate-200 sticky top-0 z-30 shadow-sm">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-16 items-center">
                <div class="flex items-center space-x-3">
                    <div class="bg-brand-600 text-white p-2.5 rounded-xl shadow-md">
                        <i class="fa-solid fa-check-to-slot text-xl"></i>
                    </div>
                    <div>
                        <a href="{{ route('polling-unit.index') }}" class="text-xl font-bold text-slate-900 tracking-tight flex items-center gap-2">
                            INEC Portal <span class="text-xs bg-brand-100 text-brand-800 font-semibold px-2 py-0.5 rounded-full">Delta State</span>
                        </a>
                        <p class="text-xs text-slate-500 hidden sm:block">2011 General Election Results Database</p>
                    </div>
                </div>

                <nav class="flex items-center space-x-1 sm:space-x-2">
                    <a href="{{ route('polling-unit.index') }}" 
                       class="px-3 py-2 rounded-lg text-sm font-medium transition {{ request()->routeIs('polling-unit.index') ? 'bg-brand-50 text-brand-700 font-semibold' : 'text-slate-600 hover:text-slate-900 hover:bg-slate-100' }}">
                        <i class="fa-solid fa-vote-yea mr-1.5 text-brand-600"></i> Q1: Polling Unit Results
                    </a>
                    <a href="{{ route('lga.total') }}" 
                       class="px-3 py-2 rounded-lg text-sm font-medium transition {{ request()->routeIs('lga.total') ? 'bg-brand-50 text-brand-700 font-semibold' : 'text-slate-600 hover:text-slate-900 hover:bg-slate-100' }}">
                        <i class="fa-solid fa-chart-pie mr-1.5 text-brand-600"></i> Q2: Summed LGA Total
                    </a>
                    <a href="{{ route('polling-unit.create') }}" 
                       class="px-3 py-2 rounded-lg text-sm font-medium transition {{ request()->routeIs('polling-unit.create') ? 'bg-brand-700 text-white shadow' : 'bg-brand-600 text-white hover:bg-brand-700 shadow-sm' }}">
                        <i class="fa-solid fa-plus-circle mr-1.5"></i> Q3: New Polling Unit
                    </a>
                </nav>
            </div>
        </div>
    </header>

    <!-- Notification Messages -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mt-4 w-full">
        @if(session('success'))
            <div class="bg-emerald-50 border border-emerald-300 text-emerald-800 px-4 py-3 rounded-xl flex items-center justify-between shadow-sm">
                <div class="flex items-center">
                    <i class="fa-solid fa-circle-check text-emerald-600 text-lg mr-3"></i>
                    <span class="text-sm font-medium">{{ session('success') }}</span>
                </div>
                <button onclick="this.parentElement.remove()" class="text-emerald-600 hover:text-emerald-900">
                    <i class="fa-solid fa-xmark"></i>
                </button>
            </div>
        @endif

        @if(session('error'))
            <div class="bg-rose-50 border border-rose-300 text-rose-800 px-4 py-3 rounded-xl flex items-center justify-between shadow-sm">
                <div class="flex items-center">
                    <i class="fa-solid fa-circle-exclamation text-rose-600 text-lg mr-3"></i>
                    <span class="text-sm font-medium">{{ session('error') }}</span>
                </div>
                <button onclick="this.parentElement.remove()" class="text-rose-600 hover:text-rose-900">
                    <i class="fa-solid fa-xmark"></i>
                </button>
            </div>
        @endif

        @if ($errors->any())
            <div class="bg-rose-50 border border-rose-300 text-rose-800 px-4 py-3 rounded-xl shadow-sm">
                <div class="flex items-center mb-1">
                    <i class="fa-solid fa-triangle-exclamation text-rose-600 text-lg mr-2"></i>
                    <span class="text-sm font-semibold">Please correct the following errors:</span>
                </div>
                <ul class="list-disc list-inside text-xs text-rose-700 space-y-1 ml-6">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif
    </div>

    <!-- Main Content -->
    <main class="flex-grow max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6 w-full">
        @yield('content')
    </main>

    <!-- Footer -->
    <footer class="bg-white border-t border-slate-200 py-6 mt-12">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center text-xs text-slate-500">
            <p class="font-medium text-slate-700">Bincom Dev Recruitment Assessment Project &bull; Laravel MVC</p>
            <p class="mt-1">Delta State Election Results System (State ID: 25)</p>
        </div>
    </footer>

    @stack('scripts')
</body>
</html>
