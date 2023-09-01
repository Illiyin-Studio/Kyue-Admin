@extends('layouts/contentNavbarLayout')

@section('title', 'Example Page')

@section('vendor-script')
    <script src="{{ asset('assets/vendor/libs/masonry/masonry.js') }}"></script>
@endsection

@section('content')
    <div class="py-3 mb-4 d-flex align-items-center justify-content-between">
        <h4 class="fw-bold ">
            <span class="text-muted fw-light">Example /</span> page
        </h4>
        <a class="btn btn-primary text-white">Add Data</a>
    </div>

    <div class="card">
        <h4 class="card-header">Data Example</h4>
        <div class="card-body">
            <table class="table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Name</th>
                        <th>Last Active</th>
                        <th>Date</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($dataExample as $item)
                        <tr>
                            <td>{{ $item->name }}</td>
                            <td>{{ $item->description }}</td>
                            <td>{{ $item->date }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
@endsection
