// Open the login modal
function openModal() {
    document.getElementById("loginModal").style.display = "block";
    fetchData();
}

// for node.js

const express = require('express');
const mysql = require('mysql');

const app = express();
const port = 3000;

const connection = mysql.createConnection({
    host: 'localhost',
    user: 'root',
    password: 'root1234',
    database: 'Users'
});

connection.connect(err => {
    if (err) throw err;
    console.log('Connected to MySQL!');
});

app.get('/fetch-data', (req, res) => {
    connection.query('SELECT * FROM users', (error, results) => {
        if (error) return res.status(500).json({ error: error.message });
        res.json(results);
    });
});

app.listen(port, () => {
    console.log(`Server running at http://localhost:${port}/`);
});

// for node.js

function fetchData(){
    console.log("Fetching...");
}


// Close the login modal
function closeModal() {
    document.getElementById("loginModal").style.display = "none";
}

// Open the logout modal
function openLogoutModal(username) {
    document.getElementById("modalUsername").innerText = username;
    document.getElementById("logoutModal").style.display = "block";
}

// Close the logout modal
function closeLogoutModal() {
    document.getElementById("logoutModal").style.display = "none";
}

// Set a cookie
function setCookie(cname, cvalue, exdays) {
    const d = new Date();
    d.setTime(d.getTime() + (exdays * 24 * 60 * 60 * 1000));
    const expires = "expires=" + d.toUTCString();
    document.cookie = cname + "=" + cvalue + ";" + expires + ";path=/";
}

// Get a cookie
function getCookie(cname) {
    const name = cname + "=";
    const decodedCookie = decodeURIComponent(document.cookie);
    const ca = decodedCookie.split(';');
    for (let i = 0; i < ca.length; i++) {
        let c = ca[i];
        while (c.charAt(0) == ' ') {
            c = c.substring(1);
        }
        if (c.indexOf(name) == 0) {
            return c.substring(name.length, c.length);
        }
    }
    return "";
}

// Delete a cookie by setting expiration date to the past
function deleteCookie(cname) {
    setCookie(cname, "", -1);
}

// Login function
function loginController() {
    const username = document.getElementById("username").value;
    const password = document.getElementById("password").value;

    if (username && password) {
        // Set username as cookie for 7 days
        setCookie("username", username, 7);

        // Change the login button to show username
        updateLoginState(username);

        // Close the modal
        closeModal();
    } else {
        alert("Please enter a username and password.");
    }
}

// Update login button to display username if logged in
function updateLoginState(username) {
    const loginBtn = document.getElementById("loginBtn");
    if (username) {
        loginBtn.innerHTML = username;
        loginBtn.classList.add("logged-in");
        loginBtn.setAttribute("onclick", `openLogoutModal('${username}')`);
    }
}

// Logout function
function logout() {
    // Expire the cookie
    deleteCookie("username");

    // Refresh the page
    location.reload();
}

// Check for cookie and update the UI accordingly
window.onload = function () {
    const username = getCookie("username");
    if (username) {
        updateLoginState(username);
    }
};
