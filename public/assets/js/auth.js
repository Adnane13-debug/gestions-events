document.getElementById("loginForm").addEventListener("submit", async (e) => {
    e.preventDefault();

    const formData = new FormData(e.target);

    const response = await fetch("../api/login.php", {
        method: "POST",
        body: formData
    });

    const data = await response.json();

    if (data.success) {
        if (data.role === "admin") {
            window.location.href = "dashboard.php";
        } else {
            window.location.href = "events.php";
        }
    } else {
        const errorBox = document.getElementById("errorBox");
        errorBox.textContent = data.message;
        errorBox.classList.remove("d-none");
    }
});
