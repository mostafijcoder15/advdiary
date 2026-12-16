if ($("#resetPasswordForm").length > 0) {
    $("#resetPasswordForm").validate({
        rules: {
            password: {
                required: true,
                minlength: 6
            },
            password_confirmation: {
                required: true,
                minlength: 6,
                equalTo: "#password"
            },
        },

        messages: {
            password: {
                required: "New password is required",
                minlength: "Password must be at least 6 characters",
            },
            password_confirmation: {
                required: "Confirm password is required",
                minlength: "Password must be at least 6 characters",
                equalTo: "Passwords do not match",
            },
        },
    })
}

$("#success-alert").fadeTo(2000, 500).slideUp(500, function() {
    $("#success-alert").slideUp(500);
});

$("#info-alert").fadeTo(5000, 1500).slideUp(1500, function() {
    $("#info-alert").slideUp(1500);
});

$("#alert-warning").fadeTo(3000, 500).slideUp(500, function() {
    $("#alert-warning").slideUp(500);
});
