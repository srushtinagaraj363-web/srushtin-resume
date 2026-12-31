$(function () {
  $("#regForm").on("submit", function (e) {
    var message = "";
    $(".invalid").removeClass("invalid");

    $(this).find("input:not([type=radio]), select, textarea").each(function () {
      if ($.trim($(this).val()) === "") {
        $(this).addClass("invalid");
        message = "Please fill in all fields.";
      }
    });

    if (!message && !$("input[name=gender]:checked").length) {
      message = "Please select a gender.";
    }
    if (!message && !/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test($.trim($("#email").val()))) {
      $("#email").addClass("invalid");
      message = "Enter a valid email address.";
    }
    if (!message && !/^\d{10}$/.test($.trim($("#phone").val()))) {
      $("#phone").addClass("invalid");
      message = "Phone number must be 10 digits.";
    }

    if (message) {
      e.preventDefault();
      $("#error").text(message);
    }
  });
});
