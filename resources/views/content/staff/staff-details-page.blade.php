@extends('layouts/contentNavbarLayout')

@section('title', 'Dashboard - Staff details')

@section('-script')
<script src="{{asset('assets/js/pages-account-settings-account.js')}}"></script>
@endsection

@section('content')
<h4 class="fw-bold py-3 mb-4">
  <span class="text-muted fw-light">Staff /</span> Details
</h4>

<div class="row">
  @foreach($staticStaff as $staff)
  <div class="col-md-12">
    @if($staff->status === 1)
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
      <h5 class="card-header">Staff Details</h5>
      <!-- Account -->
      <div class="card-body">
        <div class="d-flex align-items-start align-items-sm-center gap-4">
          <img src="{{asset('assets/img/avatars/5.png')}}" alt="company-avatar" class="d-block rounded" height="100" width="100" id="uploadedAvatar" />
          <div class="d-flex flex-column gap-3 button-wrapper">
              @if($staff->status === 0)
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
              <p class="text-muted mb-0">{{$staff->companyName}}</p>
            </div>
        </div>
      </div>
      <hr class="my-0">
      <div class="card-body">
        <form id="formAccountSettings" method="POST" onsubmit="return false">
          <div class="row">
            <div class="d-flex flex-column mb-3 col-md-6">
              <label for="firstName" class="form-label">Name</label>
              <span class="form-control">{{$staff->name}}</span>
            </div>
            <div class="d-flex flex-column mb-3 col-md-6">
              <label for="firstName" class="form-label">Company Name</label>
              <span class="form-control">{{$staff->companyName}}</span>
            </div>
            <div class="d-flex flex-column mb-3 col-md-6">
              <label for="firstName" class="form-label">Description</label>
              <span class="form-control">{{$staff->description}}</</span>
            </div>
            <div class="d-flex flex-column mb-3 col-md-6">
              <label for="firstName" class="form-label">Position</label>
              <span class="form-control">{{$staff->position}}</span>
            </div>
            <div class="d-flex flex-column mb-3 col-md-6">
              <label for="firstName" class="form-label">Star Rating</label>
              <span class="form-control">
                {{$staff->rating}}
              </span>
            </div>
            <div class="d-flex flex-column mb-3 col-md-6">
              <label for="firstName" class="form-label">Email</label>
              <span class="form-control">{{$staff->email}}</span>
            </div>
            <div class="d-flex flex-column mb-3 col-md-6">
              <label for="firstName" class="form-label">Specialization</label>
              <span class="form-control">{{$staff->specialization}}</span>
            </div>
            <div class="d-flex flex-column mb-3 col-md-6">
              <label for="firstName" class="form-label">Availability</label>
              <!-- <span class="form-control">{{$staff->specialization}}</span> -->
              <div class="dropdown">
                <button class="d-flex justify-content-between align-items-center form-control dropdown-toggle w-100" type="button" id="dropdownToggle" data-bs-toggle="dropdown"  aria-expanded="false">
                  Availability
                </button>
                <div class="dropdown-menu dropdown-menu-start dropdown-availability w-100" aria-labelledby="dropdownToggle">
                  <a class="dropdown-item">
                    <div class="d-flex align-items-center justify-content-between">
                      <div class="d-flex align-items-center justify-content-center gap-2">
                          <i class='bx bx-calendar-check'></i> 
                          <span>Monday</span>
                      </div>
                     <div class="d-flex gap-2 align-items-center">12.00 - 14.00</div> 
                    </div>
                  </a>
                  <a class="dropdown-item">
                    <div class="d-flex align-items-center justify-content-between">
                     <div class="d-flex align-items-center justify-content-center gap-2">
                          <i class='bx bx-calendar-check'></i> 
                          <span>Tuesday</span>
                     </div>
                     <div class="d-flex gap-2 align-items-center">12.00 - 14.00</div> 
                    </div>
                  </a>
                  <a class="dropdown-item">
                    <div class="d-flex align-items-center justify-content-between">
                     <div class="d-flex align-items-center justify-content-center gap-2">
                          <i class='bx bx-calendar-check'></i> 
                          <span>Wednesday</span>
                     </div>
                     <div class="d-flex gap-2 align-items-center">12.00 - 14.00</div> 
                    </div>
                  </a>
                  <a class="dropdown-item">
                    <div class="d-flex align-items-center justify-content-between">
                     <div class="d-flex align-items-center justify-content-center gap-2">
                          <i class='bx bx-calendar-check'></i> 
                          <span>Thursday</span>
                     </div>
                     <div class="d-flex gap-2 align-items-center">12.00 - 14.00</div> 
                    </div>
                  </a>
                  <a class="dropdown-item">
                    <div class="d-flex align-items-center justify-content-between">
                     <div class="d-flex align-items-center justify-content-center gap-2">
                          <i class='bx bx-calendar-check'></i> 
                          <span>Friday</span>
                     </div>
                     <div class="d-flex gap-2 align-items-center">12.00 - 14.00</div> 
                    </div>
                  </a>
                  <a class="dropdown-item">
                    <div class="d-flex align-items-center justify-content-between">
                     <div class="d-flex align-items-center justify-content-center gap-2">
                          <i class='bx bx-calendar-x text-muted' ></i> 
                          <span class="text-muted">Saturday</span>
                     </div>
                     <div class="d-flex gap-2 align-items-center text-muted">Day Off</div> 
                    </div>
                  </a>
                </div>
              </div>
            </div>
          </div>
        </form>
      </div>
      <!-- Deactive Account -->
    </div>
    <div class="card" id="deactiveAccount">
      @if($staff->status === 0)
      <h5 class="card-header">Deactive Account</h5>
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
            <label class="form-check-label" for="accountDeactivation">I confirm my company deactivation</label>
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
  </div>
</div>
@endsection
