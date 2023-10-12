@extends('layouts/contentNavbarLayout')

@section('title', 'Dashboard - Partner details')

@section('vendor-style')
<link rel="stylesheet" href="{{ asset('assets/vendor/css/pages/page-company.css') }}">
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

@section('page-script')
<script type="text/javascript">
  $(document).ready(function() {
    $('#reactivateForm').submit(function(e) {
      e.preventDefault();
      const formdata = new FormData(this);
      $.ajax({
        type: 'POST',
        url: '/partner-update-status',
        data: formdata,
        processData: false,
        contentType: false,
        headers: {
          'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        },
        success: function(response) {
          $('#activeAccount').modal('hide');
          location.reload();
        },
        error: function(xhr) {
          console.log(xhr);
        }
      });
    });
    $('#formAccountDeactivation').submit(function(e) {
      e.preventDefault();
      const formdata = new FormData(this);

      $.ajax({
        type: 'POST',
        url: '/partner-update-status',
        data: formdata,
        processData: false,
        contentType: false,
        headers: {
          'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        },
        success: function(response) {
          $('#nonActiveAccount').modal('hide');
          location.reload();
        },
        error: function(xhr) {
          console.log(xhr);
        }
      });
    });

    $('#accountDeactivation').on('change', function() {
      {
        (this).checked ? $('#buttonDeactivation').removeAttr("disabled").button('refresh') : $('#buttonDeactivation').attr("disabled", "disabled").button('refresh')
      }
    })
  })
</script>
@endsection

@section('content')
<h4 class="fw-bold py-3 mb-4">
  <a href="/partner" class="text-muted fw-light">Partner</a> / Details
</h4>

<div class="row">
  <div class="col-md-12">
    @if($partnerData->soft_delete === 1)
    <div class="d-flex justify-content-between alert alert-danger p-4" role="alert">
      <div class="d-flex flex-column gap-1">
        <span class="fw-bold fs-5"> We noticed this Partner is currently inactive.</span>
        <span class="fw-normal fs-6"> Don't miss out!, To reactivate it click the "Activate" button to get back in action.</span>
      </div>
      <div class="">
        <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#activeAccount">
          Activate
        </button>
        <!-- Modal -->
        <div class="modal fade" id="activeAccount" tabindex="-1" aria-hidden="true">
          <div class="modal-dialog modal-dialog-centered" role="document">
            <form id="reactivateForm" class="modal-content">
              {{ csrf_field() }}
              <input type="hidden" name="partner_uuid" id="partner_uuid" value="{{$partnerData->uuid}}">
              <div class="modal-header d-flex flex-column gap-3">
                <div class="modal-icon">
                  <img src="{{asset('assets/img/icons/unicons/icon-warning.svg')}}" width="100px" alt="chart success">
                </div>
                <div class="modal-title-wrap d-flex flex-column gap-3 mb-4">
                  <h2 class="modal-title text-center" id="modalCenterTitle">Are you sure to activate this Partner?</h2>
                  <span class="modal-title-textbox modal-title-textbox--warning text-black text-center">
                    Remember that partner reactivation carries inherent risks, and is critical to maintaining the security. Proceed with caution and diligence to ensure safe reintegration into your platform.
                  </span>
                </div>
              </div>
              <div class="modal-footer">
                <button type="button" class="btn btn-outline-secondary w-50" data-bs-dismiss="modal">Close</button>
                <button type="submit" class="btn btn-primary w-50">Reactivate</button>
              </div>
            </form>
          </div>
        </div>
        <!-- Modal -->
      </div>
    </div>
    @endif
    <div class="card mb-4">
      <h5 class="card-header">Partner Details</h5>
      <!-- Account -->
      <div class="card-body">
        <div class="d-flex align-items-start align-items-sm-center gap-4">
          <img src="{{asset('assets/img/illustrations/salon.jpeg')}}" alt="company-avatar" class="d-block rounded" height="100" width="100" id="uploadedAvatar" />
          <div class="d-flex flex-column gap-3 button-wrapper">
            @if($partnerData->soft_delete === 0)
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
              <span> {{$partnerData->company_name}}</span>
              <div class="d-flex flex-row gap-1">
                <span class="d-flex align-items-center text-warning bx bxs-star"></span>
                <span>{{$partnerData->star_rating}}</span>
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
              <span class="form-control">{{$partnerData->company_name}}</span>
            </div>
            <div class="d-flex flex-column mb-3 col-md-6">
              <label for="firstName" class="form-label">Company Email</label>
              <span class="form-control">{{$partnerData->email}}</< /span>
            </div>
            <div class="d-flex flex-column mb-3 col-md-6">
              <label for="firstName" class="form-label">Address</label>
              <span class="form-control">{{$partnerData->address}}</< /span>
            </div>
            <div class="d-flex flex-column mb-3 col-md-6">
              <label for="firstName" class="form-label">Postcode</label>
              <span class="form-control">{{$partnerData->postcode}}</span>
            </div>
            <div class="d-flex flex-column mb-3 col-md-6">
              <label for="firstName" class="form-label">City</label>
              <span class="form-control">{{$partnerData->city}}</span>
            </div>
            <div class="d-flex flex-column mb-3 col-md-6">
              <label for="firstName" class="form-label">Country</label>
              <span class="form-control">{{$partnerData->country}}</span>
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
              <th>Position</th>
              <!-- <th>Status</th>
                        <th>Action</th> -->
            </tr>
          </thead>
          <tbody>
            @if($partnerStaffData)
            @foreach ($partnerStaffData->data as $staff)
            <tr>
              <td>{{ $staff->id_staff }}</td>
              <td>{{ $staff->name }}</td>
              <td>{{ $staff->email }}</td>
              <td>{{ $staff->position }}</td>
            </tr>
            @endforeach
            @endif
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
      @if($partnerData->soft_delete === 0)
      <h5 class="card-header">Deactive Company</h5>
      <div class="card-body">
        <div class="mb-3 col-12 mb-0">
          <div class="alert alert-warning">
            <h6 class="alert-heading fw-bold mb-1">Are you sure you want to deactive this partner?</h6>
            <p class="mb-0">Once you deactive this partner, All partner activity on this website will be stopped.</p>
          </div>
        </div>
        <form id="formAccountDeactivation">
          {{ csrf_field() }}
          <input type="hidden" name="partner_uuid" id="partner_uuid" value="{{$partnerData->uuid}}">
          <div class="form-check mb-3">
            <input class="form-check-input" type="checkbox" name="accountDeactivation" id="accountDeactivation" />
            <label class="form-check-label" for="accountDeactivation">I confirm my partner deactivation</label>
          </div>
          <button type="button" id="buttonDeactivation" disabled class="btn btn-danger" data-bs-toggle="modal" data-bs-target="#nonActiveAccount">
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
                    <h2 class="modal-title text-center" id="modalCenterTitle">Are you sure to Deactivate this partner?</h2>
                    <span class="modal-title-textbox modal-title-textbox--warning text-black text-center">
                      Remember that partner deactivation carries inherent risks, and is critical to maintaining the security. Proceed with caution and diligence to ensure safe reintegration into your platform.
                    </span>
                  </div>
                </div>
                <div class="modal-footer">
                  <button type="button" class="btn btn-outline-secondary w-50" data-bs-dismiss="modal">Close</button>
                  <button type="submit" class="btn btn-danger w-50">Deactivate</button>
                </div>
              </div>
            </div>
          </div>
          <!-- Modal -->
        </form>
      </div>
      @endif
    </div>
    <!-- Deactive Account -->
  </div>
  @endsection