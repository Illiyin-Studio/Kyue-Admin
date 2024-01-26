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
        var currentLevel = '{{ Session('level');}}';

        if (currentLevel == 3) {
            $('li.menu-header span.menu-header-text:contains("Admin")').parent().remove();
            $('li.menu-item a div:contains("Admin")').parent().parent().remove();
        }
        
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
<h4 class="py-3 mb-4">
    <a href="/bookings" class="text-muted fw-light">Bookings /</a> Booking Details
</h4>

<div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center mb-3">

    <div class="d-flex flex-column justify-content-center">
        <h5 class="mb-1 mt-3">
            Order #{{$dataWithCustomer->data->booking_code}}
            @if($dataWithCustomer->data->status == 0)
            <span class="badge bg-label-warning">Waiting Payment</span>
            @elseif($dataWithCustomer->data->status == 1)
            <span class="badge bg-label-secondary">Waiting Confirmation</span>
            @elseif($dataWithCustomer->data->status == 2)
            <span class="badge bg-label-info">Confirmed</span>
            @elseif($dataWithCustomer->data->status == 3)
            <span class="badge bg-label-success">Completed</span>
            @else
            <span class="badge bg-label-danger">Cancelled</span>
            @endif
        </h5>
        <!-- <p class="text-body">18 Sep, <span id="orderYear">2023</span>, 10:00 (ET)</p> -->
        <p class="text-body">{{$dataWithService->data->datetime}}</p>
    </div>
    <div class="d-flex align-content-center flex-wrap gap-2">
        
        <a class="btn btn-info print-order" href="{{ route('booking-print', ['id' => encrypt($dataWithCustomer->data->id_booking)]) }}" target="_blank">Print Order</a>
        <button class="btn btn-danger delete-order">Delete Order</button>
    </div>
</div>

<!-- Order Details Table -->

<div class="row booking-details">
    <div class="col-12 col-lg-8">
        <div class="card mb-4">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="card-title m-0">Booking details</h5>
            </div>
            <ul class="card-body pt-4 m-0">
                @foreach($dataWithService->data->booking_service as $service)
                <li class="d-flex mb-4">
                    <div class="d-flex w-100 flex-wrap justify-content-between gap-2">
                        <div class="me-2">
                            <h6 class="mb-0">{{$service->name_service}}</h6>
                            <small class="text-muted">{{ $service->range_time}}</small>
                        </div>
                        <div class="user-progress">
                            <span class="order-price">${{$service->price}}</span>
                        </div>
                    </div>
                </li>
                @endforeach
            </ul>
            <div class="d-flex justify-content-between align-items-start m-3 mb-2 p-1">
                <div class="order-comment">
                    <span class="text-heading">Customer Note :</span>
                    <small class="text-muted">{{$dataWithService->data->comment}}</small>
                </div>
                <div class="order-calculations">
                    <div class="d-flex justify-content-between mb-2">
                        <span class="w-px-100">Subtotal:</span>
                        <span class="text-heading">${{$dataWithService->data->total_booking}}</span>
                    </div>
                    <div class="d-flex justify-content-between mb-2">
                        <span class="w-px-100">Discount:</span>
                        <span class="text-heading mb-0">${{$dataWithService->data->total_discount}}</span>
                    </div>
                    <div class="d-flex justify-content-between mb-2">
                        <span class="w-px-100">Fee:</span>
                        <span class="text-heading">$0</span>
                    </div>
                    <div class="d-flex justify-content-between">
                        <h6 class="w-px-100 mb-0">Total:</h6>
                        <h6 class="order-total-price mb-0">${{$dataWithService->data->total_payment}}</h6>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-12 col-lg-4">
        <div class="card mb-4">
            <div class="card-header">
                <h6 class="card-title m-0">Customer details</h6>
            </div>
            <div class="card-body">
                <div class="d-flex justify-content-start align-items-center mb-4">
                    <div class="avatar me-2">
                        @if($dataWithCustomer->data->customer->profile_icon != null)
                        <img src="{{$dataWithCustomer->data->customer->profile_icon}}" alt="Avatar" class="rounded-circle">
                        @else
                        <img src="{{ asset('assets/img/avatars/empty.png') }}" alt="Avatar" class="rounded-circle">
                        @endif
                    </div>
                    <div class="d-flex flex-column">
                        <a href="#" class="text-body text-nowrap">
                            <h6 class="mb-0">{{$dataWithCustomer->data->customer->fullname}}</h6>
                        </a>
                        <!-- <small class="text-muted">Customer ID: #58909</small> -->
                    </div>
                </div>
                <div class="d-flex justify-content-between">
                    <h6>Contact info</h6>
                </div>
                <p class=" mb-1">Email: {{$dataWithCustomer->data->customer->email}}</p>
                <p class=" mb-0">Mobile: {{$dataWithCustomer->data->customer->phone}}</p>
            </div>
        </div>

        <div class="card mb-4">
            <div class="card-header d-flex justify-content-between">
                <h6 class="card-title m-0">Partner & Staff</h6>
            </div>
            <div class="card-body">
                <h6 class="mb-0 pb-2">Partner</h6>
                <p class="mb-4">{{$dataPartner->data->company_name}} <br>{{$dataPartner->data->address}} <br>{{$dataPartner->data->country}} <br>{{$dataPartner->data->phone}}</p>
                <h6 class="mb-0 pb-2">Staff</h6>
                <p class="mb-0">{{$dataStaff->data->name}} - {{$dataStaff->data->position}} <br>{{$dataStaff->data->email}}</p>
            </div>

        </div>
    </div>
</div>
@endsection