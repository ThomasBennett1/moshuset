<section class="bg-beige rounded-xl p-5 lg:p-10">

    <h2 class="text-moss-green text-3xl lg:text-5xl font-bold mb-3">
        Send os en henvendelse
    </h2>

    <p class="text-base lg:text-lg mb-8">
        Har du spørgsmål til vores produkter, workshops eller
        ønsker du en personlig kreation? Udfyld formularen
        nedenfor, så vender vi tilbage til dig hurtigst muligt.
    </p>


    <form id="general-contact-form" method="post" class="space-y-6">

    <!-- Honeypot spam protection -->

    <div class="hidden" aria-hidden="true">

        <label for="contact-website">
            Leave this field empty
        </label>

        <input
            type="text"
            id="contact-website"
            name="website"
            tabindex="-1"
            autocomplete="off"
        >

    </div>


        <!-- Subject -->

        <div>

            <label
                for="contact-subject"
                class="block font-medium mb-2"
            >
                Hvad handler din henvendelse om? *
            </label>

            <div class="relative">

                <select
                    id="contact-subject"
                    name="contact_subject"
                    required
                    class="w-full appearance-none bg-[#F1ECE5] border border-moss-green/30 rounded-lg pl-4 pr-12 py-3 focus:outline-none focus:border-moss-green cursor-pointer"
                >

                    <option value="" disabled selected>
                        Vælg et emne
                    </option>

                    <option value="Generelt spørgsmål">
                        Generelt spørgsmål
                    </option>

                    <option value="Personlig kreation">
                        Personlig kreation
                    </option>

                    <option value="Workshops">
                        Workshops
                    </option>

                    <option value="Erhvervsprojekter">
                        Erhvervsprojekter
                    </option>

                    <option value="Andet">
                        Andet
                    </option>

                </select>


                <!-- Custom dropdown arrow -->

                <svg
                    xmlns="http://www.w3.org/2000/svg"
                    class="absolute right-4 top-1/2 -translate-y-1/2 w-5 h-5 text-moss-green pointer-events-none"
                    fill="none"
                    viewBox="0 0 24 24"
                    stroke="currentColor"
                    stroke-width="1.5"
                    aria-hidden="true"
                >

                    <path
                        stroke-linecap="round"
                        stroke-linejoin="round"
                        d="m6 9 6 6 6-6"
                    />

                </svg>

            </div>

        </div>


        <!-- Full name -->

        <div>

            <label
                for="contact-name"
                class="block font-medium mb-2"
            >
                Fulde navn *
            </label>

            <input
                type="text"
                id="contact-name"
                name="contact_name"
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
                    for="contact-email"
                    class="block font-medium mb-2"
                >
                    E-mail *
                </label>

                <input
                    type="email"
                    id="contact-email"
                    name="contact_email"
                    autocomplete="email"
                    placeholder="Din e-mail"
                    required
                    maxlength="254"
                    class="w-full bg-[#F1ECE5] border border-moss-green/30 rounded-lg px-4 py-3 focus:outline-none focus:border-moss-green"
                >

            </div>


            <div>

                <label
                    for="contact-phone"
                    class="block font-medium mb-2"
                >
                    Telefonnummer
                </label>

                <input
                    type="tel"
                    id="contact-phone"
                    name="contact_phone"
                    autocomplete="tel"
                    placeholder="Dit telefonnummer"
                    maxlength="40"
                    class="w-full bg-[#F1ECE5] border border-moss-green/30 rounded-lg px-4 py-3 focus:outline-none focus:border-moss-green"
                >

            </div>

        </div>


        <!-- Message -->

        <div>

            <label
                for="contact-message"
                class="block font-medium mb-2"
            >
                Din besked *
            </label>

            <textarea
                id="contact-message"
                name="contact_message"
                rows="6"
                required
                maxlength="5000"
                placeholder="Fortæl os, hvordan vi kan hjælpe dig..."
                class="w-full bg-[#F1ECE5] border border-moss-green/30 rounded-lg px-4 py-3 resize-y focus:outline-none focus:border-moss-green"
            ></textarea>

        </div>


        <!-- Submit button -->

        <button
            type="submit"
            id="contact-submit"
            disabled
            class="w-full bg-moss-green text-white rounded-xl py-4 px-6 font-bold text-base lg:text-lg cursor-pointer transition-opacity disabled:opacity-50 disabled:cursor-not-allowed"
        >

            Send henvendelse

        </button>


        <!-- Submission message -->

        <p
            id="contact-submit-message"
            class="text-sm text-center"
            aria-live="polite"
        ></p>

    </form>

</section>