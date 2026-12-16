if ($("#userLoginForm").length > 0) {
    $("#userLoginForm").validate({
        rules: {
            email: {
                required: true,
                email: true
            },
            password: {
                required: true,
            },
        },

        messages: {
            email: {
                required: "Email is required",
                email: "Email must be a valid email address",
            },
           
            password: {
                required: "Password is required",
            },
          
        },
    })
} 


    $("#success-alert").fadeTo(5000, 1500).slideUp(1500, function() {
      $("#success-alert").slideUp(1500);
    });

    $("#info-alert").fadeTo(2000, 500).slideUp(500, function() {
        $("#info-alert").slideUp(500);
      });

    $("#alert-warning").fadeTo(3000, 500).slideUp(500, function() {
        $("#alert-warning").slideUp(500);
      });









