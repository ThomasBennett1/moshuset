
<?php get_header(); ?>

<main>

    <!-- Workshops hos Moshuset -->
    <section class="grid grid-cols-1 lg:grid-cols-2 bg-moss-green text-white">

        <div class="flex flex-col justify-center px-[10%] py-10 lg:py-6">

            <p class="text-light-green font-bold uppercase text-sm lg:text-base mb-4">
                Workshops hos Moshuset
            </p>

            <h1 class="text-4xl lg:text-5xl font-bold mb-6">
                Skab noget unikt
                <span class="italic text-light-green">med mos</span>
            </h1>

            <p class="text-base leading-relaxed">
                Hos Moshuset afholder vi kreative workshops, hvor du kan skabe dit eget personlige mosbillede med inspiration og vejledning undervejs. Vores workshops finder primært sted i foråret og efteråret, mens vi op til jul også tilbyder workshops med fokus på adventskranse og juledekorationer. Her er der plads til kreativitet, fordybelse og hyggelige stunder i godt selskab.
            </p>

        </div>

        <div class="relative min-h-[300px] lg:min-h-[calc((100svh-120px)/2)]">

            <img
                src="<?php echo esc_url(get_template_directory_uri() . '/assets/images/workshop.png'); ?>"
                alt="Kreativ workshop hos Moshuset"
                class="absolute inset-0 w-full h-full object-cover object-[center_20%]"
            >

        </div>

    </section>


    <!-- Messer -->
    <section class="grid grid-cols-1 lg:grid-cols-2 bg-forest-green text-white">

        <div class="order-2 lg:order-1 relative min-h-[300px] lg:min-h-[calc((100svh-120px)/2)]">

            <img
                src="<?php echo esc_url(get_template_directory_uri() . '/assets/images/messe.png'); ?>"
                alt="Moshusets stand på en messe"
                class="absolute inset-0 w-full h-full object-cover"
            >

        </div>

        <div class="order-1 lg:order-2 flex flex-col justify-center px-[10%] py-10 lg:py-6">

            <p class="text-light-green font-bold uppercase text-sm lg:text-base mb-4">
                Mød Moshuset på messer
            </p>

            <h2 class="text-4xl lg:text-5xl font-bold mb-6">
                Find inspiration til
                <span class="block italic text-light-green">
                    dit næste projekt
                </span>
            </h2>

            <p class="text-base leading-relaxed">
                Moshuset deltager på forskellige messer rundt om i Danmark, hvor du kan opleve vores produkter, finde inspiration og få personlig vejledning. På udvalgte messer tilbyder vi også kreative workshops, hvor du kan prøve kræfter med mos og skabe din egen dekoration.
            </p>

        </div>

    </section>


    <!-- Eventkalender -->
    <?php get_template_part('template-parts/calendar'); ?>


    <!-- Private workshops -->
    <section
        class="bg-cover bg-center px-[8%] py-12 lg:py-20"
        style="background-image: url('<?php echo esc_url(get_template_directory_uri() . '/assets/images/background-pattern.png'); ?>');"
    >

        <div class="max-w-[1200px] mx-auto grid grid-cols-1 lg:grid-cols-[1.2fr_1fr] gap-10 lg:gap-20 items-center">

            <div>

                <p class="text-moss-green font-bold uppercase text-sm lg:text-base mb-6">
                    Bestil din egen workshop
                </p>

                <h2 class="text-4xl lg:text-5xl font-bold mb-6">
                    Private Workshops
                </h2>

                <div class="space-y-5 text-base leading-relaxed">

                    <p>
                        Vil I prøve en anderledes og kreativ aktivitet sammen?
                    </p>

                    <p>
                        Hos Moshuset kan både private grupper og virksomheder booke en workshop. Det er en oplagt mulighed for en hyggelig dag med venner, familie eller kolleger.
                    </p>

                    <p>
                        I skal være minimum 6 personer for at booke en privat workshop.
                    </p>

                    <p>
                        Kontakt Moshuset for at høre mere om mulighederne og aftale nærmere.
                    </p>

                </div>

                <div class="flex justify-center mt-10">

                    <a
                        href="<?php echo esc_url(home_url('/kontakt/')); ?>"
                        class="inline-flex items-center justify-center bg-moss-green text-white font-bold uppercase text-sm rounded-full px-8 py-4 hover:bg-light-green hover:text-moss-green transition-colors duration-300"
                    >
                        Kontakt os om workshop →
                    </a>

                </div>

            </div>

            <div>

                <img
                    src="<?php echo esc_url(get_template_directory_uri() . '/assets/images/private-workshop.png'); ?>"
                    alt="Privat workshop med mosdekorationer"
                    class="w-full aspect-[4/3] object-cover rounded-xl"
                    loading="lazy"
                >

            </div>

        </div>

    </section>

</main>

<?php get_footer(); ?>
