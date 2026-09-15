@extends('layouts.app')

@section('title', 'Question 2: Summed Total Result of Polling Units by LGA')

@section('content')
<div class="space-y-6">
    <!-- Header Section -->
    <div class="bg-white p-6 rounded-2xl border border-slate-200 shadow-sm">
        <div class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-md text-xs font-semibold bg-emerald-100 text-emerald-800 mb-2">
            <i class="fa-solid fa-flag"></i> Question 2
        </div>
        <h1 class="text-2xl font-black text-slate-900 tracking-tight">Summed Total Result of Polling Units by LGA</h1>
        <p class="text-sm text-slate-600 mt-1 max-w-3xl">
            Select a Local Government Area to aggregate the total announced results across all individual polling units within that LGA.
            <span class="font-medium text-slate-800">Note:</span> Results are computed directly by summing polling unit entries (<code class="bg-slate-100 text-xs px-1.5 py-0.5 rounded text-brand-700">announced_pu_results</code>) as specified.
        </p>
    </div>

    <!-- LGA Selection Card -->
    <div class="bg-white p-6 rounded-2xl border border-slate-200 shadow-sm">
        <form method="GET" action="{{ route('lga.total') }}" class="flex flex-col sm:flex-row items-end gap-4">
            <div class="flex-grow w-full sm:w-auto">
                <label for="lga_id" class="block text-xs font-semibold text-slate-700 uppercase tracking-wider mb-1.5">
                    Select Local Government Area (LGA)
                </label>
                <select id="lga_id" name="lga_id" onchange="this.form.submit()" class="w-full bg-slate-50 border border-slate-300 rounded-xl px-4 py-3 text-sm font-medium focus:bg-white focus:outline-none focus:ring-2 focus:ring-brand-500 transition">
                    <option value="">-- Choose an LGA in Delta State --</option>
                    @foreach($lgas as $lga)
                        <option value="{{ $lga->lga_id }}" {{ (string)$selectedLgaId === (string)$lga->lga_id ? 'selected' : '' }}>
                            {{ $lga->lga_name }}
                        </option>
                    @endforeach
                </select>
            </div>
            <button type="submit" class="w-full sm:w-auto bg-brand-600 hover:bg-brand-700 text-white text-sm font-semibold px-6 py-3 rounded-xl shadow-sm transition flex items-center justify-center gap-2">
                <i class="fa-solid fa-calculator"></i> Calculate Sum
            </button>
        </form>
    </div>

    @if($selectedLga)
        <!-- LGA Statistics Cards -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
            <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-sm">
                <span class="text-xs font-bold text-slate-400 uppercase tracking-wider">Local Government</span>
                <h3 class="text-xl font-black text-slate-900 mt-1">{{ $selectedLga->lga_name }}</h3>
                <span class="text-xs text-slate-500">LGA ID: {{ $selectedLga->lga_id }} &bull; Delta State</span>
            </div>

            <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-sm">
                <span class="text-xs font-bold text-slate-400 uppercase tracking-wider">Total Summed Votes</span>
                <h3 class="text-2xl font-black text-brand-600 mt-1">{{ number_format($totalVotes) }}</h3>
                <span class="text-xs text-slate-500">From all polling units</span>
            </div>

            <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-sm">
                <span class="text-xs font-bold text-slate-400 uppercase tracking-wider">Polling Units Reporting</span>
                <h3 class="text-2xl font-black text-slate-900 mt-1">
                    {{ $contributingPUsCount }} <span class="text-sm font-normal text-slate-400">/ {{ $totalPUsInLga }}</span>
                </h3>
                <span class="text-xs text-slate-500">{{ $contributingPUsCount > 0 ? round(($contributingPUsCount / max($totalPUsInLga, 1)) * 100) : 0 }}% reporting rate</span>
            </div>

            <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-sm">
                <span class="text-xs font-bold text-slate-400 uppercase tracking-wider">Leading Party</span>
                @if($summedResults->isNotEmpty() && $summedResults->first()->total_score > 0)
                    <h3 class="text-xl font-black text-emerald-600 mt-1">
                        {{ $summedResults->first()->party_abbreviation }}
                    </h3>
                    <span class="text-xs text-slate-500">{{ number_format($summedResults->first()->total_score) }} votes</span>
                @else
                    <h3 class="text-xl font-black text-slate-400 mt-1">None</h3>
                    <span class="text-xs text-slate-400">No results recorded</span>
                @endif
            </div>
        </div>

        <!-- Summed Results Table -->
        @if($summedResults->isNotEmpty() && $totalVotes > 0)
            <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
                <div class="p-5 border-b border-slate-100 flex items-center justify-between">
                    <div>
                        <h3 class="font-bold text-slate-900 text-lg">Summed Results for {{ $selectedLga->lga_name }}</h3>
                        <p class="text-xs text-slate-500">Calculated by aggregating scores from all polling units in {{ $selectedLga->lga_name }}</p>
                    </div>
                    <span class="text-xs font-bold bg-brand-50 text-brand-700 px-3 py-1 rounded-full border border-brand-200">
                        {{ $summedResults->count() }} Parties
                    </span>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="bg-slate-50 text-slate-600 text-xs font-semibold uppercase tracking-wider border-b border-slate-200">
                                <th class="py-3.5 px-6">Rank</th>
                                <th class="py-3.5 px-6">Political Party</th>
                                <th class="py-3.5 px-6 text-right">Aggregated Score (SUM)</th>
                                <th class="py-3.5 px-6">Vote Share (%)</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100 text-sm">
                            @foreach($summedResults as $index => $row)
                                @php
                                    $pct = $totalVotes > 0 ? round(($row->total_score / $totalVotes) * 100, 2) : 0;
                                @endphp
                                <tr class="hover:bg-slate-50 transition">
                                    <td class="py-3.5 px-6 font-bold text-slate-400 text-xs">{{ $loop->iteration }}</td>
                                    <td class="py-3.5 px-6">
                                        <span class="inline-block px-3 py-1 text-xs font-black rounded-lg uppercase tracking-wider
                                            @if($loop->first) bg-emerald-100 text-emerald-800 border border-emerald-300
                                            @else bg-slate-100 text-slate-800 border border-slate-200 @endif">
                                            {{ $row->party_abbreviation }}
                                        </span>
                                    </td>
                                    <td class="py-3.5 px-6 text-right font-black text-slate-900 text-base">
                                        {{ number_format($row->total_score) }}
                                    </td>
                                    <td class="py-3.5 px-6 w-2/5">
                                        <div class="flex items-center gap-3">
                                            <div class="flex-grow bg-slate-100 h-3 rounded-full overflow-hidden">
                                                <div class="h-full rounded-full transition-all duration-500 {{ $loop->first ? 'bg-emerald-500' : 'bg-brand-600' }}" style="width: {{ $pct }}%"></div>
                                            </div>
                                            <span class="text-xs font-semibold text-slate-700 min-w-[50px] text-right">{{ $pct }}%</span>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                        <tfoot class="bg-slate-50 font-bold border-t border-slate-200">
                            <tr>
                                <td colspan="2" class="py-3.5 px-6 text-slate-900 uppercase text-xs tracking-wider">Total Aggregated Votes</td>
                                <td class="py-3.5 px-6 text-right text-base text-brand-700 font-black">{{ number_format($totalVotes) }}</td>
                                <td class="py-3.5 px-6 text-xs text-slate-600">100.0%</td>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>

            <!-- Bonus Feature / Central Idea Cross-Check Table -->
            @if($announcedLgaResults->isNotEmpty())
                <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden mt-8">
                    <div class="p-5 bg-gradient-to-r from-slate-900 to-slate-800 text-white flex items-center justify-between">
                        <div>
                            <div class="inline-flex items-center gap-1.5 px-2 py-0.5 rounded text-[11px] font-bold bg-brand-500 text-slate-900 uppercase tracking-wider mb-1">
                                <i class="fa-solid fa-code-compare"></i> Cross-Check Analysis
                            </div>
                            <h3 class="font-bold text-lg">Summed Polling Units vs. Announced LGA Result</h3>
                            <p class="text-xs text-slate-300">
                                As described in the project brief: cross-checking polling unit estimates with the collation centre result table (<code class="text-brand-300">announced_lga_results</code>).
                            </p>
                        </div>
                    </div>

                    <div class="overflow-x-auto">
                        <table class="w-full text-left border-collapse text-sm">
                            <thead>
                                <tr class="bg-slate-50 text-slate-600 text-xs font-semibold uppercase tracking-wider border-b border-slate-200">
                                    <th class="py-3.5 px-6">Party</th>
                                    <th class="py-3.5 px-6 text-right">Summed PU Result (Q2)</th>
                                    <th class="py-3.5 px-6 text-right">Announced LGA Result</th>
                                    <th class="py-3.5 px-6 text-right">Variance / Difference</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100">
                                @php
                                    $lgaMap = $announcedLgaResults->keyBy('party_abbreviation');
                                    $allParties = $summedResults->pluck('party_abbreviation')->merge($lgaMap->keys())->unique();
                                @endphp
                                @foreach($allParties as $party)
                                    @php
                                        $sumScore = $summedResults->firstWhere('party_abbreviation', $party)->total_score ?? 0;
                                        $annScore = isset($lgaMap[$party]) ? $lgaMap[$party]->party_score : 0;
                                        $diff = $annScore - $sumScore;
                                    @endphp
                                    <tr class="hover:bg-slate-50">
                                        <td class="py-3.5 px-6 font-bold text-slate-800">{{ $party }}</td>
                                        <td class="py-3.5 px-6 text-right font-semibold text-slate-700">{{ number_format($sumScore) }}</td>
                                        <td class="py-3.5 px-6 text-right font-semibold text-slate-700">{{ number_format($annScore) }}</td>
                                        <td class="py-3.5 px-6 text-right font-bold {{ $diff == 0 ? 'text-emerald-600' : 'text-amber-600' }}">
                                            {{ $diff >= 0 ? '+' : '' }}{{ number_format($diff) }}
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            @endif
        @else
            <div class="bg-amber-50 border border-amber-200 rounded-2xl p-8 text-center">
                <div class="w-12 h-12 bg-amber-100 text-amber-600 rounded-full flex items-center justify-center mx-auto mb-3 text-xl">
                    <i class="fa-solid fa-triangle-exclamation"></i>
                </div>
                <h3 class="font-bold text-slate-900 text-lg">No Results Found for {{ $selectedLga->lga_name }}</h3>
                <p class="text-sm text-slate-600 max-w-md mx-auto mt-1 mb-4">
                    None of the polling units in {{ $selectedLga->lga_name }} have results recorded in <code class="text-xs bg-amber-100 px-1 py-0.5 rounded">announced_pu_results</code> yet.
                </p>
                <a href="{{ route('polling-unit.create') }}" class="inline-flex items-center gap-2 bg-brand-600 hover:bg-brand-700 text-white text-sm font-semibold px-4 py-2 rounded-xl transition shadow-sm">
                    <i class="fa-solid fa-plus"></i> Add New Polling Unit in this LGA
                </a>
            </div>
        @endif
    @else
        <div class="bg-white border border-slate-200 rounded-2xl p-12 text-center text-slate-500 shadow-sm">
            <i class="fa-solid fa-chart-pie text-4xl text-slate-300 mb-3"></i>
            <h3 class="text-lg font-bold text-slate-800">Select a Local Government</h3>
            <p class="text-sm text-slate-500 mt-1">Choose an LGA from the select box above to calculate and display the summed polling unit totals.</p>
        </div>
    @endif
</div>
@endsection
