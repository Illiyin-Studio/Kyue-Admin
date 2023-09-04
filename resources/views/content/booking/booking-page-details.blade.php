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
    <h4 class="py-3 mb-4">
        <a href="/bookings" class="text-muted fw-light">Bookings /</a> Booking Details
    </h4>

    <div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center mb-3">

        <div class="d-flex flex-column justify-content-center">
            <h5 class="mb-1 mt-3">Order #0021 <span class="badge bg-label-success me-2 ms-2">Paid</span></h5>
            <p class="text-body">18 Sep, <span id="orderYear">2023</span>, 10:00 (ET)</p>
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
                                <tr class="odd">                                    
                                    <td class="sorting_1">
                                        <div class="d-flex justify-content-start align-items-center text-nowrap">                                            
                                            <div class="d-flex flex-column">
                                                <h5 class="mb-0">Blow Dry</h5>
                                            </div>
                                        </div>
                                    </td>                                    
                                    <td><span class="text-body">1h</span></td>
                                    <td>
                                        <h6 class="mb-0">$60</h6>
                                    </td>
                                </tr>
                                <tr class="even">                                    
                                    <td class="sorting_1">
                                        <div class="d-flex justify-content-start align-items-center text-nowrap">                                            
                                            <div class="d-flex flex-column">
                                                <h5 class="mb-0">Fresh Cut</h5>
                                            </div>
                                        </div>
                                    </td>                                    
                                    <td><span class="text-body">30min</span></td>
                                    <td>
                                        <h6 class="mb-0">$22</h6>
                                    </td>
                                </tr>                               
                            </tbody>
                        </table>
                    </div>
                    <div class="d-flex justify-content-end align-items-center m-3 mb-2 p-1">
                        <div class="order-calculations">
                            <div class="d-flex justify-content-between mb-2">
                                <span class="w-px-100">Subtotal:</span>
                                <span class="text-heading">$88</span>
                            </div>
                            <div class="d-flex justify-content-between mb-2">
                                <span class="w-px-100">Discount:</span>
                                <span class="text-heading mb-0">$0</span>
                            </div>
                            <div class="d-flex justify-content-between mb-2">
                                <span class="w-px-100">Fee:</span>
                                <span class="text-heading">$15</span>
                            </div>
                            <div class="d-flex justify-content-between">
                                <h6 class="w-px-100 mb-0">Total:</h6>
                                <h6 class="mb-0">$103</h6>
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
                                <h6 class="mb-0">Laksa</h6>
                            </a>
                            <small class="text-muted">Customer ID: #58909</small>
                        </div>
                    </div>                    
                    <div class="d-flex justify-content-between">
                        <h6>Contact info</h6>                        
                    </div>
                    <p class=" mb-1">Email: laksamanaa@mail.com</p>
                    <p class=" mb-0">Mobile: +62 972-322-422</p>
                </div>
            </div>
            
            <div class="card mb-4">
                <div class="card-header d-flex justify-content-between">
                    <h6 class="card-title m-0">Partner & Staff</h6>                    
                </div>
                <div class="card-body">
                    <h6 class="mb-0 pb-2">Partner</h6>
                    <p class="mb-4">Nihala Beauty Salon <br>16 Newgate Street <br>UK <br>+6289687058734</p>
                    <h6 class="mb-0 pb-2">Staff</h6>
                    <p class="mb-0">Jane - Team Member <br>janediona_@mail.co</p>
                </div>

            </div>
        </div>
    </div>
@endsection