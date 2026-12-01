@extends('admin.include.master')

@section('content')

    <div class="content-wrapper">

        <div class="container body">

            <div class="main_container">

                <div class="right_col">

                    <div class="x_panel">

                        <div class="x_title">

                            <h3>Pending Fees Report</h3>

                            <div class="clearfix"></div>

                        </div>

                        <table id="datatable" class="table table-striped table-bordered">

                            <thead>

                                <tr>

                                    <th>Player</th>
                                    <th>Match</th>
                                    <th>Date</th>
                                    <th>Time Slot</th>
                                    <th>Actual</th>
                                    <th>Paid</th>
                                    <th>Pending</th>

                                </tr>

                            </thead>

                            <tbody>

                                @foreach($fees as $fee)

                                    <tr>

                                        <td>{{ $fee->player->name }}</td>

                                        <td>{{ $fee->match->match_name ?? 'Match Deleted' }}</td>
                                        <td>{{ date('l, d-m-Y', strtotime($fee->match->match_date ?? 'Match Deleted')) }}</td>
                                        <td>{{ date(' h:i A', strtotime($fee->match->match_date ?? 'Match Deleted')) }}</td>
                                        <td>{{ $fee->actual_fee }}</td>

                                        <td>{{ $fee->paid_fee }}</td>

                                        <td>

                                            <span class="label label-danger">

                                                {{ $fee->pending_fee }}

                                            </span>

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

    <script>
        $('#datatable').DataTable();
    </script>

@endsection