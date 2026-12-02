
<!-- Footer -->
<footer class="bg-forest-green px-[7%] py-12 lg:py-14">

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-10 lg:gap-16">

        <!-- Logo and social media -->
        <div class="order-1 flex flex-col items-center lg:items-start lg:border-r-2 lg:border-light-green lg:pr-12">

            <a href="<?php echo esc_url(home_url('/')); ?>">

                <img
                    src="<?php echo esc_url(get_template_directory_uri()); ?>/assets/images/logo-white.png"
                    alt="Moshuset"
                    class="w-56 lg:w-64 mb-8 lg:mb-6"
                    loading="lazy"
                >

            </a>

            <p class="font-serif text-light-green text-3xl font-bold mb-8 lg:mb-6 text-center lg:text-left">
                “Make it your way”
            </p>

            <!-- Social media -->
            <div class="flex items-center gap-7">

                <!-- Instagram -->
                <a href="https://www.instagram.com/moshuset5500/"
                   target="_blank"
                   rel="noopener noreferrer"
                   aria-label="Instagram"
                   class="w-12 h-12 lg:w-11 lg:h-11 rounded-full bg-light-green text-black flex items-center justify-center transition-colors duration-300 hover:bg-white">

                    <svg xmlns="http://www.w3.org/2000/svg"
                         viewBox="0 0 24 24"
                         fill="none"
                         stroke="currentColor"
                         stroke-width="2"
                         class="w-7 h-7"
                         aria-hidden="true">

                        <rect x="3" y="3" width="18" height="18" rx="5"/>
                        <circle cx="12" cy="12" r="4"/>
                        <circle cx="17.5" cy="6.5" r="1" fill="currentColor" stroke="none"/>

                    </svg>

                </a>

                <!-- Facebook -->
                <a href="https://www.facebook.com/profile.php?id=100065250241690"
                   target="_blank"
                   rel="noopener noreferrer"
                   aria-label="Facebook"
                   class="w-12 h-12 lg:w-11 lg:h-11 rounded-full bg-light-green text-black flex items-center justify-center transition-colors duration-300 hover:bg-white">

                    <svg xmlns="http://www.w3.org/2000/svg"
                         viewBox="0 0 24 24"
                         fill="currentColor"
                         class="w-7 h-7"
                         aria-hidden="true">

                        <path d="M14 21v-8h3l.5-4H14V7c0-1 .3-2 2-2h2V2.3C17.4 2.1 16.4 2 15 2c-3 0-5 1.8-5 5v2H7v4h3v8z"/>

                    </svg>

                </a>

            </div>

        </div>

        <!-- Desktop navigation -->
        <div class="hidden lg:block lg:order-2 lg:pl-8">

            <h2 class="text-light-green text-4xl font-bold mb-6">
                Navigation
            </h2>

            <nav aria-label="Footer navigation">

                <ul class="flex flex-col gap-3 text-white text-base">

                    <li>
                        <a href="<?php echo esc_url(home_url('/produkter/')); ?>"
                           class="hover:text-light-green transition-colors">
                            Produkter
                        </a>
                    </li>

                    <li>
                        <a href="<?php echo esc_url(home_url('/inspiration/')); ?>"
                           class="hover:text-light-green transition-colors">
                            Inspiration
                        </a>
                    </li>

                    <li>
                        <a href="<?php echo esc_url(home_url('/faq/')); ?>"
                           class="hover:text-light-green transition-colors">
                            FAQ
                        </a>
                    </li>

                    <li>
                        <a href="<?php echo esc_url(home_url('/workshops/')); ?>"
                           class="hover:text-light-green transition-colors">
                            Workshops
                        </a>
                    </li>

                    <li>
                        <a href="<?php echo esc_url(home_url('/kontakt/')); ?>"
                           class="hover:text-light-green transition-colors">
                            Kontakt/Bestilling
                        </a>
                    </li>

                </ul>

            </nav>

        </div>

        <!-- Contact -->
        <div class="order-2 lg:order-3 mt-2 lg:mt-0">

            <h2 class="text-light-green text-4xl font-bold mb-8 lg:mb-6 text-center lg:text-left">
                Kontakt
            </h2>

            <div class="flex flex-col gap-5 text-white text-base w-fit mx-auto lg:mx-0">

                <!-- Email -->
                <a href="mailto:maa@andersenhus.dk"
                   class="flex items-center gap-5 hover:text-light-green transition-colors">

                    <span class="w-9 h-9 shrink-0 rounded-full bg-light-green text-black flex items-center justify-center">

                        <svg xmlns="http://www.w3.org/2000/svg"
                             viewBox="0 0 24 24"
                             fill="none"
                             stroke="currentColor"
                             stroke-width="2"
                             class="w-5 h-5"
                             aria-hidden="true">

                            <rect x="2" y="4" width="20" height="16" rx="2"/>
                            <path d="m2 6 10 7L22 6"/>

                        </svg>

                    </span>

                    maa@andersenhus.dk

                </a>

                <!-- Facebook contact -->
                <a href="https://www.facebook.com/profile.php?id=100065250241690"
                   target="_blank"
                   rel="noopener noreferrer"
                   class="flex items-center gap-5 hover:text-light-green transition-colors">

                    <span class="w-9 h-9 shrink-0 rounded-full bg-light-green text-black flex items-center justify-center">

                        <svg xmlns="http://www.w3.org/2000/svg"
                             viewBox="0 0 24 24"
                             fill="currentColor"
                             class="w-5 h-5"
                             aria-hidden="true">

                            <path d="M14 21v-8h3l.5-4H14V7c0-1 .3-2 2-2h2V2.3C17.4 2.1 16.4 2 15 2c-3 0-5 1.8-5 5v2H7v4h3v8z"/>

                        </svg>

                    </span>

                    Facebook – Moshuset

                </a>

                <!-- Address -->
                <div class="flex items-center gap-5">

                    <span class="w-9 h-9 shrink-0 rounded-full bg-light-green text-black flex items-center justify-center">

                        <svg xmlns="http://www.w3.org/2000/svg"
                             viewBox="0 0 24 24"
                             fill="currentColor"
                             class="w-6 h-6"
                             aria-hidden="true">

                            <path d="M12 2a8 8 0 0 0-8 8c0 6 8 12 8 12s8-6 8-12a8 8 0 0 0-8-8zm0 11a3 3 0 1 1 0-6 3 3 0 0 1 0 6z"/>

                        </svg>

                    </span>

                    <p class="leading-relaxed">
                        Brændeskovvej 77, Strib<br>
                        5500 Middelfart
                    </p>

                </div>

            </div>

        </div>

        <!-- Mobile navigation dropdown -->
        <div class="order-3 lg:hidden w-full max-w-[300px] mx-auto border-t-2 border-light-green/40 pt-10">

            <details class="group">

                <!-- Dropdown button -->
                <summary class="flex items-center justify-between cursor-pointer list-none px-3 [&::-webkit-details-marker]:hidden">

                    <span class="font-serif text-light-green text-4xl font-bold">
                        Navigation
                    </span>

                    <!-- Plus icon -->
                    <span class="text-light-green text-3xl font-light group-open:hidden"
                          aria-hidden="true">
                        +
                    </span>

                    <!-- Minus icon -->
                    <span class="text-light-green text-3xl font-light hidden group-open:block"
                          aria-hidden="true">
                        −
                    </span>

                </summary>

                <!-- Dropdown content -->
                <nav aria-label="Footer navigation" class="pt-6 px-3">

                    <ul class="flex flex-col gap-4 text-white text-base">

                        <li>
                            <a href="<?php echo esc_url(home_url('/produkter/')); ?>"
                               class="hover:text-light-green transition-colors">
                                Produkter
                            </a>
                        </li>

                        <li>
                            <a href="<?php echo esc_url(home_url('/inspiration/')); ?>"
                               class="hover:text-light-green transition-colors">
                                Inspiration
                            </a>
                        </li>

                        <li>
                            <a href="<?php echo esc_url(home_url('/faq/')); ?>"
                               class="hover:text-light-green transition-colors">
                                FAQ
                            </a>
                        </li>

                        <li>
                            <a href="<?php echo esc_url(home_url('/workshops/')); ?>"
                               class="hover:text-light-green transition-colors">
                                Workshops
                            </a>
                        </li>

                        <li>
                            <a href="<?php echo esc_url(home_url('/kontakt/')); ?>"
                               class="hover:text-light-green transition-colors">
                                Kontakt/Bestilling
                            </a>
                        </li>

                    </ul>

                </nav>

            </details>

        </div>

    </div>

</footer>

<?php wp_footer(); ?>

</body>
</html>
