
<?php
get_header();

$products = get_posts([
    'post_type' => 'produkt',
    'posts_per_page' => -1,
    'tax_query' => [
        [
            'taxonomy' => 'produkt_kategori',
            'field' => 'term_id',
            'terms' => get_queried_object_id()
        ]
    ]
]);

// Sort products by their custom product order

usort($products, function ($a, $b) {

    $order_a = (int) get_field('produkt_orden', $a->ID);
    $order_b = (int) get_field('produkt_orden', $b->ID);

    // Products without an assigned order appear last

    $order_a = $order_a > 0 ? $order_a : PHP_INT_MAX;
    $order_b = $order_b > 0 ? $order_b : PHP_INT_MAX;

    return $order_a <=> $order_b;

});
?>

<main class="bg-[#F1ECE5]">

    <?php if (!empty($products)) : ?>

        <?php $index = 0; ?>

        <?php foreach ($products as $post) : ?>

            <?php
            setup_postdata($post);

            get_template_part('template-parts/product', null, [
                'reverse' => $index % 2 !== 0
            ]);

            $index++;
            ?>

        <?php endforeach; ?>

        <?php wp_reset_postdata(); ?>

    <?php else : ?>

        <section class="px-[8%] py-20 text-center">

            <h1 class="text-5xl font-bold text-moss-green mb-6">
                <?php single_term_title(); ?>
            </h1>

            <p>Der er endnu ingen produkter i denne kategori.</p>

        </section>

    <?php endif; ?>

    <?php get_template_part('template-parts/ordering'); ?>

</main>

<?php get_footer(); ?>
