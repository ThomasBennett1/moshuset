document.addEventListener("DOMContentLoaded", () => {

    const gallery = document.getElementById("gallery-grid");

    if (!gallery) return;

    const images = Array.from(
        gallery.querySelectorAll(".gallery-image")
    );

    const lightbox = document.getElementById("gallery-lightbox");
    const lightboxImage = document.getElementById("gallery-lightbox-image");
    const closeButton = document.getElementById("gallery-close");
    const prevButton = document.getElementById("gallery-prev");
    const nextButton = document.getElementById("gallery-next");
    const counter = document.getElementById("gallery-counter");

    if (images.length === 0) return;

    let currentIndex = 0;
    let lastFocusedElement = null;
    let previousOverflow = "";

    // Display selected image
    function showImage(index) {

        currentIndex = (index + images.length) % images.length;

        const selectedImage = images[currentIndex];

        lightboxImage.src = selectedImage.dataset.full;
        lightboxImage.alt = selectedImage.dataset.alt || "";

        counter.textContent = `${currentIndex + 1} / ${images.length}`;

    }

    // Open lightbox
    function openLightbox(index) {

        lastFocusedElement = document.activeElement;
        previousOverflow = document.body.style.overflow;

        showImage(index);

        lightbox.classList.remove("hidden");
        lightbox.classList.add("flex");

        document.body.style.overflow = "hidden";

        closeButton.focus();

    }

    // Close lightbox
    function closeLightbox() {

        lightbox.classList.add("hidden");
        lightbox.classList.remove("flex");

        document.body.style.overflow = previousOverflow;

        lightboxImage.removeAttribute("src");

        if (lastFocusedElement) {
            lastFocusedElement.focus();
        }

    }

    // Previous image
    function previousImage() {

        showImage(currentIndex - 1);

    }

    // Next image
    function nextImage() {

        showImage(currentIndex + 1);

    }

    // Open image when clicked
    images.forEach((image, index) => {

        image.addEventListener("click", () => {

            openLightbox(index);

        });

    });

    // Navigation buttons
    closeButton.addEventListener("click", closeLightbox);
    prevButton.addEventListener("click", previousImage);
    nextButton.addEventListener("click", nextImage);

    // Hide navigation if there is only one image
    if (images.length === 1) {

        prevButton.classList.add("hidden");
        nextButton.classList.add("hidden");
        counter.classList.add("hidden");

    }

    // Close when clicking outside the image
    lightbox.addEventListener("click", (event) => {

        if (event.target === lightbox) {

            closeLightbox();

        }

    });

    // Keyboard controls
    document.addEventListener("keydown", (event) => {

        if (lightbox.classList.contains("hidden")) return;

        if (event.key === "Escape") {

            closeLightbox();

        }

        if (event.key === "ArrowLeft") {

            event.preventDefault();
            previousImage();

        }

        if (event.key === "ArrowRight") {

            event.preventDefault();
            nextImage();

        }

        // Keep keyboard focus inside the lightbox
        if (event.key === "Tab") {

            const buttons = [
                closeButton,
                prevButton,
                nextButton
            ].filter(button => !button.classList.contains("hidden"));

            const first = buttons[0];
            const last = buttons[buttons.length - 1];

            if (event.shiftKey && document.activeElement === first) {

                event.preventDefault();
                last.focus();

            } else if (!event.shiftKey && document.activeElement === last) {

                event.preventDefault();
                first.focus();

            }

        }

    });

    // Mobile swipe functionality
    let touchStartX = 0;
    let touchStartY = 0;

    lightboxImage.addEventListener("touchstart", (event) => {

        touchStartX = event.changedTouches[0].screenX;
        touchStartY = event.changedTouches[0].screenY;

    }, { passive: true });

    lightboxImage.addEventListener("touchend", (event) => {

        const touchEndX = event.changedTouches[0].screenX;
        const touchEndY = event.changedTouches[0].screenY;

        const differenceX = touchStartX - touchEndX;
        const differenceY = touchStartY - touchEndY;

        if (
            Math.abs(differenceX) > 50 &&
            Math.abs(differenceX) > Math.abs(differenceY)
        ) {

            if (differenceX > 0) {

                nextImage();

            } else {

                previousImage();

            }

        }

    }, { passive: true });

});