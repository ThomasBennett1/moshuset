document.addEventListener("DOMContentLoaded", () => {

    const form = document.getElementById("general-contact-form");

    const submitButton = document.getElementById("contact-submit");

    const message = document.getElementById("contact-submit-message");

    if (!form || !submitButton || !message) return;

    if (typeof moshusetAjax === "undefined") return;


    // Enable submit button

    submitButton.disabled = false;


    // Display submission feedback

    function showMessage(text, success) {

        message.textContent = text;

        message.classList.remove(
            "text-red-700",
            "text-moss-green"
        );

        message.classList.add(
            success ? "text-moss-green" : "text-red-700"
        );

    }


    // Handle form submission

    form.addEventListener("submit", async (event) => {

        event.preventDefault();

        if (submitButton.disabled) return;

        if (!form.reportValidity()) return;


        // Retrieve form information

        const formData = new FormData(form);

        formData.append(
            "action",
            "moshuset_send_contact"
        );

        formData.append(
            "nonce",
            moshusetAjax.nonce
        );


        // Loading state

        submitButton.disabled = true;

        submitButton.textContent = "Sender...";

        message.textContent = "";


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

                showMessage(
                    result.data.message,
                    true
                );

                form.reset();

            } else {

                // Unsuccessful submission

                showMessage(
                    result.data?.message ||
                    "Din henvendelse kunne ikke sendes. Prøv igen.",
                    false
                );

            }

        } catch (error) {

            console.error(
                "Contact form error:",
                error
            );

            showMessage(
                "Der opstod en fejl. Prøv venligst igen senere.",
                false
            );

        } finally {

            // Restore submit button

            submitButton.disabled = false;

            submitButton.textContent = "Send henvendelse";

        }

    });

});