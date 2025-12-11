@extends('layouts.app')

@section('title', $participant->full_name . ' - Detailed Scoring')

@section('content')
<div class="min-h-screen bg-gray-50">
    <!-- Header -->
    <div class="bg-gradient-to-r from-blue-600 to-purple-600 text-white">
        <div class="max-w-7xl mx-auto px-4 py-8">
            <div class="flex items-center justify-between">
                <div>
                    <h1 class="text-3xl font-bold">{{ $participant->full_name }}</h1>
                    <p class="mt-2 opacity-90">
                        {{ $participant->competition->name }} - Participant #{{ $participant->order_number }}
                    </p>
                    @if($participant->institution)
                        <p class="mt-1 opacity-75">{{ $participant->institution }}</p>
                    @endif
                </div>
                <div class="text-right">
                    <div class="text-3xl font-bold">{{ number_format($finalScore, 2) }}</div>
                    <div class="text-sm opacity-75">Final Score</div>
                </div>
            </div>
        </div>
    </div>

    <div class="max-w-7xl mx-auto px-4 py-8">
        <!-- Score Summary Cards -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
            <div class="bg-white rounded-lg shadow p-6">
                <div class="flex items-center">
                    <div class="p-3 rounded-full bg-blue-500 text-white">
                        <i class="fas fa-calculator text-xl"></i>
                    </div>
                    <div class="ml-4">
                        <p class="text-sm text-gray-500">Total Score</p>
                        <p class="text-2xl font-bold text-gray-800">{{ number_format($totalScore, 2) }}</p>
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-lg shadow p-6">
                <div class="flex items-center">
                    <div class="p-3 rounded-full bg-red-500 text-white">
                        <i class="fas fa-minus-circle text-xl"></i>
                    </div>
                    <div class="ml-4">
                        <p class="text-sm text-gray-500">Total Penalty</p>
                        <p class="text-2xl font-bold text-gray-800">{{ number_format($totalPenalty, 2) }}</p>
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-lg shadow p-6">
                <div class="flex items-center">
                    <div class="p-3 rounded-full bg-green-500 text-white">
                        <i class="fas fa-trophy text-xl"></i>
                    </div>
                    <div class="ml-4">
                        <p class="text-sm text-gray-500">Final Score</p>
                        <p class="text-2xl font-bold text-gray-800">{{ number_format($finalScore, 2) }}</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Detailed Scoring Breakdown -->
        <div class="bg-white rounded-lg shadow mb-8">
            <div class="p-6 border-b">
                <h2 class="text-xl font-semibold text-gray-800">Detailed Scoring Breakdown</h2>
                <p class="text-sm text-gray-600 mt-1">Scores from each judge across all criteria</p>
            </div>
            
            <div class="p-6">
                @foreach($scoringBreakdown as $judgeBreakdown)
                    <div class="mb-8 last:mb-0">
                        <div class="flex items-center justify-between mb-4 p-4 bg-gray-50 rounded-lg">
                            <div>
                                <h3 class="text-lg font-semibold text-gray-800">{{ $judgeBreakdown['judge_name'] }}</h3>
                                @if($judgeBreakdown['judge_field'])
                                    <p class="text-sm text-gray-600">Field: {{ $judgeBreakdown['judge_field'] }}</p>
                                @endif
                            </div>
                            <div class="text-right">
                                <div class="text-xl font-bold text-blue-600">{{ number_format($judgeBreakdown['total_score'], 2) }}</div>
                                <div class="text-sm text-gray-500">Judge Total</div>
                            </div>
                        </div>

                        <div class="overflow-x-auto">
                            <table class="w-full border">
                                <thead class="bg-gray-100">
                                    <tr>
                                        <th class="px-4 py-3 text-left text-sm font-medium text-gray-700">Criteria</th>
                                        <th class="px-4 py-3 text-center text-sm font-medium text-gray-700">Raw Score</th>
                                        <th class="px-4 py-3 text-center text-sm font-medium text-gray-700">Max Score</th>
                                        <th class="px-4 py-3 text-center text-sm font-medium text-gray-700">Weight</th>
                                        <th class="px-4 py-3 text-center text-sm font-medium text-gray-700">Weighted Score</th>
                                        <th class="px-4 py-3 text-left text-sm font-medium text-gray-700">Notes</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-gray-200">
                                    @foreach($judgeBreakdown['criteria_scores'] as $criteriaScore)
                                        <tr class="hover:bg-gray-50">
                                            <td class="px-4 py-3 text-sm font-medium text-gray-900">
                                                {{ $criteriaScore['criteria_name'] }}
                                            </td>
                                            <td class="px-4 py-3 text-sm text-center text-gray-700">
                                                {{ number_format($criteriaScore['raw_score'], 2) }}
                                            </td>
                                            <td class="px-4 py-3 text-sm text-center text-gray-700">
                                                {{ number_format($criteriaScore['max_score'], 2) }}
                                            </td>
                                            <td class="px-4 py-3 text-sm text-center text-gray-700">
                                                {{ number_format($criteriaScore['weight'], 2) }}%
                                            </td>
                                            <td class="px-4 py-3 text-sm text-center font-medium text-blue-600">
                                                {{ number_format($criteriaScore['weighted_score'], 2) }}
                                            </td>
                                            <td class="px-4 py-3 text-sm text-gray-600">
                                                @if($criteriaScore['note'])
                                                    <span class="inline-flex items-center text-xs bg-blue-100 text-blue-800 px-2 py-1 rounded">
                                                        <i class="fas fa-sticky-note mr-1"></i>
                                                        {{ Str::limit($criteriaScore['note'], 50) }}
                                                    </span>
                                                @else
                                                    <span class="text-gray-400">-</span>
                                                @endif
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>

        <!-- Penalties Section -->
        @if($participant->penalties->count() > 0)
            <div class="bg-white rounded-lg shadow mb-8">
                <div class="p-6 border-b">
                    <h2 class="text-xl font-semibold text-gray-800">Penalties Applied</h2>
                    <p class="text-sm text-gray-600 mt-1">Penalties given by the committee</p>
                </div>
                <div class="p-6">
                    <div class="space-y-4">
                        @foreach($participant->penalties as $penalty)
                            <div class="flex items-center justify-between p-4 bg-red-50 border border-red-200 rounded-lg">
                                <div>
                                    <div class="font-medium text-gray-800">{{ $penalty->reason }}</div>
                                    <div class="text-sm text-gray-600 mt-1">
                                        Applied by {{ $penalty->createdBy->name }} on {{ $penalty->created_at->format('M d, Y H:i') }}
                                    </div>
                                </div>
                                <div class="text-lg font-bold text-red-600">
                                    -{{ number_format($penalty->value, 2) }}
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        @endif

        <!-- Judge Comments Section -->
        @if($participant->judgeComments->count() > 0)
            <div class="bg-white rounded-lg shadow mb-8">
                <div class="p-6 border-b">
                    <h2 class="text-xl font-semibold text-gray-800">Judge Comments</h2>
                    <p class="text-sm text-gray-600 mt-1">Approved comments from the judges</p>
                </div>
                <div class="p-6">
                    <div class="space-y-6">
                        @foreach($participant->judgeComments as $comment)
                            <div class="border-l-4 border-blue-500 pl-4">
                                <div class="flex items-center justify-between mb-2">
                                    <div class="font-medium text-gray-800">{{ $comment->judge->user->name }}</div>
                                    <div class="text-sm text-gray-500">
                                        Approved {{ $comment->approved_at->format('M d, Y H:i') }}
                                    </div>
                                </div>
                                <p class="text-gray-700">{{ $comment->comment }}</p>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        @endif

        <!-- Back Button -->
        <div class="text-center">
            <a href="{{ route('public.ranking.show', $participant->competition) }}" 
               class="inline-flex items-center px-6 py-3 border border-gray-300 rounded-lg text-gray-700 hover:bg-gray-50">
                <i class="fas fa-arrow-left mr-2"></i>
                Back to Rankings
            </a>
        </div>
    </div>
</div>
@endsection