@extends('admin.include.master')

@section('content')

    <style>
        .summary-card {
            border-radius: 15px;
            padding: 20px;
            color: #fff;
            text-align: center;
            margin-bottom: 20px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, .12);
            transition: .3s;
        }

        .summary-card:hover {
            transform: translateY(-4px);
        }

        .summary-card h3 {
            margin: 0;
            font-size: 30px;
            font-weight: 700;
        }

        .summary-card p {
            margin-top: 8px;
            margin-bottom: 0;
            font-size: 14px;
        }

        .bg-player {
            background: linear-gradient(135deg, #0B2242, #163B69);
        }

        .bg-pending {
            background: linear-gradient(135deg, #dc3545, #b02a37);
        }

        .bg-paid {
            background: linear-gradient(135deg, #198754, #146c43);
        }

        .bg-match {
            background: linear-gradient(135deg, #C99A3C, #E0B45C);
            color: #0B2242;
        }

        .pending-amount {
            color: #dc3545;
            font-weight: bold;
            font-size: 15px;
        }

        .report-table thead tr {
            background: #0B2242;
            color: #fff;
        }

        .report-table th {
            text-align: center;
            vertical-align: middle !important;
        }

        .report-table td {
            vertical-align: middle !important;
        }

        .report-table tbody tr:hover {
            background: #f7f9fc;
        }

        .status-badge {
            padding: 6px 12px;
            border-radius: 15px;
            font-size: 12px;
        }

        .progress {
            margin-bottom: 0;
            height: 20px;
        }

        .dt-buttons {
            margin-bottom: 15px;
        }

        .dt-button {
            border: none !important;
            border-radius: 5px !important;
            color: #fff !important;
            margin-right: 5px !important;
            padding: 8px 12px !important;
        }

        .buttons-excel {
            background: #198754 !important;
        }

        .buttons-csv {
            background: #0d6efd !important;
        }

        .buttons-copy {
            background: #17a2b8 !important;
        }

        @media(max-width:768px) {

            .summary-card h3 {
                font-size: 22px;
            }

            .pull-right {
                float: none !important;
                margin-top: 10px;
            }

            .table-responsive {
                overflow-x: auto;
            }

        }
    </style>

    <div class="right_col" role="main">

        <div class="x_panel">

            <div class="x_title">

                <h2>
                    <i class="fa fa-money text-danger"></i>
                    Pending Fees Reports
                </h2>

                <div class="pull-right">

                    <form method="GET" id="filterForm">

                        <select name="status" class="form-control"
                            onchange="document.getElementById('filterForm').submit();">

                            <option value="" {{ request('status') == '' ? 'selected' : '' }}>
                                Pending + Partial
                            </option>

                            <option value="Pending" {{ request('status') == 'Pending' ? 'selected' : '' }}>
                                Pending Only
                            </option>

                            <option value="Partial" {{ request('status') == 'Partial' ? 'selected' : '' }}>
                                Partial Only
                            </option>

                            <option value="Completed" {{ request('status') == 'Completed' ? 'selected' : '' }}>
                                Completed Only
                            </option>

                        </select>

                    </form>

                </div>

                <div class="clearfix"></div>

            </div>

            <div class="x_content">

                <div class="row">

                    <div class="col-md-3 col-sm-6">
                        <div class="summary-card bg-player">
                            <h3>{{ $players->count() }}</h3>
                            <p>Total Players Due</p>
                        </div>
                    </div>

                    <div class="col-md-3 col-sm-6">
                        <div class="summary-card bg-pending">
                            <h3>₹ {{ number_format($players->sum('total_pending'), 2) }}</h3>
                            <p>Total Pending Amount</p>
                        </div>
                    </div>

                    <div class="col-md-3 col-sm-6">
                        <div class="summary-card bg-paid">
                            <h3>₹ {{ number_format($players->sum('total_paid'), 2) }}</h3>
                            <p>Total Collection</p>
                        </div>
                    </div>

                    <div class="col-md-3 col-sm-6">
                        <div class="summary-card bg-match">
                            <h3>{{ $players->sum('pending_matches') }}</h3>
                            <p>Pending Matches</p>
                        </div>
                    </div>

                </div>

                <div class="table-responsive">

                    <table id="pendingReportTable" class="table table-bordered table-striped report-table">

                        <thead>

                            <tr>
                                <th>#</th>
                                <th>Player</th>
                                <th>Mobile</th>
                                <th>Total Matches</th>
                                <th>Pending Matches</th>
                                <th>Pending %</th>
                                <th>Total Fee</th>
                                <th>Total Paid</th>
                                <th>Total Pending</th>
                                <th>Status</th>
                            </tr>

                        </thead>

                        <tbody>

                            @forelse($players as $key => $player)

                                @php
                                    $pendingPercent = $player->total_fee > 0
                                        ? round(($player->total_pending / $player->total_fee) * 100, 1)
                                        : 0;
                                @endphp

                                <tr>

                                    <td>{{ $key + 1 }}</td>

                                    <td>
                                        <strong>{{ $player->name }}</strong>
                                    </td>

                                    <td>{{ $player->mobile }}</td>

                                    <td>{{ $player->total_matches }}</td>

                                    <td>
                                        <span class="label label-danger">
                                            {{ $player->pending_matches }}
                                        </span>
                                    </td>

                                    <td width="150">

                                        <div class="progress">

                                            <div class="progress-bar progress-bar-danger" role="progressbar"
                                                style="width:{{ $pendingPercent }}%">

                                                {{ $pendingPercent }}%

                                            </div>

                                        </div>

                                    </td>

                                    <td>
                                        ₹ {{ number_format($player->total_fee, 2) }}
                                    </td>

                                    <td>
                                        ₹ {{ number_format($player->total_paid, 2) }}
                                    </td>

                                    <td>
                                        <span class="pending-amount">
                                            ₹ {{ number_format($player->total_pending, 2) }}
                                        </span>
                                    </td>

                                    <td>

                                        @if($player->total_paid == 0)

                                            <span class="label label-danger status-badge">
                                                Pending
                                            </span>

                                        @elseif($player->total_pending == 0)

                                            <span class="label label-success status-badge">
                                                Completed
                                            </span>

                                        @else

                                            <span class="label label-warning status-badge">
                                                Partial
                                            </span>

                                        @endif

                                    </td>

                                </tr>

                            @empty

                                <tr>

                                    <td colspan="10" class="text-center">
                                        No Records Found
                                    </td>

                                </tr>

                            @endforelse

                        </tbody>

                        <tfoot>

                            <tr style="background:#f4f4f4;font-weight:bold;">

                                <td colspan="6" align="right">
                                    Grand Total
                                </td>

                                <td>
                                    ₹ {{ number_format($players->sum('total_fee'), 2) }}
                                </td>

                                <td>
                                    ₹ {{ number_format($players->sum('total_paid'), 2) }}
                                </td>

                                <td style="color:red;">
                                    ₹ {{ number_format($players->sum('total_pending'), 2) }}
                                </td>

                                <td></td>

                            </tr>

                        </tfoot>

                    </table>

                </div>

            </div>

        </div>

    </div>

    <script>

        $(document).ready(function () {

            $('#pendingReportTable').DataTable({

                dom: 'Bfrtip',

                pageLength: 25,

                order: [[8, 'desc']],

                buttons: [

                    {
                        extend: 'excelHtml5',
                        text: '<i class="fa fa-file-excel-o"></i> Excel'
                    },

                    {
                        extend: 'csvHtml5',
                        text: '<i class="fa fa-file-text"></i> CSV'
                    },

                    {
                        extend: 'copyHtml5',
                        text: '<i class="fa fa-copy"></i> Copy'
                    }

                ]

            });

        });

    </script>

@endsection