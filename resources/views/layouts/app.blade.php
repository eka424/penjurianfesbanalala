<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Competition Scoring System')</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="bg-gray-50">
    @auth
        <nav class="bg-white shadow-lg">
            <div class="max-w-7xl mx-auto px-4">
                <div class="flex justify-between h-16">
                    <div class="flex items-center">
                        <a href="{{ route('public.ranking') }}" class="text-xl font-bold text-gray-800">
                            <i class="fas fa-trophy text-yellow-500"></i>
                            Competition Scoring
                        </a>
                    </div>
                    
                    <div class="flex items-center space-x-4">
                        @auth
                            <span class="text-gray-600">Welcome, {{ auth()->user()->name }}</span>
                            <form action="{{ route('logout') }}" method="POST" class="inline">
                                @csrf
                                <button type="submit" class="bg-red-500 hover:bg-red-600 text-white px-4 py-2 rounded">
                                    <i class="fas fa-sign-out-alt"></i> Logout
                                </button>
                            </form>
                        @else
                            <a href="{{ route('login') }}" class="bg-blue-500 hover:bg-blue-600 text-white px-4 py-2 rounded">
                                <i class="fas fa-sign-in-alt"></i> Login
                            </a>
                        @endauth
                    </div>
                </div>
            </div>
        </nav>

        @auth
        <div class="flex">
            <!-- Sidebar -->
            <div class="w-64 bg-gray-800 min-h-screen">
                <div class="p-4">
                    @if(auth()->user()->isAdmin())
                        <h3 class="text-white text-sm font-semibold mb-4">ADMIN MENU</h3>
                        <ul class="space-y-2">
                            <li><a href="{{ route('admin.dashboard') }}" class="text-gray-300 hover:bg-gray-700 block p-2 rounded"><i class="fas fa-dashboard"></i> Dashboard</a></li>
                            <li><a href="{{ route('admin.competitions.index') }}" class="text-gray-300 hover:bg-gray-700 block p-2 rounded"><i class="fas fa-trophy"></i> Competitions</a></li>
                            <li><a href="#" class="text-gray-300 hover:bg-gray-700 block p-2 rounded"><i class="fas fa-users"></i> Participants</a></li>
                            <li><a href="#" class="text-gray-300 hover:bg-gray-700 block p-2 rounded"><i class="fas fa-gavel"></i> Judges</a></li>
                            <li><a href="#" class="text-gray-300 hover:bg-gray-700 block p-2 rounded"><i class="fas fa-list-check"></i> Criteria</a></li>
                        </ul>
                    @endif

                    @if(auth()->user()->isPanitia())
                        <h3 class="text-white text-sm font-semibold mb-4">PANITIA MENU</h3>
                        <ul class="space-y-2">
                            <li><a href="{{ route('panitia.dashboard') }}" class="text-gray-300 hover:bg-gray-700 block p-2 rounded"><i class="fas fa-dashboard"></i> Dashboard</a></li>
                            <li><a href="#" class="text-gray-300 hover:bg-gray-700 block p-2 rounded"><i class="fas fa-user-clock"></i> Active Participant</a></li>
                            <li><a href="#" class="text-gray-300 hover:bg-gray-700 block p-2 rounded"><i class="fas fa-minus-circle"></i> Penalties</a></li>
                            <li><a href="#" class="text-gray-300 hover:bg-gray-700 block p-2 rounded"><i class="fas fa-comments"></i> Comment Approval</a></li>
                            <li><a href="#" class="text-gray-300 hover:bg-gray-700 block p-2 rounded"><i class="fas fa-chart-line"></i> Monitoring</a></li>
                        </ul>
                    @endif

                    @if(auth()->user()->isJuri())
                        <h3 class="text-white text-sm font-semibold mb-4">JURI MENU</h3>
                        <ul class="space-y-2">
                            <li><a href="{{ route('jury.dashboard') }}" class="text-gray-300 hover:bg-gray-700 block p-2 rounded"><i class="fas fa-dashboard"></i> Dashboard</a></li>
                            <li><a href="#" class="text-gray-300 hover:bg-gray-700 block p-2 rounded"><i class="fas fa-star"></i> Scoring</a></li>
                            <li><a href="#" class="text-gray-300 hover:bg-gray-700 block p-2 rounded"><i class="fas fa-history"></i> History</a></li>
                        </ul>
                    @endif
                </div>
            </div>
        @endif

        <!-- Main Content -->
        <div class="@auth flex-1 @endauth">
            @if(session('success'))
                <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded m-4">
                    {{ session('success') }}
                </div>
            @endif

            @if(session('error'))
                <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded m-4">
                    {{ session('error') }}
                </div>
            @endif

            @if($errors->any())
                <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded m-4">
                    <ul>
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @yield('content')
        </div>
    </div>
</body>
</html>