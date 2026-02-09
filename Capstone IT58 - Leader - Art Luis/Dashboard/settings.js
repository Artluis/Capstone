function changeTheme() {
    var body = document.body;
    var themeSelect = document.getElementById("theme-select");
    var currentTheme = themeSelect.value;

    // Toggle dark mode class based on the selected theme
    if (currentTheme === "dark") {
        body.classList.add("dark-mode");
        // Store the dark mode state in local storage
        localStorage.setItem('theme', 'dark');
    } else {
        body.classList.remove("dark-mode");
        // If the theme is set to light, remove the stored theme from local storage
        localStorage.removeItem('theme');
    }
}

// Check if a theme is stored in local storage
const storedTheme = localStorage.getItem('theme');

// Apply the stored theme on page load
if (storedTheme === 'dark') {
    document.body.classList.add('dark-mode');
}

function redirect() {
    // Redirect to your PHP script
    window.location.href = 'delete-account.php';
}

