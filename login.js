const studentBtn = document.getElementById("studentBtn");
const adminBtn = document.getElementById("adminBtn");

const userLabel = document.getElementById("userLabel");
const userInput = document.getElementById("userInput");
const loginBtn = document.getElementById("loginBtn");
const roleInput = document.getElementById("roleInput"); // hidden input for PHP

// Student button click
studentBtn.addEventListener("click", () => {
    studentBtn.classList.add("active");
    adminBtn.classList.remove("active");

    userLabel.textContent = "Student ID / username";
    userInput.placeholder = "Enter your student ID or username";
    loginBtn.textContent = "Sign In as Student";

    roleInput.value = "student"; // update role for PHP
});

// Admin button click
adminBtn.addEventListener("click", () => {
    adminBtn.classList.add("active");
    studentBtn.classList.remove("active");

    userLabel.textContent = "Admin username";
    userInput.placeholder = "Enter admin username";
    loginBtn.textContent = "Sign In as Admin";

    roleInput.value = "admin"; // update role for PHP
});
