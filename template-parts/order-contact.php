<section
    id="order-contact"
    class="bg-beige rounded-xl p-5 lg:p-10 mt-8"
>

    <h2 class="text-moss-green text-3xl lg:text-5xl font-bold mb-3">
        5. Dine kontaktoplysninger
    </h2>

    <p class="text-base lg:text-lg mb-8">
        Udfyld dine kontaktoplysninger, så vi kan kontakte
        dig og bekræfte din bestilling.
    </p>


    <form id="order-contact-form" method="post" class="space-y-6">


        <!-- Honeypot spam protection -->

        <div class="hidden" aria-hidden="true">

            <label for="order-website">
                Leave this field empty
            </label>

            <input
                type="text"
                id="order-website"
                name="website"
                tabindex="-1"
                autocomplete="off"
            >

        </div>


        <!-- Full name -->

        <div>

            <label
                for="order-customer-name"
                class="block font-medium mb-2"
            >
                Fulde navn *
            </label>

            <input
                type="text"
                id="order-customer-name"
                name="customer_name"
                autocomplete="name"
                placeholder="Dit fulde navn"
                required
                maxlength="150"
                class="w-full bg-[#F1ECE5] border border-moss-green/30 rounded-lg px-4 py-3 focus:outline-none focus:border-moss-green"
            >

        </div>


        <!-- Email and phone -->

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

            <div>

                <label
                    for="order-customer-email"
                    class="block font-medium mb-2"
                >
                    E-mail *
                </label>

                <input
                    type="email"
                    id="order-customer-email"
                    name="customer_email"
                    autocomplete="email"
                    placeholder="Din e-mail"
                    required
                    maxlength="254"
                    class="w-full bg-[#F1ECE5] border border-moss-green/30 rounded-lg px-4 py-3 focus:outline-none focus:border-moss-green"
                >

            </div>


            <div>

                <label
                    for="order-customer-phone"
                    class="block font-medium mb-2"
                >
                    Telefonnummer *
                </label>

                <input
                    type="tel"
                    id="order-customer-phone"
                    name="customer_phone"
                    autocomplete="tel"
                    placeholder="Dit telefonnummer"
                    required
                    maxlength="40"
                    class="w-full bg-[#F1ECE5] border border-moss-green/30 rounded-lg px-4 py-3 focus:outline-none focus:border-moss-green"
                >

            </div>

        </div>


        <!-- Delivery method -->

        <fieldset>

            <legend class="font-medium mb-3">
                Leveringsmetode
            </legend>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-3">

                <label class="cursor-pointer">

                    <input
                        type="radio"
                        name="delivery_method"
                        value="Forsendelse"
                        class="peer sr-only"
                    >

                    <span class="flex items-center justify-center h-full text-center border border-moss-green/30 bg-[#F1ECE5] rounded-lg px-4 py-4 peer-checked:bg-moss-green peer-checked:text-white peer-focus-visible:ring-2 peer-focus-visible:ring-moss-green transition-colors">

                        Forsendelse

                    </span>

                </label>


                <label class="cursor-pointer">

                    <input
                        type="radio"
                        name="delivery_method"
                        value="Afhentning hos Moshuset"
                        class="peer sr-only"
                    >

                    <span class="flex items-center justify-center h-full text-center border border-moss-green/30 bg-[#F1ECE5] rounded-lg px-4 py-4 peer-checked:bg-moss-green peer-checked:text-white peer-focus-visible:ring-2 peer-focus-visible:ring-moss-green transition-colors">

                        Afhentning hos Moshuset

                    </span>

                </label>


                <label class="cursor-pointer">

                    <input
                        type="radio"
                        name="delivery_method"
                        value="Aftales nærmere"
                        checked
                        class="peer sr-only"
                    >

                    <span class="flex items-center justify-center h-full text-center border border-moss-green/30 bg-[#F1ECE5] rounded-lg px-4 py-4 peer-checked:bg-moss-green peer-checked:text-white peer-focus-visible:ring-2 peer-focus-visible:ring-moss-green transition-colors">

                        Aftales nærmere

                    </span>

                </label>

            </div>

        </fieldset>


        <!-- Additional comments -->

        <div>

            <label
                for="order-customer-notes"
                class="block font-medium mb-2"
            >
                Eventuelle bemærkninger
            </label>

            <textarea
                id="order-customer-notes"
                name="customer_notes"
                rows="5"
                maxlength="3000"
                placeholder="Har du yderligere ønsker eller spørgsmål til din bestilling?"
                class="w-full bg-[#F1ECE5] border border-moss-green/30 rounded-lg px-4 py-3 resize-y focus:outline-none focus:border-moss-green"
            ></textarea>

        </div>


        <!-- Order information -->

        <div class="bg-light-green rounded-xl p-4 lg:p-5 flex items-start gap-3">

            <svg
                xmlns="http://www.w3.org/2000/svg"
                class="w-6 h-6 shrink-0 text-moss-green"
                fill="none"
                viewBox="0 0 24 24"
                stroke="currentColor"
                stroke-width="1.5"
            >

                <circle cx="12" cy="12" r="9"/>

                <path
                    stroke-linecap="round"
                    d="M12 11v5 M12 7h.01"
                />

            </svg>

            <p class="text-sm lg:text-base text-moss-green">

                Dette er en uforpligtende bestillingsforespørgsel.
                Moshuset kontakter dig for at bekræfte pris,
                betaling og levering.

            </p>

        </div>


        <!-- Submit button -->

        <button
            type="submit"
            id="order-submit"
            disabled
            class="w-full bg-moss-green text-white rounded-xl py-4 px-6 font-bold text-base lg:text-lg cursor-pointer transition-opacity disabled:opacity-50 disabled:cursor-not-allowed"
        >

            Send bestillingsforespørgsel

        </button>


        <!-- Submission message -->

        <p
            id="order-submit-message"
            class="text-sm text-center"
            aria-live="polite"
        ></p>

    </form>

</section>