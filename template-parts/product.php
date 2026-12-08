
<?php

$reverse = !empty($args['reverse']);

$farver = get_field('farver');
$har_varianter = get_field('har_storrelsesvarianter');
$storrelser = get_field('storrelser') ?: [];

// Weight variants
$har_vaegtvarianter = get_field('har_vaegtvarianter');
$pris_100g = get_field('pris_100g');
$pris_500g = get_field('pris_500g');

// Check if the product is Rensdyrmos
$er_rensdyrmos = has_term(
    'rensdyrmos',
    'produkt_kategori',
    get_the_ID()
);

// Check if the product is a finished decoration
$er_faerdig_dekoration = has_term(
    'faerdige-dekorationer',
    'produkt_kategori',
    get_the_ID()
);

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

$background = $reverse ? 'bg-beige' : 'bg-[#F1ECE5]';
$image_column = $reverse ? 'lg:col-start-2' : 'lg:col-start-1';
$text_column = $reverse ? 'lg:col-start-1' : 'lg:col-start-2';


// Frame variants

$rammevarianter = [];

$frame_colours = [
    'sort' => '#242424',
    'hvid' => '#FFFFFF',
    'brun' => '#795537',
    'natur' => '#C5A477',
    'lys' => '#E6D5B8'
];

if (has_term('rammer', 'produkt_kategori', get_the_ID())) {

    $raw_frames = (string) get_field('rammevarianter');

    foreach (preg_split('/\r\n|\r|\n/', $raw_frames) as $line) {

        $parts = array_map('trim', explode('|', $line, 3));

        if (count($parts) < 2 || !$parts[0] || !$parts[1]) {
            continue;
        }

        $colours = [];

        foreach (explode(',', $parts[2] ?? '') as $name) {

            $name = trim($name);

            if ($name === '') continue;

            $colour_key = strtolower($name);

            $colours[] = [
                'name' => $name,
                'hex' => $frame_colours[$colour_key] ?? '',
                'image' => get_field('ramme_' . $colour_key) ?: ''
            ];

        }

        $rammevarianter[] = [
            'label' => $parts[0],
            'pris' => $parts[1],
            'farver' => $colours
        ];

    }

}

$har_rammevarianter = !empty($rammevarianter);

$heading = is_singular('produkt') ? 'h1' : 'h2';

?>

<section class="product-section <?php echo esc_attr($background); ?> px-[8%] lg:px-[5%] py-12">

    <div class="max-w-[1200px] mx-auto grid grid-cols-1 lg:grid-cols-2 gap-y-8 lg:gap-x-24 items-start lg:grid-rows-[auto_auto_1fr]">

        <!-- Product information -->
        <div class="order-1 <?php echo esc_attr($text_column); ?> lg:row-start-1">

            <<?php echo $heading; ?> class="text-moss-green text-5xl lg:text-6xl font-bold mb-6 text-center lg:text-left">
                <?php the_title(); ?>
            </<?php echo $heading; ?>>

            <div class="text-base lg:text-lg leading-relaxed">
                <?php the_content(); ?>
            </div>

        </div>


        <!-- Product image -->
        <div class="order-2 <?php echo esc_attr($image_column); ?> lg:row-start-1 lg:row-span-3">

            <?php if (has_post_thumbnail()) : ?>

                <?php the_post_thumbnail('large', [
                    'class' => 'product-image w-full rounded-xl object-contain'
                ]); ?>

            <?php endif; ?>

        </div>


        <!-- Size selector and pricing -->
        <div class="order-3 <?php echo esc_attr($text_column); ?> lg:row-start-2">

            <?php if ($har_rammevarianter) : ?>

                <!-- Frame size selector -->
                <div class="frame-variants mb-6"
                     data-frames="<?php echo esc_attr(wp_json_encode($rammevarianter)); ?>">

                    <p class="font-bold mb-3">
                        Vælg størrelse
                    </p>

                    <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-4 gap-3">

                        <?php foreach ($rammevarianter as $i => $frame) : ?>

                            <button
                                type="button"
                                data-frame-size="<?php echo esc_attr($i); ?>"
                                aria-pressed="<?php echo $i === 0 ? 'true' : 'false'; ?>"
                                class="frame-size-button border border-moss-green rounded-lg py-3 px-2 text-sm font-medium cursor-pointer transition-colors hover:bg-light-green hover:text-moss-green <?php echo $i === 0 ? 'bg-moss-green text-white' : 'text-moss-green'; ?>"
                            >

                                <?php echo esc_html($frame['label']); ?>

                            </button>

                        <?php endforeach; ?>

                    </div>

                </div>

                <!-- Frame pricing -->
                <div class="border-y border-moss-green/20 py-5">

                    <p class="frame-price font-serif text-3xl lg:text-4xl font-bold"
                       aria-live="polite">

                        <?php echo esc_html($rammevarianter[0]['pris']); ?>

                    </p>

                </div>


            <?php elseif ($har_varianter) : ?>

                <!-- Moss size selector -->
                <div class="product-variants mb-6"
                     data-variants="<?php echo esc_attr(wp_json_encode($varianter)); ?>">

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

                                <span class="block font-medium">
                                    <?php echo esc_html($variant['label']); ?>
                                </span>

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
                <div class="border-y border-moss-green/20 py-5">

                    <p class="variant-price font-serif text-3xl lg:text-4xl font-bold"
                       aria-live="polite">

                        <?php echo esc_html($first_variant['pris']); ?>

                    </p>

                    <p class="variant-discount text-sm lg:text-base mt-2 text-forest-green">

                        <?php echo esc_html($first_variant['maengdepris']); ?>

                    </p>

                </div>


            <?php elseif ($har_vaegtvarianter) : ?>

                <!-- Weight variant pricing -->
                <div class="grid grid-cols-2 border-y border-moss-green/20 py-6">

                    <!-- 100 g bag -->
                    <div class="pr-5 lg:pr-8">

                        <p class="text-sm lg:text-base font-medium mb-2">
                            100 g · Pose
                        </p>

                        <p class="font-serif text-3xl lg:text-4xl font-bold text-moss-green">

                            <?php
                            echo is_numeric($pris_100g)
                                ? esc_html(number_format_i18n(
                                    (float) $pris_100g,
                                    (float) $pris_100g == (int) $pris_100g ? 0 : 2
                                ) . ' kr.')
                                : 'Pris på forespørgsel';
                            ?>

                        </p>

                    </div>


                    <!-- 500 g box -->
                    <div class="pl-5 lg:pl-8 border-l border-moss-green/20">

                        <p class="text-sm lg:text-base font-medium mb-2">
                            500 g · Kasse
                        </p>

                        <p class="font-serif text-3xl lg:text-4xl font-bold text-moss-green">

                            <?php
                            echo is_numeric($pris_500g)
                                ? esc_html(number_format_i18n(
                                    (float) $pris_500g,
                                    (float) $pris_500g == (int) $pris_500g ? 0 : 2
                                ) . ' kr.')
                                : 'Pris på forespørgsel';
                            ?>

                        </p>

                        <!-- Rensdyrmos quantity discount -->
                        <?php if ($er_rensdyrmos) : ?>

                            <p class="text-sm lg:text-base mt-2 text-forest-green">
                                Ved køb af mere end 6 kasser: 110 kr. pr. kasse.
                            </p>

                        <?php endif; ?>

                    </div>

                </div>


            <?php else : ?>

                <!-- Standard price and contents -->
                <div class="flex items-center justify-between gap-4 border-y border-moss-green/20 py-6">

                    <p class="font-serif text-2xl lg:text-4xl font-bold">
                        <?php echo esc_html(get_field('pris')); ?>
                    </p>

                    <?php if (get_field('indhold')) : ?>

                        <div class="flex items-center gap-3 shrink-0">

                            <?php if ($er_faerdig_dekoration) : ?>

                                <!-- Ruler icon for finished decorations -->
                                <svg class="w-10 h-10 lg:w-12 lg:h-12 text-forest-green"
                                     viewBox="0 0 24 24"
                                     fill="none"
                                     stroke="currentColor"
                                     stroke-width="1.2"
                                     stroke-linecap="round"
                                     stroke-linejoin="round"
                                     aria-hidden="true">

                                    <path d="M21.3 8.7 8.7 21.3a2.4 2.4 0 0 1-3.4 0l-2.6-2.6a2.4 2.4 0 0 1 0-3.4L15.3 2.7a2.4 2.4 0 0 1 3.4 0l2.6 2.6a2.4 2.4 0 0 1 0 3.4Z"/>
                                    <path d="m7.5 10.5 2 2"/>
                                    <path d="m2 8 2 2" opacity="0"/>
                                    <path d="m10.5 7.5 2 2"/>
                                    <path d="m13.5 4.5 2 2"/>
                                    <path d="m4.5 13.5 2 2"/>

                                </svg>

                            <?php else : ?>

                                <!-- Box icon for standard products -->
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

                            <?php endif; ?>

                            <div>

                                <p class="font-bold text-sm lg:text-base">
                                    <?php echo $er_faerdig_dekoration ? 'Størrelse' : 'Kasseindhold'; ?>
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
        <div class="order-4 <?php echo esc_attr($text_column); ?> lg:row-start-3">

            <?php if ($har_rammevarianter) : ?>

                <!-- Frame colour selector -->
                <div class="frame-colour-section bg-cream rounded-xl p-4 lg:p-6 mb-8 <?php echo empty($rammevarianter[0]['farver']) ? 'hidden' : ''; ?>">

                    <div class="flex justify-between items-center mb-5">

                        <p class="frame-selected-colour font-bold text-sm lg:text-base"
                           aria-live="polite">

                            Vælg farve

                        </p>

                        <p class="frame-colour-count text-sm">

                            <?php
                            $count = count($rammevarianter[0]['farver']);
                            echo $count . ($count === 1 ? ' farve' : ' farver');
                            ?>

                        </p>

                    </div>

                    <div class="frame-colour-grid flex flex-wrap gap-3">

                        <?php foreach ($rammevarianter[0]['farver'] as $colour) : ?>

                            <button
                                type="button"
                                data-frame-colour="<?php echo esc_attr($colour['name']); ?>"
                                data-image="<?php echo esc_url($colour['image']); ?>"
                                aria-pressed="false"
                                aria-label="<?php echo esc_attr($colour['name']); ?>"
                                title="<?php echo esc_attr($colour['name']); ?>"
                                class="frame-swatch border border-moss-green/30 rounded-full min-w-10 h-10 cursor-pointer hover:scale-110 transition-transform <?php echo $colour['hex'] ? 'w-10' : 'px-3'; ?>"

                                <?php if ($colour['hex']) : ?>

                                    style="background-color: <?php echo esc_attr($colour['hex']); ?>"

                                <?php endif; ?>
                            >

                                <?php if (!$colour['hex']) : ?>

                                    <?php echo esc_html($colour['name']); ?>

                                <?php endif; ?>

                            </button>

                        <?php endforeach; ?>

                    </div>

                </div>


            <?php elseif ($har_varianter) : ?>

                <!-- Moss variant colours -->
                <div class="variant-colour-section bg-cream rounded-xl p-4 lg:p-6 mb-8">

                    <div class="flex justify-between items-center mb-5">

                        <p class="variant-selected-colour font-bold text-sm lg:text-base"
                           aria-live="polite">

                            Vælg farve

                        </p>

                        <p class="variant-colour-count text-sm">

                            <?php echo count($first_variant['farver']); ?> farver

                        </p>

                    </div>

                    <div class="variant-colour-grid grid grid-cols-8 gap-2 lg:gap-4">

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

                        <p class="selected-colour font-bold text-sm lg:text-base"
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
               class="flex items-center justify-center w-full lg:w-[80%] mx-auto bg-moss-green text-white font-bold text-lg rounded-2xl px-8 py-5 hover:bg-light-green hover:text-moss-green transition-colors duration-300">

                Kontakt Moshuset →

            </a>

        </div>

    </div>

</section>
