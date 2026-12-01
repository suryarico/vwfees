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

                                    <div class="container-fluid">

                                        <div class="row">

                                            <div class="col-sm-4">

                                                <a href="{{ route('matches.add') }}">

                                                    <button class="buttonplay">

                                                        <i class="fa fa-plus icon-white"></i>

                                                        Add Match

                                                    </button>

                                                </a>

                                            </div>

                                            <div class="col-sm-3">

                                                <a href="{{ route('matches.pending') }}">

                                                    <button class="btn btn-danger">

                                                        <i class="fa fa-money"></i>

                                                        Pending Fees

                                                    </button>

                                                </a>

                                            </div>

                                        </div>

                                    </div>

                                    <div class="clearfix"></div>

                                </div>

                                @if(Session::has('success'))

                                    <div class="alert alert-success">

                                        {{ Session::get('success') }}

                                    </div>

                                @endif

                                @if(Session::has('update'))

                                    <div class="alert alert-warning">

                                        {{ Session::get('update') }}

                                    </div>

                                @endif

                                @if(Session::has('error'))

                                    <div class="alert alert-danger">

                                        {{ Session::get('error') }}

                                    </div>

                                @endif

                                <div class="row" style="margin-bottom:15px;">

                                    <div class="col-md-3">

                                        <div class="alert alert-success">

                                            <strong>Total Collection</strong>

                                            <br>

                                            ₹ {{ number_format($totalCollection, 2) }}

                                        </div>

                                    </div>

                                    <div class="col-md-3">

                                        <div class="alert alert-danger">

                                            <strong>Total Pending</strong>

                                            <br>

                                            ₹ {{ number_format($totalPending, 2) }}

                                        </div>

                                    </div>

                                </div>

                                <table id="datatable" class="table table-striped table-bordered">

                                    <thead>

                                        <tr>

                                            <th>Sr No.</th>

                                            <th>Match Name</th>

                                            <th>Date</th>

                                            <th>Ball Type</th>

                                            <th>Overs</th>

                                            <th>Total Fees</th>

                                            <th>Action</th>

                                        </tr>

                                    </thead>

                                    <tbody>

                                        @php $sno = 1; @endphp

                                        @foreach($matches as $match)

                                            <tr>

                                                <td>{{ $sno++ }}</td>

                                                <td>{{ $match->match_name }}</td>

                                                <td>{{ date('l, d-m-Y h:i A', strtotime($match->match_date)) }}</td>

                                                <td>{{ $match->ball_type }}</td>

                                                <td>{{ $match->overs }}</td>

                                                <td>₹ {{ $match->total_fees }}</td>

                                                <td>

                                                    <div class="btn-group" style="padding:10px;">

                                                        <a href="{{ route('matches.show', $match->id) }}">

                                                            <i class="fa fa-eye text-info" style="padding:5px">
                                                            </i>

                                                        </a>

                                                        <a href="{{ route('matches.edit', $match->id) }}">

                                                            <i class="fa fa-edit" style="padding:5px">
                                                            </i>

                                                        </a>

                                                        <a href="{{ route('matches.delete', $match->id) }}"
                                                            onclick="return confirm('Are you sure to delete this match ?')">

                                                            <i class="fa fa-trash" style="color:#b91010;padding:5px">
                                                            </i>

                                                        </a>

                                                    </div>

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

    </div>

    <script>

        $(document).ready(function () {

            $('#datatable').DataTable();

        });

    </script>

@endsection