@extends('layouts/contentNavbarLayout')

@section('title', 'User Data List')

@section('vendor-style')
<link href="{{ asset('assets/vendor/libs/DataTables/datatables.css') }}" rel="stylesheet">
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
                
                <tr>
                    <td>1</td>
                    <td>Nihala Beauty Salon</td>
                    <td>solikin</td>
                    <td>Jane</td>
                    <td>Blow Dry</td>
                    <td>Hello! I’d like to have a classic bridal makeup.</td>
                    <td>£60.00</td>
                    <td>Today, 18 Jan 2023 at 10:00</td>
                    <td><span class="badge bg-label-success">Confirmed</span></td>
                    <td>
                        <div class="d-flex justify-content-center gap-2">
                            <a href="#" class="btn btn-md btn-primary text-white">Details</a>
                        </div>
                    </td>
                </tr>
                <tr>
                    <td>2</td>
                    <td>Nihala Beauty Salon</td>
                    <td>arifin</td>
                    <td>Diana</td>
                    <td>Fresh Cut</td>
                    <td>Hello! I’d like to have a classic bridal makeup.</td>
                    <td>£30.00</td>
                    <td>Today, 20 Jan 2023 at 12:00</td>
                    <td><span class="badge bg-label-danger">Canceled</span></td>
                    <td>
                        <div class="d-flex justify-content-center gap-2">
                            <a href="#" class="btn btn-md btn-primary text-white">Details</a>
                        </div>
                    </td>
                </tr>
            </tbody>
        </table>

    </div>
</div>
@endsection