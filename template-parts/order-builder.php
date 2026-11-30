<?php

$category_order = [
    'rensdyrmos',
    'ball-mos',
    'flat-mos',
    'andre-ting',
    'rammer',
    'faerdige-dekorationer',
    'diy-kits'
];

$categories = [];
$order_products = [];

foreach ($category_order as $slug) {

    $term = get_term_by('slug', $slug, 'produkt_kategori');

    if ($term && !is_wp_error($term)) {
        $categories[] = $term;
    }

}

?>

<div class="bg-beige rounded-xl p-5 lg:p-10">

    <!-- Introduction -->

    <div class="mb-8">

        <h2 class="text-moss-green text-3xl lg:text-5xl font-bold mb-3">
            Sammensæt din bestilling
        </h2>

        <p class="text-base lg:text-lg">
            Vælg en produktkategori, find dine ønskede produkter
            og tilføj dem til din bestilling.
        </p>

    </div>


    <!-- Category selection -->

    <div class="mb-8">

        <h3 class="text-moss-green text-2xl lg:text-3xl font-bold mb-4">
            1. Vælg produktkategori
        </h3>

        <div class="flex flex-wrap gap-3">

            <?php foreach ($categories as $index => $category) : ?>

                <button
                    type="button"
                    data-order-category="<?php echo esc_attr($category->slug); ?>"
                    aria-pressed="<?php echo $index === 0 ? 'true' : 'false'; ?>"
                    class="order-category-button border border-moss-green rounded-lg px-4 py-3 text-sm lg:text-base font-medium cursor-pointer transition-colors <?php echo $index === 0 ? 'bg-moss-green text-white' : 'text-moss-green'; ?>"
                >

                    <?php echo esc_html($category->name); ?>

                </button>

            <?php endforeach; ?>

        </div>

    </div>


    <!-- Product selection -->

    <div>

        <h3 class="text-moss-green text-2xl lg:text-3xl font-bold mb-5">
            2. Vælg produkt
        </h3>

        <?php foreach ($categories as $index => $category) : ?>

            <?php

            $products = new WP_Query([
                'post_type' => 'produkt',
                'post_status' => 'publish',
                'posts_per_page' => -1,

                'meta_query' => [
                    'relation' => 'OR',

                    'product_order' => [
                        'key' => 'produkt_orden',
                        'compare' => 'EXISTS',
                        'type' => 'NUMERIC'
                    ],

                    [
                        'key' => 'produkt_orden',
                        'compare' => 'NOT EXISTS'
                    ]
                ],

                'orderby' => [
                    'product_order' => 'ASC',
                    'title' => 'ASC'
                ],

                'tax_query' => [
                    [
                        'taxonomy' => 'produkt_kategori',
                        'field' => 'slug',
                        'terms' => $category->slug
                    ]
                ]
            ]);

            ?>

            <div
                data-order-products="<?php echo esc_attr($category->slug); ?>"
                class="order-product-group <?php echo $index !== 0 ? 'hidden' : ''; ?>"
            >

                <?php if ($products->have_posts()) : ?>

                    <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-3 lg:gap-5 items-stretch">

                        <?php while ($products->have_posts()) : ?>

                            <?php

                            $products->the_post();

                            $product_id = get_the_ID();

                            // Retrieve product data from inc/product-data.php

                            $product_data = moshuset_get_product_data($product_id);

                            $order_products[$product_id] = $product_data;

                            ?>

                            <!-- Product card -->

                            <button
                                type="button"
                                data-order-product="<?php echo esc_attr($product_id); ?>"
                                aria-pressed="false"
                                class="order-product-card flex flex-col items-stretch h-full bg-[#F1ECE5] rounded-xl overflow-hidden text-left border-2 border-transparent hover:border-moss-green transition-colors cursor-pointer"
                            >

                                <div class="w-full aspect-square overflow-hidden shrink-0 bg-[#FAF4ED]">

                                    <?php if (has_post_thumbnail()) : ?>

                                        <?php the_post_thumbnail('medium_large', [
                                            'class' => 'block w-full h-full object-cover',
                                            'loading' => 'lazy'
                                        ]); ?>

                                    <?php else : ?>

                                        <div class="w-full h-full flex items-center justify-center">

                                            <span class="text-sm text-moss-green">
                                                Intet billede
                                            </span>

                                        </div>

                                    <?php endif; ?>

                                </div>


                                <div class="p-3 lg:p-4 flex flex-col flex-1">

                                    <h4 class="text-moss-green text-xl lg:text-2xl font-bold mb-2">
                                        <?php the_title(); ?>
                                    </h4>

                                    <p class="text-sm lg:text-base mt-auto">

                                        <?php

                                        if ($product_data['type'] === 'weight') {

                                            $prices = [];

                                            foreach (['pris_100g', 'pris_500g'] as $field) {

                                                $price = get_field($field, $product_id);

                                                if (is_numeric($price)) {
                                                    $prices[] = (float) $price;
                                                }

                                            }

                                            echo !empty($prices)
                                                ? esc_html('Fra ' . number_format_i18n(min($prices), 0) . ' kr.')
                                                : 'Se produktmuligheder';

                                        } elseif ($product_data['type'] !== 'standard') {

                                            echo 'Se produktmuligheder';

                                        } elseif ($product_data['price']) {

                                            echo esc_html($product_data['price']);

                                        } else {

                                            echo 'Pris på forespørgsel';

                                        }

                                        ?>

                                    </p>

                                </div>

                            </button>

                        <?php endwhile; ?>

                    </div>

                <?php else : ?>

                    <p>
                        Der er endnu ingen produkter i denne kategori.
                    </p>

                <?php endif; ?>

            </div>

            <?php wp_reset_postdata(); ?>

        <?php endforeach; ?>

    </div>


    <!-- Product configuration -->

    <div
        id="order-configuration"
        class="hidden mt-10 pt-8 border-t border-moss-green/20 scroll-mt-40"
    >

        <h3 class="text-moss-green text-2xl lg:text-3xl font-bold mb-6">
            3. Tilpas dit produkt
        </h3>

        <div class="bg-[#F1ECE5] rounded-xl p-5 lg:p-8">

            <div class="grid grid-cols-1 lg:grid-cols-[1fr_1.5fr] gap-6 lg:gap-10 items-start">

                <!-- Selected product image -->

                <div class="bg-[#FAF4ED] rounded-xl overflow-hidden">

                    <img
                        id="order-selected-image"
                        class="hidden w-full aspect-square object-contain"
                        alt=""
                    >

                </div>


                <!-- Selected product options -->

                <div>

                    <h4
                        id="order-selected-name"
                        class="text-moss-green text-3xl lg:text-4xl font-bold mb-5"
                    ></h4>


                    <!-- Size or weight -->

                    <div id="order-variant-section" class="hidden mb-6">

                        <p
                            id="order-variant-label"
                            class="font-bold mb-3"
                        >
                            Vælg størrelse
                        </p>

                        <div
                            id="order-variant-options"
                            class="flex flex-wrap gap-3"
                        ></div>

                    </div>


                    <!-- Pricing -->

                    <div class="border-y border-moss-green/20 py-5 mb-6">

                        <p
                            id="order-selected-price"
                            class="font-serif text-3xl lg:text-4xl font-bold text-moss-green"
                            aria-live="polite"
                        ></p>

                        <p
                            id="order-selected-discount"
                            class="text-sm mt-2"
                        ></p>

                        <p
                            id="order-selected-contents"
                            class="text-sm mt-2"
                        ></p>

                    </div>


                    <!-- Colour selection -->

                    <div
                        id="order-colour-section"
                        class="hidden bg-cream rounded-xl p-4 lg:p-5 mb-6"
                    >

                        <div class="flex justify-between gap-3 mb-4">

                            <p
                                id="order-selected-colour"
                                class="font-bold text-sm lg:text-base"
                                aria-live="polite"
                            >
                                Vælg farve
                            </p>

                            <p
                                id="order-colour-count"
                                class="text-sm"
                            ></p>

                        </div>

                        <div
                            id="order-colour-options"
                            class="grid grid-cols-6 sm:grid-cols-8 gap-3"
                        ></div>

                    </div>


                    <!-- Personal wishes -->

                    <div
                        id="order-personal-section"
                        class="hidden mb-6"
                    >

                        <label
                            for="order-personal-wishes"
                            class="block font-bold mb-2"
                        >
                            Beskriv dine ønsker *
                        </label>

                        <p class="text-sm mb-3">
                            Fortæl os, hvilke farver, materialer,
                            størrelser eller andre detaljer du
                            ønsker til dit produkt.
                        </p>

                        <textarea
                            id="order-personal-wishes"
                            rows="4"
                            maxlength="2000"
                            placeholder="Beskriv dine ønsker her..."
                            class="w-full bg-[#FAF4ED] border border-moss-green/30 rounded-lg p-4 text-sm lg:text-base resize-y focus:outline-none focus:border-moss-green"
                        ></textarea>

                    </div>


                    <!-- Quantity -->

                    <div class="mb-6">

                        <p class="font-bold mb-3">
                            Antal
                        </p>

                        <div class="flex items-center gap-4">

                            <button
                                type="button"
                                id="order-quantity-minus"
                                aria-label="Fjern én"
                                class="w-11 h-11 border border-moss-green rounded-lg text-2xl cursor-pointer"
                            >
                                −
                            </button>

                            <span
                                id="order-quantity"
                                class="text-xl font-medium min-w-8 text-center"
                                aria-live="polite"
                            >
                                1
                            </span>

                            <button
                                type="button"
                                id="order-quantity-plus"
                                aria-label="Tilføj én"
                                class="w-11 h-11 border border-moss-green rounded-lg text-2xl cursor-pointer"
                            >
                                +
                            </button>

                        </div>

                    </div>


                    <!-- Add to order -->

                    <button
                        type="button"
                        id="order-add-product"
                        disabled
                        class="w-full bg-moss-green text-white rounded-xl py-4 px-6 font-bold text-lg cursor-pointer disabled:opacity-50 disabled:cursor-not-allowed"
                    >
                        Tilføj til bestilling +
                    </button>

                    <p
                        id="order-selection-message"
                        class="text-sm mt-3"
                        aria-live="polite"
                    ></p>

                </div>

            </div>

        </div>

    </div>

</div>


<!-- Order list -->

<div
    id="order-summary"
    class="bg-beige rounded-xl p-5 lg:p-10 mt-8 scroll-mt-40"
>

    <h2 class="text-moss-green text-3xl lg:text-5xl font-bold mb-3">
        4. Din bestilling
    </h2>

    <p class="text-base lg:text-lg mb-6">
        Her kan du se dine valgte produkter og tilpasse
        din bestilling, inden du sender den til Moshuset.
    </p>


    <!-- Empty order -->

    <div
        id="order-empty"
        class="bg-[#F1ECE5] rounded-xl py-10 px-5 text-center"
    >

        <svg
            xmlns="http://www.w3.org/2000/svg"
            class="w-12 h-12 mx-auto mb-4 text-moss-green"
            fill="none"
            viewBox="0 0 24 24"
            stroke="currentColor"
            stroke-width="1.5"
        >
            <path
                stroke-linecap="round"
                stroke-linejoin="round"
                d="M6 7h12l2 14H4L6 7Z M9 9V5a3 3 0 0 1 6 0v4"
            />
        </svg>

        <h3 class="text-moss-green text-2xl font-bold mb-2">
            Din bestilling er tom
        </h3>

        <p class="text-sm lg:text-base">
            Vælg et produkt ovenfor for at komme i gang.
        </p>

    </div>


    <!-- Selected products -->

    <div
        id="order-list"
        class="hidden bg-[#F1ECE5] rounded-xl divide-y divide-moss-green/20"
    ></div>


    <!-- Order actions -->

    <div id="order-actions" class="hidden mt-6">

        <div class="flex flex-wrap items-center justify-between gap-4 mb-6">

            <p
                id="order-total-quantity"
                class="font-medium text-moss-green"
                aria-live="polite"
            ></p>

            <button
                type="button"
                id="order-clear"
                class="text-sm underline cursor-pointer text-moss-green"
            >
                Tøm bestilling
            </button>

        </div>


        <button
            type="button"
            id="order-add-more"
            class="w-full border border-moss-green text-moss-green rounded-xl py-4 px-6 font-medium hover:bg-moss-green hover:text-white transition-colors cursor-pointer"
        >
            + Tilføj flere produkter
        </button>


        <!-- Order information -->

        <div class="bg-light-green rounded-xl p-4 lg:p-5 mt-6 flex items-start gap-3">

            <svg
                xmlns="http://www.w3.org/2000/svg"
                class="w-6 h-6 shrink-0 text-moss-green"
                fill="none"
                viewBox="0 0 24 24"
                stroke="currentColor"
                stroke-width="1.5"
            >
                <circle cx="12" cy="12" r="9"/>
                <path
                    stroke-linecap="round"
                    d="M12 11v5 M12 7h.01"
                />
            </svg>

            <p class="text-sm lg:text-base text-moss-green">
                Moshuset bekræfter den endelige pris,
                eventuelle mængderabatter og levering,
                inden din bestilling gennemføres.
            </p>

        </div>

    </div>

</div>


<!-- Product data for JavaScript -->

<script type="application/json" id="moshuset-order-data">
    <?php

    echo wp_json_encode(
        (object) $order_products,
        JSON_HEX_TAG |
        JSON_HEX_AMP |
        JSON_HEX_APOS |
        JSON_HEX_QUOT
    );

    ?>
</script>


<!-- Customer contact information -->

<?php get_template_part('template-parts/order-contact'); ?>