const menuToggle = document.getElementById("menu-toggle");
const mobileMenu = document.getElementById("mobile-menu");
const menuIcon = document.getElementById("menu-icon");
const closeIcon = document.getElementById("close-icon");

function setMenu(open) {
    mobileMenu.classList.toggle("hidden", !open);
    menuIcon.classList.toggle("hidden", open);
    closeIcon.classList.toggle("hidden", !open);

    menuToggle.setAttribute("aria-expanded", String(open));
    menuToggle.setAttribute("aria-label", open ? "Luk menu" : "Åbn menu");
}

menuToggle.addEventListener("click", () => {
    const isOpen = menuToggle.getAttribute("aria-expanded") === "true";
    setMenu(!isOpen);
});

document.addEventListener("keydown", (event) => {
    if (event.key === "Escape") {
        setMenu(false);
    }
});

window.matchMedia("(min-width: 1024px)").addEventListener("change", (event) => {
    if (event.matches) {
        setMenu(false);
    }
});

// Product carousel
const productCarousel = document.querySelector("#product-carousel");
const productDots = document.querySelectorAll(".product-dot");

if (productCarousel && productDots.length) {

    const productCards = productCarousel.children;

    // Change the active dot
    function updateProductDots(index) {

        productDots.forEach((dot, i) => {

            const circle = dot.querySelector("span");

            circle.classList.toggle("bg-light-green", i === index);
            circle.classList.toggle("bg-white", i !== index);

            if (i === index) {
                dot.setAttribute("aria-current", "true");
            } else {
                dot.removeAttribute("aria-current");
            }

        });

    }

    // Navigate by clicking the dots
    productDots.forEach((dot, index) => {

        dot.addEventListener("click", () => {

            productCarousel.scrollTo({
                left: productCards[index].offsetLeft - productCards[0].offsetLeft,
                behavior: "smooth"
            });

        });

    });

    // Update the dots when swiping
    productCarousel.addEventListener("scroll", () => {

        const cardWidth =
            productCards[1].offsetLeft - productCards[0].offsetLeft;

        if (cardWidth <= 0) return;

        const index = Math.max(0, Math.min(
            productDots.length - 1,
            Math.round(productCarousel.scrollLeft / cardWidth)
        ));

        updateProductDots(index);

    });

}

// Review carousel
const reviewCarousel = document.querySelector("#review-carousel");
const reviewDots = document.querySelectorAll(".review-dot");

if (reviewCarousel && reviewDots.length) {

    const reviewCards = reviewCarousel.children;

    // Change the active dot
    function updateReviewDots(index) {

        reviewDots.forEach((dot, i) => {

            const circle = dot.querySelector("span");

            circle.classList.toggle("bg-moss-green", i === index);
            circle.classList.toggle("bg-white", i !== index);

            if (i === index) {
                dot.setAttribute("aria-current", "true");
            } else {
                dot.removeAttribute("aria-current");
            }

        });

    }

    // Navigate by clicking the dots
    reviewDots.forEach((dot, index) => {

        dot.addEventListener("click", () => {

            reviewCarousel.scrollTo({
                left: reviewCards[index].offsetLeft - reviewCards[0].offsetLeft,
                behavior: "smooth"
            });

        });

    });

    // Update the dots when swiping
    reviewCarousel.addEventListener("scroll", () => {

        const cardWidth =
            reviewCards[1].offsetLeft - reviewCards[0].offsetLeft;

        if (cardWidth <= 0) return;

        const index = Math.max(0, Math.min(
            reviewDots.length - 1,
            Math.round(reviewCarousel.scrollLeft / cardWidth)
        ));

        updateReviewDots(index);

    });

}

// Product colour selector

const productImage = document.querySelector("#product-image");
const colourSwatches = document.querySelectorAll(".colour-swatch");
const selectedColour = document.querySelector("#selected-colour");

if (productImage && selectedColour && colourSwatches.length) {

    colourSwatches.forEach((swatch) => {

        swatch.addEventListener("click", () => {

            // Change the main product image
            productImage.removeAttribute("srcset");
            productImage.removeAttribute("sizes");
            productImage.src = swatch.dataset.image;
            productImage.alt = swatch.dataset.name;

            // Display the selected colour name
            selectedColour.textContent = swatch.dataset.name;

            // Remove previous selection
            colourSwatches.forEach((item) => {
                item.classList.remove("ring-2", "ring-moss-green", "ring-offset-2");
                item.setAttribute("aria-pressed", "false");
            });

            // Highlight the selected colour
            swatch.classList.add("ring-2", "ring-moss-green", "ring-offset-2");
            swatch.setAttribute("aria-pressed", "true");

        });

    });

}