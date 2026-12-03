@extends('admin.include.master')

@section('content')

    <div class="right_col" role="main">

        <div class="x_panel">

            <div class="x_title">
                <h3>Pending Fees Report</h3>
                <div class="clearfix"></div>
            </div>

            <div class="table-responsive">

                <table class="table table-bordered table-striped">

                    <thead>

                        <tr>
                            <th>#</th>
                            <th>Player</th>
                            <th>Mobile</th>
                            <th>Matches</th>
                            <th>Total Fee</th>
                            <th>Total Paid</th>
                            <th>Total Pending</th>
                            <th>Status</th>
                        </tr>

                    </thead>

                    <tbody>

                        @forelse($players as $key => $player)

                            <tr>

                                <td>{{ $key + 1 }}</td>

                                <td>{{ $player->name }}</td>

                                <td>{{ $player->mobile }}</td>

                                <td>{{ $player->total_matches }}</td>

                                <td>₹ {{ number_format($player->total_fee, 2) }}</td>

                                <td>₹ {{ number_format($player->total_paid, 2) }}</td>

                                <td>
                                    <strong style="color:red">
                                        ₹ {{ number_format($player->total_pending, 2) }}
                                    </strong>
                                </td>

                                <td>
                                    <span class="label label-danger">
                                        Pending
                                    </span>
                                </td>

                            </tr>

                        @empty

                            <tr>
                                <td colspan="8" class="text-center">
                                    No Pending Records Found
                                </td>
                            </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

        </div>

    </div>

@endsection