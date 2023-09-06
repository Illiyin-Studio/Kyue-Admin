@extends('layouts/contentNavbarLayout')

@section('title', 'Dashboard - Categories')

@section('vendor-style')
    <link rel="stylesheet" href="{{asset('assets/vendor/css/pages/page-categories.css')}}">
    <link href="{{ asset('assets/vendor/libs/DataTables/datatables.css') }}" rel="stylesheet">
@endsection

@section('vendor-script')
    <script src="{{ asset('assets/vendor/libs/masonry/masonry.js') }}"></script>
    <script src="{{asset('assets/js/pages-account-settings-account.js')}}"></script>
    <script src="{{asset('assets/js/pages-account-settings-account-2.js')}}"></script>
    <script src="{{ asset('assets/vendor/libs/DataTables/datatables.min.js') }}"></script>
@endsection

@section('content')
    <div class="py-3 d-flex align-items-center justify-content-between">
        <h4 class="fw-bold ">
            <span class="text-muted fw-light">Categories /</span> Dashboard
        </h4>
        <div class="">
          <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#activeAccount">
            Add Category
          </button>
          <!-- Modal -->
          <div class="modal fade" id="activeAccount" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered" role="document">
              <div class="modal-content">
                <div class="modal-header">
                  <h3 class="modal-title w-100 text-center" id="modalCenterTitle">Add Categories</h3>
                  <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                <!-- Content -->
                  <div class="row ">
                    <div class="col-lg-12">
                        <div class="d-flex flex-column align-items-center  gap-4">
                        <img src="{{asset('assets/img/illustrations/placeholder-img.jpg')}}" alt="categories-avatar" class="d-block rounded" height="100" width="100" id="uploadedAvatar" />
                        <div class="button-wrapper">
                            <label for="upload" class="btn btn-primary me-2 mb-4" tabindex="0">
                                <span class="d-none d-sm-block">Upload</span>
                                <i class="bx bx-upload d-block d-sm-none"></i>
                                <input type="file" id="upload" class="account-file-input" hidden accept="image/png, image/jpeg" />
                            </label>
                            <button type="button" class="btn btn-outline-secondary account-image-reset mb-4">
                                <i class="bx bx-reset d-block d-sm-none"></i>
                                <span class="d-none d-sm-block">Reset</span>
                            </button>
                        </div>
                    </div>
                    </div>
                    <div class="col-lg-12 mt-3">
                      <label for="categoriesName" class="form-label">Categories Name</label>
                      <input type="text" id="categoriesName" class="form-control" placeholder="Enter Categories Name">
                    </div>
                  </div>
                </div>
                <!-- Content -->
                <div class="modal-footer d-flex flex-sm-column">
                  <button type="button" class="btn btn-outline-secondary w-50" data-bs-dismiss="modal">Close</button>
                  <button type="button" class="btn btn-primary w-50">Add Categories</button>
                </div>
              </div>
            </div>
          </div>
        <!-- Modal -->
        </div>
    </div>

    <!-- Waiting for customing to sass -->
    <div class="categories">
        <div class="row">
            <div class="categories__card-wrapper col-lg-3 col-md-6 col-sm-6 col-xs-12">
                <div class="card categories__card">
                    <div class="categories__icon">
                        <img src="{{asset('assets/img/icons/unicons/icon-services-hair.svg')}}" width="32px" alt="chart success">
                    </div>
                    <div class="categories__icon-pencil">
                        <div role="button" data-bs-toggle="modal" data-bs-target="#iconHair">
                            <i class='p-3 bx bxs-pencil' ></i>
                        </div>
                    </div>
                    <h4 class="card-header pt-2"><span>Hair</span></h4>
                    <!-- Modal -->
                    <div class="modal fade" id="iconHair" tabindex="-1" aria-hidden="true">
                        <div class="modal-dialog modal-dialog-centered" role="document">
                        <div class="modal-content">
                            <div class="modal-header">
                            <h3 class="modal-title w-100 text-center" id="modalCenterTitle">Edit Categories</h3>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                            </div>
                            <div class="modal-body">
                            <!-- Content -->
                            <div class="row ">
                                <div class="col-lg-12">
                                    <div class="d-flex flex-column align-items-center gap-4">
                                    <img src="{{asset('assets/img/icons/unicons/icon-services-hair.svg')}}" alt="categories" class="d-block rounded" height="100" width="100" id="uploadedCategories" />
                                    <div class="button-wrapper">
                                        <label for="upload-edit" class="btn btn-primary me-2 mb-4" tabindex="0">
                                            <span class="d-none d-sm-block">Upload</span>
                                            <i class="bx bx-upload d-block d-sm-none"></i>
                                            <input type="file" id="upload-edit" class="categories-file-input" hidden accept="image/png, image/jpeg" />
                                        </label>
                                        <button type="button" class="btn btn-outline-secondary categories-image-reset mb-4">
                                            <i class="bx bx-reset d-block d-sm-none"></i>
                                            <span class="d-none d-sm-block">Reset</span>
                                        </button>
                                    </div>
                                </div>
                                </div>
                                <div class="col-lg-12 mt-3">
                                <label for="categoriesName" class="form-label">Categories Name</label>
                                <input type="text" id="categoriesName" class="form-control" placeholder="Edit Categories Name">
                                </div>
                            </div>
                            </div>
                            <!-- Content -->
                            <div class="modal-footer d-flex">
                            <button type="button" class="btn btn-outline-secondary w-50" data-bs-dismiss="modal">Close</button>
                            <button type="button" class="btn btn-primary w-50">Edit Categories</button>
                            </div>
                        </div>
                        </div>
                    </div>
                    <!-- Modal -->
                </div>
            </div>
            <div class="categories__card-wrapper col-lg-3 col-md-6 col-sm-6 col-xs-12">
                <div class="card categories__card">
                    <div class="categories__icon">
                        <img src="{{asset('assets/img/icons/unicons/icon-services-nails.svg')}}" width="32px" alt="chart success">
                    </div>
                    <div class="categories__icon-pencil">
                        <div role="button"  data-bs-toggle="modal" data-bs-target="#iconHair">
                            <i class='p-3 bx bxs-pencil'></i>
                        </div>
                    </div>
                    <h4 class="card-header pt-2"><span>Nails</span></h4>
                </div>
            </div>
            <div class="categories__card-wrapper col-lg-3 col-md-6 col-sm-6 col-xs-12">
                <div class="card categories__card">
                    <div class="categories__icon">
                        <img src="{{asset('assets/img/icons/unicons/icon-services-waxing.svg')}}" width="32px" alt="chart success">
                    </div>
                    <div class="categories__icon-pencil">
                        <div role="button"  data-bs-toggle="modal" data-bs-target="#iconHair">
                            <i class='p-3 bx bxs-pencil'></i>
                        </div>
                    </div>
                    <h4 class="card-header pt-2"><span>Waxing</span></h4>
                </div>
            </div>
            <div class="categories__card-wrapper col-lg-3 col-md-6 col-sm-6 col-xs-12">
                <div class="card categories__card">
                    <div class="categories__icon">
                        <img src="{{asset('assets/img/icons/unicons/icon-services-beauty.svg')}}" width="32px" alt="chart success">
                    </div>
                    <div class="categories__icon-pencil">
                        <div role="button"  data-bs-toggle="modal" data-bs-target="#iconHair">
                            <i class='p-3 bx bxs-pencil'></i>
                        </div>
                    </div>
                    <h4 class="card-header pt-2"><span>Beauty</span></h4>
                </div>
            </div>
            <div class="categories__card-wrapper col-lg-3 col-md-6 col-sm-6 col-xs-12">
                <div class="card categories__card">
                    <div class="categories__icon">
                        <img src="{{asset('assets/img/icons/unicons/icon-services-barbershop.svg')}}" width="32px" alt="chart success">
                    </div>
                    <div class="categories__icon-pencil">
                        <div role="button"  data-bs-toggle="modal" data-bs-target="#iconHair">
                            <i class='p-3 bx bxs-pencil'></i>
                        </div>
                    </div>
                    <h4 class="card-header pt-2"><span>Barbershop</span></h4>
                </div>
            </div>
            <div class="categories__card-wrapper col-lg-3 col-md-6 col-sm-6 col-xs-12">
                <div class="card categories__card">
                    <div class="categories__icon">
                        <img src="{{asset('assets/img/icons/unicons/icon-services-eyebrows.svg')}}" width="32px" alt="chart success">
                    </div>
                    <div class="categories__icon-pencil">
                        <div role="button"  data-bs-toggle="modal" data-bs-target="#iconHair">
                            <i class='p-3 bx bxs-pencil'></i>
                        </div>
                    </div>
                    <h4 class="card-header pt-2"><span>Eyebrows</span></h4>
                </div>
            </div>
            <div class="categories__card-wrapper col-lg-3 col-md-6 col-sm-6 col-xs-12">
                <div class="card categories__card">
                    <div class="categories__icon">
                        <img src="{{asset('assets/img/icons/unicons/icon-services-massage.svg')}}" width="32px" alt="chart success">
                    </div>
                    <div class="categories__icon-pencil">
                        <div role="button"  data-bs-toggle="modal" data-bs-target="#iconHair">
                            <i class='p-3 bx bxs-pencil'></i>
                        </div>
                    </div>
                    <h4 class="card-header pt-2"><span>Massage</span></h4>
                </div>
            </div>
        </div>
    </div>

    <!-- Waiting for customing to sass -->
@endsection
