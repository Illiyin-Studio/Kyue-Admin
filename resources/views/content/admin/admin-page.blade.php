@extends('layouts/contentNavbarLayout')

@section('title', 'Dashboard - User')

@section('vendor-style')
<link href="{{ asset('assets/vendor/libs/DataTables/datatables.css') }}" rel="stylesheet">
<link rel="stylesheet" href="{{asset('assets/vendor/css/pages/page-customer.css')}}">
@endsection

@section('vendor-script')
<script src="{{ asset('assets/vendor/libs/masonry/masonry.js') }}"></script>
<script src="{{ asset('assets/vendor/libs/DataTables/datatables.min.js') }}"></script>
<script>
    $(document).ready(() => {
        
        if ('{{ Session('level');}}' != 3) {
            console.log("benar");
        }
        $('#userDataList').DataTable({
            pageLength: 5,
            lengthMenu: [
                [5, 10, 20, -1],
                [5, 10, 20, 'Show All']
            ]
        });

        $("#adminAddModal").on('shown.bs.modal', function(e){
            $("form#adminAddForm")[0].reset();
        })

        $('#adminAddForm').submit(function(e) {
            e.preventDefault();            
            
            var formData = $(this).serialize();            
            $.ajax({
                type: 'POST',
                url: '/admin-store',
                data: formData,
                success: function(response) {                                        
                    $('#adminAddModal').modal('hide');
                    console.log(response);
                    // location.reload();
                },
                error: function(xhr) {
                    console.log(xhr);
                }
            });
        });
    })
</script>
@endsection

@section('content')
<div class="py-3 mb-4 d-flex align-items-center justify-content-between">
    <h4 class="fw-bold ">
        <span class="text-muted fw-light">Admin /</span> Data list
    </h4>
    @if(Session('level') != 3)
    <div class="">
        <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#adminAddModal">
            Add Admin
        </button>
        <!-- Modal -->
        <div class="modal fade" id="adminAddModal" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered" role="document">
                <form class="modal-content" id="adminAddForm" autocomplete="off">
                    @csrf
                    <input type="hidden" id="utoken" value="{{ Session::get('token') }}"/> 
                    <div class="modal-header">
                        <h3 class="modal-title w-100 text-center" id="modalCenterTitle">Add Admin</h3>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <div class="row ">
                            <div class="col-lg-12 mt-3">
                                <label for="addAdminUsername" class="form-label">Admin Username</label>
                                <input type="text" id="addAdminUsername" name="add_username_admin" class="form-control" placeholder="Enter Admin Username">
                            </div>
                            <div class="col-lg-12 mt-3">
                                <label for="addAdminEmail" class="form-label">Admin Email</label>
                                <input type="email" id="addAdminEmail" name="add_email_admin" class="form-control" placeholder="admin@mail.co">
                            </div>
                            <div class="col-lg-12 mt-3">
                                <label for="addAdminRole" class="form-label">Admin Role</label>
                                <select class="form-select" id="addAdminRole" name="add_role_admin" aria-label="Select Admin Role">
                                    <option selected value="2">Viewer</option>
                                    <option value="3">Editor</option>
                                    <option value="1">Superadmin</option>
                                </select>
                            </div>
                            <div class="col-lg-12 mt-3">
                                <label for="addAdminPassword" class="form-label">Admin Password</label>
                                <input type="password" id="addAdminPassword" name="add_password_admin" class="form-control" placeholder="Enter Admin Password">
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer d-flex">
                        <button type="button" class="btn btn-outline-secondary w-50" data-bs-dismiss="modal">Close</button>
                        <button type="submit" class="btn btn-primary w-50">Submit</button>
                    </div>
                </form>
            </div>
        </div>
        <!-- Modal -->
    </div>
    @endif
</div>

<div class="card admin">
    <h4 class="card-header">Admin Data List</h4>
    <div class="card-body">
        <table id="userDataList" class="table table-responsive">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Username</th>
                    <th>Email</th>
                    <th>Role</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($data->data as $admin)
                <tr>
                    <td>{{ $loop->index+1 }}</td>
                    <td>{{ $admin->username }}</td>
                    <td>{{ $admin->email }}</td>
                    <td>
                        @if($admin->level === 1)
                        <span class="badge bg-label-success me-1 p-1">Superadmin</span>
                        @elseif($admin->level === 2)
                        <span class="badge bg-label-primary me-1 p-1">Viewer</span>
                        @else
                        <span class="badge bg-label-warning me-1 p-1">Editor</span>
                        @endif
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>

    </div>
</div>
@endsection