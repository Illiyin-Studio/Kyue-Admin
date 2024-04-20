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
            <span class="text-muted fw-light">Partner /</span> Data list
        </h4>
        <!-- <a class="btn btn-primary text-white">Add Data</a> -->
    </div>

    <div class="card">
        <h4 class="card-header">Company Data List</h4>
        <div class="card-body">
            <table id="userDataList" class="table">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>partner</th>
                        <th>Address</th>
                        <th>Postcode</th>
                        <th>City</th>
                        <th>Country</th>
                        <th>Status</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    @if(isset($data->data))
                    @foreach ($data->data as $partner)
                    <tr>
                        <td>{{ $loop->index+1 }}</td>
                        <td>{{ $partner->company_name }}</td>
                        <td>{{ $partner->address }}</td>
                        <td>{{ $partner->postcode }}</td>
                        <td>{{ $partner->city }}</td>
                        <td>{{ $partner->country }}</td>
                        <td>
                            @if($partner->soft_delete === 0) 
                               <span class="badge bg-label-primary me-1">Active</span>
                            @else 
                                <span class="badge bg-label-danger me-1">Non Active</span>
                            @endif
                        </td>
                        <td>
                            <div class="d-flex justify-content-center gap-2">
                                <a href="{{ route('partner-page-details', ['id' => encrypt($partner->id_partner)]) }}" class="btn btn-md btn-primary text-white">Details</a>
                                <!-- <div class="">
                                    <a class="btn btn-md btn-danger text-white" data-bs-toggle="modal" data-bs-target="#deleteCompany">
                                    Delete
                                    </a>
                                    
                                    <div class="modal fade" id="deleteCompany" tabindex="-1" aria-hidden="true">
                                    <div class="modal-dialog modal-dialog-centered" role="document">
                                        <div class="modal-content">
                                        <div class="modal-header d-flex flex-column gap-3">
                                            <div class="modal-icon">
                                            <img src="{{asset('assets/img/icons/unicons/icon-danger.svg')}}" width="100px" alt="chart success">
                                            </div>
                                            <div class="modal-title-wrap d-flex flex-column gap-3 mb-4">
                                            <h2 class="modal-title text-center" id="modalCenterTitle">Are you sure to delete this Partner?</h2>
                                            <span class="modal-title-textbox modal-title-textbox--danger text-black text-center">
                                                This process is irreversible, and all data related to this partner will be permanently deleted. Please carefully consider this decision before proceeding.
                                            </span>
                                            </div>
                                        </div>
                                        <div class="modal-footer">
                                            <button type="button" class="btn btn-outline-secondary w-50" data-bs-dismiss="modal">Close</button>
                                            <button type="button" class="btn btn-danger w-50">Delete</button>
                                        </div>
                                        </div>
                                    </div>
                                    </div>
                                    
                                </div>                         -->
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
