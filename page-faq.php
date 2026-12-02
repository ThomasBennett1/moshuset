<?php get_header(); ?>

<main>

    <!-- FAQ hero -->
<section
    class="bg-forest-green bg-cover bg-center text-white px-[9%] py-7 lg:py-6"
    style="background-image: url('<?php echo esc_url(get_template_directory_uri() . '/assets/images/faq-bg.png'); ?>');"
>

    <div class="max-w-[1400px] mx-auto grid grid-cols-1 lg:grid-cols-2 items-center gap-5 lg:gap-16">

        <div class="text-left">

            <p class="text-light-green text-sm font-bold uppercase mb-3">
                FAQ
            </p>

            <h1 class="text-white text-3xl md:text-4xl font-bold leading-tight">
                Ofte stillede spørgsmål
            </h1>

        </div>

        <p class="font-serif text-white text-base lg:text-lg leading-relaxed">
            Her finder du svar på de mest almindelige spørgsmål
            om vores mos, bestilling, vedligeholdelse og montering.
            Kan du ikke finde svar på dit spørgsmål, er du altid
            velkommen til at kontakte os.
        </p>

    </div>

</section>


    <!-- FAQ questions -->
    <section class="bg-[#F1ECE5] px-[6%] lg:px-[8.5%] py-10 lg:py-16">

        <div class="flex flex-col gap-6 lg:gap-12">


            <!-- Question 1 -->
            <details class="group rounded-xl overflow-hidden" open>

                <summary class="flex items-center gap-4 lg:gap-6 bg-cream px-4 lg:px-8 py-4 cursor-pointer list-none [&::-webkit-details-marker]:hidden">

                    <span class="flex items-center justify-center w-9 h-9 shrink-0 rounded-lg bg-beige text-forest-green font-serif text-2xl font-bold">
                        ?
                    </span>

                    <h2 class="flex-1 text-lg lg:text-2xl font-bold">
                        Hvor meget mos skal jeg bruge?
                    </h2>

                    <svg class="w-7 h-7 shrink-0 text-forest-green group-open:hidden"
                        viewBox="0 0 24 24" fill="none"
                        stroke="currentColor" stroke-width="2.5"
                        aria-hidden="true">
                        <path d="m3 8 9 9 9-9"/>
                    </svg>

                    <span class="hidden group-open:block text-forest-green text-4xl font-bold leading-none">
                        −
                    </span>

                </summary>

                <div class="bg-[#FAF6F1] px-5 lg:px-10 py-8 text-base leading-relaxed space-y-5">

                    <p>
                        Mængden af mos afhænger af projektets størrelse,
                        og hvor tæt du ønsker at placere mosset.
                    </p>

                    <p>
                        Til 1 m² skal du bruge ca. 10–11 kasser rensdyrmos.
                        Ved andre mostyper er du velkommen til at kontakte
                        os for vejledning.
                    </p>

                    <p>
                        Til <strong>rensdyrmos</strong> i kasser á ca. 500 g
                        kan du bruge følgende vejledende eksempler:
                    </p>

                    <ul class="list-disc pl-6">

                        <li>20 × 20 cm: ca. ½ kasse</li>
                        <li>70 × 100 cm: ca. 7–8 kasser</li>
                        <li>Rund ramme på 30 cm: ca. 1 kasse</li>
                        <li>Rund ramme på 80 cm: ca. 5 kasser</li>
                        <li>Rund ramme på 100 cm: ca. 8 kasser</li>

                    </ul>

                </div>

            </details>


            <!-- Question 2 -->
            <details class="group rounded-xl overflow-hidden">

                <summary class="flex items-center gap-4 lg:gap-6 bg-forest-green text-white px-4 lg:px-8 py-4 cursor-pointer list-none [&::-webkit-details-marker]:hidden">

                    <span class="flex items-center justify-center w-9 h-9 shrink-0 rounded-lg bg-light-green text-forest-green font-serif text-2xl font-bold">
                        ?
                    </span>

                    <h2 class="flex-1 text-lg lg:text-2xl font-bold">
                        Hvordan bestiller jeg hos Moshuset?
                    </h2>

                    <svg class="w-7 h-7 shrink-0 group-open:hidden"
                        viewBox="0 0 24 24" fill="none"
                        stroke="currentColor" stroke-width="2.5"
                        aria-hidden="true">
                        <path d="m3 8 9 9 9-9"/>
                    </svg>

                    <span class="hidden group-open:block text-4xl font-bold leading-none">
                        −
                    </span>

                </summary>

                <div class="bg-[#FAF6F1] px-5 lg:px-10 py-8 text-base leading-relaxed space-y-5">

                    <p>
                        Du kan bestille vores produkter via
                        <a href="<?php echo esc_url(home_url('/kontakt/')); ?>"
                            class="font-semibold underline text-forest-green">
                            Kontakt / Bestilling</a>,
                        hvor du kan beskrive dine ønsker og de produkter,
                        du er interesseret i.
                    </p>

                    <p>
                        Vi vender tilbage hurtigst muligt og hjælper dig
                        med at finde den rette løsning til dit projekt.
                    </p>

                </div>

            </details>


            <!-- Question 3 -->
            <details class="group rounded-xl overflow-hidden">

                <summary class="flex items-center gap-4 lg:gap-6 bg-cream px-4 lg:px-8 py-4 cursor-pointer list-none [&::-webkit-details-marker]:hidden">

                    <span class="flex items-center justify-center w-9 h-9 shrink-0 rounded-lg bg-beige text-forest-green font-serif text-2xl font-bold">
                        ?
                    </span>

                    <h2 class="flex-1 text-lg lg:text-2xl font-bold">
                        Hvordan vedligeholder jeg mosset?
                    </h2>

                    <svg class="w-7 h-7 shrink-0 text-forest-green group-open:hidden"
                        viewBox="0 0 24 24" fill="none"
                        stroke="currentColor" stroke-width="2.5"
                        aria-hidden="true">
                        <path d="m3 8 9 9 9-9"/>
                    </svg>

                    <span class="hidden group-open:block text-forest-green text-4xl font-bold leading-none">
                        −
                    </span>

                </summary>

                <div class="bg-[#FAF6F1] px-5 lg:px-10 py-8 text-base leading-relaxed space-y-5">

                    <p>
                        Vores mos er præserveret og indfarvet, hvilket
                        betyder, at det er vedligeholdelsesfrit og ikke
                        skal vandes.
                    </p>

                    <p>
                        Hvis mosset samler støv, kan du forsigtigt fjerne
                        det med kold luft fra eksempelvis en føntørrer.
                    </p>

                    <p>
                        Som andre naturmaterialer kan mos have en naturlig
                        duft, særligt når det er friskpakket. Duften aftager
                        typisk, hvis mosset får lov til at lufte i tørre
                        omgivelser.
                    </p>

                </div>

            </details>


            <!-- Question 4 -->
            <details class="group rounded-xl overflow-hidden">

                <summary class="flex items-center gap-4 lg:gap-6 bg-forest-green text-white px-4 lg:px-8 py-4 cursor-pointer list-none [&::-webkit-details-marker]:hidden">

                    <span class="flex items-center justify-center w-9 h-9 shrink-0 rounded-lg bg-light-green text-forest-green font-serif text-2xl font-bold">
                        ?
                    </span>

                    <h2 class="flex-1 text-lg lg:text-2xl font-bold">
                        Holder mosset farven?
                    </h2>

                    <svg class="w-7 h-7 shrink-0 group-open:hidden"
                        viewBox="0 0 24 24" fill="none"
                        stroke="currentColor" stroke-width="2.5"
                        aria-hidden="true">
                        <path d="m3 8 9 9 9-9"/>
                    </svg>

                    <span class="hidden group-open:block text-4xl font-bold leading-none">
                        −
                    </span>

                </summary>

                <div class="bg-[#FAF6F1] px-5 lg:px-10 py-8 text-base leading-relaxed space-y-5">

                    <p>
                        Ja, præserveret mos kan bevare sin farve i mange år,
                        så længe det ikke udsættes for for meget sollys.
                    </p>

                    <p>
                        Direkte sollys kan med tiden få farven til at falme.
                        Vi anbefaler derfor at placere mosset et sted,
                        hvor det ikke udsættes for direkte sollys.
                    </p>

                </div>

            </details>


            <!-- Question 5 -->
            <details class="group rounded-xl overflow-hidden">

                <summary class="flex items-center gap-4 lg:gap-6 bg-cream px-4 lg:px-8 py-4 cursor-pointer list-none [&::-webkit-details-marker]:hidden">

                    <span class="flex items-center justify-center w-9 h-9 shrink-0 rounded-lg bg-beige text-forest-green font-serif text-2xl font-bold">
                        ?
                    </span>

                    <h2 class="flex-1 text-lg lg:text-2xl font-bold">
                        Hvordan sætter jeg mosset fast?
                    </h2>

                    <svg class="w-7 h-7 shrink-0 text-forest-green group-open:hidden"
                        viewBox="0 0 24 24" fill="none"
                        stroke="currentColor" stroke-width="2.5"
                        aria-hidden="true">
                        <path d="m3 8 9 9 9-9"/>
                    </svg>

                    <span class="hidden group-open:block text-forest-green text-4xl font-bold leading-none">
                        −
                    </span>

                </summary>

                <div class="bg-[#FAF6F1] px-5 lg:px-10 py-8 text-base leading-relaxed space-y-5">

                    <p>
                        Mosset kan monteres på mange forskellige overflader,
                        herunder træplader, korkplader og spejle.
                    </p>

                    <p>
                        Til montering kan du eksempelvis bruge tapetklister,
                        lim eller et andet ufarvet, vandbaseret klæbemiddel.
                    </p>

                </div>

            </details>


        </div>

    </section>

</main>

<?php get_footer(); ?>