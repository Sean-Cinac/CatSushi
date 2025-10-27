function showPopup(message, isSuccess = false) {
    let popup = document.createElement("div");
    popup.className = "custom-popup" + (isSuccess ? " success" : " error");
    popup.innerHTML = `
        <div class="popup-content">
            <span>${message}</span>
            <button id="closePopupBtn">OK</button>
        </div>
    `;
    document.body.appendChild(popup);
    document.getElementById("closePopupBtn").onclick = function() {
        popup.remove();
    };
    setTimeout(() => {
        if (document.body.contains(popup)) popup.remove();
    }, 4000);
}

document.addEventListener("DOMContentLoaded", function () {
    const registerButton = document.getElementById("registerButton");
    registerButton.addEventListener("click", generateRegisterForm);
});
document.addEventListener("DOMContentLoaded", function () {
    const infoButton = document.getElementById("infoButton");
    infoButton.addEventListener("click", showInfo);
});

console.log("Login script loaded");

document.addEventListener("DOMContentLoaded", function () {
const form = document.querySelector(".login-form");

  form.addEventListener("submit", async function (event) {
    event.preventDefault();
    let username = document.getElementById("username").value;
    let password = document.getElementById("password").value;

    console.log("Username:", username);
    console.log("Password: " + password);

    let formData = new FormData();
    formData.append("username", username);
    formData.append("password", password);

    let fetchUrl = "login_handler.php";
    let fetch_config = {
        method: "POST",
        body: formData
    }
    fetch(fetchUrl, fetch_config)
        .then((response) => response.json())
        .then((data) => {
            console.log(data);

            if (data.loggedIn == true) {
                window.location.href = "../game-main-menu.html";
            } else {
                showPopup("Login failed. Please check your username and password.");
            }

        })
        .catch((error) => {
            console.error("Error:", error);
            showPopup("An error occurred. Please try again.");
        }
        
        );
    });
})

function generateRegisterForm() {
    console.log("Register button clicked");
    let form = document.getElementById("login-formID");
    let formLogin = form.innerHTML;

    form.innerHTML = `
        <h2>Register</h2>
        <label for="username">Username:</label>
        <input type="text" id="username" name="username" required><br><br>
        <label for="password">Password:</label>
        <input type="password" id="password" name="password" required><br><br>
        <button id="registerSubmit" type="submit">Register</button>`

        const registerSubmitButton = document.getElementById("registerSubmit");
        registerSubmitButton.addEventListener("click", handleRegisterSubmit);

    document.getElementById("registerBox").innerHTML = `
        <p>Already have an account?</p>
        <button id="loginButton">Login</button>
    `;

    const loginButton = document.getElementById("loginButton");
    loginButton.addEventListener("click", handleLoginButton);

}
function handleLoginButton() {
    console.log("Login button clicked");
    let form = document.getElementById("login-formID");
    form.innerHTML = `
        <h2>Login</h2>
        <label for="username">Username:</label>
        <input type="text" id="username" name="username" required><br><br>
        <label for="password">Password:</label>
        <input type="password" id="password" name="password" required><br><br>
        <button id="loginSubmit" type="submit">Login</button>`;

    document.getElementById("registerBox").innerHTML = `
        <p>Don't have an account?</p>
        <button id="registerButton">Register</button>
    `;
    document.getElementById("registerButton").addEventListener("click", generateRegisterForm);

}

function showInfo() {
    console.log("Info button clicked");
    let infoBox = document.getElementById("infoBox");
    infoBox.style.display = "block";
    infoBox.innerHTML = `
        <h2>Game Info</h2>
        <p>To log in, please enter your username and password.</p>
        <p>If you don't have an account, you can register by clicking the "Register" button.</p>
        <p>This Game is about building a market of cats that sell sushi, you will start with enough money to buy your very first cat and tool!
        <button id="closeInfoButton">Close</button>
    `;
    document.getElementById("closeInfoButton").addEventListener("click", function() {
        document.getElementById("infoBox").innerHTML = "";
        infoBox.style.display = "none";
    });
}
async function handleRegisterSubmit(event) {
    console.log("Register submit button clicked");
    event.preventDefault();
    let username = document.getElementById("username").value;
    let password = document.getElementById("password").value;

    let formData = new FormData();
    formData.append("username", username);
    formData.append("password", password);

    let fetchUrl = "register_handler.php";
    let fetch_config = {
        method: "POST",
        body: formData
    };

    fetch(fetchUrl, fetch_config)
        .then((response) => response.json())
        .then((data) => {
            console.log(data);

            if (data.registered == true) {
                showPopup("Registration successful! You can now log in.", true);
                setTimeout(() => location.reload(), 1500);
            } else {
                showPopup("Registration failed. Please try again.");
            }
        })
        .catch((error) => {
            console.error("Error:", error);
            showPopup("An error occurred. Please try again.");
        });
}