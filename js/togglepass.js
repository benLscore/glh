function togglePass() {

    // Get elements from the page
    passBox = document.getElementById("pass");
    toggle = document.getElementById("toggle");

    // Toggle the password visibility

    if (passBox.type === "password") { // If the password is currently hidden, show the password
        passBox.type = "text";
        toggle.value = "Hide Password";
    } else { // If the password is currently shown, hide the password
        passBox.type = "password";
        toggle.value = "Show Password";
    }


}