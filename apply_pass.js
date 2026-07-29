function validateForm()
{

    let fname = document.getElementById("fname").value.trim();
    let gender = document.querySelector('input[name="gender"]:checked');
    let address = document.getElementById("address").value.trim();
    let pincode = document.getElementById("pincode").value.trim();
    let mobile = document.getElementById("mobile").value.trim();
    let college = document.getElementById("college").value;
    let branch = document.getElementById("branch").value;
    let sem = document.getElementById("sem").value;
    let enroll = document.getElementById("enroll").value.trim();
    let route = document.getElementById("route").value.trim();
    let distance = document.getElementById("distns").value.trim();
    let duration = document.getElementById("duration").value.trim();
    let photo = document.getElementById("photo").value;
    let adhar = document.getElementById("adharno").value.trim();
     let ration = document.getElementById("rationno").value.trim();
      let residence = document.getElementById("reproof").value;
    let declaration = document.getElementById("declaration").checked;

    // Name
    if(fname === ""){
        alert("Enter Full Name");
        return false;
    }

    // Gender
    if(!gender){
        alert("Select Gender");
        return false;
    }

    // Address
    if(address === ""){
        alert("Enter Address");
        return false;
    }

    // Pincode
    if(pincode.length !== 6 || isNaN(pincode)){
        alert("Enter valid 6-digit PIN Code");
        return false;
    }

    // Mobile
    if(mobile.length !== 10 || isNaN(mobile)){
        alert("Enter valid 10-digit Mobile Number");
        return false;
    }

    // College
    if(college === "---Select Collage---"){
        alert("Select College");
        return false;
    }

    // Branch
    if(branch === "---Select Branch---"){
        alert("Select Branch");
        return false;
    }

    // Semester
    if(sem === "---Select Semester---"){
        alert("Select Semester");
        return false;
    }

    // Enrollment
    if(enroll === "" || enroll.length !== 12){
        alert("Enter valid Enrollment Number!");
        return false;
    }

    // Route
    if(route === ""){
        alert("Enter Route");
        return false;
    }

    // Distance
    if(distance === "" || isNaN(distance)){
        alert("Enter valid Distance");
        return false;
    }

    // Duration
    if(duration === ""){
        alert("Enter Pass Duration");
        return false;
    }

    // Photo
    if(photo === ""){
        alert("Upload Passport Photo");
        return false;
    }

    // Aadhaar
    if(adhar.length !== 12 || isNaN(adhar)){
        alert("Enter valid 12-digit Aadhaar Number");
        return false;
    }
    if(ration.trim() === "" && reproof === ""){
        alert("Please provide either Ration Card Number or Residence Proof.");
        return false;
    }
    
    // Declaration
    if(!declaration){
        alert("Please accept declaration");
        return false;
    }

    return true;
} 