@extends('layouts/contentNavbarLayout')

@section('title', 'User Data List')

@section('vendor-style')
<link href="{{ asset('assets/vendor/libs/DataTables/datatables.css') }}" rel="stylesheet">
<link rel="stylesheet" href="{{asset('assets/vendor/css/pages/app-chat.css')}}">
@endsection

@section('vendor-script')
<script src="{{ asset('assets/vendor/libs/masonry/masonry.js') }}"></script>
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
<div class="app-chat overflow-hidden card">
  <div class="row g-0">
    <!-- Sidebar Left -->
    <div class="col app-chat-sidebar-left app-sidebar overflow-hidden" id="app-chat-sidebar-left">
      <div class="chat-sidebar-left-user sidebar-header d-flex flex-column justify-content-center align-items-center flex-wrap p-4 mt-2">
        <div class="avatar avatar-xl avatar-online">
          <img src="https://demos.themeselection.com/sneat-bootstrap-html-laravel-admin-template/demo/assets/img/avatars/1.png" alt="Avatar" class="rounded-circle">
        </div>
        <h5 class="mt-3 mb-1">John Doe</h5>
        <i class="bx bx-x bx-sm cursor-pointer close-sidebar me-1 fs-4 " data-bs-toggle="offcanvas" aria-controls="" data-bs-target="#app-chat-sidebar-left"></i>
      </div>
      <div class="sidebar-body px-4 pb-4 ps ps--active-y">
        <div class="my-3">
          <span class="text-muted text-uppercase">About</span>
          <textarea id="chat-sidebar-left-user-about" class="form-control chat-sidebar-left-user-about mt-2" rows="5" maxlength="120">Welcome to our salon, where beauty meets relaxation. We offer top-notch hair, skincare, and wellness services for your ultimate pampering experience.</textarea>
        </div>
        <div class="my-4">
          <span class="text-muted text-uppercase">Status</span>
          <div class="d-grid gap-1 mt-2">
            <div class="form-check form-check-success">
              <input name="chat-user-status" class="form-check-input" type="radio" value="active" id="user-active" checked="">
              <label class="form-check-label" for="user-active">Active</label>
            </div>
            <div class="form-check form-check-danger">
              <input name="chat-user-status" class="form-check-input" type="radio" value="busy" id="user-busy">
              <label class="form-check-label" for="user-busy">Busy</label>
            </div>
            <div class="form-check form-check-warning">
              <input name="chat-user-status" class="form-check-input" type="radio" value="away" id="user-away">
              <label class="form-check-label" for="user-away">Away</label>
            </div>
            <div class="form-check form-check-secondary">
              <input name="chat-user-status" class="form-check-input" type="radio" value="offline" id="user-offline">
              <label class="form-check-label" for="user-offline">Offline</label>
            </div>
          </div>
        </div>
        <div class="my-4">
          <span class="text-muted text-uppercase">Settings</span>
          <ul class="list-unstyled d-grid gap-2 mt-2">
            <li class="d-flex justify-content-between align-items-center">
              <div>
                <i class="bx bx-bell me-1"></i>
                <span class="align-middle">Notification</span>
              </div>
              <div class="form-check form-switch mb-0">
                <input class="form-check-input" type="checkbox" id="switchNotification" checked="">
              </div>
            </li>
          </ul>
        </div>
        <div class="d-flex mt-4">
          <button class="btn btn-primary" data-bs-toggle="offcanvas" aria-controls="" data-bs-target="#app-chat-sidebar-left">Logout</button>
        </div>
        <div class="ps__rail-x" style="left: 0px; bottom: 0px;">
          <div class="ps__thumb-x" tabindex="0" style="left: 0px; width: 0px;"></div>
        </div>
        <div class="ps__rail-y" style="top: 0px; height: 518px; right: 0px;">
          <div class="ps__thumb-y" tabindex="0" style="top: 0px; height: 516px;"></div>
        </div>
      </div>
    </div>
    <!-- /Sidebar Left-->

    <!-- Chat & Contacts -->
    <div class="col app-chat-contacts app-sidebar flex-grow-0 overflow-hidden border-end" id="app-chat-contacts">
      <div class="sidebar-header pt-3 px-3 mx-1">
        <div class="d-flex align-items-center me-3 me-lg-0">
          <div class="flex-shrink-0 avatar avatar-online me-2" data-bs-toggle="offcanvas" aria-controls="app-overlay-ex" data-bs-target="#app-chat-sidebar-left">
            <img class="user-avatar rounded-circle cursor-pointer" src="https://demos.themeselection.com/sneat-bootstrap-html-laravel-admin-template/demo/assets/img/avatars/1.png" alt="Avatar">
          </div>
          <div class="flex-grow-1 input-group input-group-merge rounded-pill ms-1">
            <span class="input-group-text" id="basic-addon-search31"><i class="bx bx-search fs-4"></i></span>
            <input type="text" class="form-control chat-search-input" placeholder="Search..." aria-label="Search..." aria-describedby="basic-addon-search31">
          </div>
        </div>
        <i class="bx bx-x cursor-pointer position-absolute top-0 end-0 mt-2 me-1 fs-4 d-lg-none d-block" aria-controls="" data-bs-toggle="offcanvas" data-bs-target="#app-chat-contacts"></i>
      </div>
      <hr class="container-m-nx mt-3 mb-0">
      <div class="sidebar-body">

        <!-- Chats -->
        <ul class="list-unstyled chat-contact-list pt-1" id="chat-list">
          <li class="chat-contact-list-item chat-list-item-0 d-none">
            <h6 class="text-muted mb-0">No Chats Found</h6>
          </li>
          <li class="chat-contact-list-item">
            <a class="d-flex align-items-center">
              <div class="flex-shrink-0 avatar avatar-online">
                <img src="https://demos.themeselection.com/sneat-bootstrap-html-laravel-admin-template/demo/assets/img/avatars/13.png" alt="Avatar" class="rounded-circle">
              </div>
              <div class="chat-contact-info flex-grow-1 ms-3">
                <h6 class="chat-contact-name text-truncate m-0">Waldemar Mannering</h6>
                <p class="chat-contact-status text-truncate mb-0 text-muted">Refer friends. Get rewards.</p>
              </div>
              <small class="text-muted mb-auto">5 Minutes</small>
            </a>
          </li>
          <li class="chat-contact-list-item active">
            <a class="d-flex align-items-center">
              <div class="flex-shrink-0 avatar avatar-offline">
                <img src="https://demos.themeselection.com/sneat-bootstrap-html-laravel-admin-template/demo/assets/img/avatars/2.png" alt="Avatar" class="rounded-circle">
              </div>
              <div class="chat-contact-info flex-grow-1 ms-3">
                <h6 class="chat-contact-name text-truncate m-0">Felecia Rower</h6>
                <p class="chat-contact-status text-truncate mb-0 text-muted">I will purchase it for sure. 👍</p>
              </div>
              <small class="text-muted mb-auto">30 Minutes</small>
            </a>
          </li>
          <li class="chat-contact-list-item ">
            <a class="d-flex align-items-center">
              <div class="flex-shrink-0 avatar avatar-busy">
                <span class="avatar-initial rounded-circle bg-label-success">CM</span>
              </div>
              <div class="chat-contact-info flex-grow-1 ms-3">
                <h6 class="chat-contact-name text-truncate m-0">Calvin Moore</h6>
                <p class="chat-contact-status text-truncate mb-0 text-muted">If it takes long you can mail inbox user</p>
              </div>
              <small class="text-muted mb-auto">1 Day</small>
            </a>
          </li>
        </ul>
        <div class="ps__rail-x" style="left: 0px; bottom: -438px;">
          <div class="ps__thumb-x" tabindex="0" style="left: 0px; width: 0px;"></div>
        </div>
        <div class="ps__rail-y" style="top: 438px; height: 633px; right: 0px;">
          <div class="ps__thumb-y" tabindex="0" style="top: 259px; height: 373px;"></div>
        </div>
      </div>
    </div>
    <!-- /Chat contacts -->

    <!-- Chat History -->
    <div class="col app-chat-history">
      <div class="chat-history-wrapper">
        <div class="chat-history-header border-bottom">
          <div class="d-flex justify-content-between align-items-center">
            <div class="d-flex overflow-hidden align-items-center">
              <i class="bx bx-menu bx-sm cursor-pointer d-lg-none d-block me-2" data-bs-toggle="offcanvas" aria-controls="" data-bs-target="#app-chat-contacts"></i>
              <div class="flex-shrink-0 avatar">
                <img src="https://demos.themeselection.com/sneat-bootstrap-html-laravel-admin-template/demo/assets/img/avatars/2.png" alt="Avatar" class="rounded-circle" data-bs-toggle="offcanvas" aria-controls="" data-bs-target="#app-chat-sidebar-right">
              </div>
              <div class="chat-contact-info flex-grow-1 ms-3">
                <h6 class="m-0">Felecia Rower</h6>
              </div>
            </div>
            <div class="d-flex align-items-center">
              <i class="bx bx-phone-call cursor-pointer d-sm-block d-none me-3 fs-4"></i>
              <i class="bx bx-video cursor-pointer d-sm-block d-none me-3 fs-4"></i>
              <i class="bx bx-search cursor-pointer d-sm-block d-none me-3 fs-4"></i>
              <div class="dropdown">
                <button class="btn p-0" type="button" id="chat-header-actions" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                  <i class="bx bx-dots-vertical-rounded fs-4"></i>
                </button>
                <div class="dropdown-menu dropdown-menu-end" aria-labelledby="chat-header-actions">
                  <a class="dropdown-item" href="javascript:void(0);">View Contact</a>
                  <a class="dropdown-item" href="javascript:void(0);">Mute Notifications</a>
                  <a class="dropdown-item" href="javascript:void(0);">Block Contact</a>
                  <a class="dropdown-item" href="javascript:void(0);">Clear Chat</a>
                  <a class="dropdown-item" href="javascript:void(0);">Report</a>
                </div>
              </div>
            </div>
          </div>
        </div>
        <div class="chat-history-body">
          <ul class="list-unstyled chat-history mb-0">
            <li class="chat-message">
              <div class="d-flex overflow-hidden align-items-end">
                <div class="user-avatar flex-shrink-0 me-3">
                  <div class="avatar avatar-sm">
                    <img src="https://demos.themeselection.com/sneat-bootstrap-html-laravel-admin-template/demo/assets/img/avatars/2.png" alt="Avatar" class="rounded-circle">
                  </div>
                </div>
                <div class="chat-message-wrapper flex-grow-1">
                  <div class="chat-message-inner">
                    <div class="chat-message-text">
                      <p class="mb-0">Hi, I'm interested in booking an appointment at your salon for some services. Can you tell me if you have availability this week?</p>
                    </div>
                  </div>
                  <div class="text-muted mt-1">
                    <small>10:02 AM</small>
                  </div>
                </div>
              </div>
            </li>
            <li class="chat-message chat-message-right">
              <div class="d-flex overflow-hidden align-items-end">
                <div class="chat-message-wrapper flex-grow-1">
                  <div class="chat-message-inner">
                    <div class="chat-message-text">
                      <p class="mb-0">Hello! Thank you for reaching out. We'd be delighted to assist you. 😊</p>
                    </div>
                    <div class="chat-message-text mt-2">
                      <p class="mb-0">We have availability for various services this week. Could you please specify which services you're interested in, and do you have any particular date and time in mind?</p>
                    </div>
                  </div>
                  <div class="text-end text-muted mt-1">
                    <i class="bx bx-check-double text-success"></i>
                    <small>10:00 AM</small>
                  </div>
                </div>
                <div class="user-avatar flex-shrink-0 ms-3">
                  <div class="avatar avatar-sm">
                    <img src="https://demos.themeselection.com/sneat-bootstrap-html-laravel-admin-template/demo/assets/img/avatars/1.png" alt="Avatar" class="rounded-circle">
                  </div>
                </div>
              </div>
            </li>
            <li class="chat-message">
              <div class="d-flex overflow-hidden align-items-end">
                <div class="user-avatar flex-shrink-0 me-3">
                  <div class="avatar avatar-sm">
                    <img src="https://demos.themeselection.com/sneat-bootstrap-html-laravel-admin-template/demo/assets/img/avatars/2.png" alt="Avatar" class="rounded-circle">
                  </div>
                </div>
                <div class="chat-message-wrapper flex-grow-1">
                  <div class="chat-message-inner">
                    <div class="chat-message-text">
                      <p class="mb-0">I'm looking to get a Fresh Cut and a Head Massage. Is there an opening for both services on Friday afternoon?</p>
                    </div>
                  </div>
                  <div class="text-muted mt-1">
                    <small>10:02 AM</small>
                  </div>
                </div>
              </div>
            </li>
            <li class="chat-message chat-message-right">
              <div class="d-flex overflow-hidden align-items-end">
                <div class="chat-message-wrapper flex-grow-1">
                  <div class="chat-message-inner">
                    <div class="chat-message-text">
                      <p class="mb-0">Great choices! Let me check our schedule for you.</p>
                    </div>
                    <div class="chat-message-text mt-2">
                      <p class="mb-0">Yes, we have availability for a Fresh Cut and a Head Massage on Friday afternoon. How about 2:00 PM? Does that work for you?</p>
                    </div>
                  </div>
                  <div class="text-end text-muted mt-1">
                    <i class="bx bx-check-double text-success"></i>
                    <small>10:03 AM</small>
                  </div>
                </div>
                <div class="user-avatar flex-shrink-0 ms-3">
                  <div class="avatar avatar-sm">
                    <img src="https://demos.themeselection.com/sneat-bootstrap-html-laravel-admin-template/demo/assets/img/avatars/1.png" alt="Avatar" class="rounded-circle">
                  </div>
                </div>
              </div>
            </li>
            <li class="chat-message">
              <div class="d-flex overflow-hidden align-items-end">
                <div class="user-avatar flex-shrink-0 me-3">
                  <div class="avatar avatar-sm">
                    <img src="https://demos.themeselection.com/sneat-bootstrap-html-laravel-admin-template/demo/assets/img/avatars/2.png" alt="Avatar" class="rounded-circle">
                  </div>
                </div>
                <div class="chat-message-wrapper flex-grow-1">
                  <div class="chat-message-inner">
                    <div class="chat-message-text">
                      <p class="mb-0">That sounds perfect! Can you please provide me with the pricing for both services?</p>
                    </div>
                  </div>
                  <div class="text-muted mt-1">
                    <small>10:05 AM</small>
                  </div>
                </div>
              </div>
            </li>
            <li class="chat-message chat-message-right">
              <div class="d-flex overflow-hidden align-items-end">
                <div class="chat-message-wrapper flex-grow-1">
                  <div class="chat-message-inner">
                    <div class="chat-message-text">
                      <p class="mb-0">Of course, John! Here are the prices for the services you've requested: <br>- Fresh Cut: $45 <br>- Head Massage: $30</p>
                    </div>
                  </div>
                  <div class="text-end text-muted mt-1">
                    <i class="bx bx-check-double text-success"></i>
                    <small>10:06 AM</small>
                  </div>
                </div>
                <div class="user-avatar flex-shrink-0 ms-3">
                  <div class="avatar avatar-sm">
                    <img src="https://demos.themeselection.com/sneat-bootstrap-html-laravel-admin-template/demo/assets/img/avatars/1.png" alt="Avatar" class="rounded-circle">
                  </div>
                </div>
              </div>
            </li>
            <li class="chat-message">
              <div class="d-flex overflow-hidden align-items-end">
                <div class="user-avatar flex-shrink-0 me-3">
                  <div class="avatar avatar-sm">
                    <img src="https://demos.themeselection.com/sneat-bootstrap-html-laravel-admin-template/demo/assets/img/avatars/2.png" alt="Avatar" class="rounded-circle">
                  </div>
                </div>
                <div class="chat-message-wrapper flex-grow-1">
                  <div class="chat-message-inner">
                    <div class="chat-message-text">
                      <p class="mb-0">Thank you, Emma! That's within my budget. Please go ahead and book me for both services at 2:00 PM on Friday.</p>
                    </div>
                  </div>
                  <div class="text-muted mt-1">
                    <small>10:08 AM</small>
                  </div>
                </div>
              </div>
            </li>
            <li class="chat-message chat-message-right">
              <div class="d-flex overflow-hidden align-items-end">
                <div class="chat-message-wrapper flex-grow-1">
                  <div class="chat-message-inner">
                    <div class="chat-message-text">
                      <p class="mb-0">Fantastic, John! Your appointment is confirmed for a Fresh Cut and a Head Massage at 2:00 PM on Friday. We look forward to pampering you!</p>
                    </div>
                    <div class="chat-message-text mt-2">
                      <p class="mb-0">Is there anything else you'd like to add or any special requests for your appointment?</p>
                    </div>
                  </div>
                  <div class="text-end text-muted mt-1">
                    <i class="bx bx-check-double text-success"></i>
                    <small>10:10 AM</small>
                  </div>
                </div>
                <div class="user-avatar flex-shrink-0 ms-3">
                  <div class="avatar avatar-sm">
                    <img src="https://demos.themeselection.com/sneat-bootstrap-html-laravel-admin-template/demo/assets/img/avatars/1.png" alt="Avatar" class="rounded-circle">
                  </div>
                </div>
              </div>
            </li>
            <li class="chat-message">
              <div class="d-flex overflow-hidden align-items-end">
                <div class="user-avatar flex-shrink-0 me-3">
                  <div class="avatar avatar-sm">
                    <img src="https://demos.themeselection.com/sneat-bootstrap-html-laravel-admin-template/demo/assets/img/avatars/2.png" alt="Avatar" class="rounded-circle">
                  </div>
                </div>
                <div class="chat-message-wrapper flex-grow-1">
                  <div class="chat-message-inner">
                    <div class="chat-message-text">
                      <p class="mb-0">No, that's all for now, Emma. Thank you for your assistance! I can't wait for my salon visit.</p>
                    </div>
                  </div>
                  <div class="text-muted mt-1">
                    <small>10:15 AM</small>
                  </div>
                </div>
              </div>
            </li>
            <li class="chat-message chat-message-right">
              <div class="d-flex overflow-hidden align-items-end">
                <div class="chat-message-wrapper flex-grow-1 w-50">
                  <div class="chat-message-inner">
                    <div class="chat-message-text">
                      <p class="mb-0">You're very welcome, John! We're excited to have you at our salon. If you have any questions or need further assistance before your appointment, feel free to reach out. Have a great day!</p>
                    </div>
                  </div>
                  <div class="text-end text-muted mt-1">
                    <i class="bx bx-check-double"></i>
                    <small>10:15 AM</small>
                  </div>
                </div>
                <div class="user-avatar flex-shrink-0 ms-3">
                  <div class="avatar avatar-sm">
                    <img src="https://demos.themeselection.com/sneat-bootstrap-html-laravel-admin-template/demo/assets/img/avatars/1.png" alt="Avatar" class="rounded-circle">
                  </div>
                </div>
              </div>
            </li>
          </ul>
          <div class="ps__rail-x" style="left: 0px; bottom: -638px;">
            <div class="ps__thumb-x" tabindex="0" style="left: 0px; width: 0px;"></div>
          </div>
          <div class="ps__rail-y" style="top: 638px; height: 549px; right: 0px;">
            <div class="ps__thumb-y" tabindex="0" style="top: 296px; height: 253px;"></div>
          </div>
        </div>
        <!-- Chat message form -->
        <div class="chat-history-footer">
          <form class="form-send-message d-flex justify-content-between align-items-center ">
            <input class="form-control message-input border-0 me-3 shadow-none" placeholder="Type your message here...">
            <div class="message-actions d-flex align-items-center">
              <i class="speech-to-text bx bx-microphone bx-sm cursor-pointer"></i>
              <label for="attach-doc" class="form-label mb-0">
                <i class="bx bx-paperclip bx-sm cursor-pointer mx-3"></i>
                <input type="file" id="attach-doc" hidden="">
              </label>
              <button class="btn btn-primary d-flex send-msg-btn">
                <i class="bx bx-paper-plane me-md-1 me-0"></i>
                <span class="align-middle d-md-inline-block d-none">Send</span>
              </button>
            </div>
          </form>
        </div>
      </div>
    </div>
    <!-- /Chat History -->

    <!-- Sidebar Right -->
    <div class="col app-chat-sidebar-right app-sidebar overflow-hidden" id="app-chat-sidebar-right">
      <div class="sidebar-header d-flex flex-column justify-content-center align-items-center flex-wrap p-4 mt-2">
        <div class="avatar avatar-xl avatar-online">
          <img src="https://demos.themeselection.com/sneat-bootstrap-html-laravel-admin-template/demo/assets/img/avatars/2.png" alt="Avatar" class="rounded-circle">
        </div>
        <h6 class="mt-3 mb-1">Felecia Rower</h6>
        <i class="bx bx-x bx-sm cursor-pointer close-sidebar me-1 fs-4 d-block" data-bs-toggle="offcanvas" aria-controls="" data-bs-target="#app-chat-sidebar-right"></i>
      </div>
      <div class="sidebar-body px-4 pb-4 ps">
        <div class="my-4">
          <span class="text-muted text-uppercase">Personal Information</span>
          <ul class="list-unstyled d-grid gap-2 mt-2">
            <li class="d-flex align-items-center">
              <i class="bx bx-envelope"></i>
              <span class="align-middle ms-2">josephGreen@email.com</span>
            </li>
            <li class="d-flex align-items-center">
              <i class="bx bx-phone-call"></i>
              <span class="align-middle ms-2">+1(123) 456 - 7890</span>
            </li>
          </ul>
        </div>
        <div class="mt-4">
          <span class="text-muted text-uppercase">Options</span>
          <ul class="list-unstyled d-grid gap-2 mt-2">
            <li class="cursor-pointer d-flex align-items-center">
              <i class="bx bx-bookmark"></i>
              <span class="align-middle ms-2">Add Tag</span>
            </li>
            <li class="cursor-pointer d-flex align-items-center">
              <i class="bx bx-star"></i>
              <span class="align-middle ms-2">Important Contact</span>
            </li>
            <li class="cursor-pointer d-flex align-items-center">
              <i class="bx bx-image-alt"></i>
              <span class="align-middle ms-2">Shared Media</span>
            </li>
            <li class="cursor-pointer d-flex align-items-center">
              <i class="bx bx-trash-alt"></i>
              <span class="align-middle ms-2">Delete Contact</span>
            </li>
            <li class="cursor-pointer d-flex align-items-center">
              <i class="bx bx-block"></i>
              <span class="align-middle ms-2">Block Contact</span>
            </li>
          </ul>
        </div>
        <div class="ps__rail-x" style="left: 0px; bottom: 0px;">
          <div class="ps__thumb-x" tabindex="0" style="left: 0px; width: 0px;"></div>
        </div>
        <div class="ps__rail-y" style="top: 0px; right: 0px;">
          <div class="ps__thumb-y" tabindex="0" style="top: 0px; height: 0px;"></div>
        </div>
      </div>
    </div>
    <!-- /Sidebar Right -->

    <div class="app-overlay"></div>
  </div>
</div>
@endsection
@section('page-script')
<script>
  var container = document.querySelector('.chat-history-body');

  // Set the scroll position to the bottom
  container.scrollTop = container.scrollHeight;
</script>
<script>
  "use strict";
  document.addEventListener("DOMContentLoaded", (function() {
    ! function() {
      const e = document.querySelector(".app-chat-contacts .sidebar-body"),
        t = [].slice.call(document.querySelectorAll(".chat-contact-list-item:not(.chat-contact-list-item-title)")),
        a = document.querySelector(".chat-history-body"),
        c = document.querySelector(".app-chat-sidebar-left .sidebar-body"),
        r = document.querySelector(".app-chat-sidebar-right .sidebar-body"),
        l = [].slice.call(document.querySelectorAll(".form-check-input[name='chat-user-status']")),
        s = $(".chat-sidebar-left-user-about"),
        o = document.querySelector(".form-send-message"),
        n = document.querySelector(".message-input"),
        i = document.querySelector(".chat-search-input"),
        d = $(".speech-to-text"),
        u = {
          active: "avatar-online",
          offline: "avatar-offline",
          away: "avatar-away",
          busy: "avatar-busy"
        };

      function h() {
        a.scrollTo(0, a.scrollHeight)
      }

      function m(e, t, a, c) {
        e.forEach((e => {
          let c = e.textContent.toLowerCase();
          a ? -1 < c.indexOf(a) ? (e.classList.add("d-flex"), e.classList.remove("d-none"), t++) : e.classList.add("d-none") : (e.classList.add("d-flex"), e.classList.remove("d-none"), t++)
        })), 0 == t ? c.classList.remove("d-none") : c.classList.add("d-none")
      }
      h(), s.length && s.maxlength({
        alwaysShow: !0,
        warningClass: "label label-success bg-success text-white",
        limitReachedClass: "label label-danger",
        separator: "/",
        validate: !0,
        threshold: 120
      }), l.forEach((e => {
        e.addEventListener("click", (e => {
          let t = document.querySelector(".chat-sidebar-left-user .avatar"),
            a = e.currentTarget.value;
          t.removeAttribute("class"), Helpers._addClass("avatar avatar-xl " + u[a], t);
          let c = document.querySelector(".app-chat-contacts .avatar");
          c.removeAttribute("class"), Helpers._addClass("flex-shrink-0 avatar " + u[a] + " me-3", c)
        }))
      })), t.forEach((e => {
        e.addEventListener("click", (e => {
          t.forEach((e => {
            e.classList.remove("active")
          })), e.currentTarget.classList.add("active")
        }))
      })), i && i.addEventListener("keyup", (e => {
        let t = e.currentTarget.value.toLowerCase(),
          a = document.querySelector(".chat-list-item-0"),
          c = document.querySelector(".contact-list-item-0"),
          r = [].slice.call(document.querySelectorAll("#chat-list li:not(.chat-contact-list-item-title)")),
          l = [].slice.call(document.querySelectorAll("#contact-list li:not(.chat-contact-list-item-title)"));
        m(r, 0, t, a), m(l, 0, t, c)
      })), o.addEventListener("submit", (e => {
        if (e.preventDefault(), n.value) {
          let e = document.createElement("div");
          e.className = "chat-message-text mt-2", e.innerHTML = '<p class="mb-0 text-break">' + n.value + "</p>", document.querySelector("li:last-child .chat-message-wrapper").appendChild(e), n.value = "", h()
        }
      }));
      let p = document.querySelector(".chat-history-header [data-target='#app-chat-contacts']"),
        f = document.querySelector(".app-chat-sidebar-left .close-sidebar");
      if (p.addEventListener("click", (e => {
          f.removeAttribute("aria-controls")
        })), d.length) {
        var v = v || webkitSpeechRecognition;
        if (null != v) {
          var b = new v,
            y = !1;
          d.on("click", (function() {
            const e = $(this);
            b.onspeechstart = function() {
              y = !0
            }, !1 === y && b.start(), b.onerror = function(e) {
              y = !1
            }, b.onresult = function(t) {
              e.closest(".form-send-message").find(".message-input").val(t.results[0][0].transcript)
            }, b.onspeechend = function(e) {
              y = !1, b.stop()
            }
          }))
        }
      }
    }()
  }));
</script>
@endsection