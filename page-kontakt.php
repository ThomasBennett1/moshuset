<?php get_header(); ?>

<main>

    <!-- Contact hero -->
    <section
        class="bg-forest-green bg-cover bg-center text-white px-[8.5%] py-10 lg:py-14"
        style="background-image: url('<?php echo esc_url(get_template_directory_uri() . '/assets/images/faq-bg.png'); ?>');"
    >

        <div class="max-w-[1400px] mx-auto grid grid-cols-1 lg:grid-cols-2 gap-6 lg:gap-20 items-center">

            <div>

                <p class="text-light-green font-bold uppercase text-sm lg:text-base mb-4">
                    Kontakt
                </p>

                <h1 class="text-4xl lg:text-5xl font-bold">
                    Kontakt og Bestilling
                </h1>

            </div>

            <p class="font-serif text-lg lg:text-xl leading-snug">
                Har du spørgsmål, ønsker du at bestille produkter
                eller få lavet en personlig kreation?
                Vi står klar til at hjælpe dig.
            </p>

        </div>

    </section>


    <!-- Contact and order section -->
    <section class="bg-[#F1ECE5] px-[5%] lg:px-[8%] py-10 lg:py-16">

        <div class="max-w-[1200px] mx-auto">

            <!-- Introduction -->
            <div class="text-center max-w-[650px] mx-auto mb-10">

                <h2 class="text-moss-green text-4xl lg:text-5xl font-bold mb-4">
                    Hvad kan vi hjælpe dig med?
                </h2>

                <p class="text-base lg:text-lg">
                    Vælg, om du ønsker at kontakte os
                    eller sammensætte din egen bestilling.
                </p>

            </div>


            <!-- Contact or order selection -->
            <div
                class="grid grid-cols-2 gap-3 lg:gap-6 max-w-[850px] mx-auto mb-10 lg:mb-14"
                role="group"
                aria-label="Vælg henvendelsestype"
            >

                <!-- Contact option -->
                <button
                    type="button"
                    data-contact-mode="kontakt"
                    aria-pressed="true"
                    class="contact-mode-button bg-moss-green text-white border border-moss-green rounded-xl p-5 lg:p-8 text-center cursor-pointer transition-colors"
                >

                    <svg
                        class="w-9 h-9 lg:w-12 lg:h-12 mx-auto mb-4"
                        viewBox="0 0 24 24"
                        fill="none"
                        stroke="currentColor"
                        stroke-width="1.3"
                        stroke-linecap="round"
                        stroke-linejoin="round"
                        aria-hidden="true"
                    >
                        <rect x="2" y="4" width="20" height="16" rx="2"/>
                        <path d="m22 6-10 7L2 6"/>
                    </svg>

                    <span class="block font-serif text-2xl lg:text-4xl font-bold mb-2">
                        Kontakt os
                    </span>

                    <span class="block text-xs lg:text-base">
                        Spørgsmål, workshops og personlige ønsker
                    </span>

                </button>


                <!-- Order option -->
                <button
                    type="button"
                    data-contact-mode="bestilling"
                    aria-pressed="false"
                    class="contact-mode-button bg-transparent text-moss-green border border-moss-green rounded-xl p-5 lg:p-8 text-center cursor-pointer transition-colors"
                >

                    <svg
                        class="w-9 h-9 lg:w-12 lg:h-12 mx-auto mb-4"
                        viewBox="0 0 24 24"
                        fill="none"
                        stroke="currentColor"
                        stroke-width="1.3"
                        stroke-linecap="round"
                        stroke-linejoin="round"
                        aria-hidden="true"
                    >
                        <path d="M6 3h12l3 5v12a1 1 0 0 1-1 1H4a1 1 0 0 1-1-1V8l3-5Z"/>
                        <path d="M3 8h18"/>
                        <path d="M9 12a3 3 0 0 0 6 0"/>
                    </svg>

                    <span class="block font-serif text-2xl lg:text-4xl font-bold mb-2">
                        Bestil produkter
                    </span>

                    <span class="block text-xs lg:text-base">
                        Sammensæt din egen bestilling
                    </span>

                </button>

            </div>


            <!-- General contact section -->
            <div id="contact-panel">

                <?php get_template_part('template-parts/contact-form'); ?>

            </div>


            <!-- Product ordering section -->
            <div id="order-panel" class="hidden">

                <?php get_template_part('template-parts/order-builder'); ?>

            </div>

        </div>

    </section>

</main>

<?php get_footer(); ?>