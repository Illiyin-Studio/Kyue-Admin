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
<div class="py-3 mb-4 d-flex align-items-center justify-content-between">
    <h4 class="fw-bold ">
        <span class="text-muted fw-light">Booking /</span> Data list
    </h4>
    <!-- <a class="btn btn-primary text-white">Add Data</a> -->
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
                @if(isset($data))
                @foreach ($data as $booking)
                <tr>
                    <td>{{$loop->index + 1}}</td>
                    <td>{{$booking -> company_name}}</td>
                    <td>{{$booking -> customer_name}}</td>
                    <td>{{$booking -> staff_name}}</td>
                    <td>
                        @foreach($booking->booking_service as $service)
                            {{$service->name_service}}@if (!$loop->last),@endif
                        @endforeach
                    </td>
                    <td>{{$booking -> comment}}</td>
                    <td>£{{ number_format($booking->total_payment, 2) }}</td>
                    <td>{{$booking -> datetime}}</td>
                    <td>
                        @if($booking->status == 0)
                        <span class="badge bg-label-success">Waiting Payment</span>
                        @elseif($booking->status == 1)
                        <span class="badge bg-label-success">Need Acc</span>
                        @else
                        <span class="badge bg-label-danger">Cancelled</span>
                        @endif
                    </td>
                    <td>
                        <div class="d-flex justify-content-center gap-2">
                            <a href="{{ route('booking-page-details', ['id' => encrypt($booking->id_booking)]) }}" class="btn btn-md btn-primary text-white">Details</a>
                        </div>
                    </td>
                </tr>
                @endforeach
                @else
                @endif
            </tbody>
        </table>

    </div>
</div>
@endsection