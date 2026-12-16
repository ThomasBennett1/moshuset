<?php get_header(); ?>

<?php

$category = get_queried_object();

$descriptions = [

    'moshusets-kreationer' => 'Udforsk Moshusets egne kreationer, hvor kreativitet og natur mødes. Find inspiration i vores unikke mosdekorationer og få idéer til dit næste projekt.',

    'kunders-kreationer' => 'Gå på opdagelse i vores kunders personlige moskreationer, og find inspiration til, hvordan du kan skabe dine egne unikke dekorationer.',

    'erhvervsprojekter' => 'Oplev vores kreative mosløsninger til virksomheder, hvor naturens materialer skaber personlighed og bringer naturen ind på arbejdspladsen.',

    'jul' => 'Find inspiration til hyggelige juledekorationer, adventskranse og kreative juleprojekter med mos og naturens materialer.',

    'workshops' => 'Se de personlige moskreationer, som vores deltagere har skabt under hyggelige og kreative workshops hos Moshuset.',

    'andet' => 'Gå på opdagelse i anderledes mosdekorationer, spændende materialer og kreative idéer til dit næste projekt.',

];

$description = $descriptions[$category->slug] ?? '';

$gallery_query = new WP_Query([
    'post_type'      => 'galleribillede',
    'post_status'    => 'publish',
    'posts_per_page' => -1,
    'orderby'        => 'date',
    'order'          => 'DESC',
    'tax_query'      => [
        [
            'taxonomy' => 'galleri_kategori',
            'field'    => 'term_id',
            'terms'    => $category->term_id,
        ],
    ],
]);

?>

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
                    <?php echo esc_html($category->name); ?>
                </h1>

            </div>

            <p class="font-serif text-white text-base lg:text-lg leading-relaxed">
                <?php echo esc_html($description); ?>
            </p>

        </div>

    </section>


    <!-- Gallery images -->
    <section class="bg-[#F1ECE5] px-[5%] pt-3 pb-6 lg:pt-5 lg:pb-16">

        <div class="max-w-[1400px] mx-auto">

            <!-- Sticky back to gallery button -->
            <div class="sticky <?php echo is_admin_bar_showing() ? 'top-[66px] min-[601px]:top-[112px] md:top-[126px] min-[783px]:top-[112px] lg:top-[125px]' : 'top-[66px] md:top-[80px] lg:top-[93px]'; ?> z-30 bg-[#F1ECE5] pt-5 pb-4 lg:py-3 mb-3 lg:mb-4">

                <a
                    href="<?php echo esc_url(home_url('/inspiration/')); ?>"
                    class="inline-flex items-center justify-center gap-2 lg:gap-3 bg-moss-green text-white rounded-lg px-5 lg:px-6 py-3 text-sm font-bold hover:bg-light-green hover:text-moss-green transition-colors duration-300"
                >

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
                        <path d="M19 12H5"/>
                        <path d="m12 19-7-7 7-7"/>
                    </svg>

                    Tilbage til galleriet

                </a>

            </div>


            <?php if ($gallery_query->have_posts()) : ?>

                <div
                    id="gallery-grid"
                    class="grid grid-cols-2 lg:grid-cols-3 gap-3 sm:gap-6 lg:gap-x-14 lg:gap-y-10"
                >

                    <?php while ($gallery_query->have_posts()) : ?>

                        <?php

                        $gallery_query->the_post();

                        $image_id = get_post_thumbnail_id();

                        if (!$image_id) {
                            continue;
                        }

                        $full_image = wp_get_attachment_image_url(
                            $image_id,
                            'full'
                        );

                        $alt = get_post_meta(
                            $image_id,
                            '_wp_attachment_image_alt',
                            true
                        );

                        if (!$alt) {
                            $alt = get_the_title();
                        }

                        ?>

                        <button
                            type="button"
                            class="gallery-image group relative block w-full aspect-square overflow-hidden rounded-lg lg:rounded-xl cursor-pointer"
                            data-full="<?php echo esc_url($full_image); ?>"
                            data-alt="<?php echo esc_attr($alt); ?>"
                            aria-label="<?php echo esc_attr('Forstør billede: ' . $alt); ?>"
                        >

                            <?php

                            echo wp_get_attachment_image(
                                $image_id,
                                'large',
                                false,
                                [
                                    'class' => 'w-full h-full object-cover transition-transform duration-300 group-hover:scale-105',
                                    'alt' => $alt,
                                    'loading' => 'lazy',
                                ]
                            );

                            ?>

                            <!-- Hover overlay -->
                            <span class="absolute inset-0 bg-black/0 group-hover:bg-black/15 transition-colors duration-300"></span>

                            <!-- Zoom icon -->
                            <span class="absolute bottom-2 right-2 lg:bottom-4 lg:right-4 bg-white/90 text-moss-green rounded-full p-2 lg:p-3 opacity-0 group-hover:opacity-100 group-focus-visible:opacity-100 transition-opacity">

                                <svg
                                    class="w-4 h-4 lg:w-[22px] lg:h-[22px]"
                                    viewBox="0 0 24 24"
                                    fill="none"
                                    stroke="currentColor"
                                    stroke-width="2"
                                    stroke-linecap="round"
                                    stroke-linejoin="round"
                                    aria-hidden="true"
                                >
                                    <circle cx="11" cy="11" r="7"/>
                                    <path d="m20 20-4-4"/>
                                    <path d="M11 8v6"/>
                                    <path d="M8 11h6"/>
                                </svg>

                            </span>

                        </button>

                    <?php endwhile; ?>

                </div>

            <?php else : ?>

                <div class="text-center py-16">

                    <h2 class="text-3xl font-bold mb-4">
                        Nye kreationer på vej
                    </h2>

                    <p>
                        Vi tilføjer snart flere inspirerende billeder til galleriet.
                    </p>

                </div>

            <?php endif; ?>

            <?php wp_reset_postdata(); ?>

        </div>

    </section>


    <!-- Gallery lightbox -->
    <div
        id="gallery-lightbox"
        class="hidden fixed inset-0 z-[99999] bg-black/90 items-center justify-center p-6 lg:p-16"
        role="dialog"
        aria-modal="true"
        aria-label="Billedvisning"
    >

        <!-- Close button -->
        <button
            id="gallery-close"
            type="button"
            aria-label="Luk billede"
            class="absolute top-5 right-5 text-white bg-white/10 hover:bg-white/20 rounded-full p-3 cursor-pointer transition-colors"
        >

            <svg
                width="28"
                height="28"
                viewBox="0 0 24 24"
                fill="none"
                stroke="currentColor"
                stroke-width="2"
                stroke-linecap="round"
            >
                <path d="m18 6-12 12"/>
                <path d="m6 6 12 12"/>
            </svg>

        </button>


        <!-- Previous image -->
        <button
            id="gallery-prev"
            type="button"
            aria-label="Forrige billede"
            class="absolute left-3 lg:left-8 text-white bg-white/10 hover:bg-white/20 rounded-full p-3 cursor-pointer transition-colors"
        >

            <svg
                width="28"
                height="28"
                viewBox="0 0 24 24"
                fill="none"
                stroke="currentColor"
                stroke-width="2"
                stroke-linecap="round"
                stroke-linejoin="round"
            >
                <path d="m15 18-6-6 6-6"/>
            </svg>

        </button>


        <!-- Enlarged image -->
        <img
            id="gallery-lightbox-image"
            alt=""
            class="max-w-full max-h-[85vh] object-contain rounded-lg"
        >


        <!-- Next image -->
        <button
            id="gallery-next"
            type="button"
            aria-label="Næste billede"
            class="absolute right-3 lg:right-8 text-white bg-white/10 hover:bg-white/20 rounded-full p-3 cursor-pointer transition-colors"
        >

            <svg
                width="28"
                height="28"
                viewBox="0 0 24 24"
                fill="none"
                stroke="currentColor"
                stroke-width="2"
                stroke-linecap="round"
                stroke-linejoin="round"
            >
                <path d="m9 18 6-6-6-6"/>
            </svg>

        </button>


        <!-- Image counter -->
        <p
            id="gallery-counter"
            class="absolute bottom-5 left-1/2 -translate-x-1/2 text-white text-sm"
        ></p>

    </div>

</main>

<?php get_footer(); ?>