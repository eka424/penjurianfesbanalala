@extends('layouts.app')

@section('title', 'Scoring - ' . $participant->full_name)

@section('content')
<div class="p-6">
    <div class="mb-6">
        <h1 class="text-3xl font-bold text-gray-800">Scoring Form</h1>
        <p class="text-gray-600 mt-2">Competition: {{ $competition->name }}</p>
    </div>

    <!-- Participant Info -->
    <div class="bg-white rounded-lg shadow p-6 mb-6">
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            <div>
                <label class="text-sm font-medium text-gray-500">Participant Name</label>
                <p class="text-lg font-semibold text-gray-800">{{ $participant->full_name }}</p>
            </div>
            <div>
                <label class="text-sm font-medium text-gray-500">Order Number</label>
                <p class="text-lg font-semibold text-gray-800">#{{ $participant->order_number }}</p>
            </div>
            <div>
                <label class="text-sm font-medium text-gray-500">Institution</label>
                <p class="text-lg font-semibold text-gray-800">{{ $participant->institution ?? '-' }}</p>
            </div>
        </div>
    </div>

    <!-- Scoring Form -->
    <form action="{{ route('jury.competitions.scoring.store', [$competition, $participant]) }}" method="POST" class="space-y-6">
        @csrf

        <!-- Criteria Scores -->
        <div class="bg-white rounded-lg shadow">
            <div class="p-6 border-b">
                <h2 class="text-xl font-semibold text-gray-800">Scoring Criteria</h2>
                <p class="text-sm text-gray-600 mt-1">Please rate each criteria from 0 to the maximum score</p>
            </div>
            <div class="p-6">
                <div class="space-y-6">
                    @foreach($criteria as $criterion)
                        @php
                            $existingScore = $existingScores->get($criterion->id);
                        @endphp
                        <div class="border rounded-lg p-4">
                            <div class="flex justify-between items-start mb-3">
                                <div>
                                    <h3 class="font-semibold text-gray-800">{{ $criterion->name }}</h3>
                                    <p class="text-sm text-gray-600">Weight: {{ $criterion->weight }}% | Max Score: {{ $criterion->max_score }}</p>
                                </div>
                                <div class="text-right">
                                    <input type="number" 
                                           name="scores[{{ $criterion->id }}][score]" 
                                           value="{{ $existingScore->score ?? '' }}"
                                           min="0" 
                                           max="{{ $criterion->max_score }}" 
                                           step="0.01"
                                           class="w-24 px-3 py-2 border rounded-lg text-right font-semibold"
                                           required>
                                    <p class="text-xs text-gray-500">/ {{ $criterion->max_score }}</p>
                                </div>
                            </div>
                            
                            <input type="hidden" name="scores[{{ $criterion->id }}][criteria_id]" value="{{ $criterion->id }}">
                            
                            <div class="mt-3">
                                <label class="block text-sm font-medium text-gray-700 mb-1">Notes (Optional)</label>
                                <textarea name="scores[{{ $criterion->id }}][note]" 
                                          rows="2" 
                                          class="w-full px-3 py-2 border rounded-lg"
                                          placeholder="Add any notes for this criteria...">{{ $existingScore->note ?? '' }}</textarea>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>

        <!-- Overall Comment -->
        <div class="bg-white rounded-lg shadow">
            <div class="p-6 border-b">
                <h2 class="text-xl font-semibold text-gray-800">Overall Comments</h2>
                <p class="text-sm text-gray-600 mt-1">Add any overall comments about this participant (will be visible to public after approval)</p>
            </div>
            <div class="p-6">
                <textarea name="comment" 
                          rows="4" 
                          class="w-full px-3 py-2 border rounded-lg"
                          placeholder="Enter your overall comments about this participant..."></textarea>
            </div>
        </div>

        <!-- Action Buttons -->
        <div class="flex justify-end space-x-4">
            <a href="{{ route('jury.competitions.scoring.index', $competition) }}" 
               class="px-6 py-2 border border-gray-300 rounded-lg text-gray-700 hover:bg-gray-50">
                Cancel
            </a>
            <button type="submit" 
                    class="px-6 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700">
                <i class="fas fa-save mr-2"></i> Save Scores
            </button>
        </div>
    </form>
</div>

<script>
// Auto-calculate weighted scores
document.querySelectorAll('input[name$="[score]"]').forEach(input => {
    input.addEventListener('input', function() {
        const score = parseFloat(this.value) || 0;
        const maxScore = parseFloat(this.max);
        const weight = parseFloat(this.closest('.border').querySelector('.text-gray-600').textContent.match(/Weight: ([\d.]+)%/)[1]);
        const weightedScore = (score / maxScore) * weight;
        
        // You could display the weighted score here if needed
        console.log(`Weighted score: ${weightedScore.toFixed(2)}`);
    });
});
</script>
@endsection