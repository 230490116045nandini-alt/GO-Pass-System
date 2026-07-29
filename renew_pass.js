document.addEventListener("DOMContentLoaded", function(){

    const form = document.querySelector("form");

    form.addEventListener("submit", function(e){

        let enroll = document.querySelector("[name='enroll']").value.trim();
        let passid = document.querySelector("[name='passid']").value.trim();
        let mobile = document.querySelector("[name='mobile']").value.trim();
        let duration = document.querySelector("[name='duration']").value;
        let file = document.querySelector("[name='oldpass']").value;

        // Enrollment validation
        if(enroll === ""){
            alert("Please enter Enrollment Number");
            e.preventDefault();
            return;
        }

        // Pass ID validation
        if(passid === ""){
            alert("Please enter Pass ID");
            e.preventDefault();
            return;
        }

        // Mobile validation
        if(mobile.length !== 10 || isNaN(mobile)){
            alert("Enter valid 10-digit mobile number");
            e.preventDefault();
            return;
        }

        // Duration check
        if(duration === ""){
            alert("Please select pass duration");
            e.preventDefault();
            return;
        }

        // File check
        if(file === ""){
            alert("Please upload old pass");
            e.preventDefault();
            return;
        }

        // Success message (optional)
        alert("Form submitted successfully!");
    });

});