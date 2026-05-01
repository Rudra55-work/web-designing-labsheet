// Typing Effect
const text = "Web Developer | MCA Student | AI Enthusiast";
let index = 0;

function typeEffect() {
    if (index < text.length) {
        document.getElementById("typing").innerHTML += text.charAt(index);
        index++;
        setTimeout(typeEffect, 50);
    }
}
typeEffect();

// Scroll function
function scrollToSection(id) {
    document.getElementById(id).scrollIntoView();
}

// Form Validation
function validateForm() {
    let name = document.getElementById("name").value;
    let email = document.getElementById("email").value;
    let msg = document.getElementById("message").value;

    if (name === "" || email === "" || msg === "") {
        document.getElementById("formMsg").innerText = "All fields are required!";
        return false;
    }

    document.getElementById("formMsg").innerText = "Message Sent Successfully!";
    return false;
}