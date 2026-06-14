const policyHeaders = document.querySelectorAll(".policy-header");

policyHeaders.forEach(header => {
    header.addEventListener("click", () => {
        const content = header.nextElementSibling;

        if(content.style.display === "block"){
            content.style.display = "none";
        } else {
            content.style.display = "block";
        }
    });
});