"use strict";

$(document).ready(function () {
  if ($(".dropdown-notifications").length > 0) {
    initNotification();
  }

  $("#navbar-notification-readAll").on("click", function () {
    $.ajax({
      type: "GET",
      url: "/read-all-notif",
      processData: false,
      contentType: false,
      headers: {
        "X-CSRF-TOKEN": $('meta[name="csrf-token"]').attr("content"),
      },
      success: function (response) {
        $("#navbar-notification-list").empty();
      },
      error: function (xhr) {
        console.log(xhr);
      },
    });
  });

  $("#navbar-notification-list").on("click",".dropdown-notifications-archive",function () {
      let thisButton = $(this);
      var notificationId = thisButton.data("notification-id");
      console.log(notificationId);
      $.ajax({
        url: "/read-notif",
        type: "POST",
        data: { notificationId: notificationId },
        processData: false,
        contentType: false,
        headers: {
          "X-CSRF-TOKEN": $('meta[name="csrf-token"]').attr("content"),
        },
        success: function (response) {
          console.log("deleted");
          thisButton.closest(".dropdown-notifications-item").remove();
        },
        error: function (xhr) {
          console.log(xhr);
        },
      });
    }
  );
});

function initNotification() {
  $.ajax({
    type: "GET",
    url: "/all-notif",
    processData: false,
    contentType: false,
    headers: {
      "X-CSRF-TOKEN": $('meta[name="csrf-token"]').attr("content"),
    },
    success: function (response) {
      $.each(response, (index, value) => {
        $("#navbar-notification-list").append(`
            <li class="list-group-item list-group-item-action dropdown-notifications-item">
                <div class="d-flex">
                    <div class="flex-grow-1">
                        <h6 class="mb-1">${value.name}</h6>
                        <p class="mb-0">${value.description}</p>
                        <small class="text-muted">${value.date}</small>
                    </div>
                    <div class="flex-shrink-0 dropdown-notifications-actions">
                        <a href="javascript:void(0)" class="dropdown-notifications-read"><span class="badge badge-dot"></span></a>
                        <button type="button" class="dropdown-notifications-archive" data-notification-id="${value.id_admin_notifications}"><span class="bx bx-x"></span></button>
                    </div>
                </div>
            </li>
        `);
      });
      var totalNotif = response.length;
      // console.log(totalNotif);
      if(totalNotif > 99){
        totalNotif = 99;
      }
      $("#navbar-notification-count").text(totalNotif);
    },
    error: function (xhr) {
      console.log(xhr);
    },
  });
}
