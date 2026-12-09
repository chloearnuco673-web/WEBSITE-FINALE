
// Gallery filters
document.addEventListener("DOMContentLoaded", function () {
    const filterButtons = document.querySelectorAll(".filter-btn");
    const galleryItems = document.querySelectorAll(".gallery-item");

    filterButtons.forEach(function (button) {
        button.addEventListener("click", function () {
            filterButtons.forEach(btn => btn.classList.remove("active"));
            button.classList.add("active");

            const filter = button.dataset.filter;

            galleryItems.forEach(function (item) {
                if (filter === "all" || item.classList.contains(filter)) {
                    item.style.display = "";
                } else {
                    item.style.display = "none";
                }
            });
        });
    });

    // YouTube video modal
    const modal = document.getElementById("videoModal");
    const iframe = document.getElementById("videoFrame");
    const closeButton = document.getElementById("closeVideo");

    document.querySelectorAll(".video-card").forEach(function (card) {
        card.addEventListener("click", function () {
            const videoId = card.dataset.video;

            iframe.src = "https://www.youtube-nocookie.com/embed/" +
                encodeURIComponent(videoId) + "?autoplay=1&rel=0";

            modal.classList.add("show");
        });
    });

    function closeVideo() {
        if (!modal || !iframe) return;

        modal.classList.remove("show");
        iframe.src = "";
    }

    if (closeButton) {
        closeButton.addEventListener("click", closeVideo);
    }

    if (modal) {
        modal.addEventListener("click", function (event) {
            if (event.target === modal) closeVideo();
        });
    }

    document.addEventListener("keydown", function (event) {
        if (event.key === "Escape") closeVideo();
    });

    // Contact form
    const contactForm = document.getElementById("contactForm");

    if (contactForm) {
        contactForm.addEventListener("submit", function (event) {
            event.preventDefault();

            const name = document.getElementById("name").value.trim();
            const email = document.getElementById("email").value.trim();
            const message = document.getElementById("message").value.trim();

            if (!name || !email || !message) {
                alert("Please complete all fields.");
                return;
            }

            const recipient = "your-email@example.com";

            const subject = encodeURIComponent("Heneral Luna Website Message");
            const body = encodeURIComponent(
                "Name: " + name +
                "\nEmail: " + email +
                "\n\nMessage:\n" + message
            );

            window.location.href =
                "mailto:" + recipient + "?subject=" + subject + "&body=" + body;
        });
    }
});
