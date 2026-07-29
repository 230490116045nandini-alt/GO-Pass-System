// Navbar background change on scroll
window.addEventListener("scroll", function () {
    const header = document.querySelector("header");
    if (window.scrollY > 50) {
        header.style.background = "rgba(0,0,0,0.8)";
    } else {
        header.style.background = "transparent";
    }
});


// Apply Now button click
document.querySelector(".primary-btn").addEventListener("click", function () {
    
    // window.location.href = "apply.html";   // Uncomment when you create apply page
});


// Login Form Validation
document.querySelector(".login-card button").addEventListener("click", function () {

    const username = document.querySelector(".login-card input[type='text']").value;
    const password = document.querySelector(".login-card input[type='password']").value;

    if (username === "" || password === "") {
        alert("Please fill all fields!");
    } else {
        alert("Login Successful!");
        // window.location.href = "dashboard.html";  // Redirect after login
    }
});


// Smooth fade-in animation when page loads
window.addEventListener("load", function () {
    const content = document.querySelector(".hero-content");
    const card = document.querySelector(".login-card");

    content.style.opacity = "0";
    card.style.opacity = "0";

    setTimeout(() => {
        content.style.transition = "1s";
        card.style.transition = "1s";
        content.style.opacity = "1";
        card.style.opacity = "1";
    }, 200);
});