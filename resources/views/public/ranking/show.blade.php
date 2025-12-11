@extends('layouts.app')

@section('title', $competition->name . ' - Rankings')

@section('content')
<div class="min-h-screen bg-gray-50">
    <!-- Header -->
    <div class="bg-gradient-to-r from-blue-600 to-purple-600 text-white">
        <div class="max-w-7xl mx-auto px-4 py-8">
            <div class="flex items-center justify-between">
                <div>
                    <h1 class="text-3xl font-bold">{{ $competition->name }}</h1>
                    <p class="mt-2 opacity-90">Live Competition Rankings</p>
                </div>
                <div class="text-right">
                    @if($competition->is_active)
                        <span class="inline-flex items-center px-4 py-2 bg-green-500 rounded-full">
                            <i class="fas fa-circle text-white mr-2 animate-pulse"></i>
                            LIVE
                        </span>
                    @else
                        <span class="inline-flex items-center px-4 py-2 bg-gray-600 rounded-full">
                            <i class="fas fa-check-circle text-white mr-2"></i>
                            COMPLETED
                        </span>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <div class="max-w-7xl mx-auto px-4 py-8">
        <!-- Stats Overview -->
        <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
            <div class="bg-white rounded-lg shadow p-6 text-center">
                <div class="text-2xl font-bold text-blue-600">{{ $ranking->count() }}</div>
                <div class="text-gray-600">Participants</div>
            </div>
            <div class="bg-white rounded-lg shadow p-6 text-center">
                <div class="text-2xl font-bold text-green-600">
                    {{ $ranking->where('final_score', '>', 0)->count() }}
                </div>
                <div class="text-gray-600">Scored</div>
            </div>
            <div class="bg-white rounded-lg shadow p-6 text-center">
                <div class="text-2xl font-bold text-purple-600">
                    {{ $ranking->sum('total_penalty') > 0 ? 'Yes' : 'No' }}
                </div>
                <div class="text-gray-600">Penalties Applied</div>
            </div>
            <div class="bg-white rounded-lg shadow p-6 text-center">
                <div class="text-2xl font-bold text-orange-600">
                    {{ $ranking->max('final_score') }}
                </div>
                <div class="text-gray-600">Highest Score</div>
            </div>
        </div>

        <!-- Rankings Table -->
        <div class="bg-white rounded-lg shadow overflow-hidden">
            <div class="p-6 border-b">
                <div class="flex items-center justify-between">
                    <h2 class="text-xl font-semibold text-gray-800">Official Rankings</h2>
                    <div class="flex items-center space-x-4">
                        <button onclick="refreshRankings()" class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700">
                            <i class="fas fa-sync-alt mr-2"></i> Refresh
                        </button>
                    </div>
                </div>
            </div>
            
            <div class="overflow-x-auto">
                <table class="w-full">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Rank</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">No.</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Participant</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Institution</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Total Score</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Penalty</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Final Score</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        @forelse($ranking as $item)
                            <tr class="{{ $item['rank'] <= 3 ? 'bg-yellow-50' : '' }} hover:bg-gray-50">
                                <td class="px-6 py-4 whitespace-nowrap">
                                    @if($item['rank'] == 1)
                                        <span class="inline-flex items-center justify-center w-8 h-8 bg-yellow-400 text-white rounded-full font-bold">
                                            <i class="fas fa-crown"></i>
                                        </span>
                                    @elseif($item['rank'] == 2)
                                        <span class="inline-flex items-center justify-center w-8 h-8 bg-gray-400 text-white rounded-full font-bold">
                                            2
                                        </span>
                                    @elseif($item['rank'] == 3)
                                        <span class="inline-flex items-center justify-center w-8 h-8 bg-orange-600 text-white rounded-full font-bold">
                                            3
                                        </span>
                                    @else
                                        <span class="inline-flex items-center justify-center w-8 h-8 bg-gray-200 text-gray-700 rounded-full font-bold">
                                            {{ $item['rank'] }}
                                        </span>
                                    @endif
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">
                                    #{{ $item['participant']->order_number }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="text-sm font-medium text-gray-900">{{ $item['participant']->full_name }}</div>
                                    @if($item['participant']->is_disqualified)
                                        <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium bg-red-100 text-red-800">
                                            Disqualified
                                        </span>
                                    @endif
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                    {{ $item['participant']->institution ?? '-' }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="text-sm font-medium text-gray-900">{{ number_format($item['total_score'], 2) }}</div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    @if($item['total_penalty'] > 0)
                                        <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium bg-red-100 text-red-800">
                                            -{{ number_format($item['total_penalty'], 2) }}
                                        </span>
                                    @else
                                        <span class="text-gray-400">-</span>
                                    @endif
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="text-lg font-bold {{ $item['rank'] <= 3 ? 'text-yellow-600' : 'text-gray-900' }}">
                                        {{ number_format($item['final_score'], 2) }}
                                    </div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                    <a href="{{ route('public.participant.detail', $item['participant']) }}" 
                                       class="text-blue-600 hover:text-blue-900">
                                        <i class="fas fa-eye mr-1"></i> View Details
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="px-6 py-12 text-center">
                                    <i class="fas fa-users text-4xl text-gray-300 mb-4"></i>
                                    <p class="text-gray-500">No participants found for this competition.</p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Back to All Competitions -->
        <div class="mt-8 text-center">
            <a href="{{ route('public.ranking') }}" class="inline-flex items-center px-6 py-3 border border-gray-300 rounded-lg text-gray-700 hover:bg-gray-50">
                <i class="fas fa-arrow-left mr-2"></i>
                Back to All Competitions
            </a>
        </div>
    </div>
</div>

<script>
function refreshRankings() {
    location.reload();
}

// Auto-refresh every 30 seconds for live competitions
@if($competition->is_active)
setTimeout(function() {
    location.reload();
}, 30000);
@endif
</script>
@endsection