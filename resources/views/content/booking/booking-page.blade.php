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
<div class="py-3 mb-4 d-flex align-items-center justify-content-between">
    <h4 class="fw-bold ">
        <span class="text-muted fw-light">Booking /</span> Data list
    </h4>
    <a class="btn btn-primary text-white">Add Data</a>
</div>

<div class="card">
    <h4 class="card-header">Booking List</h4>
    <div class="card-body">
        <table id="userDataList" class="table">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Partner</th>
                    <th>Customer</th>
                    <th>Staff</th>
                    <th>Services</th>
                    <th>Comment</th>
                    <th>Total Price</th>
                    <th>Date</th>
                    <th>Status</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($staticBookingData as $index => $data)
                <tr>
                    <td>{{$index + 1}}</td>
                    <td>{{$data -> partnerName}}</td>
                    <td>{{$data -> customerName}}</td>
                    <td>{{$data -> staffName}}</td>
                    <td>{{ implode(', ', $data -> servicesSelected) }}</td>
                    <td>{{$data -> customerComment}}</td>
                    <td>£{{ number_format($data->totalPrice, 2) }}</td>
                    <td>{{$data -> bookingDate}}</td>
                    <td>
                        @if($data->bookingStatus == 1)
                        <span class="badge bg-label-success">Confirmed</span>
                        @else
                        <span class="badge bg-label-danger">Cancelled</span>
                        @endif
                    </td>
                    <td>
                        <div class="d-flex justify-content-center gap-2">
                            <a href="/bookings/details" class="btn btn-md btn-primary text-white">Details</a>
                        </div>
                    </td>
                </tr>                
                @endforeach
            </tbody>
        </table>

    </div>
</div>
@endsection