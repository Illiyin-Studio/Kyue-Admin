@extends('layouts/contentNavbarLayout')

@section('title', 'Dashboard - Company')

@section('vendor-style')
    <link href="{{ asset('assets/vendor/libs/DataTables/datatables.css') }}" rel="stylesheet">
    <link rel="stylesheet" href="{{asset('assets/vendor/css/pages/page-notification.css')}}">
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
    })
</script>
@endsection

@section('content')
<div class="notification">
    <div class="py-3 mb-4 d-flex align-items-center justify-content-between">
        <!-- <h4 class="fw-bold ">
            <span class="text-muted fw-light">Notification List</span>
        </h4> -->
        <!-- <a class="btn btn-primary text-white">Add Data</a> -->
    </div>

    <div class="card">
        <h4 class="card-header">Notification List</h4>
        <div class="card-body">
            <div class="notification-list">
                @foreach($notifications as $notif)
                    <div class="notification-item">
                        <div class="notification-item-head">
                            <h5 class="notification-item-title">{{$notif->name}}</h5>
                            <p class="notification-item-date text-muted">{{$notif->date}}</p>
                        </div>
                        <p class="notification-item-desc">{{$notif->description}}</p>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
</div>
@endsection
