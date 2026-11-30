<?php

if (!defined('ABSPATH')) {
    exit;
}


// ==========================================
// ORDER ERROR RESPONSE
// ==========================================

function moshuset_order_error($message) {

    wp_send_json_error(
        ['message' => $message],
        400
    );

}


// ==========================================
// ORDER FORM HANDLER
// ==========================================

function moshuset_send_order() {

    // Verify request and security nonce

    moshuset_validate_form_request();


    // Retrieve customer information

    $name = moshuset_form_value('customer_name');

    $email = sanitize_email(
        moshuset_form_value('customer_email')
    );

    $phone = moshuset_form_value('customer_phone');

    $delivery = moshuset_form_value('delivery_method');

    $notes = moshuset_form_value(
        'customer_notes',
        true
    );


    // Validate required information

    if (empty($name) || empty($email) || empty($phone)) {

        moshuset_order_error(
            'Udfyld venligst alle obligatoriske kontaktoplysninger.'
        );

    }


    // Validate email

    if (!is_email($email)) {

        moshuset_order_error(
            'Indtast venligst en gyldig e-mailadresse.'
        );

    }


    // Validate field lengths

    if (
        mb_strlen($name) > 150 ||
        mb_strlen($email) > 254 ||
        mb_strlen($phone) > 40 ||
        mb_strlen($notes) > 3000
    ) {

        moshuset_order_error(
            'Et eller flere felter indeholder for meget tekst.'
        );

    }


    // Validate delivery method

    $allowed_delivery_methods = [
        'Forsendelse',
        'Afhentning hos Moshuset',
        'Aftales nærmere'
    ];

    if (!in_array($delivery, $allowed_delivery_methods, true)) {

        moshuset_order_error(
            'Vælg venligst en gyldig leveringsmetode.'
        );

    }


    // Retrieve submitted order

    if (
        !isset($_POST['order_items']) ||
        !is_string($_POST['order_items'])
    ) {

        moshuset_order_error(
            'Din bestilling er tom.'
        );

    }

    $raw_order = wp_unslash($_POST['order_items']);

    if (strlen($raw_order) > 500000) {

        moshuset_order_error(
            'Din bestilling er for stor.'
        );

    }

    $order_items = json_decode($raw_order, true);


    // Validate order structure

    if (
        !is_array($order_items) ||
        empty($order_items) ||
        count($order_items) > 100
    ) {

        moshuset_order_error(
            'Din bestilling er tom eller ugyldig.'
        );

    }


    // Check that ACF is available

    if (!function_exists('get_field')) {

        wp_send_json_error(
            [
                'message' => 'Bestillingssystemet er midlertidigt utilgængeligt.'
            ],
            503
        );

    }


    // Limit repeated submissions

    moshuset_form_rate_limit();


    // Prepare validated order

    $validated_items = [];

    $total_quantity = 0;

    $allowed_categories = [
        'rensdyrmos',
        'ball-mos',
        'flat-mos',
        'andre-ting',
        'rammer',
        'faerdige-dekorationer',
        'diy-kits'
    ];


    // ==========================================
    // VALIDATE EACH PRODUCT
    // ==========================================

    foreach ($order_items as $item) {

        if (!is_array($item)) {

            moshuset_order_error(
                'Din bestilling indeholder et ugyldigt produkt.'
            );

        }


        // Validate product ID

        $product_id = filter_var(
            $item['productId'] ?? null,
            FILTER_VALIDATE_INT,
            [
                'options' => [
                    'min_range' => 1
                ]
            ]
        );

        if (
            !$product_id ||
            get_post_type($product_id) !== 'produkt' ||
            get_post_status($product_id) !== 'publish' ||
            !has_term(
                $allowed_categories,
                'produkt_kategori',
                $product_id
            )
        ) {

            moshuset_order_error(
                'Et produkt i din bestilling er ikke længere tilgængeligt.'
            );

        }


        // Retrieve actual product data from WordPress

        $product = moshuset_get_product_data($product_id);


        // Validate quantity

        $quantity = filter_var(
            $item['quantity'] ?? null,
            FILTER_VALIDATE_INT,
            [
                'options' => [
                    'min_range' => 1,
                    'max_range' => 999
                ]
            ]
        );

        if ($quantity === false) {

            moshuset_order_error(
                'Et produkt har et ugyldigt antal.'
            );

        }


        // Retrieve selected options

        $variant_name = isset($item['variant']) &&
            is_string($item['variant'])
                ? trim($item['variant'])
                : '';

        $colour_name = isset($item['colour']) &&
            is_string($item['colour'])
                ? trim($item['colour'])
                : '';

        $colour_id = filter_var(
            $item['colourId'] ?? null,
            FILTER_VALIDATE_INT,
            [
                'options' => [
                    'min_range' => 1
                ]
            ]
        );

        $personal_wishes = isset($item['wishes']) &&
            is_string($item['wishes'])
                ? sanitize_textarea_field($item['wishes'])
                : '';


        // Default product information

        $selected_variant = '';

        $selected_colour = '';

        $dimensions = '';

        $price = $product['price'];

        $discount = '';

        $available_colours = $product['colours'];


        // ==========================================
        // VALIDATE SIZE OR WEIGHT VARIANT
        // ==========================================

        if (!empty($product['variants'])) {

            $matched_variant = null;

            foreach ($product['variants'] as $variant) {

                if ($variant['label'] === $variant_name) {

                    $matched_variant = $variant;

                    break;

                }

            }

            if (!$matched_variant) {

                moshuset_order_error(
                    'Vælg en gyldig størrelse eller mængde for ' .
                    $product['name'] . '.'
                );

            }

            $selected_variant = $matched_variant['label'];

            $dimensions = $matched_variant['dimensions'] ?? '';

            $price = $matched_variant['price'] ?? '';

            $discount = $matched_variant['discount'] ?? '';

            $available_colours = $matched_variant['colours'] ?? [];

        } elseif ($variant_name !== '') {

            moshuset_order_error(
                'Et produkt har en ugyldig variant.'
            );

        }


        // ==========================================
        // VALIDATE COLOUR
        // ==========================================

        if (!empty($available_colours)) {

            $matched_colour = null;

            foreach ($available_colours as $colour) {

                if (isset($colour['id'])) {

                    if (
                        $colour_id &&
                        (int) $colour['id'] === $colour_id
                    ) {

                        $matched_colour = $colour;

                        break;

                    }

                } elseif ($colour['name'] === $colour_name) {

                    $matched_colour = $colour;

                    break;

                }

            }

            if (!$matched_colour) {

                moshuset_order_error(
                    'Vælg en gyldig farve for ' .
                    $product['name'] . '.'
                );

            }

            $selected_colour = $matched_colour['name'];

        } elseif ($colour_name !== '' || $colour_id) {

            moshuset_order_error(
                'Et produkt har en ugyldig farve.'
            );

        }


        // ==========================================
        // VALIDATE PERSONALISED WISHES
        // ==========================================

        if ($product['personalised']) {

            if (trim($personal_wishes) === '') {

                moshuset_order_error(
                    'Beskriv venligst dine ønsker til ' .
                    $product['name'] . '.'
                );

            }

            if (mb_strlen($personal_wishes) > 2000) {

                moshuset_order_error(
                    'Dine personlige ønsker indeholder for meget tekst.'
                );

            }

        } else {

            $personal_wishes = '';

        }


        // Store validated product

        $validated_items[] = [
            'name' => $product['name'],
            'variant' => $selected_variant,
            'dimensions' => $dimensions,
            'colour' => $selected_colour,
            'quantity' => $quantity,
            'price' => $price,
            'discount' => $discount,
            'wishes' => $personal_wishes
        ];

        $total_quantity += $quantity;

    }


    // ==========================================
    // BUILD ORDER EMAIL
    // ==========================================

    $email_subject = 'Ny bestillingsforespørgsel fra Moshuset';

    $email_body = "NY BESTILLINGSFORESPØRGSEL FRA MOSHUSET\n";

    $email_body .= "========================================\n\n";

    $email_body .= "KONTAKTOPLYSNINGER\n\n";

    $email_body .= "Navn: " . $name . "\n";

    $email_body .= "E-mail: " . $email . "\n";

    $email_body .= "Telefon: " . $phone . "\n";

    $email_body .= "Leveringsmetode: " . $delivery . "\n\n";

    $email_body .= "========================================\n\n";

    $email_body .= "BESTILLING\n\n";


    // Add each product to the email

    foreach ($validated_items as $index => $item) {

        $email_body .= ($index + 1) . ". " .
            $item['name'] . "\n\n";


        if (!empty($item['variant'])) {

            $email_body .= "Variant: " .
                $item['variant'] . "\n";

        }


        if (!empty($item['dimensions'])) {

            $email_body .= "Mål: " .
                $item['dimensions'] . "\n";

        }


        if (!empty($item['colour'])) {

            $email_body .= "Farve: " .
                $item['colour'] . "\n";

        }


        $email_body .= "Antal: " .
            $item['quantity'] . "\n";


        if (!empty($item['price'])) {

            $email_body .= "Vejledende pris: " .
                $item['price'] . "\n";

        } else {

            $email_body .= "Pris: Efter aftale\n";

        }


        if (!empty($item['discount'])) {

            $email_body .= "Mængderabat: " .
                $item['discount'] . "\n";

        }


        if (!empty($item['wishes'])) {

            $email_body .= "\nDine ønsker:\n";

            $email_body .= $item['wishes'] . "\n";

        }


        $email_body .= "\n----------------------------------------\n\n";

    }


    // Total quantity

    $email_body .= "Samlet antal produkter: " .
        $total_quantity . "\n\n";


    // Additional customer notes

    $email_body .= "EVENTUELLE BEMÆRKNINGER\n\n";

    $email_body .= !empty($notes)
        ? $notes . "\n\n"
        : "Ingen bemærkninger.\n\n";


    // Order disclaimer

    $email_body .= "========================================\n\n";

    $email_body .= "Dette er en uforpligtende bestillingsforespørgsel.\n";

    $email_body .= "Endelig pris, betaling og levering aftales med kunden.\n\n";

    $email_body .= "Sendt via bestillingsformularen på Moshusets hjemmeside.\n";

    $email_body .= "Dato: " . wp_date('d/m/Y H:i') . "\n";


    // ==========================================
    // SEND EMAIL
    // ==========================================

    $headers = [
        'Content-Type: text/plain; charset=UTF-8',
        'Reply-To: ' . $email
    ];

    $sent = wp_mail(
        moshuset_recipient_email(),
        $email_subject,
        $email_body,
        $headers
    );


    // Handle unsuccessful submission

    if (!$sent) {

        wp_send_json_error(
            [
                'message' => 'Din bestilling kunne ikke sendes. Prøv venligst igen senere.'
            ],
            500
        );

    }


    // Successful submission

    wp_send_json_success(
        [
            'message' => 'Tak for din bestillingsforespørgsel! Vi kontakter dig hurtigst muligt for at bekræfte din bestilling.'
        ]
    );

}


// ==========================================
// REGISTER WORDPRESS AJAX ACTIONS
// ==========================================

add_action(
    'wp_ajax_moshuset_send_order',
    'moshuset_send_order'
);

add_action(
    'wp_ajax_nopriv_moshuset_send_order',
    'moshuset_send_order'
);