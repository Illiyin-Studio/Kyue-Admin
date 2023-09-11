@extends('layouts/contentNavbarLayout')

@section('title', 'Dashboard - Analytics')

@section('vendor-style')
<link rel="stylesheet" href="{{asset('assets/vendor/libs/apex-charts/apex-charts.css')}}">
<link rel="stylesheet" href="{{asset('assets/vendor/css/pages/page-dashboard.css')}}">
@endsection

@section('vendor-script')
<script src="{{asset('assets/vendor/libs/apex-charts/apexcharts.js')}}"></script>
@endsection

@section('page-script')
<script src="{{asset('assets/js/dashboards-analytics.js')}}"></script>
@endsection

@section('content')
<div class="row">
  <!-- Card top -->
  <div class="col-lg-12 col-md-12 order-1 flex-sm-wrap">
    <div class="row">
      <div class="col-lg-4 col-md-6 col-sm-6 mb-4">
        <div class="card card-summary">
          <div class="card-body">
            <div class="card-title d-flex align-items-start justify-content-between">
            <div class="avatar-wrap">
              <div class="avatar avatar-icon flex-shrink-0">
                <img src="{{asset('assets/img/icons/unicons/calendar.svg')}}" alt="chart success" class="rounded">
              </div>
            </div> 
              <div class="dropdown">
                <button class="btn p-0" type="button" id="cardOpt3" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                  <i class="bx bx-dots-vertical-rounded"></i>
                </button>
                <div class="dropdown-menu dropdown-menu-end" aria-labelledby="cardOpt3">
                  <a class="dropdown-item" href="/booking">View Detail</a>                  
                </div>
              </div>
            </div>
            <span class="fw-semibold d-block mb-1">Booking</span>
            <h3 class="card-title mb-2">700</h3>
            <small class="text-success fw-semibold"><i class='bx bx-up-arrow-alt'></i> +72.80%</small>
          </div>
        </div>
      </div>
      <div class="col-lg-4 col-md-6 col-sm-6 mb-4">
        <div class="card card-summary">
          <div class="card-body">
            <div class="card-title d-flex align-items-start justify-content-between">
              <div class="avatar-wrap">
                <div class="avatar avatar-icon flex-shrink-0">
                  <img src="{{asset('assets/img/icons/unicons/dollar-outline.svg')}}" alt="chart success" class="rounded">
                </div>
              </div> 
              <div class="dropdown">
                <button class="btn p-0" type="button" id="cardOpt6" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                  <i class="bx bx-dots-vertical-rounded"></i>
                </button>
                <div class="dropdown-menu dropdown-menu-end" aria-labelledby="cardOpt6">
                  <a class="dropdown-item" href="/revenue">View Detail</a>                  
                </div>
              </div>
            </div>
            <span>Revenue</span>
            <h3 class="card-title text-nowrap mb-1">$4,679</h3>
            <small class="text-success fw-semibold"><i class='bx bx-up-arrow-alt'></i> +28.42%</small>
          </div>
        </div>
      </div>
      <div class="col-lg-4 col-md-12 col-sm-12 mb-4">
        <div class="card card-summary">
          <div class="card-body">
            <div class="card-title d-flex align-items-start justify-content-between">
              <div class="avatar-wrap">
                <div class="avatar avatar-icon flex-shrink-0">
                  <img src="{{asset('assets/img/icons/unicons/users.svg')}}" alt="chart success" class="rounded">
                </div>
              </div> 
              <div class="dropdown">
                <button class="btn p-0" type="button" id="cardOpt6" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                  <i class="bx bx-dots-vertical-rounded"></i>
                </button>
                <div class="dropdown-menu dropdown-menu-end" aria-labelledby="cardOpt6">
                  <a class="dropdown-item" href="/user">View Detail</a>                  
                </div>
              </div>
            </div>
            <span>User</span>
            <h3 class="card-title text-nowrap mb-1">50</h3>
            <small class="text-success fw-semibold"><i class='bx bx-up-arrow-alt'></i> +28.42%</small>
          </div>
        </div>
      </div>
    </div>
  </div>
  <!-- Total Booking -->
  <div class="col-12 col-lg-12 order-2 order-md-3 order-lg-2 mb-4">
    <div class="card">
      <div class="row row-bordered g-0">
        <div class="col-lg-12 col-md-12">
          <div class="d-flex align-items-center justify-content-between">
            <h5 class="card-header m-0 me-2 pb-3">Total Booking</h5>
            <div class="text-center">
              <div class="dropdown p-3">
                <button class="btn btn-sm btn-outline-primary dropdown-toggle" type="button" id="growthReportId" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                  2022
                </button>
                <div class="dropdown-menu dropdown-menu-end" aria-labelledby="growthReportId">
                  <a class="dropdown-item" href="javascript:void(0);">2021</a>
                  <a class="dropdown-item" href="javascript:void(0);">2020</a>
                  <a class="dropdown-item" href="javascript:void(0);">2019</a>
                </div>
              </div>
            </div>
          </div>
          <div id="totalRevenueChart" class="px-2"></div>
        </div>
      </div>
    </div>
  </div>
</div>
<div class="row dashboard">
  <!-- Expense Overview -->
  <div class="col-md-12 col-lg-12 order-1 mb-4">
    <div class="card h-100">
      <div class="card-header">
        <ul class="nav nav-pills dashboard-nav-pills" role="tablist">
          <li class="nav-item dashboard-nav-item">
            <button type="button" class="nav-link active" role="tab" data-bs-toggle="tab" data-bs-target="#navs-tabs-revenue" aria-controls="navs-tabs-revenue" aria-selected="true">Revenue</button>
          </li>
          <li class="nav-item dashboard-nav-item">
            <button type="button" class="nav-link" role="tab" data-bs-toggle="tab" data-bs-target="#navs-tabs-withdraw" aria-controls="navs-tabs-withdraw" aria-selected="true">Withdraw</button>
          </li>
        </ul>
      </div>
      <div class="card-body px-0">
        <div class="tab-content p-0">
          <div class="tab-pane fade show active" id="navs-tabs-revenue" role="tabpanel">
            <div class="d-flex gap-3 p-4 pt-3">
              <div class="avatar-wrap">
                <div class="avatar avatar-icon flex-shrink-0">
                  <img src="{{asset('assets/img/icons/unicons/dollar-outline.svg')}}" alt="chart success" class="rounded">
                </div>
              </div> 
              <div>
                <small class="text-muted d-block">Total Revenue</small>
                <div class="d-flex align-items-center">
                  <h6 class="mb-0 me-1">$459.10</h6>
                  <small class="text-success fw-semibold">
                    <i class='bx bx-chevron-up'></i>
                    42.9%
                  </small>
                </div>
              </div>
            </div>
            <div id="incomeChart"></div>
            <div class="d-flex justify-content-center pt-4 gap-2">
              <div class="flex-shrink-0">
                <div id="expensesOfWeek"></div>
              </div>
              <div>
                <p class="mb-n1 mt-1">Revenue This Week</p>
                <small class="text-muted">$39 less than last week</small>
              </div>
            </div>
          </div>
          <div class="tab-pane fade show" id="navs-tabs-withdraw" role="tabpanel">
            <div class="d-flex gap-3 p-4 pt-3">
              <div class="avatar-wrap">
                <div class="avatar avatar-icon flex-shrink-0">
                  <img src="{{asset('assets/img/icons/unicons/dollar-outline.svg')}}" alt="chart success" class="rounded">
                </div>
              </div> 
              <div>
                <small class="text-muted d-block">Total Withdraw</small>
                <div class="d-flex align-items-center">
                  <h6 class="mb-0 me-1">$233.60</h6>
                  <small class="text-success fw-semibold">
                    <i class='bx bx-chevron-up'></i>
                    42.9%
                  </small>
                </div>
              </div>
            </div>
            <div id="increaseOfWeek"></div>
            <div class="d-flex justify-content-center pt-4 gap-2">
              <div class="flex-shrink-0">
                <div id="increaseOfWeek"></div>
              </div>
              <div>
                <p class="mb-n1 mt-1">Withdraw This Week</p>
                <small class="text-muted">$12 less than last week</small>
              </div>
            </div>
          </div>          
        </div>
      </div>
    </div>
  </div>
  <!-- Expense Overview -->

</div>

<!-- User -->
<div class="row">
  <!-- User Overview -->
  <div class="col-md-12 col-lg-12 order-1 mb-4">
    <div class="card h-100">
      <div class="card-header">
        <ul class="nav nav-pills" role="tablist">
          <li class="nav-item">
            <button type="button" class="nav-link active" role="tab" data-bs-toggle="tab" data-bs-target="#userRegistered" aria-controls="userRegistered" aria-selected="true">Registered</button>
          </li>
          <li class="nav-item">
            <button type="button" class="nav-link" role="tab" data-bs-toggle="tab" data-bs-target="#userLoggedIn" aria-controls="userLoggedIn" aria-selected="true" >Logged In</button>
          </li>
          <li class="nav-item">
            <button type="button" class="nav-link" role="tab" data-bs-toggle="tab" data-bs-target="#userNonActive" aria-controls="userNonActive" aria-selected="true">Non Active</button>
          </li>
        </ul>
      </div>
      <div class="card-body px-0">
        <div class="tab-content p-0">
          <div class="tab-pane fade show active" id="userRegistered" role="tabpanel">
            <div class="d-flex gap-3 p-4 pt-3">
              <div class="avatar-wrap">
                <div class="avatar avatar-icon flex-shrink-0">
                  <img src="{{asset('assets/img/icons/unicons/users.svg')}}" alt="chart success" class="rounded">
                </div>
              </div>
              <div>
                <small class="text-muted d-block">Total Users</small>
                <div class="d-flex align-items-center">
                  <h6 class="mb-0 me-1">456</h6>
                  <small class="text-success fw-semibold">
                    <i class='bx bx-chevron-up'></i>
                    14%
                  </small>
                </div>
              </div>
            </div>
            <div id="userChart"></div>
            <div class="d-flex justify-content-center pt-4 gap-2">
              <div class="flex-shrink-0">
                <div id="increaseOfWeek"></div>
              </div>
              <div>
                <p class="mb-n1 mt-1">Increase This Week</p>
                <small class="text-muted">100+ User registered this last week</small>
              </div>
            </div>
          </div>
          <div class="tab-pane fade show" id="userLoggedIn" role="tabpanel">
            <div class="flex-shriink-0">
              <div id="incomeChart"></div>
            </div>
            <div class="d-flex justify-content-center pt-4 gap-2">
              <div>
                <p class="mb-n1 mt-1">User Logged in</p>
                <small class="text-muted">Expenses Tabs 2</small>
              </div>
            </div>
          </div>
          <div class="tab-pane fade show" id="userNonActive" role="tabpanel">
            <div class="flex-shrink-0">
              <div id="incomeChart"></div>
            </div>
            <div class="d-flex justify-content-center pt-4 gap-2">
              <div>
                <p class="mb-n1 mt-1">User Non Active</p>
                <small class="text-muted">Profit Tabs 3</small>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
  <!-- User Overview -->

</div>
@endsection
