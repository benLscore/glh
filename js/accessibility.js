function applyPrefs() {

    // Get preferences from local storage

    fontSize = localStorage.getItem("fontSize");
    pageTheme = localStorage.getItem("pageTheme");

    // Apply page zoom

    if (fontSize === "Large") {
        document.documentElement.style.setProperty("--pageZoom", 1.5);
    } else if (fontSize === "Extra Large") {
        document.documentElement.style.setProperty("--pageZoom", 2);
    }

    // Apply page theme

    

    if (pageTheme === "Dark") {

        // Set background colour to black and text colour to yellow
        document.body.style.backgroundColor = "black";
        document.body.style.color = "yellow";

        // Define yellow border colour to be used 
        document.documentElement.style.setProperty("--darkThemeYellow", "yellow");

        // Set the main colour used to be black
        document.documentElement.style.setProperty("--mainColour", "black");

    } else {

        // If the theme is not dark, set the main colour to beige
        document.documentElement.style.setProperty("--mainColour", "beige");

    }

}