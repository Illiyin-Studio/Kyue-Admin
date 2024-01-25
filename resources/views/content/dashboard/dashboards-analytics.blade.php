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
<script type="text/javascript">
  $(document).ready(function(){
    var currentLevel = '{{ Session('level');}}';
  
    if (currentLevel == 3) {
        $('li.menu-header span.menu-header-text:contains("Admin")').parent().remove();
        $('li.menu-item a div:contains("Admin")').parent().parent().remove();
    }
  });

  let cardColor, headingColor, axisColor, shadeColor, borderColor;

  cardColor = config.colors.white;
  headingColor = config.colors.headingColor;
  axisColor = config.colors.axisColor;
  borderColor = config.colors.borderColor;

  // Total Revenue Report Chart - Bar Chart
  // --------------------------------------------------------------------

  const totalRevenueChartEl = document.querySelector('#totalRevenueChart'),
    totalRevenueChartOptions = {
      series: [{
        name: 'Booked',
        data: [0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0]
      }, ],
      chart: {
        height: 300,
        stacked: true,
        type: 'bar',
        toolbar: {
          show: false
        }
      },
      plotOptions: {
        bar: {
          horizontal: false,
          columnWidth: '33%',
          borderRadius: 12,
          startingShape: 'rounded',
          endingShape: 'rounded',
          colors: {
            ranges: [{
              from: 0,
              to: 10000,
              color: '#4cc4ff' // Ganti dengan warna yang diinginkan
            }, {
              from: 51,
              to: 10000,
              color: '#4cc4ff' // Ganti dengan warna yang diinginkan
            }]
          }
        }
      },
      colors: [config.colors.primary, config.colors.info],
      dataLabels: {
        enabled: true
      },
      stroke: {
        curve: 'smooth',
        width: 3,
        lineCap: 'round',
        colors: [cardColor]
      },
      legend: {
        show: true,
        horizontalAlign: 'left',
        position: 'top',
        markers: {
          height: 8,
          width: 8,
          radius: 12,
          offsetX: -3
        },
        labels: {
          colors: axisColor
        },
        itemMargin: {
          horizontal: 10
        }
      },
      grid: {
        borderColor: borderColor,
        padding: {
          top: 0,
          bottom: -8,
          left: 20,
          right: 20
        }
      },
      xaxis: {
        categories: ['January', 'February', 'March', 'April', 'May', 'June', 'July', 'August', 'September', 'October', 'November', 'December'],
        labels: {
          style: {
            fontSize: '12px',
            colors: axisColor
          }
        },
        axisTicks: {
          show: false
        },
        axisBorder: {
          show: false
        }
      },
      responsive: [{
          breakpoint: 1700,
          options: {
            plotOptions: {
              bar: {
                borderRadius: 10,
                columnWidth: '40%'
              }
            }
          }
        },
        {
          breakpoint: 1580,
          options: {
            plotOptions: {
              bar: {
                borderRadius: 10,
                columnWidth: '35%'
              }
            }
          }
        },
        {
          breakpoint: 1440,
          options: {
            plotOptions: {
              bar: {
                borderRadius: 10,
                columnWidth: '42%'
              }
            }
          }
        },
        {
          breakpoint: 1300,
          options: {
            plotOptions: {
              bar: {
                borderRadius: 10,
                columnWidth: '48%'
              }
            }
          }
        },
        {
          breakpoint: 1200,
          options: {
            plotOptions: {
              bar: {
                borderRadius: 10,
                columnWidth: '40%'
              }
            }
          }
        },
        {
          breakpoint: 1040,
          options: {
            plotOptions: {
              bar: {
                borderRadius: 11,
                columnWidth: '48%'
              }
            }
          }
        },
        {
          breakpoint: 991,
          options: {
            plotOptions: {
              bar: {
                borderRadius: 10,
                columnWidth: '30%'
              }
            }
          }
        },
        {
          breakpoint: 840,
          options: {
            plotOptions: {
              bar: {
                borderRadius: 10,
                columnWidth: '35%'
              }
            }
          }
        },
        {
          breakpoint: 768,
          options: {
            plotOptions: {
              bar: {
                borderRadius: 10,
                columnWidth: '28%'
              }
            }
          }
        },
        {
          breakpoint: 640,
          options: {
            plotOptions: {
              bar: {
                borderRadius: 10,
                columnWidth: '32%'
              }
            }
          }
        },
        {
          breakpoint: 576,
          options: {
            plotOptions: {
              bar: {
                borderRadius: 10,
                columnWidth: '37%'
              }
            }
          }
        },
        {
          breakpoint: 480,
          options: {
            plotOptions: {
              bar: {
                borderRadius: 10,
                columnWidth: '45%'
              }
            }
          }
        },
        {
          breakpoint: 420,
          options: {
            plotOptions: {
              bar: {
                borderRadius: 10,
                columnWidth: '52%'
              }
            }
          }
        },
        {
          breakpoint: 380,
          options: {
            plotOptions: {
              bar: {
                borderRadius: 10,
                columnWidth: '60%'
              }
            }
          }
        }
      ],
      states: {
        hover: {
          filter: {
            type: 'none'
          }
        },
        active: {
          filter: {
            type: 'none'
          }
        }
      }
    };
  const totalRevenueChart = new ApexCharts(totalRevenueChartEl, totalRevenueChartOptions);
  if (typeof totalRevenueChartEl !== undefined && totalRevenueChartEl !== null) {
    totalRevenueChart.render();
    const formdata = new FormData();
    const currentYear = new Date().getFullYear();
    formdata.append('bookingYear', currentYear);
    $.ajax({
      type: 'POST',
      url: '/yearly-booking',
      data: formdata,
      processData: false,
      contentType: false,
      headers: {
        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
      },
      success: function(response) {
        var updatedData = Object.values(response.data);
        totalRevenueChart.updateSeries([{
          data: updatedData
        }]);
      },
      error: function(xhr) {
        console.log(xhr);
      }
    });
  }

  // Income Chart - Area chart
  // --------------------------------------------------------------------
  const incomeChartEl = document.querySelector("#incomeChart"),
    incomeChartConfig = {
      series: [
        {
          name: "Total Revenue",
          data: [0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0],
        },
      ],
      chart: {
        height: 215,
        parentHeightOffset: 0,
        parentWidthOffset: 0,
        toolbar: {
          show: false,
        },
        type: "area",
      },
      dataLabels: {
        enabled: false,
      },
      stroke: {
        width: 2,
        curve: "smooth",
        colors: ["#66c1ee"], // Ganti dengan warna yang diinginkan
      },
      legend: {
        show: false,
      },
      colors: [config.colors.primary],
      fill: {
        type: "gradient",
        gradient: {
          shade: shadeColor,
          shadeIntensity: 0.6,
          opacityFrom: 0.5,
          opacityTo: 0.25,
          stops: [0, 95, 100],
        },
        colors: ["#66c1ee"], // Ganti dengan warna yang diinginkan
      },
      grid: {
        borderColor: borderColor,
        strokeDashArray: 3,
        padding: {
          top: -20,
          bottom: -8,
          left: -10,
          right: 8,
        },
      },
      xaxis: {
        categories: ['January', 'February', 'March', 'April', 'May', 'June', 'July', 'August', 'September', 'October', 'November', 'December'],
        axisBorder: {
          show: true,
        },
        axisTicks: {
          show: true,
        },
        labels: {
          show: true,
          style: {
            fontSize: "10px",
            colors: axisColor,
          },
        },
      },
      yaxis: {
        labels: {
          style: {
            colors: "#000000",
            fontSize: "12px",
          },
          show: true,
        },
        min: 0,
        // max: 50,
        tickAmount: 5,
        stepSize: 50,
        ticks: {
          stepSize: 50
        }
      },
    };
  if (typeof incomeChartEl !== undefined && incomeChartEl !== null) {
    const incomeChart = new ApexCharts(incomeChartEl, incomeChartConfig);
    incomeChart.render();

    var DataRevenueThisYear = Object.values(@json($revenue->booking_list));
    console.log(DataRevenueThisYear);
    incomeChart.updateSeries([{
      data: DataRevenueThisYear
    }]);
  }

  // User Chart Registered - Area chart
  // --------------------------------------------------------------------
  const userChartEl = document.querySelector("#userChart"),
    userChartConfig = {
      series: [
        {
          name: "Chart Registered",
          data: [0, 0, 0, 0, 0, 0, 0],
        },
      ],
      chart: {
        height: 215,
        parentHeightOffset: 0,
        parentWidthOffset: 0,
        toolbar: {
          show: false,
        },
        type: "area",
      },
      dataLabels: {
        enabled: false,
      },
      stroke: {
        width: 2,
        curve: "smooth",
        colors: ["#66c1ee"], // Ganti dengan warna yang diinginkan
      },
      legend: {
        show: false,
      },
      markers: {
        size: 6,
        colors: "transparent",
        strokeColors: "transparent",
        strokeWidth: 4,
        discrete: [
          {
            fillColor: config.colors.white,
            seriesIndex: 0,
            dataPointIndex: 7,
            strokeColor: config.colors.primary,
            strokeWidth: 2,
            size: 6,
            radius: 8,
          },
        ],
        hover: {
          size: 7,
        },
      },
      colors: [config.colors.primary],
      fill: {
        type: "gradient",
        gradient: {
          shade: shadeColor,
          shadeIntensity: 0.6,
          opacityFrom: 0.5,
          opacityTo: 0.25,
          stops: [0, 95, 100],
        },
        colors: ["#66c1ee"],
      },
      grid: {
        borderColor: borderColor,
        strokeDashArray: 3,
        padding: {
          top: -20,
          bottom: -8,
          left: -10,
          right: 8,
        },
      },
      xaxis: {
        categories: [
          "Monday",
          "Tuesday",
          "Wednesday",
          "Thursday",
          "Friday",
          "Saturday",
          "Sunday",
        ],
        axisBorder: {
          show: true,
        },
        axisTicks: {
          show: true,
        },
        labels: {
          show: true,
          style: {
            fontSize: "10px",
            colors: axisColor,
          },
        },
      },
      yaxis: {
        labels: {
          style: {
            colors: "#000000",
            fontSize: "12px",
          },
          show: true,
        },
        min: 0,
        max: 100,
        tickAmount: 4,
      },
    };
  if (typeof userChartEl !== undefined && userChartEl !== null) {
    const registeredChart = new ApexCharts(userChartEl, userChartConfig);
    registeredChart.render();

    
    // var updatedDataRegistered = @json($registered->weekly);
    var DataRegistered = Object.values(@json($registered->weekly));
    var updatedDataRegistered = DataRegistered.map(function(data) {
        return data.total;
    });
    registeredChart.updateSeries([{
      data: updatedDataRegistered
    }]);
  }

  // User Chart Loggin - Area chart
  // --------------------------------------------------------------------
  const loginChartEl = document.querySelector("#loginChart"),
    loginChartConfig = {
      series: [
        {
          name: "Chart Logged In",
          data: [0, 0, 0, 0, 0, 0, 0],
        },
      ],
      chart: {
        height: 215,
        parentHeightOffset: 0,
        parentWidthOffset: 0,
        toolbar: {
          show: false,
        },
        type: "area",
      },
      dataLabels: {
        enabled: false,
      },
      stroke: {
        width: 2,
        curve: "smooth",
        colors: ["#66c1ee"], // Ganti dengan warna yang diinginkan
      },
      legend: {
        show: false,
      },
      markers: {
        size: 6,
        colors: "transparent",
        strokeColors: "transparent",
        strokeWidth: 4,
        discrete: [
          {
            fillColor: config.colors.white,
            seriesIndex: 0,
            dataPointIndex: 7,
            strokeColor: config.colors.primary,
            strokeWidth: 2,
            size: 6,
            radius: 8,
          },
        ],
        hover: {
          size: 7,
        },
      },
      colors: [config.colors.primary],
      fill: {
        type: "gradient",
        gradient: {
          shade: shadeColor,
          shadeIntensity: 0.6,
          opacityFrom: 0.5,
          opacityTo: 0.25,
          stops: [0, 95, 100],
        },
        colors: ["#66c1ee"],
      },
      grid: {
        borderColor: borderColor,
        strokeDashArray: 3,
        padding: {
          top: -20,
          bottom: -8,
          left: -10,
          right: 8,
        },
      },
      xaxis: {
        categories: [
          "Monday",
          "Tuesday",
          "Wednesday",
          "Thursday",
          "Friday",
          "Saturday",
          "Sunday",
        ],
        axisBorder: {
          show: true,
        },
        axisTicks: {
          show: true,
        },
        labels: {
          show: true,
          style: {
            fontSize: "10px",
            colors: axisColor,
          },
        },
      },
      yaxis: {
        labels: {
          style: {
            colors: "#000000",
            fontSize: "12px",
          },
          show: true,
        },
        min: 0,
        max: 100,
        tickAmount: 4,
      },
    };
  if (typeof loginChartEl !== undefined && loginChartEl !== null) {
    const loggedInChart = new ApexCharts(loginChartEl, loginChartConfig);
    loggedInChart.render();

    
    // var updatedDataRegistered = @json($registered->weekly);
    var DataLoggedIn = Object.values(@json($loggedin->weekly));
    var updatedDataLoggedIn = DataLoggedIn.map(function(data) {
      return data.total;
      // console.log(@json($loggedin->weekly))
    });
    loggedInChart.updateSeries([{
      data: updatedDataLoggedIn
    }]);
  }

  // User Chart Non Active - Area chart
  // --------------------------------------------------------------------
  const nonActiveChartEl = document.querySelector("#nonActiveChart"),
    nonActiveChartConfig = {
      series: [
        {
          name: "Chart Non Active",
          data: [0, 0, 0, 0, 0, 0, 0],
        },
      ],
      chart: {
        height: 215,
        parentHeightOffset: 0,
        parentWidthOffset: 0,
        toolbar: {
          show: false,
        },
        type: "area",
      },
      dataLabels: {
        enabled: false,
      },
      stroke: {
        width: 2,
        curve: "smooth",
        colors: ["#66c1ee"], // Ganti dengan warna yang diinginkan
      },
      legend: {
        show: false,
      },
      markers: {
        size: 6,
        colors: "transparent",
        strokeColors: "transparent",
        strokeWidth: 4,
        discrete: [
          {
            fillColor: config.colors.white,
            seriesIndex: 0,
            dataPointIndex: 7,
            strokeColor: config.colors.primary,
            strokeWidth: 2,
            size: 6,
            radius: 8,
          },
        ],
        hover: {
          size: 7,
        },
      },
      colors: [config.colors.primary],
      fill: {
        type: "gradient",
        gradient: {
          shade: shadeColor,
          shadeIntensity: 0.6,
          opacityFrom: 0.5,
          opacityTo: 0.25,
          stops: [0, 95, 100],
        },
        colors: ["#66c1ee"],
      },
      grid: {
        borderColor: borderColor,
        strokeDashArray: 3,
        padding: {
          top: -20,
          bottom: -8,
          left: -10,
          right: 8,
        },
      },
      xaxis: {
        categories: [
          "Monday",
          "Tuesday",
          "Wednesday",
          "Thursday",
          "Friday",
          "Saturday",
          "Sunday",
        ],
        axisBorder: {
          show: true,
        },
        axisTicks: {
          show: true,
        },
        labels: {
          show: true,
          style: {
            fontSize: "10px",
            colors: axisColor,
          },
        },
      },
      yaxis: {
        labels: {
          style: {
            colors: "#000000",
            fontSize: "12px",
          },
          show: true,
        },
        min: 0,
        max: 100,
        tickAmount: 4,
      },
    };
  if (typeof nonActiveChartEl !== undefined && nonActiveChartEl !== null) {
    const NonactiveChart = new ApexCharts(nonActiveChartEl, nonActiveChartConfig);
    NonactiveChart.render();

    
    // var updatedDataRegistered = @json($registered->weekly);
    var DataNonActive = Object.values(@json($nonactive->weekly));
    var updatedDataNonActive = DataNonActive.map(function(data) {
        return data.total;
    });
    NonactiveChart.updateSeries([{
      data: updatedDataNonActive
    }]);
  }

  // Year Filter
  const currentYear = new Date().getFullYear();
  const minYear = 2023;
  const optionsCount = currentYear - minYear + 1;
  $("#growthReportId").text(currentYear);
  for (let i = 0; i < optionsCount; i++) {
    const year = minYear + i;
    $('#growthReportIdDropdown').append(`<a class="dropdown-item" href="javascript:void(0);" onclick="changeOption(${year})">${year}</a>`);
  }

  function changeOption(year) {
    document.getElementById("growthReportId").textContent = year;
    $("#growthReportId").text(year);
    const formdata = new FormData();
    formdata.append('bookingYear', year);
    $.ajax({
      type: 'POST',
      url: '/yearly-booking',
      data: formdata,
      processData: false,
      contentType: false,
      headers: {
        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
      },
      success: function(response) {
        var updatedData = Object.values(response.data);
        totalRevenueChart.updateSeries([{
          data: updatedData
        }]);
      },
      error: function(xhr) {
        console.log(xhr);
      }
    });
  }
</script>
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
            </div>
            <span class="fw-semibold d-block mb-1">Booking</span>
            <h3 class="card-title mb-2">{{$summary->total_booking}}</h3>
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
            </div>
            <span>Revenue</span>
            <h3 class="card-title text-nowrap mb-1">${{$summary->total_revenue}}</h3>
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
            </div>
            <span>User</span>
            <h3 class="card-title text-nowrap mb-1">{{$summary->total_customer}}</h3>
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
                <button class="btn btn-sm btn-outline-primary dropdown-toggle" type="button" id="growthReportId" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false"></button>
                <div class="dropdown-menu dropdown-menu-end" aria-labelledby="growthReportId" id="growthReportIdDropdown">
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
                <small class="text-muted d-block">Total Revenue This Year</small>
                <div class="d-flex align-items-center">
                  <h6 class="mb-0 me-1">$ {{$revenue->total}}</h6>
                </div>
              </div>
            </div>
            <div id="incomeChart"></div>
            <div class="d-flex justify-content-center pt-4 gap-2">
              <div>
                <p class="mb-n1 mt-1">Revenue This Month</p>
                <small class="text-muted">${{$revenue->difference_value}} {{$revenue->difference_label}}</small>
              </div>
            </div>
          </div>
          <div class="tab-pane fade show" id="navs-tabs-withdraw" role="tabpanel">
            <div class="d-flex my-auto mx-auto dashboard-empty-chart">
              <h5 class="text-muted">Withdraw stats on development process</h5>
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
            <button type="button" class="nav-link" role="tab" data-bs-toggle="tab" data-bs-target="#userLoggedIn" aria-controls="userLoggedIn" aria-selected="true">Logged In</button>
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
                  <h6 class="mb-0 me-1">{{$registered->total_registered}}</h6>
                  <!-- <small class="text-success fw-semibold">
                    <i class='bx bx-chevron-up'></i>
                    14%
                  </small> -->
                </div>
              </div>
            </div>
            <div id="userChart"></div>
            <div class="d-flex justify-content-center pt-4 gap-2">
              <div>
                @if($registered->difference_label == 'more registered users than last week')
                <p class="mb-n1 mt-1">Increase This Week</p>
                @else
                <p class="mb-n1 mt-1">Decrease This Week</p>
                @endif
                <small class="text-muted">{{$registered->difference_value}} {{$registered->difference_label}}</small>
              </div>
            </div>
          </div>
          <div class="tab-pane fade show" id="userLoggedIn" role="tabpanel">
            <div class="d-flex gap-3 p-4 pt-3">
              <div class="avatar-wrap">
                <div class="avatar avatar-icon flex-shrink-0">
                  <img src="{{asset('assets/img/icons/unicons/users.svg')}}" alt="chart success" class="rounded">
                </div>
              </div>
              <div>
                <small class="text-muted d-block">Total Users Logged In</small>
                <div class="d-flex align-items-center">
                  <h6 class="mb-0 me-1">{{$loggedin->total_loggedin}}</h6>
                  <!-- <small class="text-success fw-semibold">
                    <i class='bx bx-chevron-up'></i>
                    14%
                  </small> -->
                </div>
              </div>
            </div>
            <div id="loginChart"></div>
            <div class="d-flex justify-content-center pt-4 gap-2">
              <div class="flex-shrink-0">
                <div id="loggingIncreaseOfWeek"></div>
              </div>
              <div>
              @if($loggedin->difference_label == 'more logged in than last week')
                <p class="mb-n1 mt-1">Increase This Week</p>
                @else
                <p class="mb-n1 mt-1">Decrease This Week</p>
                @endif
                <small class="text-muted">{{$loggedin->difference_value}} {{$loggedin->difference_label}}</small>
              </div>
            </div>
          </div>
          <div class="tab-pane fade show" id="userNonActive" role="tabpanel">
            <div class="d-flex gap-3 p-4 pt-3">
              <div class="avatar-wrap">
                <div class="avatar avatar-icon flex-shrink-0">
                  <img src="{{asset('assets/img/icons/unicons/users.svg')}}" alt="chart success" class="rounded">
                </div>
              </div>
              <div>
                <small class="text-muted d-block">Total Users Non Active</small>
                <div class="d-flex align-items-center">
                  <h6 class="mb-0 me-1">{{$registered->total_registered}}</h6>
                  <!-- <small class="text-success fw-semibold">
                    <i class='bx bx-chevron-up'></i>
                    14%
                  </small> -->
                </div>
              </div>
            </div>
            <div id="nonActiveChart"></div>
            <div class="d-flex justify-content-center pt-4 gap-2">
              <div class="flex-shrink-0">
                <div id="nonActiveIncreaseOfWeek"></div>
              </div>
              <div>
                @if($nonactive->difference_label == 'more non active than last week')
                <p class="mb-n1 mt-1">Increase This Week</p>
                @else
                <p class="mb-n1 mt-1">Decrease This Week</p>
                @endif
                <small class="text-muted">{{$nonactive->difference_value}} {{$nonactive->difference_label}}</small>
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