
<?php get_header(); ?>

<?php
// Retrieve the correct category URL from WordPress
function moshuset_category_url($slug) {

    $term = get_term_by('slug', $slug, 'produkt_kategori');

    if ($term) {

        $url = get_term_link($term);

        if (!is_wp_error($url)) {
            return $url;
        }

    }

    return home_url('/produkter/');
}
?>

<main>

   <!-- Products hero -->
<section
    class="bg-forest-green bg-cover bg-center px-[9%] py-7 lg:py-6"
    style="background-image: url('<?php echo esc_url(get_template_directory_uri()); ?>/assets/images/faq-bg.png');"
>

    <div class="max-w-[1400px] mx-auto grid grid-cols-1 lg:grid-cols-2 items-center gap-5 lg:gap-16">

        <!-- Heading -->
        <div class="text-left">

            <p class="text-light-green text-sm font-bold uppercase mb-3">
                Vores produkter
            </p>

            <h1 class="text-white text-3xl md:text-4xl font-bold leading-tight">
                Skab noget unikt<br>
                med <span class="text-light-green">naturen.</span>
            </h1>

        </div>

        <!-- Description -->
        <div>

            <p class="font-serif text-white text-base lg:text-lg leading-relaxed">
                Udforsk vores udvalg af præserveret mos, kreative materialer
                og unikke dekorationer. Uanset om du vil skabe dit eget projekt
                eller finde en færdiglavet løsning, har vi noget for enhver smag.
            </p>

        </div>

    </div>

</section>


    <!-- Product categories -->
    <section class="bg-cream px-[7%] lg:px-[9%] py-10 lg:py-16">

        <!-- Featured product: Rensdyrmos -->
        <article class="grid grid-cols-1 md:grid-cols-2 items-center bg-[#FAF4ED] rounded-xl overflow-hidden mb-6 lg:mb-10">

            <!-- Product image -->
            <div class="flex items-center justify-center p-6 lg:p-8">

                <img
                    src="<?php echo esc_url(get_template_directory_uri()); ?>/assets/images/rensdyrmos.png"
                    alt="Rensdyrmos i forskellige farver"
                    class="w-full max-w-80 aspect-square object-contain"
                >

            </div>

            <!-- Product information -->
            <div class="p-6 lg:p-10">

                <h2 class="text-4xl lg:text-5xl font-bold mb-5">
                    Rensdyrmos
                </h2>

                <p class="text-base lg:text-lg leading-relaxed mb-8">
                    Rensdyrmos er et blødt, præserveret naturmateriale,
                    der fås i mange flotte farver. Det er perfekt til
                    mosbilleder, dekorationer og kreative DIY-projekter
                    og kræver ingen vedligeholdelse.
                </p>

                <div class="flex justify-center">

                    <a
                        href="<?php echo esc_url(moshuset_category_url('rensdyrmos')); ?>"
                        class="w-full sm:w-auto bg-moss-green text-white text-center font-semibold rounded-lg px-12 py-4 hover:bg-light-green hover:text-moss-green transition-colors duration-300"
                    >
                        Se rensdyrmos →
                    </a>

                </div>

            </div>

        </article>


        <!-- Remaining product categories -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 lg:gap-10">


            <!-- Ball mos -->
            <article class="grid grid-cols-2 items-center bg-[#FAF4ED] rounded-xl overflow-hidden">

                <div class="p-3 lg:p-5">

                    <img
                        src="<?php echo esc_url(get_template_directory_uri()); ?>/assets/images/ball-mos.png"
                        alt="Ball mos i forskellige størrelser"
                        class="w-full aspect-square object-contain"
                        loading="lazy"
                    >

                </div>

                <div class="py-5 pr-5 lg:py-7 lg:pr-7">

                    <h2 class="text-2xl lg:text-4xl font-bold mb-3">
                        Ball mos
                    </h2>

                    <p class="text-sm lg:text-base leading-relaxed mb-4">
                        Ball mos, også kendt som pudemos, giver dine
                        kreationer et naturligt og eksklusivt udtryk.
                    </p>

                    <a
                        href="<?php echo esc_url(moshuset_category_url('ball-mos')); ?>"
                        class="inline-block origin-left text-moss-green text-sm lg:text-base font-bold underline underline-offset-4 motion-safe:hover:scale-105 transition-transform duration-300"
                    >
                        Se ball mos →
                    </a>

                </div>

            </article>


            <!-- Flat mos -->
            <article class="grid grid-cols-2 items-center bg-[#FAF4ED] rounded-xl overflow-hidden">

                <div class="p-3 lg:p-5">

                    <img
                        src="<?php echo esc_url(get_template_directory_uri()); ?>/assets/images/flat-mos.png"
                        alt="Præserveret flat mos"
                        class="w-full aspect-square object-contain"
                        loading="lazy"
                    >

                </div>

                <div class="py-5 pr-5 lg:py-7 lg:pr-7">

                    <h2 class="text-2xl lg:text-4xl font-bold mb-3">
                        Flat mos
                    </h2>

                    <p class="text-sm lg:text-base leading-relaxed mb-4">
                        Fladt, præserveret mos til grønne overflader
                        og kreative projekter.
                    </p>

                    <a
                        href="<?php echo esc_url(moshuset_category_url('flat-mos')); ?>"
                        class="inline-block origin-left text-moss-green text-sm lg:text-base font-bold underline underline-offset-4 motion-safe:hover:scale-105 transition-transform duration-300"
                    >
                        Se flat mos →
                    </a>

                </div>

            </article>


            <!-- Andre ting til din dekoration -->
            <article class="grid grid-cols-2 items-center bg-[#FAF4ED] rounded-xl overflow-hidden">

                <div class="p-3 lg:p-5">

                    <img
                        src="<?php echo esc_url(get_template_directory_uri()); ?>/assets/images/dekorationer.png"
                        alt="Tørrede bregner til dekoration"
                        class="w-full aspect-square object-contain"
                        loading="lazy"
                    >

                </div>

                <div class="py-5 pr-5 lg:py-7 lg:pr-7">

                    <h2 class="text-xl lg:text-3xl font-bold mb-3 leading-tight">
                        Andre ting til<br>
                        din dekoration
                    </h2>

                    <p class="text-sm lg:text-base leading-relaxed mb-4">
                        Tørrede blomster, bregner og andre materialer
                        til kreative projekter.
                    </p>

                    <a
                        href="<?php echo esc_url(moshuset_category_url('andre-ting')); ?>"
                        class="inline-block origin-left text-moss-green text-sm lg:text-base font-bold underline underline-offset-4 motion-safe:hover:scale-105 transition-transform duration-300"
                    >
                        Se hvad vi har →
                    </a>

                </div>

            </article>


            <!-- Rammer -->
            <article class="grid grid-cols-2 items-center bg-[#FAF4ED] rounded-xl overflow-hidden">

                <div class="p-3 lg:p-5">

                    <img
                        src="<?php echo esc_url(get_template_directory_uri()); ?>/assets/images/rammer.png"
                        alt="Rammer i forskellige størrelser"
                        class="w-full aspect-square object-contain"
                        loading="lazy"
                    >

                </div>

                <div class="py-5 pr-5 lg:py-7 lg:pr-7">

                    <h2 class="text-2xl lg:text-4xl font-bold mb-3">
                        Rammer
                    </h2>

                    <p class="text-sm lg:text-base leading-relaxed mb-4">
                        Rammer i forskellige former og størrelser
                        til dine egne moskunstværker.
                    </p>

                    <a
                        href="<?php echo esc_url(moshuset_category_url('rammer')); ?>"
                        class="inline-block origin-left text-moss-green text-sm lg:text-base font-bold underline underline-offset-4 motion-safe:hover:scale-105 transition-transform duration-300"
                    >
                        Se rammer →
                    </a>

                </div>

            </article>


            <!-- Færdige dekorationer -->
            <article class="grid grid-cols-2 items-center bg-[#FAF4ED] rounded-xl overflow-hidden">

                <div class="p-3 lg:p-5">

                    <img
                        src="<?php echo esc_url(get_template_directory_uri()); ?>/assets/images/mosbilleder.png"
                        alt="Håndlavet mosdekoration"
                        class="w-full aspect-square object-contain"
                        loading="lazy"
                    >

                </div>

                <div class="py-5 pr-5 lg:py-7 lg:pr-7">

                    <h2 class="text-xl lg:text-3xl font-bold mb-3 leading-tight">
                        Færdige dekorationer
                    </h2>

                    <p class="text-sm lg:text-base leading-relaxed mb-4">
                        Unikke, håndlavede mosdekorationer,
                        der bringer naturen indenfor.
                    </p>

                    <a
                        href="<?php echo esc_url(moshuset_category_url('faerdige-dekorationer')); ?>"
                        class="inline-block origin-left text-moss-green text-sm lg:text-base font-bold underline underline-offset-4 motion-safe:hover:scale-105 transition-transform duration-300"
                    >
                        Se færdige dekorationer →
                    </a>

                </div>

            </article>


            <!-- DIY-kits -->
            <article class="grid grid-cols-2 items-center bg-[#FAF4ED] rounded-xl overflow-hidden">

                <div class="p-3 lg:p-5">

                    <img
                        src="<?php echo esc_url(get_template_directory_uri()); ?>/assets/images/diy-kits.png"
                        alt="DIY-kit med mos og kreative materialer"
                        class="w-full aspect-square object-contain"
                        loading="lazy"
                    >

                </div>

                <div class="py-5 pr-5 lg:py-7 lg:pr-7">

                    <h2 class="text-2xl lg:text-4xl font-bold mb-3">
                        DIY-kits
                    </h2>

                    <p class="text-sm lg:text-base leading-relaxed mb-4">
                        Vi sammensætter personlige DIY-kits efter dine
                        ønsker og behov. Kontakt os, så finder vi de rette
                        materialer til dit kreative projekt.
                    </p>

                    <a
                        href="<?php echo esc_url(moshuset_category_url('diy-kits')); ?>"
                        class="inline-block origin-left text-moss-green text-sm lg:text-base font-bold underline underline-offset-4 motion-safe:hover:scale-105 transition-transform duration-300"
                    >
                        Se DIY-kits →
                    </a>

                </div>

            </article>

        </div>

    </section>

</main>

<?php get_footer(); ?>
