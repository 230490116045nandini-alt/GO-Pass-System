function validateForm() {

    var fname = document.getElementById("fname").value.trim();
    var mname = document.getElementById("mname").value.trim();
    var lname = document.getElementById("lname").value.trim();
    var adminid = document.getElementById("adminid").value.trim();
    var email = document.getElementById("email").value.trim();
    var password = document.getElementById("password").value.trim();
    var cpassword = document.getElementById("password").value.trim();
    var mobile = document.getElementById("mobile").value.trim();
    var gender = document.querySelector('input[name="gender"]:checked');
    var error = document.getElementById("error");

    error.innerHTML = "";

    // Check empty fields
    if (fname === "" || mname === "" || lname === "" ||
        adminid === "" || email === "" || password ==="" || cpassword ==="" || mobile === "" || !gender) {

        error.innerHTML = "Please fill all details!";
        return false;
    }

    // Admin ID = exactly 6 digits
    if (!/^\d{6}$/.test(adminid)) {
        error.innerHTML = "Admin ID must be exactly 6 digits!";
        return false;
    }

    // Mobile = exactly 10 digits
    if (!/^\d{10}$/.test(mobile)) {
        error.innerHTML = "Mobile number must be exactly 10 digits!";
        return false;
    }

    // Email validation
    if (!/^\S+@\S+\.\S+$/.test(email)) {
        error.innerHTML = "Enter a valid email address!";
        return false;
    }
    //password
     var pattern = /^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[@$!%*&?]).{8,}$/;
    if (!pattern.test(password)) {
        alert("Password must contain:\n-At least 8 characters\n-one uppercase\n-one lowecase\n-one number\n-one special character!");
        return false;
    }
    //cpssword
    if(password !== cpassword){
        alert("Password and confirm password do not match!");
        return false;
    }


    return true;
}