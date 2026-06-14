function searchPost() {
    const input = document.getElementById("searchInput").value.toLowerCase();
    const posts = document.querySelectorAll(".post");

    posts.forEach(post => {
        const text = post.innerText.toLowerCase();
        post.style.display = text.includes(input) ? "block" : "none";
    });
}
