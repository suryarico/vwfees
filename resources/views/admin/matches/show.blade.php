@extends('admin.include.master')

@section('content')

    <div class="content-wrapper">

        <div class="container body">

            <div class="main_container">

                <div class="right_col">

                    <div class="x_panel">

                        <div class="x_title">

                            <h3>{{ $match->match_name }}</h3>

                            <div class="clearfix"></div>

                        </div>

                        <table class="table table-bordered">

                            <tr>
                                <th>Date</th>
                                <td>{{ date('d-m-Y h:i A', strtotime($match->match_date)) }}</td>
                            </tr>

                            <tr>
                                <th>Ball Type</th>
                                <td>{{ $match->ball_type }}</td>
                            </tr>

                            <tr>
                                <th>Overs</th>
                                <td>{{ $match->overs }}</td>
                            </tr>

                            <tr>
                                <th>Total Fees</th>
                                <td>{{ $match->total_fees }}</td>
                            </tr>

                        </table>
                        <div class="row">

                            <div class="col-md-3">

                                <div class="alert alert-info text-center">

                                    <h4>{{ $playerCount }}</h4>

                                    <strong>Total Players</strong>

                                </div>

                            </div>

                            <div class="col-md-3">

                                <div class="alert alert-success text-center">

                                    <h4>₹ {{ number_format($totalCollected, 2) }}</h4>

                                    <strong>Collected</strong>

                                </div>

                            </div>

                            <div class="col-md-3">

                                <div class="alert alert-danger text-center">

                                    <h4>₹ {{ number_format($totalPending, 2) }}</h4>

                                    <strong>Pending</strong>

                                </div>

                            </div>

                            <div class="col-md-3">

                                <div class="alert alert-warning text-center">

                                    <h4>{{ $completedPlayers }}/{{ $playerCount }}</h4>

                                    <strong>Completed</strong>

                                </div>

                            </div>

                        </div>

                        <div class="row">

                            <div class="col-md-6">

                                <div class="alert alert-success text-center">

                                    <h4>{{ $completedPlayers }}</h4>

                                    <strong>Completed Payments</strong>

                                </div>

                            </div>

                            <div class="col-md-3">

                                <div class="alert alert-warning text-center">

                                    <h4>{{ $partialPlayers }}</h4>

                                    <strong>Partial Payments</strong>

                                </div>

                            </div>

                            <div class="col-md-3">

                                <div class="alert alert-danger text-center">

                                    <h4>{{ $pendingPlayers }}</h4>

                                    <strong>Pending Payments</strong>

                                </div>

                            </div>

                        </div>
                        <hr>

                        <table class="table table-striped table-bordered">

                            <thead>

                                <tr>

                                    <th>Player</th>
                                    <th>Actual Fee</th>
                                    <th>Paid</th>
                                    <th>Pending</th>
                                    <th>Status</th>

                                </tr>

                            </thead>

                            <tbody>

                                @foreach($match->playerFees as $fee)

                                    <tr>

                                        <td>{{ $fee->player->name }}</td>

                                        <td>{{ $fee->actual_fee }}</td>

                                        <td>{{ $fee->paid_fee }}</td>

                                        <td>{{ $fee->pending_fee }}</td>

                                        <td>

                                            @if($fee->payment_status == 'Completed')

                                                <span class="label label-success">
                                                    Completed
                                                </span>

                                            @elseif($fee->payment_status == 'Partial')

                                                <span class="label label-warning">
                                                    Partial
                                                </span>

                                            @else

                                                <span class="label label-danger">
                                                    Pending
                                                </span>

                                            @endif

                                        </td>

                                    </tr>

                                @endforeach

                            </tbody>

                        </table>

                    </div>

                </div>

            </div>

        </div>

    </div>

    </div>

@endsection