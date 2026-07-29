// Logout Function
function logout() {
    let confirmLogout = confirm("Are you sure you want to logout?");
    
    if (confirmLogout) {
        alert("Logged out successfully!");
        window.location.href = "go_hompage.html";
    }
}


// (Optional) Show Message Function
function showMessage(msg) {
    alert(msg);
}


// (Optional) Confirm Action (Approve / Reject)
function confirmAction(action) {
    return confirm("Are you sure you want to " + action + "?");
}