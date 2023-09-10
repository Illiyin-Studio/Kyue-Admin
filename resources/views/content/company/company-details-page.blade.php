@extends('layouts/contentNavbarLayout')

@section('title', 'Dashboard - Company details')

@section('vendor-style')
    <link rel="stylesheet" href="{{ asset('assets/vendor/css/pages/page-company.css') }}">
    <link href="{{ asset('assets/vendor/libs/DataTables/datatables.css') }}" rel="stylesheet">

@endsection

@section('vendor-script')
    <script src="{{asset('assets/js/pages-account-settings-account.js')}}"></script>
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
<h4 class="fw-bold py-3 mb-4">
  <span class="text-muted fw-light">Company /</span> Details
</h4>

<div class="row">
  @foreach($staticCompany as $company)
  <div class="col-md-12">
    @if($company->status === 1)
    <div class="d-flex justify-content-between alert alert-danger p-4" role="alert">
        <div class="d-flex flex-column gap-1">
          <span class="fw-bold fs-5"> We noticed this Company is currently inactive.</span>
          <span class="fw-normal fs-6"> Don't miss out!, To reactivate it click the "Activate" button to get back in action.</span>
        </div> 
        <div class="">
          <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#activeAccount">
            Activate
          </button>
          <!-- Modal -->
          <div class="modal fade" id="activeAccount" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered" role="document">
              <div class="modal-content">
                <div class="modal-header d-flex flex-column gap-3">
                  <div class="modal-icon">
                    <img src="{{asset('assets/img/icons/unicons/icon-warning.svg')}}" width="100px" alt="chart success">
                  </div>
                  <div class="modal-title-wrap d-flex flex-column gap-3 mb-4">
                    <h2 class="modal-title text-center" id="modalCenterTitle">Are you sure to activate this Company?</h2>
                    <span class="modal-title-textbox modal-title-textbox--warning text-black text-center">
                      Remember that company reactivation carries inherent risks, and is critical to maintaining the security. Proceed with caution and diligence to ensure safe reintegration into your platform.
                    </span>
                  </div>
                </div>
                <div class="modal-footer">
                  <button type="button" class="btn btn-outline-secondary w-50" data-bs-dismiss="modal">Close</button>
                  <button type="button" class="btn btn-primary w-50">Reactivate</button>
                </div>
              </div>
            </div>
          </div>
        <!-- Modal -->
        </div>
    </div>
    @endif
    <div class="card mb-4">
      <h5 class="card-header">Company Details</h5>
      <!-- Account -->
      <div class="card-body">
        <div class="d-flex align-items-start align-items-sm-center gap-4">
          <img src="{{asset('assets/img/illustrations/salon.jpeg')}}" alt="company-avatar" class="d-block rounded" height="100" width="100" id="uploadedAvatar" />
          <div class="d-flex flex-column gap-3 button-wrapper">
              @if($company->status === 0)
              <div class="d-flex gap-3">
                <span class="btn bg-label-primary">
                  Active
                </span>
              </div>
              @else
              <span class="btn bg-label-danger">
                Non Active
              </span>
              @endif
              <div class="d-flex flex-column align-items-start gap-2 text-muted mb-0">
                <span> {{$company->companyName}}</span>
                <div class="d-flex flex-row gap-1">
                  <span class="d-flex align-items-center text-warning bx bxs-star"></span>
                  <span>5</span>
                </div> 
              </div>
              
            </div>
        </div>
      </div>
      <hr class="my-0">
      <div class="card-body">
        <form id="formAccountSettings" method="POST" onsubmit="return false">
          <div class="row">
            <div class="d-flex flex-column mb-3 col-md-6">
              <label for="firstName" class="form-label">Company Name</label>
              <span class="form-control">{{$company->companyName}}</span>
            </div>
            <div class="d-flex flex-column mb-3 col-md-6">
              <label for="firstName" class="form-label">Description</label>
              <span class="form-control">{{$company->description}}</</span>
            </div>
            <div class="d-flex flex-column mb-3 col-md-6">
              <label for="firstName" class="form-label">Main Services</label>
              <span class="form-control">{{$company->mainServices}}</span>
            </div>
            <div class="d-flex flex-column mb-3 col-md-6">
              <label for="firstName" class="form-label">Address</label>
              <span class="form-control">{{$company->address}}</</span>
            </div>
            <div class="d-flex flex-column mb-3 col-md-6">
              <label for="firstName" class="form-label">Postcode</label>
              <span class="form-control">{{$company->postcode}}</span>
            </div>
            <div class="d-flex flex-column mb-3 col-md-6">
              <label for="firstName" class="form-label">City</label>
              <span class="form-control">{{$company->city}}</span>
            </div>
            <div class="d-flex flex-column mb-3 col-md-6">
              <label for="firstName" class="form-label">Country</label>
              <span class="form-control">{{$company->country}}</span>
            </div>
            <div class="d-flex flex-column mb-3 col-md-6">
              <label for="firstName" class="form-label">Owner</label>
              <span class="form-control">{{$company->owner}}</span>
            </div>
            <div class="d-flex flex-column mb-3 col-md-6">
              <label for="firstName" class="form-label">Owner Phone Number</label>
              <span class="form-control">{{$company->ownerPhoneNumber}}</span>
            </div>
            <div class="d-flex flex-column mb-3 col-md-6">
              <label for="firstName" class="form-label">How did they heard kyue?</label>
              <span class="form-control">{{$company->heard}}</span>
            </div>
          </div>
        </form>
      </div>
    </div>
    
  <!-- Employee -->
  <div class="card mb-4">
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
                    {{-- Fetch Static User --}}
                    @foreach ($staticStaff as $staff)
                    <tr>
                        <td>{{ $staff->id_staff }}</td>
                        <td>{{ $staff->name }}</td>
                        <td>{{ $staff->email }}</td>
                        <td>{{ $staff->companyName }}</td>
                        <td>{{ $staff->position }}</td>
                        <td>
                            @if($staff->status === 0) 
                               <span class="badge bg-label-primary me-1">Active</span>
                            @else 
                                <span class="badge bg-label-danger me-1">Non Active</span>
                            @endif
                        </td>
                        <td>
                            <div class="d-flex justify-content-center gap-2">
                                <a href="/staff/details" class="btn btn-md btn-primary text-white">Details</a>
                                <div class="">
                                    <a class="btn btn-md btn-danger text-white" data-bs-toggle="modal" data-bs-target="#deleteCompany">
                                    Delete
                                    </a>
                                    <!-- Modal -->
                                    <div class="modal fade" id="deleteCompany" tabindex="-1" aria-hidden="true">
                                    <div class="modal-dialog modal-dialog-centered" role="document">
                                        <div class="modal-content">
                                        <div class="modal-header d-flex flex-column gap-3">
                                            <div class="modal-icon">
                                            <img src="{{asset('assets/img/icons/unicons/icon-danger.svg')}}" width="100px" alt="chart success">
                                            </div>
                                            <div class="modal-title-wrap d-flex flex-column gap-3 mb-4">
                                            <h2 class="modal-title text-center" id="modalCenterTitle">Are you sure to delete this Company?</h2>
                                            <span class="modal-title-textbox modal-title-textbox--danger text-black text-center">
                                                This process is irreversible, and all data related to this company will be permanently deleted. Please carefully consider this decision before proceeding.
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
                                    <!-- Modal -->
                                </div>                        
                            </div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
            
        </div>
    </div>


    <!-- Review -->
  <div class="card mb-4">
    <div class="card-body bookingReview">
        <p class="bookingReviewTitle">Latest Reviews</p>
        <div class="bookingReviewGroup">
          <div class="bookingReviewItem">
            <div class="reviewProfile">
              <img class="reviewProfileSrc" src="{{asset('assets/img/illustrations/review-1.png')}}" alt='Profile' />
            </div>
            <div class="reviewContent">
              <div class="reviewHeader">
                <div class="reviewNameRating">
                  <p class="reviewName">Jennie Whang</p>
                  <div class="reviewRating">
                    <span class="d-flex align-items-center text-warning bx bxs-star"></span>
                    <span class="d-flex align-items-center text-warning bx bxs-star"></span>
                    <span class="d-flex align-items-center text-warning bx bxs-star"></span>
                    <span class="d-flex align-items-center text-warning bx bxs-star"></span>
                    <span class="d-flex align-items-center text-muted bx bxs-star"></span>
                  </div>
                </div>
                <div class="reviewDates">
                  <p class="reviewDatesText">2 days ago</p>
                </div>
              </div>
              <div class="reviewDetail">
                <p class="reviewDetailText">The place was clean, great serivce, stall are friendly. I will certainly recommend to my friends and visit again! ;)</p>
              </div>
            </div>
          </div>
          <div class="divider"></div>
          <div class="bookingReviewItem">
            <div class="reviewProfile">
              <img class="reviewProfileSrc" src="{{asset('assets/img/illustrations/review-2.png')}}" alt='Profile' />
            </div>
            <div class="reviewContent">
              <div class="reviewHeader">
                <div class="reviewNameRating">
                  <p class="reviewName">Mandy Pierce</p>
                  <div class="reviewRating">
                    <span class="d-flex align-items-center text-warning bx bxs-star"></span>
                    <span class="d-flex align-items-center text-warning bx bxs-star"></span>
                    <span class="d-flex align-items-center text-warning bx bxs-star"></span>
                    <span class="d-flex align-items-center text-warning bx bxs-star"></span>
                    <span class="d-flex align-items-center text-muted bx bxs-star"></span>
                  </div>
                </div>
                <div class="reviewDates">
                  <p class="reviewDatesText">2 days ago</p>
                </div>
              </div>
              <div class="reviewDetail">
                <p class="reviewDetailText">The price seemed decent. I paid 488 for 1 year package of lash lift and semi permanent mascara.</p>
              </div>
            </div>
          </div>
          <div class="divider"></div>
          <a href="#" class="showMore">Show More</a>
        </div>
      </div>
  </div>

  
    <!-- Deactive Account -->
    <div class="card mb-4" id="deactiveAccount">
      @if($company->status === 0)
      <h5 class="card-header">Deactive Company</h5>
      <div class="card-body">
        <div class="mb-3 col-12 mb-0">
          <div class="alert alert-warning">
            <h6 class="alert-heading fw-bold mb-1">Are you sure you want to deactive this company?</h6>
            <p class="mb-0">Once you deactive this company, All company activity on this website will be stopped.</p>
          </div>
        </div>
        <form id="formAccountDeactivation">
          <div class="form-check mb-3">
            <input class="form-check-input" type="checkbox" name="accountDeactivation" id="accountDeactivation" />
            <label class="form-check-label" for="accountDeactivation">I confirm this company deactivation</label>
          </div>
          <button type="button" class="btn btn-danger" data-bs-toggle="modal" data-bs-target="#nonActiveAccount">
            Deactivate
          </button>
          <!-- Modal -->
          <div class="modal fade" id="nonActiveAccount" tabindex="-1">
            <div class="modal-dialog modal-dialog-centered" role="document" aria-hidden="true">
              <div class="modal-content">
                <div class="modal-header d-flex flex-column gap-3">
                  <div class="modal-icon">
                    <img src="{{asset('assets/img/icons/unicons/icon-warning.svg')}}" width="100px" alt="chart success">
                  </div>
                  <div class="modal-title-wrap d-flex flex-column gap-3 mb-4">
                    <h2 class="modal-title text-center" id="modalCenterTitle">Are you sure to Deactivate this company?</h2>
                    <span class="modal-title-textbox modal-title-textbox--warning text-black text-center">
                      Remember that company deactivation carries inherent risks, and is critical to maintaining the security. Proceed with caution and diligence to ensure safe reintegration into your platform.
                    </span>
                  </div>
                </div>
                <div class="modal-footer">
                  <button type="button" class="btn btn-outline-secondary w-50" data-bs-dismiss="modal">Close</button>
                  <button type="button" class="btn btn-danger w-50">Deactivate</button>
                </div>
              </div>
            </div>
          </div>
        <!-- Modal -->  
        </form>
      </div>
      @endif
      @endforeach
    </div>
    <!-- Deactive Account -->
  </div>
@endsection
