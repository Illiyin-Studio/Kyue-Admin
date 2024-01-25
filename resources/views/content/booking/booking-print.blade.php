<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Booking Details</title>
    <!-- <link type="text/css" media="all" rel="stylesheet" href="{{asset('assets/vendor/css/pages/booking-print.css')}}">
    <link type="text/css" media="all" rel="stylesheet" href="{{ asset(mix('assets/vendor/css/core.css')) }}" /> -->
    <!-- <link type="text/css" media="all" rel="stylesheet" href="{{ public_path('assets\vendor\css\core.css') }}" /> -->
    <!-- <link type="text/css" media="all" rel="stylesheet" href="{{ public_path('assets\vendor\css\pages\booking-print.css') }}" /> -->
    <style>
        body{
            background: rgba(67, 89, 113, 0.025);
        }
        .booking-print{
            min-height: 100vh;
            overflow: hidden;
        }
        .booking-print__wrap{
            display: flex;
            flex-direction: column;
            gap: 24px;
            align-items: center;
            padding-top: 56px;
            width: 100vw;
            height: 100vh;
        }

        .card{
            display: flex;
            flex-direction: column;

        }
        .card-body{
            display: flex;
            flex-direction: column;
        }
        ul li{
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
        }
        .order-comment{
            display: flex;
            flex-direction: column;
        }
        .order-calculations-item{
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 8px;
        }
    </style>
</head>
<body>
    <section class="booking-print">
        <div class="booking-print__wrap">
            <!-- <img src="{{ asset('assets/img/illustrations/kyue-logo.png') }}" alt class="h-auto"> -->
            <div class="card mb-4">
                <div class="card-header d-flex flex-column gap-1 justify-content-between align-items-start">    
                    <h5 class="card-title m-0">Booking Code : #{{$dataWithCustomer->data->booking_code}}</h5>
                    <p class="text-body m-0">{{$dataWithService->data->datetime}}</p>
                </div>
                <ul class="card-body pt-4 m-0">
                    @foreach($dataWithService->data->booking_service as $service)
                    <li class="d-flex mb-4">
                        <div class="d-flex w-100 flex-wrap justify-content-between gap-2">
                            <div class="me-2">
                                <h6 class="mb-0">{{$service->name_service}}</h6>
                                <small class="text-muted">{{ $service->range_time}}</small>
                            </div>
                            <div class="user-progress">
                                <span class="order-price">${{$service->price}}</span>
                            </div>
                        </div>
                    </li>
                    @endforeach
                </ul>
                <div class="d-flex justify-content-between align-items-start m-3 mb-2 p-1">
                    <div class="order-comment">
                        <span class="text-heading">Customer Note :</span>
                        <small class="text-muted">{{$dataWithService->data->comment}}</small>
                    </div>
                    <div class="order-calculations">
                        <div class="order-calculations-item">
                            <span class="w-px-100">Subtotal:</span>
                            <span class="text-heading">${{$dataWithService->data->total_booking}}</span>
                        </div>
                        <div class="order-calculations-item">
                            <span class="w-px-100">Discount:</span>
                            <span class="text-heading mb-0">${{$dataWithService->data->total_discount}}</span>
                        </div>
                        <div class="order-calculations-item">
                            <span class="w-px-100">Fee:</span>
                            <span class="text-heading">$0</span>
                        </div>
                        <div class="order-calculations-item">
                            <h6 class="w-px-100 mb-0">Total:</h6>
                            <h6 class="order-total-price mb-0">${{$dataWithService->data->total_payment}}</h6>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</body>
</html>