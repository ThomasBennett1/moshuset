
<?php get_header(); ?>

<main>

    <!-- Gallery hero -->
    <section
        class="bg-forest-green bg-cover bg-center text-white px-[9%] py-7 lg:py-6"
        style="background-image: url('<?php echo esc_url(get_template_directory_uri() . '/assets/images/faq-bg.png'); ?>');"
    >

        <div class="max-w-[1400px] mx-auto grid grid-cols-1 lg:grid-cols-2 items-center gap-5 lg:gap-16">

            <div class="text-left">

                <p class="text-light-green text-sm font-bold uppercase mb-3">
                    Galleri
                </p>

                <h1 class="text-white text-3xl md:text-4xl font-bold leading-tight">
                    Bliv inspireret
                </h1>

            </div>

            <p class="font-serif text-white text-base lg:text-lg leading-relaxed">
                Gå på opdagelse i kreative idéer med mos. Udforsk vores egne kreationer, kundernes projekter og unikke løsninger, og find inspiration til dit næste projekt.
            </p>

        </div>

    </section>


    <!-- Gallery overview -->
    <section class="bg-cream px-[3%] py-10 lg:py-14">

        <div class="max-w-[1400px] mx-auto grid grid-cols-1 lg:grid-cols-2 gap-x-6 gap-y-10">

            <?php

            $galleries = [

                [
                    'title' => 'Moshusets kreationer',
                    'description' => 'Udforsk vores egne kreative mosprojekter, hvor naturens materialer bliver til unikke og personlige dekorationer.',
                    'image' => 'galleri-moshuset.png',
                    'slug' => 'moshusets-kreationer',
                    'dark' => false,
                ],

                [
                    'title' => 'Kunders kreationer',
                    'description' => 'Se, hvordan vores kunder bruger mos til at skabe deres egne flotte og inspirerende projekter.',
                    'image' => 'galleri-kunder.png',
                    'slug' => 'kunders-kreationer',
                    'dark' => true,
                ],

                [
                    'title' => 'Erhvervsprojekter',
                    'description' => 'Oplev kreative mosløsninger til virksomheder, der bringer naturen ind på arbejdspladsen.',
                    'image' => 'galleri-erhverv.png',
                    'slug' => 'erhvervsprojekter',
                    'dark' => true,
                ],

                [
                    'title' => 'Jul',
                    'description' => 'Find inspiration til hyggelige juledekorationer og kreative projekter med naturens materialer.',
                    'image' => 'galleri-jul.png',
                    'slug' => 'jul',
                    'dark' => false,
                ],

                [
                    'title' => 'Workshops',
                    'description' => 'Find inspiration i de personlige moskreationer, som vores deltagere har skabt under hyggelige og kreative workshops hos Moshuset.',
                    'image' => 'galleri-workshops.png',
                    'slug' => 'workshops',
                    'dark' => false,
                ],

                [
                    'title' => 'Andet',
                    'description' => 'Udforsk flere kreative idéer, spændende materialer og anderledes dekorationer med mos.',
                    'image' => 'galleri-andet.png',
                    'slug' => 'andet',
                    'dark' => true,
                ],

            ];

            foreach ($galleries as $gallery) :

                $card_classes = $gallery['dark']
                    ? 'bg-forest-green text-white'
                    : 'bg-[#FAF4ED] text-black';

                $button_classes = $gallery['dark']
                    ? 'bg-light-green text-moss-green hover:bg-white'
                    : 'bg-moss-green text-white hover:bg-light-green hover:text-moss-green';

            ?>

                <!-- Gallery card -->
                <article class="<?php echo esc_attr($card_classes); ?> rounded-xl p-4 grid grid-cols-1 sm:grid-cols-[55%_1fr] gap-5 lg:gap-6">

                    <!-- Gallery image -->
                    <div>

                        <img
                            src="<?php echo esc_url(get_template_directory_uri() . '/assets/images/' . $gallery['image']); ?>"
                            alt="<?php echo esc_attr($gallery['title']); ?>"
                            class="w-full aspect-square object-cover rounded-lg"
                            loading="lazy"
                        >

                    </div>

                    <!-- Gallery information -->
                    <div class="flex flex-col justify-between gap-5 pt-6 lg:pt-10 pb-2">

                        <h2 class="text-3xl lg:text-4xl font-bold text-center leading-tight break-words">

                            <?php echo esc_html($gallery['title']); ?>

                        </h2>

                        <p class="text-sm leading-loose">

                            <?php echo esc_html($gallery['description']); ?>

                        </p>

                        <a
                            href="<?php echo esc_url(home_url('/galleri_kategori/' . $gallery['slug'] . '/')); ?>"
                            class="<?php echo esc_attr($button_classes); ?> flex items-center justify-center gap-2 rounded-lg px-4 py-3 text-sm font-bold transition-colors duration-300"
                        >

                            Se kreationer

                            <svg
                                width="18"
                                height="18"
                                viewBox="0 0 24 24"
                                fill="none"
                                stroke="currentColor"
                                stroke-width="2"
                                stroke-linecap="round"
                                stroke-linejoin="round"
                                aria-hidden="true"
                            >
                                <path d="M5 12h14"/>
                                <path d="m12 5 7 7-7 7"/>
                            </svg>

                        </a>

                    </div>

                </article>

            <?php endforeach; ?>

        </div>

    </section>

</main>

<?php get_footer(); ?>
