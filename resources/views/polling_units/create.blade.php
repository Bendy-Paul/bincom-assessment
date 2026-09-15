@extends('layouts.app')

@section('title', 'Question 3: Store Results for ALL Parties for a New Polling Unit')

@section('content')
<div class="max-w-4xl mx-auto space-y-6">
    <!-- Header Section -->
    <div class="bg-white p-6 rounded-2xl border border-slate-200 shadow-sm flex flex-col md:flex-row md:items-center justify-between gap-4">
        <div>
            <div class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-md text-xs font-semibold bg-emerald-100 text-emerald-800 mb-2">
                <i class="fa-solid fa-flag"></i> Question 3
            </div>
            <h1 class="text-2xl font-black text-slate-900 tracking-tight">Create Polling Unit & Record Party Results</h1>
            <p class="text-sm text-slate-600 mt-1">
                Enter details for a new polling unit with chained LGA &amp; Ward combo boxes, and record results for all registered parties.
            </p>
        </div>
        <div>
            <a href="{{ route('polling-unit.index') }}" class="inline-flex items-center gap-2 text-slate-600 hover:text-slate-900 text-sm font-semibold px-4 py-2 rounded-xl border border-slate-300 hover:bg-slate-50 transition">
                <i class="fa-solid fa-arrow-left"></i> View Polling Units
            </a>
        </div>
    </div>

    <!-- Main Form -->
    <form action="{{ route('polling-unit.store') }}" method="POST" class="space-y-6">
        @csrf

        <!-- Card 1: Polling Unit Location & Identification -->
        <div class="bg-white p-6 sm:p-8 rounded-2xl border border-slate-200 shadow-sm space-y-6">
            <div class="border-b border-slate-100 pb-4">
                <h2 class="text-base font-bold text-slate-900 flex items-center gap-2">
                    <span class="w-7 h-7 bg-brand-600 text-white rounded-lg flex items-center justify-center text-xs font-bold">1</span>
                    Location &amp; Unit Information (Chained Selection)
                </h2>
                <p class="text-xs text-slate-500 mt-1">Select the LGA to automatically populate corresponding wards.</p>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                <!-- Chained Step 1: LGA -->
                <div>
                    <label for="lga_id" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">
                        Local Government Area (LGA) <span class="text-rose-500">*</span>
                    </label>
                    <select id="lga_id" name="lga_id" required class="w-full bg-slate-50 border border-slate-300 rounded-xl px-4 py-2.5 text-sm font-medium focus:bg-white focus:outline-none focus:ring-2 focus:ring-brand-500 transition">
                        <option value="">-- Select LGA --</option>
                        @foreach($lgas as $lga)
                            <option value="{{ $lga->lga_id }}" {{ old('lga_id') == $lga->lga_id ? 'selected' : '' }}>
                                {{ $lga->lga_name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <!-- Chained Step 2: Ward -->
                <div>
                    <label for="ward_id" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">
                        Ward <span class="text-rose-500">*</span>
                        <span id="ward_loader" class="text-xs text-brand-600 font-normal hidden ml-2">
                            <i class="fa-solid fa-spinner fa-spin"></i> Loading...
                        </span>
                    </label>
                    <select id="ward_id" name="ward_id" required class="w-full bg-slate-50 border border-slate-300 rounded-xl px-4 py-2.5 text-sm font-medium focus:bg-white focus:outline-none focus:ring-2 focus:ring-brand-500 transition disabled:opacity-60 disabled:cursor-not-allowed">
                        <option value="">-- Select LGA First --</option>
                    </select>
                </div>

                <!-- Polling Unit Name -->
                <div>
                    <label for="polling_unit_name" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">
                        Polling Unit Name <span class="text-rose-500">*</span>
                    </label>
                    <input type="text" id="polling_unit_name" name="polling_unit_name" value="{{ old('polling_unit_name') }}" required placeholder="e.g. Community Primary School, Unit 1" class="w-full bg-slate-50 border border-slate-300 rounded-xl px-4 py-2.5 text-sm focus:bg-white focus:outline-none focus:ring-2 focus:ring-brand-500 transition">
                </div>

                <!-- Polling Unit Number -->
                <div>
                    <label for="polling_unit_number" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">
                        Polling Unit Code / Number
                    </label>
                    <input type="text" id="polling_unit_number" name="polling_unit_number" value="{{ old('polling_unit_number') }}" placeholder="e.g. DT2201005 (Leave blank for auto)" class="w-full bg-slate-50 border border-slate-300 rounded-xl px-4 py-2.5 text-sm focus:bg-white focus:outline-none focus:ring-2 focus:ring-brand-500 transition">
                </div>

                <!-- Officer Name -->
                <div>
                    <label for="entered_by_user" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">
                        Entered By (Officer Name) <span class="text-rose-500">*</span>
                    </label>
                    <input type="text" id="entered_by_user" name="entered_by_user" value="{{ old('entered_by_user', 'Election Presiding Officer') }}" required class="w-full bg-slate-50 border border-slate-300 rounded-xl px-4 py-2.5 text-sm focus:bg-white focus:outline-none focus:ring-2 focus:ring-brand-500 transition">
                </div>

                <!-- Description -->
                <div>
                    <label for="polling_unit_description" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">
                        Polling Unit Description / Landmark
                    </label>
                    <input type="text" id="polling_unit_description" name="polling_unit_description" value="{{ old('polling_unit_description') }}" placeholder="e.g. Near the town square hall" class="w-full bg-slate-50 border border-slate-300 rounded-xl px-4 py-2.5 text-sm focus:bg-white focus:outline-none focus:ring-2 focus:ring-brand-500 transition">
                </div>
            </div>
        </div>

        <!-- Card 2: Record Results for ALL Parties -->
        <div class="bg-white p-6 sm:p-8 rounded-2xl border border-slate-200 shadow-sm space-y-6">
            <div class="border-b border-slate-100 pb-4 flex flex-col sm:flex-row justify-between items-start sm:items-center gap-3">
                <div>
                    <h2 class="text-base font-bold text-slate-900 flex items-center gap-2">
                        <span class="w-7 h-7 bg-brand-600 text-white rounded-lg flex items-center justify-center text-xs font-bold">2</span>
                        Enter Results for ALL Political Parties
                    </h2>
                    <p class="text-xs text-slate-500 mt-1">Specify the score attained by each party in this polling unit.</p>
                </div>
                <!-- Live Vote Total Badge -->
                <div class="bg-brand-50 border border-brand-200 px-4 py-2 rounded-xl text-right">
                    <span class="text-[11px] uppercase font-bold text-brand-700 block">Total Votes Entered</span>
                    <span id="live_total_votes" class="text-xl font-black text-brand-800">0</span>
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
                @foreach($parties as $party)
                    @php
                        $abbr = trim($party->partyid);
                        $oldVal = old("party_scores.$abbr", 0);
                    @endphp
                    <div class="bg-slate-50 p-4 rounded-xl border border-slate-200 hover:border-brand-400 transition flex items-center justify-between gap-3">
                        <div class="flex items-center gap-3">
                            <span class="w-12 h-10 bg-white border border-slate-200 rounded-lg flex items-center justify-center font-black text-xs text-slate-800 uppercase shadow-sm">
                                {{ $abbr }}
                            </span>
                            <div>
                                <span class="font-bold text-sm text-slate-900 block">{{ $party->partyname }}</span>
                                <span class="text-[11px] text-slate-400">Score</span>
                            </div>
                        </div>
                        <div class="w-28">
                            <input type="number" 
                                   name="party_scores[{{ $abbr }}]" 
                                   value="{{ $oldVal }}" 
                                   min="0" 
                                   required 
                                   class="party-score-input w-full bg-white border border-slate-300 rounded-lg px-3 py-2 text-right font-bold text-sm focus:outline-none focus:ring-2 focus:ring-brand-500 transition">
                        </div>
                    </div>
                @endforeach
            </div>
        </div>

        <!-- Form Actions -->
        <div class="bg-slate-50 p-6 rounded-2xl border border-slate-200 flex flex-col sm:flex-row justify-end items-center gap-3">
            <button type="reset" class="w-full sm:w-auto px-5 py-2.5 text-sm font-semibold text-slate-600 hover:text-slate-900 bg-white border border-slate-300 rounded-xl transition">
                Reset Fields
            </button>
            <button type="submit" class="w-full sm:w-auto px-8 py-3 text-sm font-bold text-white bg-brand-600 hover:bg-brand-700 rounded-xl shadow-md transition flex items-center justify-center gap-2">
                <i class="fa-solid fa-cloud-arrow-up"></i> Save Polling Unit &amp; Results
            </button>
        </div>
    </form>
</div>
@endsection

@push('scripts')
<script>
    const lgaSelect = document.getElementById('lga_id');
    const wardSelect = document.getElementById('ward_id');
    const wardLoader = document.getElementById('ward_loader');

    // Chained Combo Box: Load Wards dynamically when LGA changes
    lgaSelect.addEventListener('change', function() {
        const lgaId = this.value;
        wardSelect.innerHTML = '<option value="">-- Choose Ward --</option>';
        wardSelect.disabled = true;

        if (!lgaId) {
            wardSelect.innerHTML = '<option value="">-- Select LGA First --</option>';
            return;
        }

        wardLoader.classList.remove('hidden');

        fetch(`{{ url('/api/wards-by-lga') }}/${lgaId}`)
            .then(res => res.json())
            .then(data => {
                wardLoader.classList.add('hidden');
                if (data.length === 0) {
                    wardSelect.innerHTML = '<option value="">No wards found</option>';
                } else {
                    data.forEach(w => {
                        wardSelect.innerHTML += `<option value="${w.uniqueid}">${w.ward_name}</option>`;
                    });
                    wardSelect.disabled = false;
                }
            })
            .catch(err => {
                wardLoader.classList.add('hidden');
                console.error(err);
                wardSelect.innerHTML = '<option value="">Error loading wards</option>';
            });
    });

    // Auto-calculate live total votes as user enters party scores
    const scoreInputs = document.querySelectorAll('.party-score-input');
    const liveTotalEl = document.getElementById('live_total_votes');

    function calculateLiveTotal() {
        let total = 0;
        scoreInputs.forEach(input => {
            const val = parseInt(input.value) || 0;
            total += val;
        });
        liveTotalEl.textContent = total.toLocaleString();
    }

    scoreInputs.forEach(input => {
        input.addEventListener('input', calculateLiveTotal);
    });

    calculateLiveTotal();
</script>
@endpush
