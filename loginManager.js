document.getElementById("loginForm").addEventListener("submit", function (event) {
    event.preventDefault(); // Prevent the default form submission behavior

    const username = document.getElementById("username").value;
    const password = document.getElementById("password").value;
    const role = document.getElementById("profile").value; // Get the selected role from the form

    // Make a POST request to the PHP server with the login details, including the role
    fetch("index.php?action=login", {
        method: "POST",
        headers: { "Content-Type": "application/json" },
        body: JSON.stringify({ username: username, password: password, role: role }) // Include the role in the request
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            // If login is successful, redirect to the URL provided in the response
            window.location.href = data.redirect;
        } else {
            // If login failed, show the error message
            document.getElementById("loginMessage").textContent = data.error;
        }
    })
    .catch(error => {
        console.error("Error:", error);
        document.getElementById("loginMessage").textContent = "An error occurred. Please try again.";
    });
});
