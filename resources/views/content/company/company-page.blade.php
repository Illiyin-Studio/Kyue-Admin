@extends('layouts/contentNavbarLayout')

@section('title', 'Dashboard - Company')

@section('vendor-style')
    <link href="{{ asset('assets/vendor/libs/DataTables/datatables.css') }}" rel="stylesheet">
@endsection

@section('vendor-script')
    <script src="{{ asset('assets/vendor/libs/masonry/masonry.js') }}"></script>
    <script src="{{ asset('assets/vendor/libs/DataTables/datatables.min.js') }}"></script>
    <script>
    $(document).ready(() => {
    $('#userDataList').DataTable({
      pageLength : 5,
      lengthMenu: [[5, 10, 20, -1], [5, 10, 20, 'Show All']]
    })
  })
</script>
@endsection

@section('content')
    <div class="py-3 mb-4 d-flex align-items-center justify-content-between">
        <h4 class="fw-bold ">
            <span class="text-muted fw-light">Company /</span> Data list
        </h4>
        <a class="btn btn-primary text-white">Add Data</a>
    </div>

    <div class="card">
        <h4 class="card-header">User Data List</h4>
        <div class="card-body">
            <table id="userDataList" class="table">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Company Name</th>
                        <th>Address</th>
                        <th>Postcode</th>
                        <th>City</th>
                        <th>Country</th>
                        <th>Status</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    {{-- Fetch Static User --}}
                    @foreach ($staticCompany as $company)
                    <tr>
                        <td>{{ $company->id }}</td>
                        <td>{{ $company->companyName }}</td>
                        <td>{{ $company->address }}</td>
                        <td>{{ $company->postcode }}</td>
                        <td>{{ $company->city }}</td>
                        <td>{{ $company->country }}</td>
                        <td>
                            @if($company->status === 0) 
                               <span class="badge bg-label-primary me-1">Active</span>
                            @else 
                                <span class="badge bg-label-danger me-1">Non Active</span>
                            @endif
                        </td>
                        <td>
                            <div class="d-flex justify-content-center gap-2">
                                <a href="/company/details" class="btn btn-md btn-primary text-white">Details</a>
                                <a class="btn btn-md btn-danger text-white">Delete</a>                        
                            </div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
            
        </div>
    </div>
@endsection
