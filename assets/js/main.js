
// Mobile navigation

const menuToggle = document.getElementById("menu-toggle");
const mobileMenu = document.getElementById("mobile-menu");
const menuIcon = document.getElementById("menu-icon");
const closeIcon = document.getElementById("close-icon");

if (menuToggle && mobileMenu && menuIcon && closeIcon) {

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

}


// Product carousel

const productCarousel = document.querySelector("#product-carousel");
const productDots = document.querySelectorAll(".product-dot");

if (productCarousel && productDots.length) {

    const productCards = productCarousel.children;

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

    productDots.forEach((dot, index) => {

        dot.addEventListener("click", () => {

            if (!productCards[index]) return;

            productCarousel.scrollTo({
                left: productCards[index].offsetLeft - productCards[0].offsetLeft,
                behavior: "smooth"
            });

        });

    });

    productCarousel.addEventListener("scroll", () => {

        if (productCards.length < 2) return;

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

    reviewDots.forEach((dot, index) => {

        dot.addEventListener("click", () => {

            if (!reviewCards[index]) return;

            reviewCarousel.scrollTo({
                left: reviewCards[index].offsetLeft - reviewCards[0].offsetLeft,
                behavior: "smooth"
            });

        });

    });

    reviewCarousel.addEventListener("scroll", () => {

        if (reviewCards.length < 2) return;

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


// Product functionality

function initializeProduct(productSection) {

    // Find elements belonging to this specific product

    const productImage = productSection.querySelector(
        ".product-image, #product-image"
    );

    const colourSwatches = productSection.querySelectorAll(
        ".colour-swatch"
    );

    const selectedColour = productSection.querySelector(
        ".selected-colour, #selected-colour"
    );

    const productVariants = productSection.querySelector(
        ".product-variants, #product-variants"
    );


    // Store the original product image

    const originalImage = productImage?.getAttribute("src");
    const originalAlt = productImage?.alt;
    const originalSrcset = productImage?.getAttribute("srcset");
    const originalSizes = productImage?.getAttribute("sizes");


    // Change the main product image

    function changeProductImage(image, name) {

        if (!productImage || !image) return;

        productImage.removeAttribute("srcset");
        productImage.removeAttribute("sizes");

        productImage.src = image;
        productImage.alt = name || "";

    }


    // Restore the original product image

    function restoreProductImage() {

        if (!productImage || !originalImage) return;

        changeProductImage(originalImage, originalAlt);

        if (originalSrcset) {
            productImage.setAttribute("srcset", originalSrcset);
        }

        if (originalSizes) {
            productImage.setAttribute("sizes", originalSizes);
        }

    }


    // Highlight the selected colour

    function highlightSwatch(swatches, selectedSwatch) {

        swatches.forEach((swatch) => {

            const active = swatch === selectedSwatch;

            swatch.classList.toggle("ring-2", active);
            swatch.classList.toggle("ring-moss-green", active);
            swatch.classList.toggle("ring-offset-2", active);

            swatch.setAttribute("aria-pressed", String(active));

        });

    }


    // Standard product colour selector

    if (selectedColour && colourSwatches.length) {

        colourSwatches.forEach((swatch) => {

            swatch.addEventListener("click", () => {

                changeProductImage(
                    swatch.dataset.image,
                    swatch.dataset.name
                );

                selectedColour.textContent = swatch.dataset.name;

                highlightSwatch(colourSwatches, swatch);

            });

        });

    }


    // Product size variants

    if (productVariants) {

        let variants;

        try {

            variants = JSON.parse(productVariants.dataset.variants);

        } catch (error) {

            console.error("Could not load product variants:", error);

            return;

        }

        const sizeButtons = productVariants.querySelectorAll(
            ".size-button"
        );

        const variantPrice = productSection.querySelector(
            ".variant-price, #variant-price"
        );

        const variantDiscount = productSection.querySelector(
            ".variant-discount, #variant-discount"
        );

        const variantColourGrid = productSection.querySelector(
            ".variant-colour-grid, #variant-colour-grid"
        );

        const variantColourCount = productSection.querySelector(
            ".variant-colour-count, #variant-colour-count"
        );

        const variantSelectedColour = productSection.querySelector(
            ".variant-selected-colour, #variant-selected-colour"
        );

        if (
            !variantPrice ||
            !variantDiscount ||
            !variantColourGrid ||
            !variantColourCount ||
            !variantSelectedColour
        ) {
            return;
        }

        let currentColour = null;


        // Select a variant colour

        function selectVariantColour(swatch) {

            currentColour = swatch.dataset.name;

            changeProductImage(
                swatch.dataset.image,
                swatch.dataset.name
            );

            variantSelectedColour.textContent = currentColour;

            const swatches = variantColourGrid.querySelectorAll(
                ".variant-swatch"
            );

            highlightSwatch(swatches, swatch);

        }


        // Update the product when a size is selected

        function selectSize(size) {

            const variant = variants[size];

            if (!variant) return;


            // Update price and quantity discount

            variantPrice.textContent = variant.pris || "";
            variantDiscount.textContent = variant.maengdepris || "";


            // Highlight the selected size

            sizeButtons.forEach((button) => {

                const active = button.dataset.size === size;

                button.classList.toggle("bg-moss-green", active);
                button.classList.toggle("text-white", active);
                button.classList.toggle("text-moss-green", !active);

                button.setAttribute("aria-pressed", String(active));

            });


            // Update available colours

            const colours = variant.farver || [];

            variantColourCount.textContent =
                colours.length + (colours.length === 1 ? " farve" : " farver");

            variantColourGrid.innerHTML = "";
            variantSelectedColour.textContent = "Vælg farve";

            let matchingSwatch = null;


            // Create the colour swatches

            colours.forEach((colour) => {

                const button = document.createElement("button");

                button.type = "button";

                button.className =
                    "variant-swatch w-full aspect-square rounded-full overflow-hidden cursor-pointer hover:scale-110 transition-transform duration-200";

                button.dataset.image = colour.image;
                button.dataset.name = colour.name;

                button.setAttribute("aria-label", colour.name);
                button.setAttribute("aria-pressed", "false");

                button.title = colour.name;

                const image = document.createElement("img");

                image.src = colour.image;
                image.alt = colour.name;

                image.className =
                    "w-full h-full object-cover scale-125";

                button.appendChild(image);

                variantColourGrid.appendChild(button);


                // Keep the selected colour if it is still available

                if (colour.name === currentColour) {

                    matchingSwatch = button;

                }

            });


            // Restore the selected colour or original image

            if (matchingSwatch) {

                selectVariantColour(matchingSwatch);

            } else {

                currentColour = null;

                restoreProductImage();

            }

        }


        // Listen for size selection

        sizeButtons.forEach((button) => {

            button.addEventListener("click", () => {

                selectSize(button.dataset.size);

            });

        });


        // Listen for colour selection

        variantColourGrid.addEventListener("click", (event) => {

            const swatch = event.target.closest(".variant-swatch");

            if (swatch) {

                selectVariantColour(swatch);

            }

        });

    }

}


// Initialize every product on the category page

const productSections = document.querySelectorAll(".product-section");

if (productSections.length) {

    productSections.forEach((section) => {

        initializeProduct(section);

    });

} else if (
    document.querySelector("#product-image, #product-variants")
) {

    // Support the original single product pages

    initializeProduct(document);

}


// Frame product functionality

function initializeFrameProduct(productSection) {

    const frameVariants = productSection.querySelector(".frame-variants");

    if (!frameVariants) return;

    let frames;

    try {

        frames = JSON.parse(frameVariants.dataset.frames);

    } catch (error) {

        console.error("Could not load frame variants:", error);

        return;

    }

    const sizeButtons = frameVariants.querySelectorAll(".frame-size-button");

    const framePrice = productSection.querySelector(".frame-price");

    const colourSection = productSection.querySelector(".frame-colour-section");

    const colourGrid = productSection.querySelector(".frame-colour-grid");

    const colourCount = productSection.querySelector(".frame-colour-count");

    const selectedColour = productSection.querySelector(".frame-selected-colour");

    const productImage = productSection.querySelector(".product-image");

    if (!framePrice || !colourSection || !colourGrid || !colourCount || !selectedColour) {
        return;
    }

    let currentColour = null;


    // Store the original frame image

    const originalFrameSrc = productImage?.getAttribute("src");
    const originalFrameAlt = productImage?.alt;
    const originalFrameSrcset = productImage?.getAttribute("srcset");
    const originalFrameSizes = productImage?.getAttribute("sizes");


    // Change the frame image

    function changeFrameImage(image, name) {

        if (!productImage || !image) return;

        productImage.removeAttribute("srcset");
        productImage.removeAttribute("sizes");

        productImage.src = image;
        productImage.alt = "Ramme – " + name;

    }


    // Restore the original frame image

    function restoreFrameImage() {

        if (!productImage || !originalFrameSrc) return;

        productImage.removeAttribute("srcset");
        productImage.removeAttribute("sizes");

        productImage.src = originalFrameSrc;
        productImage.alt = originalFrameAlt || "";

        if (originalFrameSrcset) {

            productImage.setAttribute("srcset", originalFrameSrcset);

        }

        if (originalFrameSizes) {

            productImage.setAttribute("sizes", originalFrameSizes);

        }

    }


    // Select a frame colour

    function selectFrameColour(swatch) {

        currentColour = swatch.dataset.frameColour;

        selectedColour.textContent = currentColour;


        // Update the product image

        if (swatch.dataset.image) {

            changeFrameImage(
                swatch.dataset.image,
                currentColour
            );

        } else {

            restoreFrameImage();

        }


        // Highlight the selected colour

        const swatches = colourGrid.querySelectorAll(".frame-swatch");

        swatches.forEach((button) => {

            const active = button === swatch;

            button.classList.toggle("ring-2", active);
            button.classList.toggle("ring-moss-green", active);
            button.classList.toggle("ring-offset-2", active);

            button.setAttribute("aria-pressed", String(active));

        });

    }


    // Select a frame size

    function selectFrameSize(index) {

        const frame = frames[index];

        if (!frame) return;


        // Update the price

        framePrice.textContent = frame.pris || "";


        // Highlight the selected size

        sizeButtons.forEach((button) => {

            const active = button.dataset.frameSize === String(index);

            button.classList.toggle("bg-moss-green", active);
            button.classList.toggle("text-white", active);
            button.classList.toggle("text-moss-green", !active);

            button.setAttribute("aria-pressed", String(active));

        });


        // Update available colours

        const colours = frame.farver || [];

        colourSection.classList.toggle("hidden", colours.length === 0);

        colourCount.textContent =
            colours.length + (colours.length === 1 ? " farve" : " farver");

        colourGrid.innerHTML = "";

        selectedColour.textContent = "Vælg farve";

        let matchingSwatch = null;


        // Generate colour swatches

        colours.forEach((colour) => {

            const button = document.createElement("button");

            button.type = "button";

            button.className =
                "frame-swatch border border-moss-green/30 rounded-full min-w-10 h-10 cursor-pointer hover:scale-110 transition-transform";

            button.dataset.frameColour = colour.name;

            button.dataset.image = colour.image || "";

            button.setAttribute("aria-label", colour.name);
            button.setAttribute("aria-pressed", "false");

            button.title = colour.name;

            if (colour.hex) {

                button.classList.add("w-10");

                button.style.backgroundColor = colour.hex;

            } else {

                button.classList.add("px-3");

                button.textContent = colour.name;

            }

            colourGrid.appendChild(button);


            // Keep the selected colour if still available

            if (colour.name === currentColour) {

                matchingSwatch = button;

            }

        });


        // Restore or reset the selected colour

        if (matchingSwatch) {

            selectFrameColour(matchingSwatch);

        } else {

            currentColour = null;

            restoreFrameImage();

        }

    }


    // Listen for size selection

    sizeButtons.forEach((button) => {

        button.addEventListener("click", () => {

            selectFrameSize(button.dataset.frameSize);

        });

    });


    // Listen for colour selection

    colourGrid.addEventListener("click", (event) => {

        const swatch = event.target.closest(".frame-swatch");

        if (swatch) {

            selectFrameColour(swatch);

        }

    });

}


// Initialize all frame products

document.querySelectorAll(".product-section").forEach((section) => {

    initializeFrameProduct(section);

});
