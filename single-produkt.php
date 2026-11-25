<?php get_header(); ?>

<main class="bg-[#F1ECE5]">

    <?php while (have_posts()) : the_post(); ?>

        <?php $farver = get_field('farver'); ?>

        <section class="px-[8%] lg:px-[5%] py-12 lg:py-12">

        <div class="max-w-[1200px] mx-auto grid grid-cols-1 lg:grid-cols-2 gap-y-8 lg:gap-x-24 items-start">

                <!-- Product information -->
                <div class="order-1 lg:col-start-2 lg:row-start-1">

                    <h1 class="text-moss-green text-5xl lg:text-6xl font-bold mb-6 text-center lg:text-left">
                        <?php the_title(); ?>
                    </h1>

                    <div class="text-base lg:text-lg leading-relaxed mb-8">
                        <?php the_content(); ?>
                    </div>

                    <!-- Price and contents -->
                    <div class="flex items-center justify-between gap-4 border-y border-beige py-6">

                        <p class="font-serif text-2xl lg:text-4xl font-bold">
                            <?php echo esc_html(get_field('pris')); ?>
                        </p>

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

                    </div>

                </div>

                <!-- Product image -->
                <div class="order-2 lg:col-start-1 lg:row-start-1 lg:row-span-2">

                    <?php if (has_post_thumbnail()) : ?>

                        <?php the_post_thumbnail('large', [
                            'id' => 'product-image',
                            'class' => 'w-full rounded-xl object-contain'
                        ]); ?>

                    <?php endif; ?>

                </div>

                <!-- Colour selector and contact button -->
                <div class="order-3 lg:col-start-2 lg:row-start-2">

                    <?php if ($farver) : ?>

                        <div class="bg-cream rounded-xl p-4 lg:p-6 mb-8">

                            <!-- Colour selector heading -->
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

                            <!-- Colour grid -->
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