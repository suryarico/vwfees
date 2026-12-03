<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Facade\FlareClient\Http\Response;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use App\Models\Category;
use App\Models\Subcategory;
use App\Models\Page;
use App\Models\Player;
use App\Models\MatchData;
use App\Models\MatchPlayerFee;
use DB;
use App\Imports\PlayerImport;
use Maatwebsite\Excel\Facades\Excel;
class MatchController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $matches = MatchData::latest()->get();

        $totalCollection = MatchPlayerFee::sum('paid_fee');

        $totalPending = MatchPlayerFee::sum('pending_fee');

        return view(
            'admin.matches.index',
            compact(
                'matches',
                'totalCollection',
                'totalPending'
            )
        );
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $players = Player::where('status', 1)->get();

        return view(
            'admin.matches.add',
            compact('players')
        );
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $match = MatchData::create([

            'match_name' => $request->match_name,

            'match_date' => $request->match_date,

            'ball_type' => $request->ball_type,

            'overs' => $request->overs,

            'total_fees' => $request->total_fees

        ]);

        $playerCount = count($request->players);

        $feePerPlayer =
            $request->total_fees / $playerCount;

        foreach ($request->players as $playerId) {
            $paid =
                $request->paid_fee[$playerId] ?? 0;

            $pending =
                $feePerPlayer - $paid;

            if ($paid <= 0) {
                $status = 'Pending';
            } elseif ($pending > 0) {
                $status = 'Partial';
            } else {
                $status = 'Completed';
            }

            MatchPlayerFee::create([

                'match_id' => $match->id,

                'player_id' => $playerId,

                'actual_fee' => $feePerPlayer,

                'paid_fee' => $paid,

                'pending_fee' => $pending,

                'payment_status' => $status

            ]);
        }

        return redirect()
            ->route('matches.index')
            ->with(
                'success',
                'Match Added Successfully'
            );
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        $match = MatchData::with([
            'playerFees.player'
        ])->findOrFail($id);

        $totalCollected = $match->playerFees->sum('paid_fee');

        $totalPending = $match->playerFees->sum('pending_fee');

        $playerCount = $match->playerFees->count();

        $completedPlayers = $match->playerFees
            ->where('payment_status', 'Completed')
            ->count();

        $partialPlayers = $match->playerFees
            ->where('payment_status', 'Partial')
            ->count();

        $pendingPlayers = $match->playerFees
            ->where('payment_status', 'Pending')
            ->count();

        return view(
            'admin.matches.show',
            compact(
                'match',
                'totalCollected',
                'totalPending',
                'playerCount',
                'completedPlayers',
                'partialPlayers',
                'pendingPlayers'
            )
        );
    }
    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        $match = MatchData::findOrFail($id);

        $selectedPlayers = MatchPlayerFee::with('player')
            ->where('match_id', $id)
            ->get();

        return view(
            'admin.matches.edit',
            compact(
                'match',
                'selectedPlayers'
            )
        );
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        $match = MatchData::findOrFail($id);

        $match->update([
            'match_name' => $request->match_name,
            'match_date' => $request->match_date,
            'ball_type' => $request->ball_type,
            'overs' => $request->overs,
            'total_fees' => $request->total_fees
        ]);

        MatchPlayerFee::where(
            'match_id',
            $match->id
        )->delete();

        $playerCount = count($request->players);

        $feePerPlayer =
            $request->total_fees / $playerCount;

        foreach ($request->players as $playerId) {
            $paid =
                $request->paid_fee[$playerId] ?? 0;

            $pending =
                $feePerPlayer - $paid;

            if ($paid == 0) {
                $status = 'Pending';
            } elseif ($pending > 0) {
                $status = 'Partial';
            } else {
                $status = 'Completed';
            }

            MatchPlayerFee::create([

                'match_id' => $match->id,

                'player_id' => $playerId,

                'actual_fee' => $feePerPlayer,

                'paid_fee' => $paid,

                'pending_fee' => $pending,

                'payment_status' => $status
            ]);
        }

        return redirect()
            ->route('matches.index')
            ->with(
                'update',
                'Match Updated Successfully'
            );
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        MatchData::findOrFail($id)->delete();

        return redirect()
            ->route('matches.index')
            ->with(
                'success',
                'Match Deleted Successfully'
            );
    }
    public function delete($id)
    {
        MatchPlayerFee::where('match_id', $id)->delete();

        MatchData::where('id', $id)->delete();

        return redirect()->route('matches.index')
            ->with('success', 'Match and related fees deleted successfully');
    }
    public function pendingFees()
    {
        $fees = MatchPlayerFee::with([
            'player',
            'match'
        ])
            ->where('pending_fee', '>', 0)
            ->orderBy('id', 'DESC')
            ->get();

        return view(
            'admin.matches.pending',
            compact('fees')
        );
    }

    public function searchPlayers(Request $request)
    {
        $search = $request->q;

        $players = Player::where('status', 1)
            ->where(function ($query) use ($search) {

                $query->where('name', 'LIKE', "%$search%")
                    ->orWhere('mobile', 'LIKE', "%$search%");

            })
            ->get();

        $data = [];

        foreach ($players as $player) {
            $data[] = [
                'id' => $player->id,
                'text' => $player->name . ' (' . $player->mobile . ')'
            ];
        }

        return response()->json($data);
    }
    public function playerReport()
    {
        return view('admin.matches.player_report');
    }
    public function playerReportData(Request $request)
    {
        if (empty($request->player_id)) {
            return response()->json([
                'history' => [],
                'summary' => [
                    'total_matches' => 0,
                    'total_fee' => 0,
                    'total_paid' => 0,
                    'total_pending' => 0
                ]
            ]);
        }

        $query = MatchPlayerFee::with([
            'match',
            'player'
        ])->where(
                'player_id',
                $request->player_id
            );

        if (!empty($request->status)) {
            $query->where(
                'payment_status',
                $request->status
            );
        }

        $history = $query
            ->orderBy('id', 'DESC')
            ->get();

        $summary = MatchPlayerFee::where(
            'player_id',
            $request->player_id
        )
            ->selectRaw('
        COUNT(*) total_matches,
        COALESCE(SUM(actual_fee),0) total_fee,
        COALESCE(SUM(paid_fee),0) total_paid,
        COALESCE(SUM(pending_fee),0) total_pending
    ')
            ->first();

        return response()->json([
            'history' => $history,
            'summary' => $summary
        ]);
    }

    public function pendingReport()
    {
        $players = DB::table('players')
            ->join('match_player_fees', 'players.id', '=', 'match_player_fees.player_id')
            ->select(
                'players.id',
                'players.name',
                'players.mobile',
                DB::raw('COUNT(match_player_fees.id) as total_matches'),
                DB::raw('SUM(match_player_fees.actual_fee) as total_fee'),
                DB::raw('SUM(match_player_fees.paid_fee) as total_paid'),
                DB::raw('SUM(match_player_fees.pending_fee) as total_pending')
            )
            ->groupBy(
                'players.id',
                'players.name',
                'players.mobile'
            )
            ->havingRaw('SUM(match_player_fees.pending_fee) > 0')
            ->orderByDesc('total_pending')
            ->get();

        return view(
            'admin.report.pending_players',
            compact('players')
        );
    }
    public function summaryReport(Request $request)
    {
        $status = $request->status;

        $players = DB::table('players')
            ->join('match_player_fees', 'players.id', '=', 'match_player_fees.player_id')
            ->select(
                'players.id',
                'players.name',
                'players.mobile',
                DB::raw('COUNT(match_player_fees.id) as total_matches'),
                DB::raw('SUM(actual_fee) as total_fee'),
                DB::raw('SUM(paid_fee) as total_paid'),
                DB::raw('SUM(pending_fee) as total_pending'),
                DB::raw('SUM(CASE WHEN pending_fee > 0 THEN 1 ELSE 0 END) as pending_matches')
            )
            ->groupBy(
                'players.id',
                'players.name',
                'players.mobile'
            )

            ->havingRaw('SUM(pending_fee) > 0')

            ->orderByDesc('total_pending')

            ->get();

        return view(
            'admin.matches.player_summary',
            compact('players')
        );
    }
}
