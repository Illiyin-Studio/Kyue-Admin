@extends('layouts/contentNavbarLayout')

@section('title', 'Dashboard - Staff')

@section('vendor-style')
    <link href="{{ asset('assets/vendor/libs/DataTables/datatables.css') }}" rel="stylesheet">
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
      pageLength : 5,
      lengthMenu: [[5, 10, 20, -1], [5, 10, 20, 'Show All']]
    })
  })
</script>
@endsection

@section('content')
    <div class="py-3 mb-4 d-flex align-items-center justify-content-between">
        <h4 class="fw-bold ">
            <span class="text-muted fw-light">Staff /</span> Data list
        </h4>
        <!-- <a class="btn btn-primary text-white">Add Data</a> -->
    </div>

    <div class="card">
        <h4 class="card-header">Staff Data List</h4>
        <div class="card-body">
            <table id="userDataList" class="table">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Company</th>
                        <th>Position</th>
                        <th>Status</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    @if(isset($data))
                    @foreach ($data as $staff)
                    <tr>
                        <td>{{ $loop->index + 1 }}</td>
                        <td>{{ $staff->name }}</td>
                        <td>{{ $staff->email }}</td>
                        <td>{{ $staff->company_name }}</td>
                        <td>{{ $staff->position }}</td>
                        <td>
                            @if($staff->soft_delete === 0) 
                                <span class="badge bg-label-primary me-1">Active</span>
                            @else 
                                <span class="badge bg-label-danger me-1">Non Active</span>
                            @endif
                        </td>
                        <td>
                            <div class="d-flex justify-content-center gap-2">
                                <!-- <a href="{{ route('staff-page-details', ['id' => $staff->id_staff]) }}" class="btn btn-md btn-primary text-white">Details</a> -->
                                <a href="{{ route('staff-page-details', ['id' => encrypt($staff->id_staff)]) }}" class="btn btn-md btn-primary text-white">Details</a>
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
