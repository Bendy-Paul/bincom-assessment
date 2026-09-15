<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\PollingUnits;
use App\Models\LGAs;
use App\Models\Wards;
use App\Models\PuResults;
use App\Models\LGAResults;
use App\Models\Parties;
use Illuminate\Support\Facades\DB;

class PollingUnitResultsController extends Controller
{
    /**
     * Question 1: Display the result for any individual polling unit.
     */
    public function index(Request $request)
    {
        $selectedLgaId = $request->query('lga_id');
        $selectedPuId = $request->query('polling_unit_id');

        // All LGAs in Delta State (state_id = 25)
        $lgas = LGAs::where('state_id', 25)->orderBy('lga_name')->get();

        // Polling units query
        $pollingUnitsQuery = PollingUnits::query();
        if ($selectedLgaId) {
            $pollingUnitsQuery->where('lga_id', $selectedLgaId);
        }
        $pollingUnits = $pollingUnitsQuery->orderBy('polling_unit_name')->get();

        $selectedPu = null;
        $totalVotes = 0;

        // If a polling unit is chosen, or default to one with known results if none chosen
        if ($selectedPuId) {
            $selectedPu = PollingUnits::with(['lga', 'ward', 'results'])->find($selectedPuId);
        } elseif (!$selectedLgaId && $pollingUnits->isNotEmpty()) {
            // Default to first PU that has results (e.g. PU 8)
            $firstWithResults = PuResults::value('polling_unit_uniqueid');
            if ($firstWithResults) {
                $selectedPu = PollingUnits::with(['lga', 'ward', 'results'])->find($firstWithResults);
                if ($selectedPu) {
                    $selectedPuId = $selectedPu->uniqueid;
                    $selectedLgaId = $selectedPu->lga_id;
                }
            }
        }

        if ($selectedPu && $selectedPu->results) {
            $totalVotes = $selectedPu->results->sum('party_score');
        }

        return view('polling_units.index', compact(
            'lgas',
            'pollingUnits',
            'selectedLgaId',
            'selectedPuId',
            'selectedPu',
            'totalVotes'
        ));
    }

    /**
     * Question 2: Display the summed total result of all polling units under a particular LGA.
     */
    public function lgaTotal(Request $request)
    {
        $lgas = LGAs::where('state_id', 25)->orderBy('lga_name')->get();
        $selectedLgaId = $request->query('lga_id');

        $selectedLga = null;
        $summedResults = collect();
        $totalVotes = 0;
        $contributingPUsCount = 0;
        $totalPUsInLga = 0;
        $announcedLgaResults = collect();

        if ($selectedLgaId) {
            $selectedLga = LGAs::where('lga_id', $selectedLgaId)->first();

            if ($selectedLga) {
                // Get all PU uniqueids under this LGA
                $puUniqueIds = PollingUnits::where('lga_id', $selectedLga->lga_id)->pluck('uniqueid');
                $totalPUsInLga = $puUniqueIds->count();

                // Sum up individual polling unit results per party
                $summedResults = PuResults::whereIn('polling_unit_uniqueid', $puUniqueIds)
                    ->select('party_abbreviation', DB::raw('SUM(party_score) as total_score'))
                    ->groupBy('party_abbreviation')
                    ->orderByDesc('total_score')
                    ->get();

                $totalVotes = $summedResults->sum('total_score');

                // Count distinct polling units that contributed to this sum
                $contributingPUsCount = PuResults::whereIn('polling_unit_uniqueid', $puUniqueIds)
                    ->distinct('polling_unit_uniqueid')
                    ->count('polling_unit_uniqueid');

                // Cross-check: fetch announced LGA results (for comparison, as described in prompt background)
                $announcedLgaResults = LGAResults::where('lga_name', (string)$selectedLga->lga_id)->get();
            }
        }

        return view('lga.index', compact(
            'lgas',
            'selectedLgaId',
            'selectedLga',
            'summedResults',
            'totalVotes',
            'contributingPUsCount',
            'totalPUsInLga',
            'announcedLgaResults'
        ));
    }

    /**
     * Question 3: Show form to store results for ALL parties for a new polling unit.
     */
    public function create()
    {
        $lgas = LGAs::where('state_id', 25)->orderBy('lga_name')->get();
        $parties = Parties::orderBy('partyname')->get();

        return view('polling_units.create', compact('lgas', 'parties'));
    }

    /**
     * Question 3: Store results for ALL parties for a new polling unit.
     */
    public function store(Request $request)
    {
        $request->validate([
            'polling_unit_name' => 'required|string|max:100',
            'polling_unit_number' => 'nullable|string|max:50',
            'polling_unit_description' => 'nullable|string',
            'lga_id' => 'required|integer',
            'ward_id' => 'required|integer',
            'entered_by_user' => 'required|string|max:50',
            'party_scores' => 'required|array',
            'party_scores.*' => 'required|numeric|min:0',
        ]);

        // Auto-assign polling unit id if needed
        $nextPuId = (PollingUnits::where('lga_id', $request->lga_id)->max('polling_unit_id') ?? 0) + 1;
        $puNumber = $request->polling_unit_number ?: ('DT' . $request->lga_id . sprintf('%03d', $nextPuId));

        DB::beginTransaction();
        try {
            $pollingUnit = PollingUnits::create([
                'polling_unit_id' => $nextPuId,
                'ward_id' => $request->ward_id,
                'lga_id' => $request->lga_id,
                'uniquewardid' => $request->ward_id,
                'polling_unit_number' => $puNumber,
                'polling_unit_name' => $request->polling_unit_name,
                'polling_unit_description' => $request->polling_unit_description,
                'lat' => $request->lat ?? '',
                'long' => $request->long ?? '',
                'entered_by_user' => $request->entered_by_user,
                'date_entered' => now(),
                'user_ip_address' => $request->ip() ?? '127.0.0.1',
            ]);

            foreach ($request->party_scores as $party => $score) {
                PuResults::create([
                    'polling_unit_uniqueid' => (string)$pollingUnit->uniqueid,
                    'party_abbreviation' => strtoupper(trim($party)),
                    'party_score' => (int)$score,
                    'entered_by_user' => $request->entered_by_user,
                    'date_entered' => now(),
                    'user_ip_address' => $request->ip() ?? '127.0.0.1',
                ]);
            }

            DB::commit();

            return redirect()
                ->route('polling-unit.index', ['polling_unit_id' => $pollingUnit->uniqueid, 'lga_id' => $pollingUnit->lga_id])
                ->with('success', "Polling Unit '{$pollingUnit->polling_unit_name}' and results for all " . count($request->party_scores) . " parties have been saved successfully!");
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withInput()->with('error', 'Error saving polling unit results: ' . $e->getMessage());
        }
    }

    /**
     * AJAX endpoint: Get wards by LGA ID (chained combo box).
     */
    public function getWardsByLga($lga_id)
    {
        $wards = Wards::where('lga_id', $lga_id)->orderBy('ward_name')->get();
        return response()->json($wards);
    }

    /**
     * AJAX endpoint: Get polling units by LGA ID (chained combo box).
     */
    public function getPollingUnitsByLga($lga_id)
    {
        $pollingUnits = PollingUnits::where('lga_id', $lga_id)
            ->orderBy('polling_unit_name')
            ->get(['uniqueid', 'polling_unit_name', 'polling_unit_number']);
        return response()->json($pollingUnits);
    }
}
