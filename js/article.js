let likeCount = 0;

const likeBtn  = document.getElementById("likeBtn");
const likeText = document.getElementById("likeCount");

if (likeBtn && likeText) {
    likeBtn.addEventListener("click", function() {
        likeCount++;
        likeText.textContent = "Likes: " + likeCount;
    });
}
