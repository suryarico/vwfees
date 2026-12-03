@extends('admin.include.master')

@section('content')
    <style>
        .report-card {
            border-radius: 8px;
            padding: 15px;
            text-align: center;
            margin-bottom: 15px;
            font-size: 16px;
            font-weight: 600;
        }

        .report-card span {
            display: block;
            font-size: 24px;
            font-weight: bold;
            margin-top: 5px;
        }

        @media(max-width:768px) {

            .report-card {
                padding: 10px;
            }

            .report-card span {
                font-size: 18px;
            }

        }

        .select2-container {
            width: 100% !important;
        }

        .select2-selection {
            height: 34px !important;
        }

        .select2-selection__rendered {
            line-height: 34px !important;
        }

        .select2-selection__arrow {
            height: 34px !important;
        }
    </style>
    <div class="content-wrapper">

        <div class="container body">

            <div class="main_container">

                <div class="right_col" role="main">

                    <div class="x_panel">

                        <div class="x_title">

                            <h3>Player Ledger Report</h3>

                            <div class="clearfix"></div>

                        </div>

                        <div class="row">

                            <div class="col-lg-6 col-md-6 col-sm-12 col-xs-12">

                                <label>Select Player</label>

                                <select id="player_id" class="form-control">
                                </select>

                            </div>

                            <div class="col-lg-3 col-md-3 col-sm-6 col-xs-12">

                                <label>Status</label>

                                <select id="status" class="form-control">

                                    <option value="">
                                        All
                                    </option>

                                    <option value="Pending">
                                        Pending
                                    </option>

                                    <option value="Partial">
                                        Partial
                                    </option>

                                    <option value="Completed">
                                        Completed
                                    </option>

                                </select>

                            </div>

                        </div>

                        <br>

                        <div class="row">

                            <div class="col-lg-3 col-md-3 col-sm-6 col-xs-12">

                                <div class="alert alert-info report-card">

                                    Matches :

                                    <span id="total_matches">

                                        0

                                    </span>

                                </div>

                            </div>

                            <div class="col-lg-3 col-md-3 col-sm-6 col-xs-12">

                                <div class="alert alert-primary report-card">

                                    Fees :

                                    <span id="total_fee">

                                        0

                                    </span>

                                </div>

                            </div>

                            <div class="col-lg-3 col-md-3 col-sm-6 col-xs-12">

                                <div class="alert alert-success report-card">

                                    Paid :

                                    <span id="total_paid">

                                        0

                                    </span>

                                </div>

                            </div>

                            <div class="col-lg-3 col-md-3 col-sm-6 col-xs-12">

                                <div class="alert alert-danger report-card">

                                    Pending :

                                    <span id="total_pending">

                                        0

                                    </span>

                                </div>

                            </div>

                        </div>
                        <div class="table-responsive">
                            <table id="reportTable" class="table table-striped table-bordered">

                                <thead>

                                    <tr>

                                        <th>Date</th>
                                        <th>Match</th>
                                        <th>Ball</th>
                                        <th>Overs</th>
                                        <th>Actual Fee</th>
                                        <th>Paid</th>
                                        <th>Pending</th>
                                        <th>Status</th>

                                    </tr>

                                </thead>

                                <tbody id="historyData">

                                    <tr>

                                        <td colspan="8" class="text-center">

                                            Please select a player

                                        </td>

                                    </tr>

                                </tbody>

                            </table>
                        </div>
                    </div>

                </div>

            </div>

        </div>

    </div>

    <script>

        $(document).ready(function () {

            $('#player_id').select2({

                placeholder: 'Search Player',

                ajax: {

                    url: "{{ route('search.players') }}",

                    dataType: 'json',

                    delay: 250,

                    data: function (params) {

                        return {
                            q: params.term
                        };

                    },

                    processResults: function (data) {

                        return {
                            results: data
                        };

                    }

                }

            });

            $('#player_id').on(
                'select2:select',
                function () {

                    loadReport();

                });

            $('#status').change(function () {

                if ($('#player_id').val() != '') {
                    loadReport();
                }

            });

        });

        function loadReport() {
            var playerId = $('#player_id').val();

            if (playerId == '' || playerId == null) {
                return;
            }

            $.ajax({

                url: "{{ route('player.report.data') }}",

                type: 'GET',

                data: {
                    player_id: playerId,
                    status: $('#status').val()
                },

                success: function (res) {

                    $('#total_matches')
                        .html(res.summary.total_matches);

                    $('#total_fee')
                        .html(res.summary.total_fee);

                    $('#total_paid')
                        .html(res.summary.total_paid);

                    $('#total_pending')
                        .html(res.summary.total_pending);

                    var html = '';

                    if (res.history.length == 0) {
                        html += '<tr>';

                        html += '<td colspan="8" class="text-center">';

                        html += 'No Records Found';

                        html += '</td>';

                        html += '</tr>';

                        $('#historyData').html(html);

                        return;
                    }

                    $.each(res.history, function (i, row) {

                        html += '<tr>';

                        html += '<td>' + row.match.match_date + '</td>';

                        html += '<td>' + row.match.match_name + '</td>';

                        html += '<td>' + row.match.ball_type + '</td>';

                        html += '<td>' + row.match.overs + '</td>';

                        html += '<td>' + row.actual_fee + '</td>';

                        html += '<td>' + row.paid_fee + '</td>';

                        html += '<td>' + row.pending_fee + '</td>';

                        html += '<td>' + row.payment_status + '</td>';

                        html += '</tr>';

                    });

                    $('#historyData').html(html);

                }

            });
        }
    </script>

@endsection