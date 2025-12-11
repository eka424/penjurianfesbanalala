@extends('layouts.app')

@section('title', 'Competition Rankings')

@section('content')
<div class="min-h-screen bg-gray-50">
    <!-- Header -->
    <div class="bg-gradient-to-r from-blue-600 to-purple-600 text-white">
        <div class="max-w-7xl mx-auto px-4 py-12">
            <div class="text-center">
                <h1 class="text-4xl font-bold mb-4">
                    <i class="fas fa-trophy text-yellow-400"></i>
                    Competition Rankings
                </h1>
                <p class="text-xl opacity-90">Live scoring results and rankings</p>
            </div>
        </div>
    </div>

    <div class="max-w-7xl mx-auto px-4 py-8">
        @if($competitions->count() > 0)
            <!-- Competition Selection -->
            <div class="bg-white rounded-lg shadow-md p-6 mb-8">
                <h2 class="text-xl font-semibold text-gray-800 mb-4">Select Competition</h2>
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                    @foreach($competitions as $competition)
                        <a href="{{ route('public.ranking.show', $competition) }}" 
                           class="block p-4 border-2 border-gray-200 rounded-lg hover:border-blue-500 hover:bg-blue-50 transition-colors">
                            <h3 class="font-semibold text-gray-800">{{ $competition->name }}</h3>
                            <p class="text-sm text-gray-600 mt-1">{{ $competition->participants->count() }} participants</p>
                            @if($competition->is_active)
                                <span class="inline-block mt-2 px-2 py-1 bg-green-100 text-green-800 text-xs rounded-full">
                                    <i class="fas fa-circle text-green-500"></i> Live
                                </span>
                            @else
                                <span class="inline-block mt-2 px-2 py-1 bg-gray-100 text-gray-800 text-xs rounded-full">
                                    Completed
                                </span>
                            @endif
                        </a>
                    @endforeach
                </div>
            </div>

            <!-- Quick Stats -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
                <div class="bg-white rounded-lg shadow p-6 text-center">
                    <div class="text-3xl font-bold text-blue-600">{{ $competitions->count() }}</div>
                    <div class="text-gray-600 mt-2">Total Competitions</div>
                </div>
                <div class="bg-white rounded-lg shadow p-6 text-center">
                    <div class="text-3xl font-bold text-green-600">
                        {{ $competitions->where('is_active', true)->count() }}
                    </div>
                    <div class="text-gray-600 mt-2">Active Now</div>
                </div>
                <div class="bg-white rounded-lg shadow p-6 text-center">
                    <div class="text-3xl font-bold text-purple-600">
                        {{ $competitions->sum(function($comp) { return $comp->participants->count(); }) }}
                    </div>
                    <div class="text-gray-600 mt-2">Total Participants</div>
                </div>
            </div>

            <!-- Recent Activity -->
            <div class="bg-white rounded-lg shadow">
                <div class="p-6 border-b">
                    <h2 class="text-xl font-semibold text-gray-800">Available Competitions</h2>
                </div>
                <div class="p-6">
                    <div class="space-y-4">
                        @foreach($competitions->take(5) as $competition)
                            <div class="flex items-center justify-between p-4 bg-gray-50 rounded-lg">
                                <div class="flex-1">
                                    <h3 class="font-semibold text-gray-800">{{ $competition->name }}</h3>
                                    <p class="text-sm text-gray-600">{{ $competition->description ? Str::limit($competition->description, 100) : 'No description available' }}</p>
                                    <div class="mt-2 flex items-center space-x-4 text-sm text-gray-500">
                                        <span><i class="fas fa-users"></i> {{ $competition->participants->count() }} participants</span>
                                        @if($competition->start_at)
                                            <span><i class="fas fa-calendar"></i> {{ $competition->start_at->format('M d, Y') }}</span>
                                        @endif
                                    </div>
                                </div>
                                <div class="ml-4">
                                    <a href="{{ route('public.ranking.show', $competition) }}" 
                                       class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700">
                                        View Rankings
                                    </a>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        @else
            <!-- No Competitions -->
            <div class="bg-white rounded-lg shadow text-center py-12">
                <i class="fas fa-trophy text-6xl text-gray-300 mb-4"></i>
                <h2 class="text-2xl font-semibold text-gray-800 mb-2">No Competitions Available</h2>
                <p class="text-gray-600">There are currently no competitions with results to display.</p>
                <p class="text-sm text-gray-500 mt-2">Please check back later when competitions are active.</p>
            </div>
        @endif
    </div>
</div>
@endsection