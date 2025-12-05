$(document).ready(function () {
    $("#regForm").on("submit", function (e) {
        var name = $("#name").val().trim();
        var email = $("#email").val().trim();
        var phone = $("#phone").val().trim();
        var error = "";

        if (name.length < 3) {
            error = "Name must be at least 3 characters long.";
        } else if (!/^\d{10}$/.test(phone)) {
            error = "Phone number must be 10 digits.";
        }

        if (error !== "") {
            e.preventDefault(); // stop form submission
            $("#errorMsg").text(error);
        } else {
            $("#errorMsg").text("");
            // form will submit normally to process.php
        }
    });
});
