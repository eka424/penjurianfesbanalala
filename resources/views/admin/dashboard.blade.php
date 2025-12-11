@extends('layouts.app')

@section('title', 'Admin Dashboard')

@section('content')
<div class="p-6">
    <h1 class="text-3xl font-bold text-gray-800 mb-6">Admin Dashboard</h1>
    
    <!-- Statistics Cards -->
    <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
        <div class="bg-white rounded-lg shadow p-6">
            <div class="flex items-center">
                <div class="p-3 rounded-full bg-blue-500 text-white">
                    <i class="fas fa-trophy text-xl"></i>
                </div>
                <div class="ml-4">
                    <p class="text-sm text-gray-500">Total Competitions</p>
                    <p class="text-2xl font-bold text-gray-800">{{ $totalCompetitions }}</p>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow p-6">
            <div class="flex items-center">
                <div class="p-3 rounded-full bg-green-500 text-white">
                    <i class="fas fa-play-circle text-xl"></i>
                </div>
                <div class="ml-4">
                    <p class="text-sm text-gray-500">Active Competitions</p>
                    <p class="text-2xl font-bold text-gray-800">{{ $activeCompetitions }}</p>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow p-6">
            <div class="flex items-center">
                <div class="p-3 rounded-full bg-purple-500 text-white">
                    <i class="fas fa-users text-xl"></i>
                </div>
                <div class="ml-4">
                    <p class="text-sm text-gray-500">Total Participants</p>
                    <p class="text-2xl font-bold text-gray-800">{{ $totalParticipants }}</p>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow p-6">
            <div class="flex items-center">
                <div class="p-3 rounded-full bg-orange-500 text-white">
                    <i class="fas fa-gavel text-xl"></i>
                </div>
                <div class="ml-4">
                    <p class="text-sm text-gray-500">Total Judges</p>
                    <p class="text-2xl font-bold text-gray-800">{{ $totalJudges }}</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Recent Competitions -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <div class="bg-white rounded-lg shadow">
            <div class="p-6 border-b">
                <h2 class="text-xl font-semibold text-gray-800">Recent Competitions</h2>
            </div>
            <div class="p-6">
                @if($recentCompetitions->count() > 0)
                    <div class="space-y-4">
                        @foreach($recentCompetitions as $competition)
                            <div class="flex items-center justify-between p-4 bg-gray-50 rounded">
                                <div>
                                    <h3 class="font-semibold text-gray-800">{{ $competition->name }}</h3>
                                    <p class="text-sm text-gray-600">{{ $competition->participants->count() }} participants</p>
                                </div>
                                <div>
                                    @if($competition->is_active)
                                        <span class="px-3 py-1 bg-green-100 text-green-800 rounded-full text-sm">Active</span>
                                    @else
                                        <span class="px-3 py-1 bg-gray-100 text-gray-800 rounded-full text-sm">Inactive</span>
                                    @endif
                                </div>
                            </div>
                        @endforeach
                    </div>
                @else
                    <p class="text-gray-500">No competitions found.</p>
                @endif
            </div>
        </div>

        <div class="bg-white rounded-lg shadow">
            <div class="p-6 border-b">
                <h2 class="text-xl font-semibold text-gray-800">Active Competitions</h2>
            </div>
            <div class="p-6">
                @if($activeCompetitionsList->count() > 0)
                    <div class="space-y-4">
                        @foreach($activeCompetitionsList as $competition)
                            <div class="p-4 bg-blue-50 rounded">
                                <h3 class="font-semibold text-gray-800">{{ $competition->name }}</h3>
                                <p class="text-sm text-gray-600 mt-2">{{ $competition->participants->count() }} participants registered</p>
                                <div class="mt-3">
                                    <a href="{{ route('admin.competitions.show', $competition) }}" class="text-blue-600 hover:text-blue-800 text-sm">
                                        <i class="fas fa-eye"></i> View Details
                                    </a>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @else
                    <p class="text-gray-500">No active competitions.</p>
                @endif
            </div>
        </div>
    </div>

    <!-- Quick Actions -->
    <div class="mt-8">
        <div class="bg-white rounded-lg shadow p-6">
            <h2 class="text-xl font-semibold text-gray-800 mb-4">Quick Actions</h2>
            <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
                <a href="{{ route('admin.competitions.create') }}" class="bg-blue-500 hover:bg-blue-600 text-white p-4 rounded text-center">
                    <i class="fas fa-plus text-2xl mb-2"></i>
                    <p>New Competition</p>
                </a>
                <a href="#" class="bg-green-500 hover:bg-green-600 text-white p-4 rounded text-center">
                    <i class="fas fa-user-plus text-2xl mb-2"></i>
                    <p>Add Participant</p>
                </a>
                <a href="#" class="bg-purple-500 hover:bg-purple-600 text-white p-4 rounded text-center">
                    <i class="fas fa-user-tie text-2xl mb-2"></i>
                    <p>Add Judge</p>
                </a>
                <a href="#" class="bg-orange-500 hover:bg-orange-600 text-white p-4 rounded text-center">
                    <i class="fas fa-chart-bar text-2xl mb-2"></i>
                    <p>View Reports</p>
                </a>
            </div>
        </div>
    </div>
</div>
@endsection