@extends('layouts.app')

@section('title', 'Question 1: Individual Polling Unit Results')

@section('content')
<div class="space-y-6">
    <!-- Header Section -->
    <div class="bg-white p-6 rounded-2xl border border-slate-200 shadow-sm flex flex-col md:flex-row md:items-center justify-between gap-4">
        <div>
            <div class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-md text-xs font-semibold bg-emerald-100 text-emerald-800 mb-2">
                <i class="fa-solid fa-flag"></i> Question 1
            </div>
            <h1 class="text-2xl font-black text-slate-900 tracking-tight">Individual Polling Unit Results</h1>
            <p class="text-sm text-slate-600 mt-1">
                Select any Local Government Area and Polling Unit in Delta State to view official announced party results.
            </p>
        </div>
        <div>
            <a href="{{ route('polling-unit.create') }}" class="inline-flex items-center gap-2 bg-brand-600 hover:bg-brand-700 text-white text-sm font-semibold px-4 py-2.5 rounded-xl shadow-sm transition">
                <i class="fa-solid fa-plus-circle"></i> Add New Unit
            </a>
        </div>
    </div>

    <!-- Filter Card: Chained Selection -->
    <div class="bg-white p-6 rounded-2xl border border-slate-200 shadow-sm">
        <h2 class="text-base font-bold text-slate-900 mb-4 flex items-center gap-2">
            <i class="fa-solid fa-filter text-brand-600"></i> Select Polling Unit
        </h2>
        
        <form method="GET" action="{{ route('polling-unit.index') }}" class="grid grid-cols-1 md:grid-cols-12 gap-4 items-end">
            <!-- Step 1: LGA Select -->
            <div class="md:col-span-5">
                <label for="lga_select" class="block text-xs font-semibold text-slate-700 uppercase tracking-wider mb-1.5">
                    1. Filter by Local Government (LGA)
                </label>
                <select id="lga_select" name="lga_id" class="w-full bg-slate-50 border border-slate-300 rounded-xl px-3.5 py-2.5 text-sm focus:bg-white focus:outline-none focus:ring-2 focus:ring-brand-500 transition">
                    <option value="">-- All Local Governments (Delta State) --</option>
                    @foreach($lgas as $lga)
                        <option value="{{ $lga->lga_id }}" {{ (string)$selectedLgaId === (string)$lga->lga_id ? 'selected' : '' }}>
                            {{ $lga->lga_name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <!-- Step 2: Polling Unit Select -->
            <div class="md:col-span-5">
                <label for="polling_unit_select" class="block text-xs font-semibold text-slate-700 uppercase tracking-wider mb-1.5">
                    2. Select Polling Unit
                </label>
                <select id="polling_unit_select" name="polling_unit_id" class="w-full bg-slate-50 border border-slate-300 rounded-xl px-3.5 py-2.5 text-sm focus:bg-white focus:outline-none focus:ring-2 focus:ring-brand-500 transition">
                    <option value="">-- Choose Polling Unit --</option>
                    @foreach($pollingUnits as $pu)
                        <option value="{{ $pu->uniqueid }}" {{ (string)$selectedPuId === (string)$pu->uniqueid ? 'selected' : '' }}>
                            {{ $pu->polling_unit_name }} ({{ $pu->polling_unit_number ?: 'PU #' . $pu->polling_unit_id }})
                        </option>
                    @endforeach
                </select>
            </div>

            <!-- Submit Button -->
            <div class="md:col-span-2">
                <button type="submit" class="w-full bg-slate-900 hover:bg-slate-800 text-white font-medium text-sm py-2.5 px-4 rounded-xl transition flex items-center justify-center gap-2 shadow-sm">
                    <i class="fa-solid fa-magnifying-glass"></i> View Results
                </button>
            </div>
        </form>
    </div>

    @if($selectedPu)
        <!-- Selected Polling Unit Info Card -->
        <div class="bg-gradient-to-br from-slate-900 via-slate-800 to-slate-900 text-white p-6 rounded-2xl shadow-md">
            <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-4">
                <div>
                    <span class="text-xs uppercase tracking-widest text-brand-400 font-bold">Polling Unit Details</span>
                    <h2 class="text-2xl font-black mt-1">{{ $selectedPu->polling_unit_name }}</h2>
                    <p class="text-slate-300 text-sm mt-1 flex flex-wrap gap-x-4 gap-y-1">
                        <span><i class="fa-solid fa-hashtag text-slate-400 mr-1"></i> PU Code: <strong class="text-white">{{ $selectedPu->polling_unit_number ?: 'N/A' }}</strong></span>
                        <span><i class="fa-solid fa-landmark text-slate-400 mr-1"></i> LGA: <strong class="text-white">{{ $selectedPu->lga ? $selectedPu->lga->lga_name : 'LGA #' . $selectedPu->lga_id }}</strong></span>
                        <span><i class="fa-solid fa-map-pin text-slate-400 mr-1"></i> Ward: <strong class="text-white">{{ $selectedPu->ward ? $selectedPu->ward->ward_name : 'Ward #' . $selectedPu->ward_id }}</strong></span>
                    </p>
                    @if($selectedPu->polling_unit_description)
                        <p class="text-xs text-slate-400 mt-2 italic">
                            "{{ $selectedPu->polling_unit_description }}"
                        </p>
                    @endif
                </div>

                <div class="bg-white/10 backdrop-blur-sm border border-white/15 px-6 py-4 rounded-xl text-center min-w-[180px]">
                    <span class="text-xs uppercase tracking-widest text-slate-300 block font-semibold">Total Votes Cast</span>
                    <span class="text-3xl font-black text-brand-400 block mt-0.5">{{ number_format($totalVotes) }}</span>
                    <span class="text-[11px] text-slate-300">Across {{ $selectedPu->results->count() }} Parties</span>
                </div>
            </div>
        </div>

        <!-- Results Table -->
        @if($selectedPu->results->isNotEmpty())
            <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
                <div class="p-5 border-b border-slate-100 flex items-center justify-between">
                    <div>
                        <h3 class="font-bold text-slate-900">Announced Party Results</h3>
                        <p class="text-xs text-slate-500">Breakdown of scores announced at this polling unit</p>
                    </div>
                    <span class="text-xs font-semibold bg-slate-100 text-slate-700 px-3 py-1 rounded-full">
                        {{ $selectedPu->results->count() }} Parties Recorded
                    </span>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="bg-slate-50 text-slate-600 text-xs font-semibold uppercase tracking-wider border-b border-slate-200">
                                <th class="py-3.5 px-6">#</th>
                                <th class="py-3.5 px-6">Political Party</th>
                                <th class="py-3.5 px-6 text-right">Votes Obtained</th>
                                <th class="py-3.5 px-6">Vote Share (%)</th>
                                <th class="py-3.5 px-6 text-xs text-slate-500">Recorded Timestamp</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100 text-sm">
                            @foreach($selectedPu->results->sortByDesc('party_score') as $index => $result)
                                @php
                                    $pct = $totalVotes > 0 ? round(($result->party_score / $totalVotes) * 100, 1) : 0;
                                @endphp
                                <tr class="hover:bg-slate-50 transition">
                                    <td class="py-3.5 px-6 font-semibold text-slate-400 text-xs">{{ $loop->iteration }}</td>
                                    <td class="py-3.5 px-6">
                                        <span class="inline-block px-3 py-1 text-xs font-black rounded-lg uppercase tracking-wider
                                            @if($loop->first && $result->party_score > 0) bg-emerald-100 text-emerald-800 border border-emerald-300
                                            @elseif(in_array($result->party_abbreviation, ['PDP', 'DPP', 'ACN'])) bg-blue-100 text-blue-800 border border-blue-200
                                            @else bg-slate-100 text-slate-800 border border-slate-200 @endif">
                                            {{ $result->party_abbreviation }}
                                        </span>
                                    </td>
                                    <td class="py-3.5 px-6 text-right font-black text-slate-900">
                                        {{ number_format($result->party_score) }}
                                    </td>
                                    <td class="py-3.5 px-6 w-1/3">
                                        <div class="flex items-center gap-3">
                                            <div class="flex-grow bg-slate-100 h-2.5 rounded-full overflow-hidden">
                                                <div class="bg-brand-600 h-full rounded-full" style="width: {{ $pct }}%"></div>
                                            </div>
                                            <span class="text-xs font-semibold text-slate-600 min-w-[40px] text-right">{{ $pct }}%</span>
                                        </div>
                                    </td>
                                    <td class="py-3.5 px-6 text-xs text-slate-500">
                                        {{ $result->date_entered ? date('M j, Y H:i', strtotime($result->date_entered)) : 'N/A' }}
                                        @if($result->entered_by_user)
                                            <span class="block text-[11px] text-slate-400">By: {{ $result->entered_by_user }}</span>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                        <tfoot class="bg-slate-50 font-bold border-t border-slate-200">
                            <tr>
                                <td colspan="2" class="py-3.5 px-6 text-slate-900 uppercase text-xs tracking-wider">Total Tallied Votes</td>
                                <td class="py-3.5 px-6 text-right text-base text-brand-700 font-black">{{ number_format($totalVotes) }}</td>
                                <td class="py-3.5 px-6 text-xs text-slate-600">100.0%</td>
                                <td></td>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>
        @else
            <div class="bg-amber-50 border border-amber-200 rounded-2xl p-8 text-center">
                <div class="w-12 h-12 bg-amber-100 text-amber-600 rounded-full flex items-center justify-center mx-auto mb-3 text-xl">
                    <i class="fa-solid fa-circle-exclamation"></i>
                </div>
                <h3 class="font-bold text-slate-900 text-lg">No Results Recorded Yet</h3>
                <p class="text-sm text-slate-600 max-w-md mx-auto mt-1 mb-4">
                    This polling unit exists in the database, but no party results have been recorded for it yet in the announced results table.
                </p>
                <a href="{{ route('polling-unit.create') }}" class="inline-flex items-center gap-2 bg-brand-600 hover:bg-brand-700 text-white text-sm font-semibold px-4 py-2 rounded-xl transition shadow-sm">
                    <i class="fa-solid fa-plus"></i> Record Results in Question 3
                </a>
            </div>
        @endif
    @else
        <div class="bg-white border border-slate-200 rounded-2xl p-12 text-center text-slate-500 shadow-sm">
            <i class="fa-solid fa-vote-yea text-4xl text-slate-300 mb-3"></i>
            <h3 class="text-lg font-bold text-slate-800">Select a Polling Unit</h3>
            <p class="text-sm text-slate-500 mt-1">Use the dropdown filter above to choose any polling unit to display its results.</p>
        </div>
    @endif
</div>
@endsection

@push('scripts')
<script>
    // Chained Combo Box: When LGA changes, dynamically update Polling Units dropdown
    document.getElementById('lga_select').addEventListener('change', function() {
        const lgaId = this.value;
        const puSelect = document.getElementById('polling_unit_select');
        
        puSelect.innerHTML = '<option value="">Loading polling units...</option>';
        puSelect.disabled = true;

        if (!lgaId) {
            // Reload all polling units
            window.location.href = "{{ route('polling-unit.index') }}";
            return;
        }

        fetch(`{{ url('/api/polling-units-by-lga') }}/${lgaId}`)
            .then(res => res.json())
            .then(data => {
                puSelect.innerHTML = '<option value="">-- Choose Polling Unit --</option>';
                if (data.length === 0) {
                    puSelect.innerHTML += '<option value="" disabled>No polling units found in this LGA</option>';
                } else {
                    data.forEach(pu => {
                        const code = pu.polling_unit_number ? ` (${pu.polling_unit_number})` : '';
                        puSelect.innerHTML += `<option value="${pu.uniqueid}">${pu.polling_unit_name}${code}</option>`;
                    });
                }
                puSelect.disabled = false;
            })
            .catch(err => {
                console.error(err);
                puSelect.innerHTML = '<option value="">Error loading polling units</option>';
                puSelect.disabled = false;
            });
    });
</script>
@endpush
