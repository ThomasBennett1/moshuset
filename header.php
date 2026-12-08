
<!DOCTYPE html>
<html <?php language_attributes(); ?>>

<head>
    <meta charset="<?php bloginfo('charset'); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <?php wp_head(); ?>
</head>

<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<header class="sticky top-0 z-50 bg-beige">

    <nav class="flex items-center justify-between px-[5%] py-[11px]">

        <!-- Logo -->
        <a href="<?php echo esc_url(home_url('/')); ?>">
            <img
                src="<?php echo esc_url(get_template_directory_uri()); ?>/assets/images/logo.png"
                alt="Moshuset"
                class="w-[158px] md:w-[190px] lg:w-[210px] h-auto"
            >
        </a>

        <!-- Desktop navigation -->
        <div class="hidden lg:flex items-center gap-7 xl:gap-10 2xl:gap-12 text-[17px] font-semibold">

            <a href="<?php echo esc_url(home_url('/produkter/')); ?>"
               class="nav-link <?php echo is_page('produkter') ? 'active' : ''; ?>">
                Produkter
            </a>

            <a href="<?php echo esc_url(home_url('/inspiration/')); ?>"
               class="nav-link <?php echo is_page('inspiration') ? 'active' : ''; ?>">
                Inspiration
            </a>

            <a href="<?php echo esc_url(home_url('/faq/')); ?>"
               class="nav-link <?php echo is_page('faq') ? 'active' : ''; ?>">
                FAQ
            </a>

            <a href="<?php echo esc_url(home_url('/workshops/')); ?>"
               class="nav-link <?php echo is_page('workshops') ? 'active' : ''; ?>">
                Workshops
            </a>

            <a href="<?php echo esc_url(home_url('/kontakt/')); ?>"
               class="ml-3 bg-forest-green text-white rounded-full px-6 py-2
               hover:bg-moss-green hover:scale-105 transition-all duration-300">
                Kontakt / Bestilling
            </a>

        </div>

        <!-- Mobile burger button -->
        <button
            id="menu-toggle"
            class="lg:hidden cursor-pointer text-moss-green p-2"
            type="button"
            aria-label="Åbn menu"
            aria-expanded="false"
            aria-controls="mobile-menu"
        >
            <svg id="menu-icon" class="w-7 h-7" fill="none"
                 stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round"
                      stroke-width="2"
                      d="M4 6h16M4 12h16M4 18h16"/>
            </svg>

            <svg id="close-icon" class="hidden w-7 h-7" fill="none"
                 stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round"
                      stroke-width="2"
                      d="M6 6l12 12M18 6L6 18"/>
            </svg>
        </button>

    </nav>

    <!-- Mobile navigation -->
    <div
        id="mobile-menu"
        class="hidden lg:hidden absolute top-full left-0 w-full bg-beige shadow-lg px-[5%] py-6"
    >
        <div class="flex flex-col gap-5 text-base font-semibold">

            <a href="<?php echo esc_url(home_url('/produkter/')); ?>">
                Produkter
            </a>

            <a href="<?php echo esc_url(home_url('/inspiration/')); ?>">
                Inspiration
            </a>

            <a href="<?php echo esc_url(home_url('/faq/')); ?>">
                FAQ
            </a>

            <a href="<?php echo esc_url(home_url('/workshops/')); ?>">
                Workshops
            </a>

            <a href="<?php echo esc_url(home_url('/kontakt/')); ?>"
               class="bg-forest-green text-white rounded-full px-6 py-2.5 text-center">
                Kontakt / Bestilling
            </a>

        </div>
    </div>

</header>
