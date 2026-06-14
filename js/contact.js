document.getElementById("contactForm").addEventListener("submit", async function (e) {
    e.preventDefault();

    const name           = document.getElementById("name").value.trim();
    const favorite_sport = document.getElementById("favorite_sport").value.trim();
    const email          = document.getElementById("email").value.trim();
    const phone          = document.getElementById("phone").value.trim();
    const subject        = document.getElementById("subject").value.trim();
    const message        = document.getElementById("message").value.trim();

    if (!name || !email || !message) {
        alert("Please fill in Name, Email, and Message!");
        return;
    }

    try {
        const res = await fetch("php/contact.php", {
            method: "POST",
            headers: { "Content-Type": "application/json" },
            body: JSON.stringify({ name, favorite_sport, email, phone, subject, message })
        });

        const data = await res.json();

        if (data.success) {
            alert("Message sent successfully! 🏆");
            document.getElementById("contactForm").reset();
        } else {
            alert("Error: " + (data.message || "Could not save your message."));
        }
    } catch (err) {
        alert("Network error. Please try again.");
    }
});
