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

                                    <h3>Edit Match</h3>

                                    <div class="clearfix"></div>

                                </div>

                                <form method="POST" action="{{ route('matches.update', $match->id) }}">

                                    @csrf

                                    <div class="row">

                                        <div class="form-group col-md-4">

                                            <label>Match Name</label>

                                            <input type="text" class="form-control" name="match_name"
                                                value="{{ $match->match_name }}" required>

                                        </div>

                                        <div class="form-group col-md-4">

                                            <label>Match Date</label>

                                            <input type="datetime-local" name="match_date" class="form-control"
                                                value="{{ date('Y-m-d\TH:i', strtotime($match->match_date)) }}">

                                        </div>

                                        <div class="form-group col-md-4">

                                            <label>Ball Type</label>

                                            <select name="ball_type" class="form-control" required>

                                                <option value="">
                                                    Select Ball Type
                                                </option>

                                                <option value="Red" {{ $match->ball_type == 'Red' ? 'selected' : '' }}>
                                                    Red Ball
                                                </option>

                                                <option value="White" {{ $match->ball_type == 'White' ? 'selected' : '' }}>
                                                    White Ball
                                                </option>

                                                <option value="Tennis" {{ $match->ball_type == 'Tennis' ? 'selected' : '' }}>
                                                    Tennis Ball
                                                </option>

                                            </select>

                                        </div>

                                    </div>

                                    <div class="row">

                                        <div class="form-group col-md-4">

                                            <label>Overs</label>

                                            <input type="number" class="form-control" name="overs"
                                                value="{{ $match->overs }}">

                                        </div>

                                        <div class="form-group col-md-4">

                                            <label>Total Fees</label>

                                            <input type="number" id="total_fees" class="form-control" name="total_fees"
                                                value="{{ $match->total_fees }}">

                                        </div>

                                    </div>

                                    <hr>

                                    <div class="form-group">

                                        <label>Add Player</label>

                                        <select id="player_search" class="form-control">
                                        </select>

                                    </div>

                                    <table class="table table-striped table-bordered">

                                        <thead>

                                            <tr>

                                                <th>Player</th>
                                                <th>Actual Fee</th>
                                                <th>Paid Fee</th>
                                                <th>Remove</th>

                                            </tr>

                                        </thead>

                                        <tbody id="selectedPlayers">

                                            @foreach($selectedPlayers as $row)

                                                <tr id="player_{{ $row->player_id }}">

                                                    <td>

                                                        {{ $row->player->name }}

                                                        <input type="hidden" name="players[]" value="{{ $row->player_id }}">

                                                    </td>

                                                    <td>

                                                        <span class="actual_fee">

                                                            {{ $row->actual_fee }}

                                                        </span>

                                                        <input type="hidden" class="actual_fee_input"
                                                            name="actual_fee[{{ $row->player_id }}]"
                                                            value="{{ $row->actual_fee }}">

                                                    </td>

                                                    <td>

                                                        <input type="number" name="paid_fee[{{ $row->player_id }}]"
                                                            class="form-control" value="{{ $row->paid_fee }}">

                                                    </td>

                                                    <td>

                                                        <button type="button" class="btn btn-danger remove-player">

                                                            Remove

                                                        </button>

                                                    </td>

                                                </tr>

                                            @endforeach

                                        </tbody>

                                    </table>

                                    <center>

                                        <button type="submit" class="btn btn-primary">

                                            Update Match

                                        </button>

                                        <a href="{{ route('matches.index') }}" class="btn btn-default">

                                            Back

                                        </a>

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

                var id = e.params.data.id;

                var text = e.params.data.text;

                if ($('#player_' + id).length) {
                    alert('Player already selected');
                    return;
                }

                var html = '';

                html += '<tr id="player_' + id + '">';

                html += '<td>';

                html += text;

                html += '<input type="hidden" name="players[]" value="' + id + '">';

                html += '</td>';

                html += '<td>';

                html += '<span class="actual_fee">0</span>';

                html += '<input type="hidden" class="actual_fee_input" name="actual_fee[' + id + ']" value="0">';

                html += '</td>';

                html += '<td>';

                html += '<input type="number" class="form-control" name="paid_fee[' + id + ']" value="0">';

                html += '</td>';

                html += '<td>';

                html += '<button type="button" class="btn btn-danger remove-player">Remove</button>';

                html += '</td>';

                html += '</tr>';

                $('#selectedPlayers').append(html);

                calculateFee();

            });

            $(document).on('click', '.remove-player', function () {

                $(this).closest('tr').remove();

                calculateFee();

            });

            $('#total_fees').on('keyup change', function () {

                calculateFee();

            });

            calculateFee();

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

                $(this).find('.actual_fee')
                    .html(perPlayer);

                $(this).find('.actual_fee_input')
                    .val(perPlayer);

            });
        }

    </script>

@endsection