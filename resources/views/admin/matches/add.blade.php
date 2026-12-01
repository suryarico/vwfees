@extends('admin.include.master')

@section('content')

    <div class="content-wrapper">

        <meta name="csrf-token" content="{{ csrf_token() }}">

        <section class="content-header">
        </section>

        <div class="container body">

            <div class="main_container">

                <div class="right_col" role="main">

                    <div class="clearfix"></div>

                    <div class="row">

                        <div class="col-md-12 col-sm-12 col-xs-12">

                            <div class="x_panel">

                                <div class="x_title">

                                    <h3>Add Match</h3>

                                    <div class="clearfix"></div>

                                </div>

                                <form method="POST" action="{{ route('matches.store') }}">

                                    @csrf

                                    <div class="row">

                                        <div class="form-group col-md-4">
                                            <label>Match Name</label>
                                            <input type="text" class="form-control" name="match_name" required>
                                        </div>

                                        <div class="form-group col-md-4">

                                            <label>Match Date & Time</label>

                                            <input type="datetime-local" name="match_date" class="form-control" required>

                                        </div>

                                        <div class="form-group col-md-4">

                                            <label>Ball Type</label>

                                            <select name="ball_type" class="form-control" required>

                                                <option value="">
                                                    Select Ball Type
                                                </option>

                                                <option value="Red">
                                                    Red Ball
                                                </option>

                                                <option value="White">
                                                    White Ball
                                                </option>

                                                <option value="Tennis">
                                                    Tennis Ball
                                                </option>

                                            </select>

                                        </div>

                                    </div>

                                    <div class="row">

                                        <div class="form-group col-md-4">
                                            <label>Overs</label>
                                            <input type="number" class="form-control" name="overs">
                                        </div>

                                        <div class="form-group col-md-4">
                                            <label>Total Fees</label>
                                            <input type="number" id="total_fees" class="form-control" name="total_fees">
                                        </div>

                                    </div>

                                    <hr>

                                    <div class="form-group">

                                        <label>Select Players</label>

                                        <select id="player_search" class="form-control">
                                        </select>

                                    </div>

                                    <table class="table table-bordered">

                                        <thead>

                                            <tr>

                                                <th>Player</th>
                                                <th>Actual Fee</th>
                                                <th>Paid Fee</th>
                                                <th>Remove</th>

                                            </tr>

                                        </thead>

                                        <tbody id="selectedPlayers">

                                        </tbody>

                                    </table>

                                    <center>

                                        <button type="submit" class="btn btn-success">

                                            Save Match

                                        </button>

                                    </center>

                                </form>

                            </div>

                        </div>

                    </div>

                </div>

            </div>

        </div>

    </div>



    <script>

        $(document).ready(function () {

            $('#player_search').select2({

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

            $('#player_search').on('select2:select', function (e) {

                var player_id = e.params.data.id;

                var player_name = e.params.data.text;

                if ($('#player_' + player_id).length) {
                    return;
                }

                var html = '';

                html += '<tr id="player_' + player_id + '">';

                html += '<td>';

                html += player_name;

                html += '<input type="hidden" name="players[]" value="' + player_id + '">';

                html += '</td>';

                html += '<td>';

                html += '<span class="actual_fee">0</span>';

                html += '<input type="hidden"';

                html += ' class="actual_fee_input"';

                html += ' name="actual_fee[' + player_id + ']"';

                html += ' value="0">';

                html += '</td>';

                html += '<td>';

                html += '<input type="number"';

                html += ' class="form-control"';

                html += ' name="paid_fee[' + player_id + ']"';

                html += ' value="0">';

                html += '</td>';

                html += '<td>';

                html += '<button type="button"';

                html += ' class="btn btn-danger remove-player">';

                html += 'Remove';

                html += '</button>';

                html += '</td>';

                html += '</tr>';

                $('#selectedPlayers').append(html);

                calculateFee();

                $('#player_search').val(null).trigger('change');

            });

            $(document).on('click', '.remove-player', function () {

                $(this)
                    .closest('tr')
                    .remove();

                calculateFee();

            });

            $('#total_fees').on('keyup change', function () {

                calculateFee();

            });

        });

        function calculateFee() {
            var totalFee =
                parseFloat($('#total_fees').val()) || 0;

            var playerCount =
                $('#selectedPlayers tr').length;

            if (playerCount == 0) {
                return;
            }

            var perPlayer =
                (totalFee / playerCount).toFixed(2);

            $('#selectedPlayers tr').each(function () {

                $(this)
                    .find('.actual_fee')
                    .html(perPlayer);

                $(this)
                    .find('.actual_fee_input')
                    .val(perPlayer);

            });

        }

    </script>

@endsection