// fitur dark mode
const toggleDark = document.getElementById("toggleDark");
const label = document.querySelector('label[for="toggleDark"]');

// load dari localStorage
if (localStorage.getItem("theme") === "dark") {
    document.body.classList.add("dark-mode");
    toggleDark.checked = true;
}

toggleDark.addEventListener("change", () => {
    if (toggleDark.checked) {
        document.body.classList.add("dark-mode");
        localStorage.setItem("theme", "dark");
    } else {
        document.body.classList.remove("dark-mode");
        localStorage.setItem("theme", "light");
    }
});

toggleDark.addEventListener("change", () => {
    const isDark = toggleDark.checked;
    label.textContent = isDark ? "🌙" : "☀️";
});
