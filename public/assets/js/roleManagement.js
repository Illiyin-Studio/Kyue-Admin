"use strict";

$(document).ready(function () {
  var currentLevel = `{{ session('level') }}`;
  console.log(currentLevel);
});