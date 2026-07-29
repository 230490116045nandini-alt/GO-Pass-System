function validateForm() {
    let username = document.getElementById("username").value;
    let password = document.getElementById("password").value;
    let error = document.getElementById("error");

    if (username === "" || password === "") {
        error.innerHTML = "All fields are required!";
        return false;
    }
    var pattern = /^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[@$!%*&?]).{8,}$/;
    if (!pattern.test(password)) {
        alert("Password must contain:\n-At least 8 characters\n-one uppercase\n-one lowecase\n-one number\n-one special character!");
        return false;
    }

    return true;
}