@extends('layouts/contentNavbarLayout')

@section('title', 'Dashboard - Categories')

@section('vendor-style')
<link rel="stylesheet" href="{{asset('assets/vendor/css/pages/page-categories.css')}}">
@endsection

@section('vendor-script')
<script src="{{ asset('assets/vendor/libs/masonry/masonry.js') }}"></script>
<script src="{{asset('assets/js/pages-account-settings-account.js')}}"></script>
<!-- <script src="{{asset('assets/js/pages-account-settings-account-2.js')}}"></script> -->
<script src="{{ asset('assets/vendor/libs/DataTables/datatables.min.js') }}"></script>
@endsection

@section('page-script')
<script type="text/javascript">
    const baseuri = '{{env("APP_URL")}}';
    const utoken = $('#utoken').val();

    $(document).ready(function() {
        var originalPlaceholder = "{{asset('assets/img/illustrations/placeholder-img.jpg')}}";
        var originalImageUrl = "";
        var fillableImage = "";
        var currentLevel = '{{ Session('level');}}';

        if (currentLevel == 3) {
            $('li.menu-header span.menu-header-text:contains("Admin")').parent().remove();
            $('li.menu-item a div:contains("Admin")').parent().parent().remove();
        }
        
        function fileToBase64(file, callback) {
            var reader = new FileReader();
            reader.onload = function(e) {
                callback(e.target.result);
            };
            reader.readAsDataURL(file);
        }

        $('.categoryEditButton').on('click', function() {
            const categoryId = $(this).data('category-id');
            $.ajax({
                type: 'GET',
                url: '/categories-show/' + categoryId,
                success: function(response) {
                    $('#categoryEditModal').modal('show');
                    $('.modal-body img#categoriesIconModal').attr('src', response.data.icon);
                    originalImageUrl = response.data.icon;
                    fillableImage = "";
                    $('.modal-body input#categoriesNameModalInput').val(response.data.category);
                    $('.modal-body input#categoriesIdModalInput').val(categoryId);
                },
                error: function(xhr) {
                    console.log(xhr);
                }
            });
        });
        $('#categoriesUpdateForm').submit(function(e) {            
            e.preventDefault();
            // var formData = $(this).serialize();
            var formData = new FormData($(this)[0]);
            formData.append('_token', $('meta[name="csrf-token"]').attr('content'));
            var fileInput = $(this).find('input[name="icon_category"]')[0].files[0];
            var convertedImage;
            if (fileInput) {
                var reader = new FileReader();
                reader.onload = function (e) {
                    convertedImage = e.target.result;
                    formData.append('icon_category', e.target.result);

                    // Continue with the AJAX request after the file has been read
                    $.ajax({
                        type: 'POST',
                        url: '/categories-update',
                        data: formData,
                        processData: false,
                        contentType: false,
                        success: function(response) {
                            $('#categoryEditModal').modal('hide');
                            location.reload();
                        },
                        error: function(xhr) {
                            console.log(xhr);
                        }
                    });
                };
                reader.readAsDataURL(fileInput);
            } else {
                // If no file is selected, proceed with the AJAX request directly
                $.ajax({
                    type: 'POST',
                    url: '/categories-update',
                    data: formData,
                    processData: false,
                    contentType: false,
                    success: function(response) {
                        $('#categoryEditModal').modal('hide');
                        // console.log(response);
                        location.reload();
                    },
                    error: function(xhr) {
                        console.log(xhr);
                    }
                });
            }
        });
        $('#categoriesAddForm').submit(function(e) {
            e.preventDefault();            
            var formData = $(this).serialize();
            var fileInput = $(this).find('input[name="add_icon_category"]')[0].files[0];
            var convertedImage;
            if (fileInput) {
                var reader = new FileReader();
                reader.onload = function (e) {
                    convertedImage = e.target.result;

                    // Continue with the AJAX request after the file has been read
                    addCategoryAjax(formData,convertedImage);
                };
                reader.readAsDataURL(fileInput);
            } else {
                // If no file is selected, proceed with the AJAX request directly
                addCategoryAjax(null);
            }
        });
        function addCategoryAjax(formData, convertedImage) {
            // Append the base64-encoded file to the form data
            if (convertedImage) {
                formData += '&add_icon_category=' + encodeURIComponent(convertedImage);
            }
            console.log(formData, 'store')
            $.ajax({
                type: 'POST',
                url: '/categories-store',
                data: formData,
                success: function (response) {
                    $('#categoryAddModal').modal('hide');
                    location.reload();
                },
                error: function (xhr) {
                    console.log(xhr);
                }
            });
        }

        $('.modal #categoriesAddForm #categories-file-add').on('change', function() {
            var selectedFileStore = this.files[0];
            var imagePreview = $('.modal.show #categoriesIconModalAdd');
            if (selectedFileStore) {
                var reader = new FileReader();
                reader.onload = function(e) {
                    imagePreview.attr('src', e.target.result);
                };
                reader.readAsDataURL(selectedFileStore);

            }
        })
        $('.modal #categoriesAddForm .categories-image-reset').on('click', function() {
            $('.modal.show #categories-file-add').val('');
            $('.modal.show #categoriesIconModalAdd').attr('src', originalPlaceholder);
        })
        $('.modal #categoriesUpdateForm #categories-file-input').on('change', function() {
            var selectedFile = this.files[0];
            var imagePreview = $('.modal.show #categoriesIconModal');
            if (selectedFile) {
                var reader = new FileReader();
                reader.onload = function(e) {
                    imagePreview.attr('src', e.target.result);
                    fillableImage = e.target.result;
                };
                reader.readAsDataURL(selectedFile);
            }
        })
        $('.modal #categoriesUpdateForm .categories-image-reset').on('click', function() {
            if (fillableImage != "") {
                $('.modal.show #categories-file-input').val('');
                $('.modal.show #categoriesIconModal').attr('src', originalImageUrl);
            } else {
                $('.modal.show #categories-file-input').val('');
                $('.modal.show #categoriesIconModal').attr('src', originalPlaceholder);
            }
        })

    })
</script>
@endsection

@section('content')

<!-- Waiting for customing to sass -->
<div class="categories">
    <div class="py-3 d-flex align-items-center justify-content-between">
        <h4 class="fw-bold ">
            <span class="text-muted fw-light">Categories /</span> Dashboard
        </h4>
        @if(Session('level') != 3)
        <div class="">
            <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#categoryAddModal">
                Add Category
            </button>
            <!-- Modal -->
            <div class="modal fade" id="categoryAddModal" tabindex="-1" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered" role="document">
                    <form class="modal-content" id="categoriesAddForm" enctype="multipart/form-data">
                        @csrf
                        <input type="hidden" id="utoken" value="{{ Session::get('token') }}"/> 
                        <div class="modal-header">
                            <h3 class="modal-title w-100 text-center" id="modalCenterTitle">Add Categories</h3>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body">
                            <div class="row ">
                                <div class="col-lg-12">
                                    <div class="d-flex flex-column align-items-center  gap-4">
                                        <img src="{{asset('assets/img/illustrations/placeholder-img.jpg')}}" alt="categories" class="d-block rounded" height="100" width="100" id="categoriesIconModalAdd" />
                                        <div class="button-wrapper">
                                            <label for="categories-file-add" class="btn btn-primary me-2 mb-4" tabindex="0">
                                                <span class="d-none d-sm-block">Upload</span>
                                                <i class="bx bx-upload d-block d-sm-none"></i>
                                                <input type="file" id="categories-file-add" class="account-file-input" name="add_icon_category" accept="image/png, image/jpeg" />
                                            </label>
                                            <button type="button" class="btn btn-outline-secondary categories-image-reset mb-4">
                                                <i class="bx bx-reset d-block d-sm-none"></i>
                                                <span class="d-none d-sm-block">Reset</span>
                                            </button>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-lg-12 mt-3">
                                    <label for="addCategoriesName" class="form-label">Categories Name</label>
                                    <input type="text" id="addCategoriesName" name="add_name_category" class="form-control" placeholder="Enter Categories Name">
                                </div>
                            </div>
                        </div>
                        <div class="modal-footer d-flex">
                            <button type="button" class="btn btn-outline-secondary w-50" data-bs-dismiss="modal">Close</button>
                            <button type="submit" class="btn btn-primary w-50">Add Categories</button>
                        </div>
                    </form>
                </div>
            </div>
            <!-- Modal -->
        </div>
        @endif
    </div>
    <div class="row">
        @foreach($data->data as $d)
        <div class="categories__card-wrapper col-lg-3 col-md-6 col-sm-6 col-xs-12">
            <div class="card categories__card">
                <div class="categories__icon">
                    <img src="{{ $d->icon }}" width="32px" alt="chart success">
                </div>
                @if(Session('level') != 3)
                <div class="categories__icon-pencil">
                    <div role="button" class="categoryEditButton" data-category-id="{{ $d->id_category }}">
                        <i class='p-3 bx bxs-pencil'></i>
                    </div>
                </div>
                @else
                <div style="height: 50px;"></div>
                @endif
                <h4 class="card-header pt-2"><span>{{ $d->category }}</span></h4>
            </div>
        </div>
        @endforeach
        <!-- Modal -->

        <div class="modal fade" id="categoryEditModal" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered" role="document">
                <form class="modal-content" id="categoriesUpdateForm" enctype="multipart/form-data">
                    @csrf
                    <div class="modal-content">
                        <input type="hidden" id="utoken" value="{{ Session::get('token') }}"/> 
                        <div class="modal-header">
                            <h3 class="modal-title w-100 text-center" id="modalCenterTitle">Edit Categories</h3>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body">
                            <div class="row ">
                                <div class="col-lg-12">
                                    <div class="d-flex flex-column align-items-center gap-4">
                                        <img src="{{asset('assets/img/illustrations/placeholder-img.jpg')}}" alt="categories" class="d-block rounded" height="100" width="100" id="categoriesIconModal" />
                                        <input type="hidden" name="id_category" id="categoriesIdModalInput">
                                        <div class="button-wrapper">
                                            <label for="categories-file-input" class="btn btn-primary me-2 mb-4" tabindex="0">
                                                <span class="d-none d-sm-block">Upload</span>
                                                <i class="bx bx-upload d-block d-sm-none"></i>
                                                <input type="file" id="categories-file-input" name="icon_category" class="account-file-input" accept="image/png, image/jpeg" />
                                            </label>
                                            <button type="button" class="btn btn-outline-secondary categories-image-reset mb-4">
                                                <i class="bx bx-reset d-block d-sm-none"></i>
                                                <span class="d-none d-sm-block">Reset</span>
                                            </button>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-lg-12 mt-3">
                                    <label for="categoriesNameModalInput" class="form-label">Categories Name</label>
                                    <input type="text" id="categoriesNameModalInput" name="name_category" class="form-control" placeholder="Edit Categories Name">
                                </div>
                            </div>
                        </div>

                        <div class="modal-footer d-flex">
                            <button type="button" class="btn btn-outline-secondary w-50" data-bs-dismiss="modal">Close</button>
                            <button type="submit" form="categoriesUpdateForm" class="btn btn-primary w-50">Edit Categories</button>
                        </div>

                    </div>
                </form>
            </div>
        </div>

        <!-- Modal -->
    </div>
</div>

<!-- Waiting for customing to sass -->
@endsection