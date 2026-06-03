@extends('layouts.business')

@section('title', 'Dashboard')

@section('content')
<style>
    .stat-card {
        border-radius: 10px;
        padding: 1px;
        color: #fff;
        transition: all 0.3s ease-in-out;
    }
    .stat-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 8px 20px rgba(0,0,0,0.15);
    }
    .stat-icon {
        font-size: 2.5rem;
        opacity: 0.9;
    }
    .stat-change {
        font-size: 0.9rem;
        margin-top: 5px;
    }
    .bg-gradient-blue {
       background: rgb(93, 135, 255, 0.1);
    }
    .bg-gradient-green {
        background: rgb(93, 135, 255, 0.1);
    }
    .bg-gradient-orange {
       background: rgb(93, 135, 255, 0.1);
    }
    .bg-gradient-red {
       background: rgb(93, 135, 255, 0.1);
    }
</style>
<div class="card"> 
<div class="card-body"> 
<h4 class="card-title">Welcome, {{ Auth::user()->name }}!</h4> 
<p class="mb-0">This is your business dashboard.</p> 
</div> 
</div>
<div class="row g-4">
    <!-- Total Visitors -->
    <div class="col-md-3">
        <div class="stat-card bg-gradient-blue text-center" >
            <i class="bi bi-people-fill stat-icon"></i>
            <h5 class="mt-2">Total Visitors</h5>
            <h3 class="fw-bold">{{ $totalVisitors }}</h3>
            <p class="stat-change text-dark">
                <i class="bi bi-arrow-up"></i> 3.48% Since last month
            </p>
        </div>
    </div>

    <!-- Today Visitors -->
    <div class="col-md-3">
        <div class="stat-card bg-gradient-green text-center">
            <i class="bi bi-person-check-fill stat-icon"></i>
            <h5 class="mt-2">Today Visitors</h5>
            <h3 class="fw-bold">{{ $todayVisitors }}</h3>
            <p class="stat-change text-dark">
                <i class="bi bi-arrow-down"></i> 2.1% Since yesterday
            </p>
        </div>
    </div>

    <!-- This Week Visitors -->
    <div class="col-md-3">
        <div class="stat-card bg-gradient-orange text-center">
            <i class="bi bi-calendar-week-fill stat-icon"></i>
            <h5 class="mt-2">This Week Visitors</h5>
            <h3 class="fw-bold">{{ $weekVisitors }}</h3>
            <p class="stat-change text-dark" >
                <i class="bi bi-arrow-up"></i> 5.2% Since last week
            </p>
        </div>
    </div>

    <!-- This Month Visitors -->
    <div class="col-md-3">
        <div class="stat-card bg-gradient-red text-center">
            <i class="bi bi-calendar-month-fill stat-icon"></i>
            <h5 class="mt-2">This Month Visitors</h5>
            <h3 class="fw-bold">{{ $monthVisitors }}</h3>
            <p class="stat-change text-dark">
                <i class="bi bi-arrow-up"></i> 8.6% Since last month
            </p>
        </div>
    </div>
</div>

<div class="row g-4 mt-4 mb-4">
    <!-- Total Bookings -->
    <div class="col-md-3">
        <div class="stat-card bg-gradient-blue text-center">
            <i class="bi bi-bookmark-check-fill stat-icon"></i>
            <h4 class="mt-2">Total Bookings</h4>
            <h2 class="fw-bold">{{ $totalBookings }}</h2>
            <p class="stat-change text-dark">
                <i class="bi bi-arrow-up"></i> 4.2% Since last month
            </p>
        </div>
    </div>
      <div class="col-md-3">
        <div class="stat-card bg-gradient-green text-center">
            <i class="bi bi-calendar-check-fill stat-icon"></i>
            <h4 class="mt-2">Today Bookings</h4>
            <h2 class="fw-bold">{{ $todayBookings }}</h2>
            <p class="stat-change text-dark" >
                <i class="bi bi-arrow-down"></i> 1.1% Since yesterday
            </p>
        </div>
    </div>

    <!-- Today Bookings -->
    <div class="col-md-3">
        <div class="stat-card bg-gradient-green text-center">
            <i class="bi bi-calendar-check-fill stat-icon"></i>
            <h4 class="mt-2">Week Bookings</h4>
            <h2 class="fw-bold">{{ $weekBookings }}</h2>
            <p class="stat-change text-dark" >
                <i class="bi bi-arrow-down"></i> 1.1% Since yesterday
            </p>
        </div>
    </div>
      <div class="col-md-3">
        <div class="stat-card bg-gradient-green text-center">
            <i class="bi bi-calendar-check-fill stat-icon"></i>
            <h4 class="mt-2">Month Bookings</h4>
            <h2 class="fw-bold">{{ $monthBookings }}</h2>
            <p class="stat-change text-dark" >
                <i class="bi bi-arrow-down"></i> 1.1% Since yesterday
            </p>
        </div>
    </div>
</div>

</div>
</div>

<script src="https://cdn.jsdelivr.net/npm/apexcharts"></script>
<script>
    // Yearly Breakup Donut Chart
    var breakupOptions = {
        series: [38, 40, 25], // dynamic bhi kar sakte ho
        labels: ['2022', '2021', '2020'],
        chart: {
            type: 'donut',
            height: 150
        },
        colors: ['#5D87FF', '#ECF2FF', '#F9F9FD'],
        legend: {
            show: false
        },
        dataLabels: {
            enabled: false
        },
        stroke: {
            width: 0
        }
    };

    var breakupChart = new ApexCharts(document.querySelector("#breakup"), breakupOptions);
    breakupChart.render();


    // Monthly Earnings Area Chart
    var earningOptions = {
        series: [{
            name: 'Earnings',
            data: [10, 41, 35, 51, 49, 62, 69]
        }],
        chart: {
            type: 'area',
            height: 80,
            sparkline: {
                enabled: true
            }
        },
        stroke: {
            curve: 'smooth',
            width: 2
        },
        fill: {
            opacity: 0.1,
            type: 'solid'
        },
        colors: ['#49BEFF']
    };

    var earningChart = new ApexCharts(document.querySelector("#earning"), earningOptions);
    earningChart.render();
</script>


@endsection
