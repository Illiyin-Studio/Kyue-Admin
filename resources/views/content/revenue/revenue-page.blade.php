@extends('layouts/contentNavbarLayout')

@section('title', 'User Data List')

@section('vendor-style')
<link href="{{ asset('assets/vendor/libs/DataTables/datatables.css') }}" rel="stylesheet">
<link rel="stylesheet" href="{{asset('assets/vendor/css/pages/page-bookings.css')}}">
@endsection

@section('vendor-script')
<script src="{{ asset('assets/vendor/libs/masonry/masonry.js') }}"></script>
<script src="{{ asset('assets/vendor/libs/DataTables/datatables.min.js') }}"></script>
<script>
    $(document).ready(() => {
        $('#userDataList').DataTable({
            pageLength: 5,
            lengthMenu: [
                [5, 10, 20, -1],
                [5, 10, 20, 'Show All']
            ]
        })
    })
</script>
@endsection

@section('content')
<div class="py-3 d-flex align-items-center justify-content-between">
    <h4 class="fw-bold ">
        <span class="text-muted fw-light">Revenue /</span> Data list
    </h4>
</div>
<!-- Card top -->
<div class="col-lg-12 col-md-6 order-1">
    <div class="row">
        <div class="col-lg-4 col-md-12 col-6 mb-4">
            <div class="card card-summary">
                <div class="card-body">
                    <div class="card-title d-flex align-items-start justify-content-between">
                        <div class="avatar-wrap">
                            <div class="avatar avatar-icon flex-shrink-0">
                                <img src="{{asset('assets/img/icons/unicons/bx-credit-card.svg')}}" alt="chart success" class="rounded">
                            </div>
                        </div>
                        <div class="dropdown">
                            <button class="btn p-0" type="button" id="cardOpt3" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                <i class="bx bx-dots-vertical-rounded"></i>
                            </button>
                            <div class="dropdown-menu dropdown-menu-end" aria-labelledby="cardOpt3">
                                <a class="dropdown-item" href="/booking">View More</a>
                                <a class="dropdown-item" href="javascript:void(0);">Delete</a>
                            </div>
                        </div>
                    </div>
                    <span class="fw-semibold d-block mb-1">Total Revenue</span>
                    <h3 class="card-title mb-1">$ {{$summary->data->total_revenue}}</h3>
                </div>
            </div>
        </div>
        <div class="col-lg-4 col-md-12 col-6 mb-4">
            <div class="card card-summary">
                <div class="card-body">
                    <div class="card-title d-flex align-items-start justify-content-between">
                        <div class="avatar-wrap">
                            <div class="avatar avatar-icon flex-shrink-0">
                                <img src="{{asset('assets/img/icons/unicons/bx-line-chart-down.svg')}}" alt="chart success" class="rounded">
                            </div>
                        </div>
                        <div class="dropdown">
                            <button class="btn p-0" type="button" id="cardOpt6" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                <i class="bx bx-dots-vertical-rounded"></i>
                            </button>
                            <div class="dropdown-menu dropdown-menu-end" aria-labelledby="cardOpt6">
                                <a class="dropdown-item" href="/revenue">View More</a>
                                <a class="dropdown-item" href="javascript:void(0);">Delete</a>
                            </div>
                        </div>
                    </div>
                    <span>This Week Revenue</span>
                    <h3 class="card-title text-nowrap mb-1">$ {{$summary->data->week}}</h3>
                    <!-- <small class="text-success fw-semibold"><i class='bx bx-up-arrow-alt'></i> +28.42%</small> -->
                </div>
            </div>
        </div>
        <div class="col-lg-4 col-md-12 col-6 mb-4">
            <div class="card card-summary">
                <div class="card-body">
                    <div class="card-title d-flex align-items-start justify-content-between">
                        <div class="avatar-wrap">
                            <div class="avatar avatar-icon flex-shrink-0">
                                <img src="{{asset('assets/img/icons/unicons/bx-line-chart.svg')}}" alt="chart success" class="rounded">
                            </div>
                        </div>
                        <div class="dropdown">
                            <button class="btn p-0" type="button" id="cardOpt6" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                <i class="bx bx-dots-vertical-rounded"></i>
                            </button>
                            <div class="dropdown-menu dropdown-menu-end" aria-labelledby="cardOpt6">
                                <a class="dropdown-item" href="/user">View More</a>
                                <a class="dropdown-item" href="javascript:void(0);">Delete</a>
                            </div>
                        </div>
                    </div>
                    <span>This Month Revenue</span>
                    <h3 class="card-title text-nowrap mb-1">$ {{$summary->data->month}}</h3>
                    <!-- <small class="text-success fw-semibold"><i class='bx bx-up-arrow-alt'></i> +28.42%</small> -->
                </div>
            </div>
        </div>
    </div>
</div>
<div class="card">
    <h4 class="card-header">Booking List</h4>
    <div class="card-body">
        <table id="userDataList" class="table">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Transaction ID</th>
                    <th>Date</th>
                    <th>Salon Name</th>
                    <th>Services</th>
                    <th>Total Price</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($data as $revenue)
                <tr>
                    <td>{{$loop->index + 1}}</td>
                    <td>{{$revenue -> booking_code}}</td>
                    <td>{{$revenue -> datetime}}</td>
                    <td>{{$revenue -> company_name}}</td>

                    <td>
                        @foreach($revenue->booking_service as $service)
                            {{$service->name_service}}@if (!$loop->last),@endif
                        @endforeach
                    </td>
                    <!-- <td>Services</td> -->
                    <td>£{{ number_format($revenue->total_booking, 2) }}</td>
                    <td>
                        <div class="d-flex justify-content-center gap-2">
                            <a href="{{ route('revenue-page-details', ['id' => encrypt($revenue->id_booking)]) }}" class="btn btn-md btn-primary text-white">Details</a>
                        </div>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>

    </div>
</div>
@endsection