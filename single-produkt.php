
<?php get_header(); ?>

<main class="bg-[#F1ECE5]">

    <?php while (have_posts()) : the_post(); ?>

        <?php
        $farver = get_field('farver');
        $har_varianter = get_field('har_storrelsesvarianter');
        $storrelser = get_field('storrelser') ?: [];

        $size_labels = [
            'mini' => 'Mini',
            'medium' => 'Medium',
            'xl' => 'XL'
        ];

        $varianter = [];

        if ($har_varianter) {

            foreach ($storrelser as $size) {

                if (!isset($size_labels[$size])) {
                    continue;
                }

                $size_farver = get_field($size . '_farver') ?: [];
                $colours = [];

                foreach ($size_farver as $farve) {

                    $image = get_the_post_thumbnail_url($farve->ID, 'large');

                    if ($image) {
                        $colours[] = [
                            'name' => get_the_title($farve->ID),
                            'image' => $image
                        ];
                    }
                }

                $varianter[$size] = [
                    'label' => $size_labels[$size],
                    'maal' => get_field($size . '_maal'),
                    'pris' => get_field($size . '_pris'),
                    'maengdepris' => get_field($size . '_maengdepris'),
                    'farver' => $colours
                ];
            }
        }

        $har_varianter = $har_varianter && !empty($varianter);

        $first_size = array_key_first($varianter);
        $first_variant = $first_size ? $varianter[$first_size] : null;
        ?>

        <section class="px-[8%] lg:px-[5%] py-12">

            <div class="max-w-[1200px] mx-auto grid grid-cols-1 lg:grid-cols-2 gap-y-8 lg:gap-x-24 items-start lg:grid-rows-[auto_auto_1fr]">

                <!-- Product information -->
                <div class="order-1 lg:col-start-2 lg:row-start-1">

                    <h1 class="text-moss-green text-5xl lg:text-6xl font-bold mb-6 text-center lg:text-left">
                        <?php the_title(); ?>
                    </h1>

                    <div class="text-base lg:text-lg leading-relaxed">
                        <?php the_content(); ?>
                    </div>

                </div>

                <!-- Product image -->
                <div class="order-2 lg:col-start-1 lg:row-start-1 lg:row-span-3">

                    <?php if (has_post_thumbnail()) : ?>

                        <?php the_post_thumbnail('large', [
                            'id' => 'product-image',
                            'class' => 'w-full rounded-xl object-contain'
                        ]); ?>

                    <?php endif; ?>

                </div>

                <!-- Size selector and pricing -->
                <div class="order-3 lg:col-start-2 lg:row-start-2">

                    <?php if ($har_varianter) : ?>

                        <!-- Size selector -->
                        <div id="product-variants"
                             data-variants="<?php echo esc_attr(wp_json_encode($varianter)); ?>"
                             class="mb-6">

                            <p class="font-bold mb-3">
                                Vælg størrelse
                            </p>

                            <div class="flex gap-3">

                                <?php foreach ($varianter as $size => $variant) : ?>

                                    <button
                                        type="button"
                                        data-size="<?php echo esc_attr($size); ?>"
                                        aria-pressed="<?php echo $size === $first_size ? 'true' : 'false'; ?>"
                                        class="size-button flex-1 border border-moss-green rounded-lg py-3 px-4 font-medium cursor-pointer transition-colors hover:bg-light-green hover:text-moss-green <?php echo $size === $first_size ? 'bg-moss-green text-white' : 'text-moss-green'; ?>"
                                    >

                                        <!-- Size name -->
                                        <span class="block font-medium">
                                            <?php echo esc_html($variant['label']); ?>
                                        </span>

                                        <!-- Size measurements -->
                                        <?php if (!empty($variant['maal'])) : ?>

                                            <span class="block text-xs font-normal opacity-80 mt-1">
                                                <?php echo esc_html($variant['maal']); ?>
                                            </span>

                                        <?php endif; ?>

                                    </button>

                                <?php endforeach; ?>

                            </div>

                        </div>

                        <!-- Variant pricing -->
                        <div class="border-y border-beige py-5">

                            <p id="variant-price"
                               class="font-serif text-3xl lg:text-4xl font-bold"
                               aria-live="polite">

                                <?php echo esc_html($first_variant['pris']); ?>

                            </p>

                            <p id="variant-discount"
                               class="text-sm lg:text-base mt-2 text-forest-green">

                                <?php echo esc_html($first_variant['maengdepris']); ?>

                            </p>

                        </div>

                    <?php else : ?>

                        <!-- Standard price and contents -->
                        <div class="flex items-center justify-between gap-4 border-y border-beige py-6">

                            <p class="font-serif text-2xl lg:text-4xl font-bold">
                                <?php echo esc_html(get_field('pris')); ?>
                            </p>

                            <?php if (get_field('indhold')) : ?>

                                <div class="flex items-center gap-3 shrink-0">

                                    <!-- Box icon -->
                                    <svg class="w-10 h-10 lg:w-12 lg:h-12 text-forest-green"
                                         viewBox="0 0 24 24"
                                         fill="none"
                                         stroke="currentColor"
                                         stroke-width="1.2"
                                         stroke-linejoin="round"
                                         aria-hidden="true">

                                        <path d="M12 2 22 8v10l-10 6L2 18V8L12 2Z"/>
                                        <path d="m2 8 10 6 10-6M12 14v10M7 5l10 6"/>

                                    </svg>

                                    <div>

                                        <p class="font-bold text-sm lg:text-base">
                                            Kasseindhold
                                        </p>

                                        <p class="text-sm lg:text-base">
                                            <?php echo esc_html(get_field('indhold')); ?>
                                        </p>

                                    </div>

                                </div>

                            <?php endif; ?>

                        </div>

                    <?php endif; ?>

                </div>

                <!-- Colour selector and contact button -->
                <div class="order-4 lg:col-start-2 lg:row-start-3">

                    <?php if ($har_varianter) : ?>

                        <!-- Variant colours -->
                        <div id="variant-colour-section"
                             class="bg-cream rounded-xl p-4 lg:p-6 mb-8">

                            <div class="flex justify-between items-center mb-5">

                                <p id="variant-selected-colour"
                                   class="font-bold text-sm lg:text-base"
                                   aria-live="polite">

                                    Vælg farve

                                </p>

                                <p id="variant-colour-count" class="text-sm">

                                    <?php echo count($first_variant['farver']); ?> farver

                                </p>

                            </div>

                            <div id="variant-colour-grid"
                                 class="grid grid-cols-8 gap-2 lg:gap-4">

                                <?php foreach ($first_variant['farver'] as $colour) : ?>

                                    <button
                                        type="button"
                                        class="variant-swatch w-full aspect-square rounded-full overflow-hidden cursor-pointer hover:scale-110 transition-transform duration-200"
                                        data-image="<?php echo esc_url($colour['image']); ?>"
                                        data-name="<?php echo esc_attr($colour['name']); ?>"
                                        aria-label="<?php echo esc_attr($colour['name']); ?>"
                                        aria-pressed="false"
                                        title="<?php echo esc_attr($colour['name']); ?>"
                                    >

                                        <img
                                            src="<?php echo esc_url($colour['image']); ?>"
                                            alt="<?php echo esc_attr($colour['name']); ?>"
                                            class="w-full h-full object-cover scale-125"
                                        >

                                    </button>

                                <?php endforeach; ?>

                            </div>

                        </div>

                    <?php elseif ($farver) : ?>

                        <!-- Standard colour selector -->
                        <div class="bg-cream rounded-xl p-4 lg:p-6 mb-8">

                            <div class="flex justify-between items-center mb-5">

                                <p id="selected-colour"
                                   class="font-bold text-sm lg:text-base"
                                   aria-live="polite">

                                    Vælg farve

                                </p>

                                <p class="text-sm">
                                    <?php echo count($farver); ?> farver
                                </p>

                            </div>

                            <div class="grid grid-cols-8 gap-2 lg:gap-4">

                                <?php foreach ($farver as $farve) : ?>

                                    <?php
                                    $farve_id = $farve->ID;
                                    $farve_navn = get_the_title($farve_id);
                                    $farve_billede = get_the_post_thumbnail_url($farve_id, 'large');
                                    ?>

                                    <?php if ($farve_billede) : ?>

                                        <button
                                            type="button"
                                            class="colour-swatch w-full aspect-square rounded-full overflow-hidden cursor-pointer hover:scale-110 transition-transform duration-200"
                                            data-image="<?php echo esc_url($farve_billede); ?>"
                                            data-name="<?php echo esc_attr($farve_navn); ?>"
                                            aria-label="<?php echo esc_attr($farve_navn); ?>"
                                            aria-pressed="false"
                                            title="<?php echo esc_attr($farve_navn); ?>"
                                        >

                                            <img
                                                src="<?php echo esc_url($farve_billede); ?>"
                                                alt="<?php echo esc_attr($farve_navn); ?>"
                                                class="w-full h-full object-cover scale-125"
                                                loading="lazy"
                                            >

                                        </button>

                                    <?php endif; ?>

                                <?php endforeach; ?>

                            </div>

                        </div>

                    <?php endif; ?>

                    <!-- Contact button -->
                    <a href="<?php echo esc_url(home_url('/kontakt/')); ?>"
                       class="flex items-center justify-center w-full lg:w-[80%] mx-auto bg-moss-green text-white font-bold text-lg rounded-2xl px-8 py-5 hover:bg-forest-green transition-colors">

                        Kontakt Moshuset →

                    </a>

                </div>

            </div>

        </section>

    <?php endwhile; ?>

    <?php get_template_part('template-parts/ordering'); ?>

</main>

<?php get_footer(); ?>
