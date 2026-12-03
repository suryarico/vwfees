@extends('admin.include.master')

@section('content')

    <style>
        .warrior-banner {

            background: linear-gradient(135deg,
                    #071A35,
                    #0B2242);

            border-radius: 15px;

            padding: 20px;

            display: flex;

            align-items: center;

            gap: 20px;

            margin-bottom: 25px;

            box-shadow: 0 4px 15px rgba(0, 0, 0, .25);

        }

        .quick-btn {

            margin-bottom: 15px;

            font-weight: 600;

            padding: 12px;

        }

        .quick-btn i {

            margin-right: 5px;

        }

        .dashboard-card {
            position: relative;
            border-radius: 12px;
            padding: 20px;
            color: #fff;
            min-height: 130px;
            margin-bottom: 20px;
            overflow: hidden;
            box-shadow: 0 2px 8px rgba(0, 0, 0, .12);
            transition: .3s;
        }

        .dashboard-card:hover {
            transform: translateY(-4px);
        }

        .card-icon {
            position: absolute;
            right: 15px;
            bottom: 10px;
            font-size: 60px;
            opacity: .12;
        }

        .card-value {
            font-size: 30px;
            font-weight: 700;
        }

        .card-title {
            font-size: 15px;
        }

        .chart-container {
            position: relative;
            height: 350px;
        }

        .bg-blue {
            background: linear-gradient(135deg, #0B2242, #071A35);
        }

        .bg-green {
            background: linear-gradient(135deg, #C99A3C, #E0B45C);
            color: #0B2242 !important;
        }

        .bg-purple {
            background: linear-gradient(135deg, #163B69, #0B2242);
        }

        .bg-red {
            background: linear-gradient(135deg, #8B1E1E, #5C1111);
        }

        .bg-orange {
            background: linear-gradient(135deg, #D4A64A, #C99A3C);
            color: #0B2242 !important;
        }

        .bg-dark {
            background: linear-gradient(135deg, #1A1A1A, #0B2242);
        }


        @media(max-width:768px) {

            .card-value {
                font-size: 22px;
            }

            .card-icon {
                font-size: 45px;
            }

            .chart-container {
                height: 250px;
            }

        }

        .btn-warrior {

            background: #C99A3C;
            color: #0B2242 !important;

            font-weight: 600;
            border: none;
        }

        .btn-warrior:hover {

            background: #E0B45C;

        }
    </style>

    <div class="right_col" role="main">

        <div class="x_panel">

            {{-- <div class="x_title">

                <h2>

                    🏏 Victory Warriors Cricket Club

                </h2>

                <small>

                    Success In Our Soul, Honor In Our Heart

                </small>

                <div class="clearfix"></div>

            </div> --}}

            <div class="x_content">
                <div class="warrior-banner">

                    <img src="{{ asset('images/logo.jpg') }}" alt="Victory Warriors" style="
                                                     width:80px;
                                                     height:80px;
                                                     border-radius:50%;
                                                     background:#fff;
                                                     padding:5px;">

                    <div>

                        <h2 style="margin:0;color:#E0B45C;font-weight:700;">

                            Victory Warriors Cricket Club

                        </h2>

                        <h4 style="margin-top:5px;color:#fff;">

                            Success In Our Soul, Honor In Our Heart

                        </h4>

                        <small style="color:#ddd;">

                            Fees & Match Management System

                        </small>

                    </div>

                </div>
                {{-- Quick Actions --}}

                <div class="row">

                    <div class="col-lg-3 col-md-3 col-sm-6 col-xs-12">

                        <a href="{{ route('players') }}" class="btn btn-warrior btn-block quick-btn">

                            <i class="fa fa-users"></i>

                            Manage Players

                        </a>

                    </div>

                    <div class="col-lg-3 col-md-3 col-sm-6 col-xs-12">

                        <a href="{{ route('matches.index') }}" class="btn btn-warrior btn-block quick-btn">

                            <i class="fa fa-trophy"></i>

                            Manage Matches

                        </a>

                    </div>

                    <div class="col-lg-3 col-md-3 col-sm-6 col-xs-12">

                        <a href="{{ route('matches.pending') }}" class="btn btn-warrior btn-block quick-btn">

                            <i class="fa fa-money"></i>

                            Pending Fees

                        </a>

                    </div>

                    <div class="col-lg-3 col-md-3 col-sm-6 col-xs-12">

                        <a href="{{ route('player.report') }}" class="btn btn-warrior btn-block quick-btn">

                            <i class="fa fa-file"></i>

                            Player Ledger

                        </a>

                    </div>

                </div>

                <hr>

                {{-- Row 1 --}}

                <div class="row">

                    <div class="col-lg-3 col-md-3 col-sm-6 col-xs-12">

                        <div class="dashboard-card bg-blue">

                            <div class="card-icon">
                                <i class="fa fa-users"></i>
                            </div>

                            <div class="card-value">
                                {{ $totalPlayers }}
                            </div>

                            <div class="card-title">
                                Total Players
                            </div>

                        </div>

                    </div>

                    <div class="col-lg-3 col-md-3 col-sm-6 col-xs-12">

                        <div class="dashboard-card bg-green">

                            <div class="card-icon">
                                <i class="fa fa-trophy"></i>
                            </div>

                            <div class="card-value">
                                {{ $totalMatches }}
                            </div>

                            <div class="card-title">
                                Total Matches
                            </div>

                        </div>

                    </div>

                    <div class="col-lg-3 col-md-3 col-sm-6 col-xs-12">

                        <div class="dashboard-card bg-purple">

                            <div class="card-icon">
                                <i class="fa fa-inr"></i>
                            </div>

                            <div class="card-value">
                                ₹ {{ number_format($totalCollection) }}
                            </div>

                            <div class="card-title">
                                Total Collection
                            </div>

                        </div>

                    </div>

                    <div class="col-lg-3 col-md-3 col-sm-6 col-xs-12">

                        <div class="dashboard-card bg-red">

                            <div class="card-icon">
                                <i class="fa fa-exclamation-circle"></i>
                            </div>

                            <div class="card-value">
                                ₹ {{ number_format($totalPending) }}
                            </div>

                            <div class="card-title">
                                Total Pending Amount
                            </div>

                        </div>

                    </div>

                </div>

                {{-- Row 2 --}}

                <div class="row">

                    <div class="col-md-4 col-sm-6 col-xs-12">

                        <div class="dashboard-card bg-green">

                            <div class="card-icon">
                                <i class="fa fa-check-circle"></i>
                            </div>

                            <div class="card-value">
                                {{ $totalCompleted }}
                            </div>

                            <div class="card-title">
                                Completed Payments
                            </div>

                        </div>

                    </div>

                    <div class="col-md-4 col-sm-6 col-xs-12">

                        <div class="dashboard-card bg-orange">

                            <div class="card-icon">
                                <i class="fa fa-exchange"></i>
                            </div>

                            <div class="card-value">
                                {{ $totalPartial }}
                            </div>

                            <div class="card-title">
                                Partial Payments
                            </div>

                        </div>

                    </div>

                    <div class="col-md-4 col-sm-6 col-xs-12">

                        <div class="dashboard-card bg-dark">

                            <div class="card-icon">
                                <i class="fa fa-clock-o"></i>
                            </div>

                            <div class="card-value">
                                {{ $totalPendingPlayers }}
                            </div>

                            <div class="card-title">
                                Pending Payments
                            </div>

                        </div>

                    </div>

                </div>

                {{-- Charts --}}

                <div class="row">

                    <div class="col-lg-6 col-md-6 col-sm-12 col-xs-12">

                        <div class="x_panel">

                            <div class="x_title">

                                <h2>Payment Status</h2>

                                <div class="clearfix"></div>

                            </div>

                            <div class="x_content">

                                <div class="chart-container">

                                    <canvas id="paymentChart"></canvas>

                                </div>

                            </div>

                        </div>

                    </div>

                    <div class="col-lg-6 col-md-6 col-sm-12 col-xs-12">

                        <div class="x_panel">

                            <div class="x_title">

                                <h2>Collection vs Pending</h2>

                                <div class="clearfix"></div>

                            </div>

                            <div class="x_content">

                                <div class="chart-container">

                                    <canvas id="amountChart"></canvas>

                                </div>

                            </div>

                        </div>

                    </div>

                </div>

                <div class="row">

                    <div class="col-md-12">

                        <div class="alert alert-info text-center">

                            Total Players :
                            <strong>{{ $totalPlayers }}</strong>

                            |

                            Total Matches :
                            <strong>{{ $totalMatches }}</strong>

                            |

                            Collection :
                            <strong>₹{{ number_format($totalCollection) }}</strong>

                            |

                            Pending :
                            <strong>₹{{ number_format($totalPending) }}</strong>

                        </div>

                    </div>

                </div>

            </div>

        </div>

    </div>

    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <script>

        $(function () {

            const paymentCtx =
                document.getElementById('paymentChart');

            new Chart(paymentCtx, {

                type: 'doughnut',

                data: {

                    labels: [
                        'Completed',
                        'Partial',
                        'Pending'
                    ],

                    datasets: [{

                        data: [
                                                                                        {{ $totalCompleted }},
                                                                                        {{ $totalPartial }},
                            {{ $totalPendingPlayers }}
                        ],

                        backgroundColor: [
                            '#C99A3C',
                            '#163B69',
                            '#8B1E1E'
                        ]

                    }]

                },

                options: {

                    responsive: true,

                    maintainAspectRatio: false,

                    plugins: {

                        legend: {

                            position: 'bottom'

                        }

                    }

                }

            });

            const amountCtx =
                document.getElementById('amountChart');

            new Chart(amountCtx, {

                type: 'bar',

                data: {

                    labels: [
                        'Collection',
                        'Pending'
                    ],

                    datasets: [{

                        data: [
                                                            {{ $totalCollection }},
                            {{ $totalPending }}
                        ],

                        backgroundColor: [
                            '#0B2242',
                            '#C99A3C'
                        ]

                    }]

                },

                options: {

                    responsive: true,

                    maintainAspectRatio: false,

                    plugins: {

                        legend: {

                            display: false

                        }

                    },

                    scales: {

                        y: {

                            beginAtZero: true

                        }

                    }

                }

            });

        });

    </script>

@endsection