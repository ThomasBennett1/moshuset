<?php

require_once get_template_directory() . '/inc/product-data.php';
require_once get_template_directory() . '/inc/order-handler.php';

function moshuset_setup() {
    add_theme_support('post-thumbnails');
    add_theme_support('title-tag');
}

add_action('after_setup_theme', 'moshuset_setup');


function moshuset_enqueue_styles() {
    wp_enqueue_style(
        'moshuset-tailwind',
        get_template_directory_uri() . '/output.css',
        array(),
        filemtime(get_template_directory() . '/output.css')
    );
}

add_action('wp_enqueue_scripts', 'moshuset_enqueue_styles');


function moshuset_enqueue_scripts() {

    // Main JavaScript
    wp_enqueue_script(
        'moshuset-main',
        get_template_directory_uri() . '/assets/js/main.js',
        array(),
        filemtime(get_template_directory() . '/assets/js/main.js'),
        true
    );

    // Event calendar JavaScript
    if (is_page('workshops')) {

        wp_enqueue_script(
            'moshuset-calendar',
            get_template_directory_uri() . '/assets/js/calendar.js',
            array(),
            filemtime(get_template_directory() . '/assets/js/calendar.js'),
            true
        );

    }

    // Gallery lightbox JavaScript
    if (is_tax('galleri_kategori')) {

        wp_enqueue_script(
            'moshuset-gallery',
            get_template_directory_uri() . '/assets/js/gallery.js',
            array(),
            filemtime(get_template_directory() . '/assets/js/gallery.js'),
            true
        );

    }

    // Contact and order builder JavaScript
    if (is_page('kontakt')) {

        wp_enqueue_script(
            'moshuset-order-builder',
            get_template_directory_uri() . '/assets/js/order-builder.js',
            array(),
            filemtime(get_template_directory() . '/assets/js/order-builder.js'),
            true
        );

// General contact form JavaScript
wp_enqueue_script(
    'moshuset-contact',
    get_template_directory_uri() . '/assets/js/contact.js',
    array('moshuset-order-builder'),
    filemtime(get_template_directory() . '/assets/js/contact.js'),
    true
);
        // Pass WordPress AJAX information to JavaScript
        wp_localize_script(
            'moshuset-order-builder',
            'moshusetAjax',
            array(
                'ajaxUrl' => admin_url('admin-ajax.php'),
                'nonce' => wp_create_nonce('moshuset_form_nonce')
            )
        );

    }

}

add_action('wp_enqueue_scripts', 'moshuset_enqueue_scripts');


// ==========================================
// EMAIL SETTINGS
// ==========================================

function moshuset_recipient_email() {

    return 'maa@andersenhus.dk';

}


// ==========================================
// FORM SECURITY
// ==========================================

function moshuset_validate_form_request() {

    // Only accept POST requests
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {

        wp_send_json_error(
            array(
                'message' => 'Ugyldig forespørgsel.'
            ),
            405
        );

    }

    // Verify security nonce
    if (!check_ajax_referer(
        'moshuset_form_nonce',
        'nonce',
        false
    )) {

        wp_send_json_error(
            array(
                'message' => 'Opdater venligst siden og prøv igen.'
            ),
            403
        );

    }

    // Honeypot spam protection
    if (!empty($_POST['website'])) {

        wp_send_json_error(
            array(
                'message' => 'Din henvendelse kunne ikke sendes.'
            ),
            400
        );

    }

}


// Safely retrieve submitted text

function moshuset_form_value($key, $multiline = false) {

    if (
        !isset($_POST[$key]) ||
        !is_string($_POST[$key])
    ) {

        return '';

    }

    $value = wp_unslash($_POST[$key]);

    return $multiline
        ? sanitize_textarea_field($value)
        : sanitize_text_field($value);

}


// Basic submission rate limiting

function moshuset_form_rate_limit() {

    $ip = isset($_SERVER['REMOTE_ADDR'])
        ? sanitize_text_field($_SERVER['REMOTE_ADDR'])
        : 'unknown';

    $key = 'moshuset_form_' . hash_hmac(
        'sha256',
        $ip,
        wp_salt('nonce')
    );

    $attempts = (int) get_transient($key);

    if ($attempts >= 5) {

        wp_send_json_error(
            array(
                'message' => 'Du har sendt flere henvendelser. Vent venligst lidt og prøv igen.'
            ),
            429
        );

    }

    set_transient(
        $key,
        $attempts + 1,
        10 * MINUTE_IN_SECONDS
    );

}


// ==========================================
// GENERAL CONTACT FORM
// ==========================================

function moshuset_send_contact() {

    moshuset_validate_form_request();


    // Retrieve customer information

    $subject = moshuset_form_value('contact_subject');

    $name = moshuset_form_value('contact_name');

    $email = sanitize_email(
        moshuset_form_value('contact_email')
    );

    $phone = moshuset_form_value('contact_phone');

    $message = moshuset_form_value(
        'contact_message',
        true
    );


    // Allowed contact subjects

    $allowed_subjects = array(
        'Generelt spørgsmål',
        'Personlig kreation',
        'Workshops',
        'Erhvervsprojekter',
        'Andet'
    );


    // Validate required fields

    if (
        empty($name) ||
        empty($email) ||
        empty($message) ||
        !in_array($subject, $allowed_subjects, true)
    ) {

        wp_send_json_error(
            array(
                'message' => 'Udfyld venligst alle obligatoriske felter.'
            ),
            400
        );

    }


    // Validate email address

    if (!is_email($email)) {

        wp_send_json_error(
            array(
                'message' => 'Indtast venligst en gyldig e-mailadresse.'
            ),
            400
        );

    }


    // Validate maximum field lengths

    if (
        mb_strlen($name) > 150 ||
        mb_strlen($email) > 254 ||
        mb_strlen($phone) > 40 ||
        mb_strlen($message) > 5000
    ) {

        wp_send_json_error(
            array(
                'message' => 'Et eller flere felter indeholder for meget tekst.'
            ),
            400
        );

    }


    // Limit repeated submissions

    moshuset_form_rate_limit();


    // Email recipient

    $recipient = moshuset_recipient_email();


    // Email subject

    $email_subject = 'Ny henvendelse fra Moshuset – ' . $subject;


    // Email content

    $email_body = "NY HENVENDELSE FRA MOSHUSET\n";
    $email_body .= "========================================\n\n";

    $email_body .= "KONTAKTOPLYSNINGER\n\n";

    $email_body .= "Navn: " . $name . "\n";

    $email_body .= "E-mail: " . $email . "\n";

    $email_body .= "Telefon: " . (
        !empty($phone)
            ? $phone
            : 'Ikke angivet'
    ) . "\n\n";

    $email_body .= "========================================\n\n";

    $email_body .= "EMNE\n\n";

    $email_body .= $subject . "\n\n";

    $email_body .= "BESKED\n\n";

    $email_body .= $message . "\n\n";

    $email_body .= "========================================\n\n";

    $email_body .= "Sendt via kontaktformularen på Moshusets hjemmeside.\n";

    $email_body .= "Dato: " . wp_date('d/m/Y H:i') . "\n";


    // Email headers

    $headers = array(
        'Content-Type: text/plain; charset=UTF-8',
        'Reply-To: ' . $email
    );


    // Send email

    $sent = wp_mail(
        $recipient,
        $email_subject,
        $email_body,
        $headers
    );


    // Handle unsuccessful submission

    if (!$sent) {

        wp_send_json_error(
            array(
                'message' => 'Din henvendelse kunne ikke sendes. Prøv venligst igen senere.'
            ),
            500
        );

    }


    // Successful submission

    wp_send_json_success(
        array(
            'message' => 'Tak for din henvendelse! Vi vender tilbage til dig hurtigst muligt.'
        )
    );

}


// Allow logged-in and logged-out visitors to submit

add_action(
    'wp_ajax_moshuset_send_contact',
    'moshuset_send_contact'
);

add_action(
    'wp_ajax_nopriv_moshuset_send_contact',
    'moshuset_send_contact'
);