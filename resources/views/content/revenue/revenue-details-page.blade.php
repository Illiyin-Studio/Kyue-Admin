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
        <a href="/revenue" class="text-muted fw-light">Revenue /</a> Revenue Details
    </h4>

    <div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center mb-3">

        <div class="d-flex flex-column justify-content-center">
            <h5 class="mb-1 mt-3">Order #0021 <span class="badge bg-label-success me-2 ms-2">Paid</span></h5>
            <!-- <p class="text-body">18 Sep, <span id="orderYear">2023</span>, 10:00 (ET)</p> -->
            <p class="text-body">{{ $booking->datetime}}</p>
        </div>
        <div class="d-flex align-content-center flex-wrap gap-2">
            <button class="btn btn-danger delete-order">Delete Order</button>
        </div>
    </div>

    <!-- Order Details Table -->

    <div class="row">
        <div class="col-12 col-lg-8">
            <div class="card mb-4">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="card-title m-0">Booking details</h5>                    
                </div>
                <div class="card-datatable table-responsive">
                    <div id="DataTables_Table_0_wrapper" class="dataTables_wrapper dt-bootstrap5 no-footer">
                        <table class="datatables-order-details table dataTable no-footer dtr-column" id="DataTables_Table_0" style="padding: 0 24px;">
                            <thead>
                                <tr>                                    
                                    <th class="w-50 sorting_disabled" rowspan="1" colspan="1" style="width: 189px;" aria-label="services">services</th>
                                    <th class="w-25 sorting_disabled" rowspan="1" colspan="1" style="width: 66px;" aria-label="duration">duration</th>                                    
                                    <th class="sorting_disabled" rowspan="1" colspan="1" style="width: 53px;" aria-label="price">price</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($booking->booking_service as $service)
                                <tr class="odd">
                                    <td class="sorting_1">
                                        <div class="d-flex justify-content-start align-items-center text-nowrap">
                                            <div class="d-flex flex-column">
                                                <h5 class="mb-0">{{$service->name_service}}</h5>
                                            </div>
                                        </div>
                                    </td>
                                    <td><span class="text-body">{{$service->duration}}m</span></td>
                                    <td>
                                        <h6 class="mb-0">${{$service->price}}</h6>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    <div class="d-flex justify-content-end align-items-center m-3 mb-2 p-1">
                        <div class="order-calculations">
                            <div class="d-flex justify-content-between mb-2">
                                <span class="w-px-100">Subtotal:</span>
                                <span class="text-heading">${{$booking->total_booking}}</span>
                            </div>
                            <div class="d-flex justify-content-between mb-2">
                                <span class="w-px-100">Discount:</span>
                                <span class="text-heading mb-0">${{$booking->total_discount}}</span>
                            </div>
                            <div class="d-flex justify-content-between mb-2">
                                <span class="w-px-100">Fee:</span>
                                <span class="text-heading">$0</span>
                            </div>
                            <div class="d-flex justify-content-between">
                                <h6 class="w-px-100 mb-0">Total:</h6>
                                <h6 class="mb-0">${{$booking->total_payment}}</h6>
                            </div>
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
                            <img src="https://demos.themeselection.com/sneat-bootstrap-html-laravel-admin-template/demo/assets/img/avatars/1.png" alt="Avatar" class="rounded-circle">
                        </div>
                        <div class="d-flex flex-column">
                            <a href="https://demos.themeselection.com/sneat-bootstrap-html-laravel-admin-template/demo-1/app/user/view/account" class="text-body text-nowrap">
                                <h6 class="mb-0">{{$customer->fullname}}</h6>
                            </a>
                            <small class="text-muted">Customer ID: #58909</small>
                        </div>
                    </div>                    
                    <div class="d-flex justify-content-between">
                        <h6>Contact info</h6>                        
                    </div>
                    <p class=" mb-1">Email: {{$customer->email}}</p>
                    <p class=" mb-0">Mobile: {{$customer->phone}}</p>
                </div>
            </div>
            
            <div class="card mb-4">
                <div class="card-header d-flex justify-content-between">
                    <h6 class="card-title m-0">Partner & Staff</h6>                    
                </div>
                <div class="card-body">
                    <h6 class="mb-0 pb-2">Partner</h6>
                    <p class="mb-4">{{$partner->company_name}} <br>{{$partner->address}} <br>{{$partner->country}} <br>{{$partner->phone}}</p>
                    <h6 class="mb-0 pb-2">Staff</h6>
                    <p class="mb-0">{{$staff->name}} - {{$staff->position}} <br>{{$staff->email}}</p>
                </div>

            </div>
        </div>
    </div>
@endsection