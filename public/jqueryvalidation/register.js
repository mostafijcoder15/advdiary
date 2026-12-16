// check only support letter
// jQuery.validator.addMethod("lettersonly", function(value, element) {
//   return this.optional(element) || /^[a-z]+$/i.test(value);
// },'Letter only support');

// bd mobile formate check
jQuery.validator.addMethod("phoneBD", function (phone_number, element) {
  phone_number = phone_number.replace(/\s+/g, "");
  return this.optional(element) || phone_number.length > 10 && phone_number.match(/(^(\+88|0088)?(01){1}[3456789]{1}(\d){8})$/);
}, "Please specify a valid phone number");


    if ($("#userRegisterForm").length > 0) {
        $("#userRegisterForm").validate({
            rules: {
                name: {
                    required: true,
                    maxlength: 32,
                    minlength: 2,
                    // lettersonly: true 
                },
               
                email: {
                    required: true,
                    email: true,
                    maxlength: 40
                },
                phone: {
                    required: true,
                    minlength: 11,
                    maxlength: 11,
                    number: true,
                    phoneBD:true,
                },
                user_type: {
                  required: true,
               },
                reg_date: {
                  required: true,
               },
                password: {
                    required: true,
                    minlength: 8,
                    
                },
                password_confirmation: {
                    required: true,
                    equalTo: "#password"
                },
            },

            messages: {
                name: {
                    required: "Please enter name",
                    maxlength: "Name cannot be more than 32 characters",
                    minlength: "Name cannot be less than 2 characters",
                    // lettersonly: 'Letter only support'
                },
                
                email: {
                    required: "Email is required",
                    email: "Email must be a valid email address",
                    maxlength: "Email cannot be more than 40 characters",
                },
                phone: {
                    required: "Phone number is required",
                    number:    "Only support digits",
                    minlength: "Phone number must be of 11 digits",
                    maxlength: "Phone number must be of 11 digits",
                    
                },
                user_type: {
                  required: "User Type is required",
                  
              },
                reg_date: {
                  required: "Register Date is required",
                  
               },
                password: {
                    required: "Password is required",
                    minlength: "Password must be at least 8 characters",
                  
                },
                password_confirmation: {
                required:  "Confirm password is required",
                equalTo: "Password and confirm password should same"
                },
            },
            
            
           
       
        });
    } 
 

    
    // custom password pattern 
    var myInput = document.getElementById("password");
    var letter = document.getElementById("letter");
    var capital = document.getElementById("capital");
    var specila = document.getElementById("specila");
    var number = document.getElementById("number");
    var length = document.getElementById("length");
    
    // When the user clicks on the password field, show the message box
    myInput.onfocus = function() {
      document.getElementById("message").style.display = "block";
    }
    
    // When the user clicks outside of the password field, hide the message box
    myInput.onblur = function() {
      document.getElementById("message").style.display = "none";
    }
    
    // When the user starts to type something inside the password field
    myInput.onkeyup = function() {
      // Validate lowercase letters
      var lowerCaseLetters = /[a-z]/g;
      if(myInput.value.match(lowerCaseLetters)) {  
        letter.classList.remove("invalid");
        letter.classList.add("valid");
      } else {
        letter.classList.remove("valid");
        letter.classList.add("invalid");
      }
      
      // Validate capital letters
      var upperCaseLetters = /[A-Z]/g;
      if(myInput.value.match(upperCaseLetters)) {  
        capital.classList.remove("invalid");
        capital.classList.add("valid");
      } else {
        capital.classList.remove("valid");
        capital.classList.add("invalid");
      }

      // Validate special letters
      var specialLetters = /[!@#$%^&]/g;
      if(myInput.value.match(specialLetters)) {  
        specila.classList.remove("invalid");
        specila.classList.add("valid");
      } else {
        specila.classList.remove("valid");
        specila.classList.add("invalid");
      }
    
      // Validate numbers
      var numbers = /[0-9]/g;
      if(myInput.value.match(numbers)) {  
        number.classList.remove("invalid");
        number.classList.add("valid");
      } else {
        number.classList.remove("valid");
        number.classList.add("invalid");
      }
      
      // Validate length
      if(myInput.value.length >= 8) {
        length.classList.remove("invalid");
        length.classList.add("valid");
      } else {
        length.classList.remove("valid");
        length.classList.add("invalid");
      }
      // disable/enable signup button
      if((myInput.value.match(lowerCaseLetters)) && (myInput.value.match(upperCaseLetters)) && (myInput.value.match(specialLetters)) && (myInput.value.match(numbers)) && (myInput.value.length >= 8) ){
        $('#signup').attr("disabled",false)
      }else{
        $('#signup').attr("disabled",true)
      }
    }
    
    $("#alert-warning").fadeTo(2000, 500).slideUp(500, function() {
    $("#alert-warning").slideUp(500);
    });

  