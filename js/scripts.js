document.addEventListener("DOMContentLoaded", function() {
    const form = document.getElementById("registerForm");
    form.addEventListener("submit", function(event) {
        const email = document.getElementById("email").value;
        const password = document.getElementById("password").value;
        const emailPattern = /^[^@\s]+@[^@\s]+\.[^@\s]+$/;

        if (!emailPattern.test(email)) {
            alert("Please enter a valid email address.");
            event.preventDefault();
        }

        if (password.length < 10 || !/\d/.test(password) || !/[a-zA-Z]/.test(password) || !/[!@#$%^&*]/.test(password)) {
            alert("Password must be at least 10 characters long and contain both alphanumeric and special characters.");
            event.preventDefault();
        }
    });
});


function loadCourses() {
    fetch("php/courses.php")
        .then(response => response.json())
        .then(data => {
            const courseList = document.getElementById("course_list");
            if (data.length > 0) {
                let table = "<table><tr><th>Course Name</th><th>Course Code</th><th>Course Description</th><th>Instructor</th><th>Grade</th></tr>";
                data.forEach(course => {
                    table += `<tr><td>${course.course_name}</td><td>${course.course_code}</td><td>${course.course_description}</td><td>${course.instructor_name}</td><td>${course.grade}</td></tr>`;
                });
                table += "</table>";
                courseList.innerHTML = table;
            } else {
                courseList.innerHTML = "<p>No courses found.</p>";
            }
        });
}

document.addEventListener("DOMContentLoaded", loadCourses);
