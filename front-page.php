
<?php get_header(); ?>

<main>

    <!-- Hero section -->
    <section
        class="relative bg-forest-green lg:min-h-[calc(100svh-113px)] lg:flex lg:items-center"
    >

        <!-- Desktop background image -->
        <div
            class="hidden lg:block absolute inset-0 bg-cover bg-center"
            style="background-image: url('<?php echo esc_url(get_template_directory_uri()); ?>/assets/images/hero.png');"
        ></div>

        <!-- Mobile hero image -->
        <div
            class="lg:hidden h-[270px] sm:h-[400px] bg-cover bg-right"
            style="background-image: url('<?php echo esc_url(get_template_directory_uri()); ?>/assets/images/hero.png');"
        ></div>

        <!-- Hero content -->
        <div class="relative z-10 w-full px-[8%] lg:px-[7%] py-10 lg:py-12 lg:-translate-y-6">

            <div class="lg:max-w-[580px]">

                <!-- Small heading -->
                <p class="text-light-green text-lg md:text-2xl font-bold uppercase mb-5 lg:mb-6">
                    Naturen indenfor
                </p>

                <!-- Main heading -->
                <h1 class="font-serif text-[42px] sm:text-6xl lg:text-[80px] font-bold leading-[1.2] text-white mb-7 lg:mb-8">
                    Bring naturen<br>
                    ind i <span class="italic text-light-green">dit hjem.</span>
                </h1>

                <!-- Description -->
                <p class="text-white text-base sm:text-xl lg:text-2xl font-light leading-normal mb-8 lg:mb-10">
                    Unikke, håndlavede mosdekorationer, der skaber liv og ro i dine omgivelser – helt uden vedligeholdelse.
                </p>

                <!-- Hero buttons -->
                <div class="flex flex-col lg:flex-row gap-6 lg:gap-5 px-2 lg:px-0">

                    <a href="<?php echo esc_url(home_url('/produkter/')); ?>"
                       class="inline-flex items-center justify-center w-full lg:w-56 h-14 bg-light-green text-black font-semibold text-sm rounded-full lg:rounded-2xl border-2 border-light-green hover:bg-white hover:border-white transition-colors duration-300">
                        UDFORSK PRODUKTER →
                    </a>

                    <a href="<?php echo esc_url(home_url('/inspiration/')); ?>"
                       class="inline-flex items-center justify-center w-full lg:w-56 h-14 border-2 border-light-green text-white font-semibold text-sm rounded-full lg:rounded-2xl hover:bg-light-green hover:text-black transition-colors duration-300">
                        BLIV INSPIRERET
                    </a>

                </div>

            </div>

        </div>

    </section>

    <!-- About Moshuset section -->
    <section
        class="bg-beige bg-cover bg-center px-[7%] py-12 lg:py-14"
        style="background-image: url('<?php echo esc_url(get_template_directory_uri()); ?>/assets/images/background-pattern.png');"
    >

        <div class="grid grid-cols-1 lg:grid-cols-[1.6fr_1fr] items-center gap-10 lg:gap-24">

            <!-- About content -->
            <div>

                <!-- Small heading -->
                <p class="text-forest-green text-lg lg:text-xl font-bold uppercase mb-5">
                    Lær Moshuset at kende
                </p>

                <!-- Main heading -->
                <h2 class="font-serif text-5xl lg:text-6xl font-bold text-black mb-8">
                    Om Moshuset
                </h2>

                <!-- Description -->
                <div class="text-black text-base lg:text-lg font-normal leading-normal space-y-6">

                    <p>
                        Moshuset blev grundlagt i 2021 med en passion for natur, kreativitet og unikke dekorationer.
                    </p>

                    <p>
                        Hos Moshuset finder du et stort udvalg af præserveret mos, færdiglavede mosmalerier, langtidsholdbare buketter og kreative DIY-kits.
                    </p>

                    <p>
                        Med sloganet ”Make it your Way” er der plads til dine egne idéer. Uanset om du vil skabe noget selv eller have lavet en specialdesignet løsning, tilbyder Moshuset inspiration og personlig vejledning.
                    </p>

                </div>

             <!-- Button -->
<div class="flex justify-center mt-12">

<a href="<?php echo esc_url(home_url('/produkter/')); ?>"
   class="inline-flex items-center justify-center w-full sm:w-72 h-14 bg-forest-green text-white font-semibold text-sm rounded-2xl hover:bg-light-green hover:text-moss-green transition-colors duration-300">
    UDFORSK PRODUKTER →
</a>

</div>

            </div>

            <!-- About image -->
            <img
                src="<?php echo esc_url(get_template_directory_uri()); ?>/assets/images/about.png"
                alt="Moshuset med håndlavede mosdekorationer"
                class="w-full aspect-[5/6] object-cover rounded-xl"
                loading="lazy"
            >

        </div>

    </section>

    <!-- Product section -->
    <section
        class="bg-moss-green bg-cover bg-center px-[7%] py-10 lg:py-14"
        style="background-image: url('<?php echo esc_url(get_template_directory_uri()); ?>/assets/images/products-bg.png');"
    >

        <!-- Section heading -->
        <div class="mb-8 lg:mb-10">

            <p class="text-light-green text-base md:text-lg font-bold uppercase mb-6">
                Vores sortiment
            </p>

            <h2 class="text-white text-4xl md:text-5xl lg:text-6xl font-bold mb-6">
                Udforsk vores produkter
            </h2>

            <p class="text-white text-base md:text-xl font-light leading-relaxed">
                Gå på opdagelse i vores udvalg af håndlavede mosmalerier, farverigt mos og langtidsholdbare buketter.
                Uanset om du vil skabe noget selv eller finde en færdig dekoration, har vi noget for dig.
            </p>

        </div>

        <!-- Product cards / Mobile carousel -->
        <div id="product-carousel"
             class="flex overflow-x-auto snap-x snap-mandatory scrollbar-hide gap-9 lg:grid lg:grid-cols-3 lg:gap-30 lg:overflow-visible max-w-[1150px] mx-auto">

            <!-- Mosbilleder -->
            <a href="<?php echo esc_url(home_url('/produkt_kategori/faerdige-dekorationer/')); ?>"
               class="group flex flex-col shrink-0 w-full lg:w-auto snap-center overflow-hidden rounded-xl transition-transform duration-300 lg:hover:-translate-y-2">

                <img
                    src="<?php echo esc_url(get_template_directory_uri()); ?>/assets/images/mosbilleder.png"
                    alt="Håndlavet mosbillede"
                    class="w-full aspect-[4/4.4] lg:aspect-square object-cover"
                    loading="lazy"
                >

                <div class="bg-[#9EAE7B] p-5 lg:p-6 flex-1">

                    <div class="flex items-center justify-between mb-2">

                        <h3 class="font-sans text-xl font-bold">
                            Mosbilleder
                        </h3>

                        <span class="text-2xl transition-transform duration-300 group-hover:translate-x-1">
                            →
                        </span>

                    </div>

                    <p class="text-sm lg:text-base font-normal leading-relaxed">
                        Unikke, håndlavede mosmalerier, der bringer naturen ind i dit hjem.
                    </p>

                </div>

            </a>

            <!-- Rensdyrmos -->
            <a href="<?php echo esc_url(home_url('/produkt_kategori/rensdyrmos/')); ?>"
               class="group flex flex-col shrink-0 w-full lg:w-auto snap-center overflow-hidden rounded-xl transition-transform duration-300 lg:hover:-translate-y-2">

                <img
                    src="<?php echo esc_url(get_template_directory_uri()); ?>/assets/images/rensdyrmos.png"
                    alt="Rensdyrmos i forskellige farver"
                    class="w-full aspect-[4/4.4] lg:aspect-square object-cover"
                    loading="lazy"
                >

                <div class="bg-[#9EAE7B] p-5 lg:p-6 flex-1">

                    <div class="flex items-center justify-between mb-2">

                        <h3 class="font-sans text-xl font-bold">
                            Rensdyrmos
                        </h3>

                        <span class="text-2xl transition-transform duration-300 group-hover:translate-x-1">
                            →
                        </span>

                    </div>

                    <p class="text-sm lg:text-base font-normal leading-relaxed">
                        Præserveret mos i et væld af farver til dine egne kreative projekter.
                    </p>

                </div>

            </a>

            <!-- Dekorationer -->
            <a href="<?php echo esc_url(home_url('/produkt_kategori/andre-ting/')); ?>"
               class="group flex flex-col shrink-0 w-full lg:w-auto snap-center overflow-hidden rounded-xl transition-transform duration-300 lg:hover:-translate-y-2">

                <img
                    src="<?php echo esc_url(get_template_directory_uri()); ?>/assets/images/dekorationer.png"
                    alt="Dekoration med tørrede bregner"
                    class="w-full aspect-[4/4.4] lg:aspect-square object-cover"
                    loading="lazy"
                >

                <div class="bg-[#9EAE7B] p-5 lg:p-6 flex-1">

                    <div class="flex items-center justify-between mb-2">

                        <h3 class="font-sans text-xl font-bold">
                            Dekorationer
                        </h3>

                        <span class="text-2xl transition-transform duration-300 group-hover:translate-x-1">
                            →
                        </span>

                    </div>

                    <p class="text-sm lg:text-base font-normal leading-relaxed">
                        Tørrede blomster, bregner og andre materialer til kreative projekter.
                    </p>

                </div>

            </a>

        </div>

        <!-- Mobile carousel dots -->
        <div class="flex justify-center items-center gap-3 mt-6 lg:hidden">

            <button
                type="button"
                class="product-dot p-2 cursor-pointer"
                aria-label="Vis Mosbilleder"
                aria-current="true">
                <span class="block w-4 h-4 rounded-full bg-light-green"></span>
            </button>

            <button
                type="button"
                class="product-dot p-2 cursor-pointer"
                aria-label="Vis Rensdyrmos">
                <span class="block w-4 h-4 rounded-full bg-white"></span>
            </button>

            <button
                type="button"
                class="product-dot p-2 cursor-pointer"
                aria-label="Vis Dekorationer">
                <span class="block w-4 h-4 rounded-full bg-white"></span>
            </button>

        </div>

        <!-- Bottom CTA -->
        <div class="text-left lg:text-center mt-6 lg:mt-12">

            <p class="text-white text-sm lg:text-base font-semibold uppercase mb-8">
                Udforsk hele vores sortiment af mos, kreative materialer og dekorationer.
            </p>

            <a href="<?php echo esc_url(home_url('/produkter/')); ?>"
               class="inline-flex items-center justify-center w-full lg:w-auto bg-light-green text-black text-sm lg:text-base font-bold uppercase rounded-full px-8 lg:px-10 py-3 transition-colors duration-300 hover:bg-white">

                Udforsk alle produkter →

            </a>

        </div>

    </section>

    <!-- Reviews section -->
    <section
        class="bg-beige bg-cover bg-center px-[7%] py-10 lg:py-14"
        style="background-image: url('<?php echo esc_url(get_template_directory_uri()); ?>/assets/images/background-pattern.png');"
    >

        <!-- Section heading -->
        <div class="mb-8 lg:mb-12">

            <p class="text-moss-green text-base md:text-lg font-bold uppercase mb-6">
                Anmeldelser
            </p>

            <h2 class="text-black text-4xl md:text-5xl lg:text-6xl font-bold mb-6">
                Det vores kunder siger
            </h2>

            <p class="text-black text-base md:text-xl font-normal leading-relaxed">
                Læs om vores kunders oplevelser med Moshusets produkter og personlige service.
            </p>

        </div>

        <!-- Review cards / Mobile carousel -->
        <div id="review-carousel"
             class="flex overflow-x-auto snap-x snap-mandatory scrollbar-hide gap-8 lg:grid lg:grid-cols-3 lg:gap-12 lg:overflow-visible">

            <!-- Review 1 -->
            <article class="bg-moss-green rounded-xl p-6 lg:p-8 shrink-0 w-full lg:w-auto snap-center">

                <div class="flex items-center gap-5 mb-5">

                    <span class="font-serif text-7xl text-light-green leading-none" aria-hidden="true">
                        “
                    </span>

                    <h3 class="text-light-green text-3xl font-bold">
                        Birgit Winther
                    </h3>

                </div>

                <p class="text-white text-base font-light leading-relaxed">
                    Jeg ringede og fik super hjælp til at komme i gang.
                    Siden har jeg hurtigt og nemt fået, hvad jeg har bestilt.
                    Er de usikker på min bestilling, skriver de.
                    Kan varmt anbefale Moshuset.
                </p>

            </article>

            <!-- Review 2 - Placeholder -->
            <article class="bg-moss-green rounded-xl p-6 lg:p-8 shrink-0 w-full lg:w-auto snap-center">

                <div class="flex items-center gap-5 mb-5">

                    <span class="font-serif text-7xl text-light-green leading-none" aria-hidden="true">
                        “
                    </span>

                    <h3 class="text-light-green text-3xl font-bold">
                    Thomas Jeppesen
                    </h3>

                </div>

                <p class="text-white text-base font-light leading-relaxed">
                Moshuset har rigtig gode produkter, og jeg har handlet der flere gange. Marlene er rigtig kompetent til at hjælpe med inspiration og sparring. Der er altid kort svartid og hurtig levering. Jeg handler helt sikkert hos Moshuset igen.
                </p>

            </article>

            <!-- Review 3 - Placeholder -->
            <article class="bg-moss-green rounded-xl p-6 lg:p-8 shrink-0 w-full lg:w-auto snap-center">

                <div class="flex items-center gap-5 mb-5">

                    <span class="font-serif text-7xl text-light-green leading-none" aria-hidden="true">
                        “
                    </span>

                    <h3 class="text-light-green text-3xl font-bold">
                        Maria Jensen
                    </h3>

                </div>

                <p class="text-white text-base font-light leading-relaxed">
                    Et stort udvalg af mos i flotte farver og rigtig god personlig hjælp.
                    Det var nemt at bestille, og produkterne levede op til mine forventninger.
                </p>

            </article>

        </div>

        <!-- Mobile carousel dots -->
        <div class="flex justify-center items-center gap-3 mt-6 lg:hidden">

            <button
                type="button"
                class="review-dot p-2 cursor-pointer"
                aria-label="Vis anmeldelse fra Birgit Winther"
                aria-current="true">
                <span class="block w-4 h-4 rounded-full bg-moss-green"></span>
            </button>

            <button
                type="button"
                class="review-dot p-2 cursor-pointer"
                aria-label="Vis anmeldelse fra Lene Madsen">
                <span class="block w-4 h-4 rounded-full bg-white"></span>
            </button>

            <button
                type="button"
                class="review-dot p-2 cursor-pointer"
                aria-label="Vis anmeldelse fra Maria Jensen">
                <span class="block w-4 h-4 rounded-full bg-white"></span>
            </button>

        </div>

    </section>

</main>

<?php get_footer(); ?>
