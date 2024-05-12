
function validate()
{

    var email = document.getElementById("email").value.trim();
    var title = document.getElementById("job-title").value.trim();
    var location = document.getElementById("job-location").value.trim();
    var domaine = document.getElementById("domaine").value.trim();
    var type = document.getElementById("job-type").value.trim();
    var salary = parseFloat(document.getElementById("job-salary").value.trim()); // Parse salary as float
    var description = document.getElementById("description").value.trim();
    var deadline = document.getElementById("job-deadline").value.trim();
    alert("Hello");
/*
    // Validate each field individually
      // Validate email format
      if (email === "") {
        document.getElementById("email-error").textContent = "Email is required.";
        return false;
    } else {
        document.getElementById("email-error").textContent = ""; // Clear validation message if email is valid
    }

    var emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    if (!emailRegex.test(email)) {
        document.getElementById("email-error").textContent = "Please enter a valid email address.";
        return false;
    } else {
        document.getElementById("email-error").textContent = ""; // Clear validation message if email format is valid
    }

    // Validate title
    if (title === "") {
        document.getElementById("title-error").textContent = "Job title is required.";
        return false;
    } else {
        document.getElementById("title-error").textContent = ""; // Clear validation message if title is valid
    }

    // Validate location
    if (location === "") {
        document.getElementById("location-error").textContent = "Location is required.";
        return false;
    } else {
        document.getElementById("location-error").textContent = ""; // Clear validation message if location is valid
    }

    // Validate domaine
    if (domaine === "") {
        document.getElementById("domaine-error").textContent = "Domaine is required.";
        return false;
    } else {
        document.getElementById("domaine-error").textContent = ""; // Clear validation message if domaine is valid
    }

    // Validate type
    if (type === "") {
        document.getElementById("type-error").textContent = "Job type is required.";
        return false;
    } else {
        document.getElementById("type-error").textContent = ""; // Clear validation message if type is valid
    }

    // Validate description
    if (description === "") {
        document.getElementById("description-error").textContent = "Job description is required.";
        return false;
    } else {
        document.getElementById("description-error").textContent = ""; // Clear validation message if description is valid
    }
*/
    // Get the current date
// Get the current date in milliseconds since the Unix epoch
var currentDate = new Date();

// Convert the deadline input value to a Date object and get its time in milliseconds since the Unix epoch

console.log("Deadline:", deadline);
console.log("Current Date:", currentDate);
console.log("Deadline Date:", deadlineDate);

// Validate deadline
if (deadline === "") {
    document.getElementById("deadline-error").textContent = "Deadline is required.";
    return false;
} else if (deadline <= currentDate) {
    document.getElementById("deadline-error").textContent = "Deadline must be greater than the current date.";
    return false;
} else {
    document.getElementById("deadline-error").textContent = ""; // Clear validation message if deadline is valid
}


/*
    // Validate job salary
    if (isNaN(salary) || salary <= 0) {
        document.getElementById("salary-error").textContent = "Salary must be a positive number.";
        return false;
    } else {
        document.getElementById("salary-error").textContent = ""; // Clear validation message if salary is valid
    }
    return true; // Form will be submitted if all validations pass
*/
}

function validateFormApply() {
    
alert("valid");
    var choice = document.getElementById("editor-content").value.trim();
    var xpLevel = parseInt(document.getElementsByName("xpLevel")[0].value);
    var coverLetterInput = document.getElementsByName("coverLetter")[0]; 
    var resumeInput = document.getElementsByName("resume")[0]; 


    if (!coverLetterInput.files.length) {
        document.getElementById("coverLetter-error").textContent = "Cover letter file is required.";
        return false;
    } else {
        document.getElementById("coverLetter-error").textContent = ""; // Clear validation message if cover letter file is selected
    }

    // Validate resume file upload
    if (!resumeInput.files.length) {
        document.getElementById("resume-error").textContent = "Resume file is required.";
        return false;
    } else {
        document.getElementById("resume-error").textContent = ""; // Clear validation message if resume file is selected
    }

    return true; 
}


