document.addEventListener("DOMContentLoaded", () => {

    // Contact and order mode

    const modeButtons = document.querySelectorAll(".contact-mode-button");
    const contactPanel = document.getElementById("contact-panel");
    const orderPanel = document.getElementById("order-panel");

    if (!modeButtons.length || !contactPanel || !orderPanel) {
        return;
    }

    function setContactMode(mode) {

        const isOrder = mode === "bestilling";

        contactPanel.classList.toggle("hidden", isOrder);
        orderPanel.classList.toggle("hidden", !isOrder);

        modeButtons.forEach((button) => {

            const active = button.dataset.contactMode === mode;

            button.classList.toggle("bg-moss-green", active);
            button.classList.toggle("text-white", active);
            button.classList.toggle("bg-transparent", !active);
            button.classList.toggle("text-moss-green", !active);

            button.setAttribute("aria-pressed", String(active));

        });

    }

    modeButtons.forEach((button) => {

        button.addEventListener("click", () => {

            setContactMode(button.dataset.contactMode);

        });

    });

    const params = new URLSearchParams(window.location.search);

    setContactMode(
        params.get("type") === "bestilling"
            ? "bestilling"
            : "kontakt"
    );


    // Retrieve product data

    const dataElement = document.getElementById("moshuset-order-data");

    if (!dataElement) return;

    let products;

    try {

        products = JSON.parse(dataElement.textContent);

    } catch (error) {

        console.error("Could not load order products:", error);

        return;

    }


    // Category selection

    const categoryButtons = document.querySelectorAll(".order-category-button");
    const productGroups = document.querySelectorAll(".order-product-group");
    const productCards = document.querySelectorAll(".order-product-card");


    // Configuration elements

    const configuration = document.getElementById("order-configuration");

    const selectedImage = document.getElementById("order-selected-image");
    const selectedName = document.getElementById("order-selected-name");

    const variantSection = document.getElementById("order-variant-section");
    const variantLabel = document.getElementById("order-variant-label");
    const variantOptions = document.getElementById("order-variant-options");

    const selectedPrice = document.getElementById("order-selected-price");
    const selectedDiscount = document.getElementById("order-selected-discount");
    const selectedContents = document.getElementById("order-selected-contents");

    const colourSection = document.getElementById("order-colour-section");
    const selectedColourLabel = document.getElementById("order-selected-colour");
    const colourCount = document.getElementById("order-colour-count");
    const colourOptions = document.getElementById("order-colour-options");


    // Personal wishes

    const personalSection = document.getElementById("order-personal-section");
    const personalWishes = document.getElementById("order-personal-wishes");


    // Quantity elements

    const quantityDisplay = document.getElementById("order-quantity");
    const quantityMinus = document.getElementById("order-quantity-minus");
    const quantityPlus = document.getElementById("order-quantity-plus");

    const addButton = document.getElementById("order-add-product");
    const selectionMessage = document.getElementById("order-selection-message");


    // Current product selection

    let selectedProduct = null;
    let selectedVariant = null;
    let selectedColour = null;
    let quantity = 1;


    // Switch product category

    function selectCategory(category) {

        categoryButtons.forEach((button) => {

            const active = button.dataset.orderCategory === category;

            button.classList.toggle("bg-moss-green", active);
            button.classList.toggle("text-white", active);
            button.classList.toggle("text-moss-green", !active);

            button.setAttribute("aria-pressed", String(active));

        });

        productGroups.forEach((group) => {

            const active = group.dataset.orderProducts === category;

            group.classList.toggle("hidden", !active);

        });


        // Reset current product configuration

        selectedProduct = null;
        selectedVariant = null;
        selectedColour = null;
        quantity = 1;

        personalWishes.value = "";
        personalWishes.required = false;
        personalSection.classList.add("hidden");

        configuration.classList.add("hidden");

        addButton.disabled = true;

        selectionMessage.textContent = "";

        productCards.forEach((card) => {

            card.classList.remove("border-moss-green");
            card.classList.add("border-transparent");

            card.setAttribute("aria-pressed", "false");

        });

    }

    categoryButtons.forEach((button) => {

        button.addEventListener("click", () => {

            selectCategory(button.dataset.orderCategory);

        });

    });


    // Update selected product image

    function updateImage(image, name) {

        if (!image) {

            selectedImage.removeAttribute("src");
            selectedImage.classList.add("hidden");

            return;

        }

        selectedImage.src = image;
        selectedImage.alt = name || "";

        selectedImage.classList.remove("hidden");

    }


    // Retrieve currently available colours

    function getAvailableColours() {

        if (!selectedProduct) return [];

        if (selectedVariant) {

            return selectedVariant.colours || [];

        }

        return selectedProduct.colours || [];

    }


    // Check whether the configuration is complete

    function updateAddButton() {

        if (!selectedProduct) {

            addButton.disabled = true;

            return;

        }

        const requiresVariant = selectedProduct.variants.length > 0;
        const requiresColour = getAvailableColours().length > 0;
        const requiresPersonalWishes = selectedProduct.personalised;


        if (requiresVariant && !selectedVariant) {

            addButton.disabled = true;

            selectionMessage.textContent =
                "Vælg en produktvariant.";

            return;

        }

        if (requiresColour && !selectedColour) {

            addButton.disabled = true;

            selectionMessage.textContent =
                "Vælg en farve for at fortsætte.";

            return;

        }

        if (
            requiresPersonalWishes &&
            !personalWishes.value.trim()
        ) {

            addButton.disabled = true;

            selectionMessage.textContent =
                "Beskriv dine ønsker for at fortsætte.";

            return;

        }

        addButton.disabled = false;

        selectionMessage.textContent = "";

    }


    // Validate personal wishes while typing

    personalWishes.addEventListener("input", () => {

        updateAddButton();

    });


    // Show or hide personal wishes

    function updatePersonalSection() {

        const isPersonalised =
            Boolean(selectedProduct && selectedProduct.personalised);

        personalSection.classList.toggle(
            "hidden",
            !isPersonalised
        );

        personalWishes.required = isPersonalised;

        personalWishes.value = "";

    }


    // Update product pricing

    function updatePricing() {

        if (!selectedProduct) return;

        const price = selectedVariant
            ? selectedVariant.price
            : selectedProduct.price;

        const discount = selectedVariant
            ? selectedVariant.discount
            : "";

        selectedPrice.textContent =
            price || "Pris på forespørgsel";

        selectedDiscount.textContent =
            discount || "";

        selectedDiscount.classList.toggle(
            "hidden",
            !discount
        );

        let contents = "";

        if (selectedProduct.type === "standard") {

            contents = selectedProduct.contents || "";

        } else if (selectedVariant) {

            contents = selectedVariant.dimensions || "";

        }

        selectedContents.textContent = contents;

        selectedContents.classList.toggle(
            "hidden",
            !contents
        );

    }


    // Select a colour

    function selectColour(colour, button) {

        selectedColour = colour;

        selectedColourLabel.textContent = colour.name;

        if (colour.image) {

            updateImage(
                colour.image,
                selectedProduct.name + " – " + colour.name
            );

        } else {

            updateImage(
                selectedProduct.image,
                selectedProduct.name
            );

        }

        colourOptions.querySelectorAll("button").forEach((swatch) => {

            const active = swatch === button;

            swatch.classList.toggle("ring-2", active);
            swatch.classList.toggle("ring-moss-green", active);
            swatch.classList.toggle("ring-offset-2", active);

            swatch.setAttribute("aria-pressed", String(active));

        });

        updateAddButton();

    }


    // Generate available colour swatches

    function renderColours() {

        const colours = getAvailableColours();

        colourOptions.innerHTML = "";

        selectedColourLabel.textContent = "Vælg farve";

        colourCount.textContent =
            colours.length +
            (colours.length === 1 ? " farve" : " farver");

        colourSection.classList.toggle(
            "hidden",
            colours.length === 0
        );

        const isFrame = selectedProduct.type === "frame";

        colourOptions.className = isFrame
            ? "flex flex-wrap gap-3"
            : "grid grid-cols-6 sm:grid-cols-8 gap-3";

        let matchingColour = null;
        let matchingButton = null;

        colours.forEach((colour) => {

            const button = document.createElement("button");

            button.type = "button";
            button.title = colour.name;

            button.setAttribute("aria-label", colour.name);
            button.setAttribute("aria-pressed", "false");


            // Frame colour swatches

            if (isFrame) {

                button.className =
                    "min-w-10 h-10 rounded-full border border-moss-green/30 cursor-pointer hover:scale-110 transition-transform";

                if (colour.hex) {

                    button.classList.add("w-10");

                    button.style.backgroundColor = colour.hex;

                } else {

                    button.classList.add("px-3");

                    button.textContent = colour.name;

                }

            } else if (colour.image) {

                // Moss colour images

                button.className =
                    "w-full aspect-square rounded-full overflow-hidden cursor-pointer hover:scale-110 transition-transform";

                const image = document.createElement("img");

                image.src = colour.image;
                image.alt = colour.name;
                image.loading = "lazy";

                image.className =
                    "w-full h-full object-cover scale-125";

                button.appendChild(image);

            } else {

                // Fallback for colours without images

                button.className =
                    "col-span-2 min-h-10 rounded-lg border border-moss-green px-2 py-2 text-xs cursor-pointer";

                button.textContent = colour.name;

            }

            button.addEventListener("click", () => {

                selectColour(colour, button);

            });

            colourOptions.appendChild(button);


            // Preserve selected colour if still available

            if (
                selectedColour &&
                (
                    colour.id && selectedColour.id
                        ? colour.id === selectedColour.id
                        : colour.name === selectedColour.name
                )
            ) {

                matchingColour = colour;
                matchingButton = button;

            }

        });

        if (matchingColour && matchingButton) {

            selectColour(matchingColour, matchingButton);

        } else {

            selectedColour = null;

            updateImage(
                selectedProduct.image,
                selectedProduct.name
            );

        }

        updateAddButton();

    }


    // Select a size or weight variant

    function selectVariant(index) {

        const variant = selectedProduct.variants[index];

        if (!variant) return;

        selectedVariant = variant;

        variantOptions.querySelectorAll("button").forEach((button) => {

            const active =
                button.dataset.variantIndex === String(index);

            button.classList.toggle("bg-moss-green", active);
            button.classList.toggle("text-white", active);
            button.classList.toggle("text-moss-green", !active);

            button.setAttribute("aria-pressed", String(active));

        });

        updatePricing();

        renderColours();

        updateAddButton();

    }


    // Generate size and weight buttons

    function renderVariants() {

        variantOptions.innerHTML = "";

        const variants = selectedProduct.variants || [];

        variantSection.classList.toggle(
            "hidden",
            variants.length === 0
        );

        variantLabel.textContent =
            selectedProduct.type === "weight"
                ? "Vælg mængde"
                : "Vælg størrelse";

        if (!variants.length) {

            selectedVariant = null;

            updatePricing();

            renderColours();

            return;

        }

        variants.forEach((variant, index) => {

            const button = document.createElement("button");

            button.type = "button";

            button.dataset.variantIndex = index;

            button.className =
                "border border-moss-green rounded-lg py-3 px-4 font-medium text-moss-green cursor-pointer transition-colors hover:bg-light-green hover:text-moss-green";

            button.setAttribute("aria-pressed", "false");

            const label = document.createElement("span");

            label.className = "block";

            label.textContent = variant.label;

            button.appendChild(label);

            if (variant.dimensions) {

                const dimensions = document.createElement("span");

                dimensions.className =
                    "block text-xs font-normal mt-1";

                dimensions.textContent = variant.dimensions;

                button.appendChild(dimensions);

            }

            button.addEventListener("click", () => {

                selectVariant(index);

            });

            variantOptions.appendChild(button);

        });


        // Select first available variant

        selectVariant(0);

    }


    // Update quantity display

    function updateQuantity() {

        quantityDisplay.textContent = quantity;

        quantityMinus.disabled = quantity <= 1;
        quantityPlus.disabled = quantity >= 999;

        quantityMinus.classList.toggle(
            "opacity-40",
            quantity <= 1
        );

        quantityPlus.classList.toggle(
            "opacity-40",
            quantity >= 999
        );

    }

    quantityMinus.addEventListener("click", () => {

        quantity = Math.max(1, quantity - 1);

        updateQuantity();

    });

    quantityPlus.addEventListener("click", () => {

        quantity = Math.min(999, quantity + 1);

        updateQuantity();

    });


    // Select an individual product

    function selectProduct(productId) {

        const product = products[productId];

        if (!product) return;

        selectedProduct = product;
        selectedVariant = null;
        selectedColour = null;
        quantity = 1;

        productCards.forEach((card) => {

            const active =
                card.dataset.orderProduct === String(productId);

            card.classList.toggle("border-moss-green", active);
            card.classList.toggle("border-transparent", !active);

            card.setAttribute("aria-pressed", String(active));

        });

        selectedName.textContent = product.name;

        updateImage(product.image, product.name);

        updateQuantity();

        updatePersonalSection();

        renderVariants();

        updateAddButton();

        configuration.classList.remove("hidden");

        configuration.scrollIntoView({

            behavior: "smooth",
            block: "start"

        });

    }

    productCards.forEach((card) => {

        card.addEventListener("click", () => {

            selectProduct(card.dataset.orderProduct);

        });

    });


    // Order list elements

    const orderSummary = document.getElementById("order-summary");
    const orderList = document.getElementById("order-list");
    const orderEmpty = document.getElementById("order-empty");
    const orderActions = document.getElementById("order-actions");

    const totalQuantity = document.getElementById("order-total-quantity");

    const clearOrderButton = document.getElementById("order-clear");
    const addMoreButton = document.getElementById("order-add-more");


    // Store selected products

    let orderItems = [];


    // Create unique identifier for each configuration

    function getItemKey(product, variant, colour, wishes) {

        return JSON.stringify([

            product.id,

            variant ? variant.label : "",

            colour ? colour.id || colour.name : "",

            wishes || ""

        ]);

    }


    // Create an HTML element

    function createElement(tag, className, text) {

        const element = document.createElement(tag);

        if (className) {
            element.className = className;
        }

        if (text !== undefined) {
            element.textContent = text;
        }

        return element;

    }


    // Render the order list

    function renderOrder() {

        orderList.innerHTML = "";

        const hasItems = orderItems.length > 0;

        orderEmpty.classList.toggle("hidden", hasItems);
        orderList.classList.toggle("hidden", !hasItems);
        orderActions.classList.toggle("hidden", !hasItems);

        orderItems.forEach((item) => {


            // Product row

            const row = createElement(
                "div",
                "flex flex-col sm:flex-row sm:items-center gap-4 lg:gap-6 p-4 lg:p-6"
            );


            // Product information

            const productInfo = createElement(
                "div",
                "flex items-start gap-4 lg:gap-6 flex-1 min-w-0"
            );


            // Product image

            const imageWrapper = createElement(
                "div",
                "w-20 h-20 lg:w-28 lg:h-28 shrink-0 rounded-lg overflow-hidden bg-[#FAF4ED]"
            );

            if (item.image) {

                const image = createElement(
                    "img",
                    "w-full h-full object-cover"
                );

                image.src = item.image;
                image.alt = item.name;
                image.loading = "lazy";

                imageWrapper.appendChild(image);

            }


            // Product details

            const details = createElement(
                "div",
                "flex-1 min-w-0"
            );

            const name = createElement(
                "h3",
                "text-moss-green text-xl lg:text-2xl font-bold mb-1",
                item.name
            );

            details.appendChild(name);


            // Size or weight

            if (item.variant) {

                const variant = createElement(
                    "p",
                    "text-sm lg:text-base",
                    item.variant
                );

                details.appendChild(variant);

            }


            // Dimensions

            if (item.dimensions) {

                const dimensions = createElement(
                    "p",
                    "text-sm",
                    item.dimensions
                );

                details.appendChild(dimensions);

            }


            // Colour

            if (item.colour) {

                const colour = createElement(
                    "p",
                    "text-sm lg:text-base",
                    item.colour
                );

                details.appendChild(colour);

            }


            // Price

            const price = createElement(
                "p",
                "font-medium text-sm lg:text-base mt-2",
                item.price || "Pris på forespørgsel"
            );

            details.appendChild(price);


            // Quantity discount

            if (item.discount) {

                const discount = createElement(
                    "p",
                    "text-xs lg:text-sm mt-1",
                    item.discount
                );

                details.appendChild(discount);

            }


            // Personal wishes

            if (item.wishes) {

                const wishesWrapper = createElement(
                    "div",
                    "bg-cream rounded-lg p-3 mt-3"
                );

                const wishesLabel = createElement(
                    "p",
                    "text-sm font-bold text-moss-green mb-1",
                    "Dine ønsker:"
                );

                const wishesText = createElement(
                    "p",
                    "text-sm whitespace-pre-wrap break-words",
                    item.wishes
                );

                wishesWrapper.appendChild(wishesLabel);
                wishesWrapper.appendChild(wishesText);

                details.appendChild(wishesWrapper);

            }

            productInfo.appendChild(imageWrapper);
            productInfo.appendChild(details);

            row.appendChild(productInfo);


            // Quantity and remove controls

            const controls = createElement(
                "div",
                "flex sm:flex-col items-center justify-between gap-3 sm:gap-4 shrink-0"
            );

            const quantityControls = createElement(
                "div",
                "flex items-center gap-3"
            );


            // Decrease quantity

            const minus = createElement(
                "button",
                "w-9 h-9 lg:w-10 lg:h-10 border border-moss-green rounded-lg text-xl cursor-pointer disabled:opacity-40 disabled:cursor-not-allowed",
                "−"
            );

            minus.type = "button";
            minus.disabled = item.quantity <= 1;

            minus.setAttribute(
                "aria-label",
                "Reducer antal af " + item.name
            );

            minus.addEventListener("click", () => {

                item.quantity = Math.max(
                    1,
                    item.quantity - 1
                );

                renderOrder();

            });


            // Current quantity

            const quantityText = createElement(
                "span",
                "font-medium text-lg min-w-6 text-center",
                item.quantity
            );


            // Increase quantity

            const plus = createElement(
                "button",
                "w-9 h-9 lg:w-10 lg:h-10 border border-moss-green rounded-lg text-xl cursor-pointer disabled:opacity-40 disabled:cursor-not-allowed",
                "+"
            );

            plus.type = "button";
            plus.disabled = item.quantity >= 999;

            plus.setAttribute(
                "aria-label",
                "Forøg antal af " + item.name
            );

            plus.addEventListener("click", () => {

                item.quantity = Math.min(
                    999,
                    item.quantity + 1
                );

                renderOrder();

            });

            quantityControls.appendChild(minus);
            quantityControls.appendChild(quantityText);
            quantityControls.appendChild(plus);


            // Remove product

            const removeButton = createElement(
                "button",
                "text-sm text-moss-green underline cursor-pointer",
                "Fjern"
            );

            removeButton.type = "button";

            removeButton.setAttribute(
                "aria-label",
                "Fjern " + item.name + " fra bestillingen"
            );

            removeButton.addEventListener("click", () => {

                orderItems = orderItems.filter(
                    (orderItem) => orderItem.key !== item.key
                );

                renderOrder();

            });

            controls.appendChild(quantityControls);
            controls.appendChild(removeButton);

            row.appendChild(controls);

            orderList.appendChild(row);

        });


        // Calculate total quantity

        const total = orderItems.reduce(
            (sum, item) => sum + item.quantity,
            0
        );

        totalQuantity.textContent =
            total +
            (total === 1
                ? " produkt i din bestilling"
                : " produkter i din bestilling");

    }


    // Add selected product to the order

    addButton.addEventListener("click", () => {

        if (!selectedProduct || addButton.disabled) {
            return;
        }


        // Retrieve personal wishes

        const wishes = selectedProduct.personalised
            ? personalWishes.value.trim()
            : "";

        if (selectedProduct.personalised && !wishes) {

            updateAddButton();

            return;

        }


        // Create unique configuration key

        const key = getItemKey(
            selectedProduct,
            selectedVariant,
            selectedColour,
            wishes
        );


        // Check whether same configuration already exists

        const existingItem = orderItems.find(
            (item) => item.key === key
        );

        if (existingItem) {

            existingItem.quantity = Math.min(
                999,
                existingItem.quantity + quantity
            );

        } else {

            orderItems.push({

                key: key,

                productId: selectedProduct.id,

                name: selectedProduct.name,

                variant: selectedVariant
                    ? selectedVariant.label
                    : "",

                dimensions: selectedVariant
                    ? selectedVariant.dimensions || ""
                    : "",

                colour: selectedColour
                    ? selectedColour.name
                    : "",

                colourId: selectedColour
                    ? selectedColour.id || null
                    : null,

                image: selectedColour && selectedColour.image
                    ? selectedColour.image
                    : selectedProduct.image,

                price: selectedVariant
                    ? selectedVariant.price
                    : selectedProduct.price,

                discount: selectedVariant
                    ? selectedVariant.discount || ""
                    : "",

                wishes: wishes,

                quantity: quantity

            });

        }


        // Update order list

        renderOrder();


        // Reset quantity and personal wishes

        quantity = 1;

        personalWishes.value = "";

        updateQuantity();

        updateAddButton();

        selectionMessage.textContent =
            "Produktet er tilføjet til din bestilling.";


        // Scroll to order list

        orderSummary.scrollIntoView({

            behavior: "smooth",
            block: "start"

        });

    });


    // Clear entire order

    clearOrderButton.addEventListener("click", () => {

        const confirmed = window.confirm(
            "Er du sikker på, at du vil tømme din bestilling?"
        );

        if (!confirmed) return;

        orderItems = [];

        renderOrder();

        updateAddButton();

    });


    // Return to product selection

    addMoreButton.addEventListener("click", () => {

        const categorySection = document.querySelector(
            ".order-category-button"
        );

        if (categorySection) {

            const position =
                categorySection.getBoundingClientRect().top +
                window.scrollY -
                180;

            window.scrollTo({

                top: Math.max(0, position),
                behavior: "smooth"

            });

        }

    });


       // ==========================================
    // ORDER FORM SUBMISSION
    // ==========================================

    const orderForm = document.getElementById(
        "order-contact-form"
    );

    const orderSubmitButton = document.getElementById(
        "order-submit"
    );

    const orderSubmitMessage = document.getElementById(
        "order-submit-message"
    );

    let isSubmitting = false;


    // Check whether the order can be submitted

    function updateOrderSubmitButton() {

        if (!orderSubmitButton) return;

        orderSubmitButton.disabled =
            isSubmitting ||
            orderItems.length === 0 ||
            typeof moshusetAjax === "undefined";

    }


    // Display submission feedback

    function showOrderMessage(text, success) {

        if (!orderSubmitMessage) return;

        orderSubmitMessage.textContent = text;

        orderSubmitMessage.classList.remove(
            "text-red-700",
            "text-moss-green"
        );

        orderSubmitMessage.classList.add(
            success ? "text-moss-green" : "text-red-700"
        );

    }


    // Update submit button whenever the order changes

    const orderObserver = new MutationObserver(() => {

        updateOrderSubmitButton();

    });

    orderObserver.observe(orderList, {

        childList: true,
        subtree: true

    });


    // Prevent order changes during submission

    function lockOrder(locked) {

        orderSummary.inert = locked;

        configuration.inert = locked;

        categoryButtons.forEach((button) => {

            button.disabled = locked;

        });

        productCards.forEach((button) => {

            button.disabled = locked;

        });

    }


    // Handle order submission

    if (
        orderForm &&
        orderSubmitButton &&
        orderSubmitMessage
    ) {

        orderForm.addEventListener("submit", async (event) => {

            event.preventDefault();

            if (isSubmitting) return;

            if (typeof moshusetAjax === "undefined") {

                showOrderMessage(
                    "Bestillingssystemet er midlertidigt utilgængeligt.",
                    false
                );

                return;

            }


            // Check that products have been selected

            if (!orderItems.length) {

                showOrderMessage(
                    "Tilføj mindst ét produkt til din bestilling.",
                    false
                );

                return;

            }


            // Validate customer information

            if (!orderForm.reportValidity()) return;


            // Retrieve customer information

            const formData = new FormData(orderForm);


            // Prepare selected products

            const submittedItems = orderItems.map((item) => ({

                productId: item.productId,

                variant: item.variant,

                colour: item.colour,

                colourId: item.colourId,

                quantity: item.quantity,

                wishes: item.wishes || ""

            }));


            // Add WordPress AJAX information

            formData.append(
                "action",
                "moshuset_send_order"
            );

            formData.append(
                "nonce",
                moshusetAjax.nonce
            );

            formData.append(
                "order_items",
                JSON.stringify(submittedItems)
            );


            // Loading state

            isSubmitting = true;

            updateOrderSubmitButton();

            lockOrder(true);

            orderSubmitButton.textContent = "Sender...";

            orderSubmitMessage.textContent = "";


            // Disable customer fields during submission

            const customerFields = orderForm.querySelectorAll(
                "input, textarea, select"
            );

            customerFields.forEach((field) => {

                field.disabled = true;

            });


            try {

                const response = await fetch(
                    moshusetAjax.ajaxUrl,
                    {
                        method: "POST",
                        body: formData,
                        credentials: "same-origin"
                    }
                );

                const result = await response.json();


                // Successful submission

                if (response.ok && result.success) {

                    // Clear completed order

                    orderItems = [];

                    renderOrder();


                    // Reset customer information

                    orderForm.reset();


                    // Reset product configuration

                    const activeCategory = document.querySelector(
                        '.order-category-button[aria-pressed="true"]'
                    );

                    if (activeCategory) {

                        selectCategory(
                            activeCategory.dataset.orderCategory
                        );

                    }


                    // Display confirmation

                    showOrderMessage(
                        result.data.message,
                        true
                    );

                    orderSubmitMessage.scrollIntoView({

                        behavior: "smooth",
                        block: "center"

                    });

                } else {

                    // Preserve order if submission fails

                    showOrderMessage(
                        result.data?.message ||
                        "Din bestilling kunne ikke sendes. Prøv igen.",
                        false
                    );

                }

            } catch (error) {

                console.error(
                    "Order submission error:",
                    error
                );

                showOrderMessage(
                    "Der opstod en fejl. Prøv venligst igen senere.",
                    false
                );

            } finally {

                // Restore form controls

                isSubmitting = false;

                lockOrder(false);

                customerFields.forEach((field) => {

                    field.disabled = false;

                });

                orderSubmitButton.textContent =
                    "Send bestillingsforespørgsel";

                updateOrderSubmitButton();

            }

        });

    }


    // Initialize empty order

    renderOrder();

    updateOrderSubmitButton();

});