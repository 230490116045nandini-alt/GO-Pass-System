function validateForm() {

    var fname = document.getElementById("fname").value.trim();
     var fname = document.getElementById("mname").value.trim();
    var lname = document.getElementById("lname").value.trim();
    var enroll = document.getElementById("enroll").value.trim();
    var year = document.getElementById("year").value.trim();
    var email = document.getElementById("email").value.trim();
    var password = document.getElementById("password").value.trim();
    var cpassword = document.getElementById("password").value.trim();
    var mobile = document.getElementById("mobile").value.trim();
    var error = document.getElementById("error");
   
    error.innerHTML = "";
    if(fname==="" || mname==="" || lname==="" || enroll==="" || year==="" || email==="" || password===""|| cpassword==="" || mobile==="" || collage==="" || department==="" || !gender ){
        error.innerHTML="Please fill above details!";
        return false;
    }

    // First Name
    if (fname === "") {
        error.innerHTML = "First Name is required!";
        return false;
    }

    // Last Name
    if (lname === "") {
        error.innerHTML = "Last Name is required!";
        return false;
    }

    // Enrollment (exactly 1 digits)
    if (!/^\d{12}$/.test(enroll)) {
        error.innerHTML = "Enrollment must be exactly 12 digits!";
        return false;
    }

    // Year (exactly 4 digits)
    if (!/^\d{4}$/.test(year)) {
        error.innerHTML = "Year must be exactly 4 digits!";
        return false;
    }

    // Email validation
    if (!/^\S+@\S+\.\S+$/.test(email)) {
        error.innerHTML = "Enter valid email!";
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

    // Mobile (exactly 10 digits)
    if (!/^\d{10}$/.test(mobile)) {
        error.innerHTML = "Mobile number must be exactly 10 digits!";
        return false;
    }

    return true;
}