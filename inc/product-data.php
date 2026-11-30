<?php

// Prevent direct access

if (!defined('ABSPATH')) {
    exit;
}


// Retrieve moss colours from ACF

function moshuset_get_colours($field) {

    $colours = [];

    foreach ($field ?: [] as $colour) {

        $id = is_object($colour)
            ? $colour->ID
            : (int) $colour;

        $image = get_the_post_thumbnail_url($id, 'large');

        $colours[] = [
            'id' => $id,
            'name' => html_entity_decode(
                get_the_title($id),
                ENT_QUOTES,
                'UTF-8'
            ),
            'image' => $image ?: ''
        ];

    }

    return $colours;

}


// Retrieve all product configuration data

function moshuset_get_product_data($id) {

    $product = [
        'id' => $id,
        'name' => html_entity_decode(
            get_the_title($id),
            ENT_QUOTES,
            'UTF-8'
        ),
        'image' => get_the_post_thumbnail_url($id, 'large') ?: '',
        'price' => get_field('pris', $id) ?: '',
        'contents' => get_field('indhold', $id) ?: '',
        'type' => 'standard',
        'personalised' => (bool) get_field(
            'har_personlige_onsker',
            $id
        ),
        'colours' => moshuset_get_colours(
            get_field('farver', $id)
        ),
        'variants' => []
    ];


    // Frame variants

    if (has_term('rammer', 'produkt_kategori', $id)) {

        $frame_colours = [
            'sort' => '#242424',
            'hvid' => '#FFFFFF',
            'brun' => '#795537',
            'natur' => '#C5A477',
            'lys' => '#E6D5B8'
        ];

        $raw_frames = (string) get_field(
            'rammevarianter',
            $id
        );

        foreach (preg_split('/\r\n|\r|\n/', $raw_frames) as $line) {

            $parts = array_map(
                'trim',
                explode('|', $line, 3)
            );

            if (count($parts) < 2 || !$parts[0] || !$parts[1]) {
                continue;
            }

            $colours = [];

            foreach (explode(',', $parts[2] ?? '') as $name) {

                $name = trim($name);

                if (!$name) continue;

                $key = strtolower($name);

                $colours[] = [
                    'name' => $name,
                    'hex' => $frame_colours[$key] ?? '',
                    'image' => get_field(
                        'ramme_' . $key,
                        $id
                    ) ?: ''
                ];

            }

            $product['variants'][] = [
                'label' => $parts[0],
                'price' => $parts[1],
                'colours' => $colours
            ];

        }

        if (!empty($product['variants'])) {

            $product['type'] = 'frame';

            return $product;

        }

    }


    // Weight variants

    if (get_field('har_vaegtvarianter', $id)) {

        $product['type'] = 'weight';

        $weights = [
            '100g' => '100 g · Pose',
            '500g' => '500 g · Kasse'
        ];

        foreach ($weights as $key => $label) {

            $price = get_field('pris_' . $key, $id);

            $product['variants'][] = [
                'label' => $label,
                'price' => is_numeric($price)
                    ? number_format_i18n(
                        (float) $price,
                        (float) $price == (int) $price ? 0 : 2
                    ) . ' kr.'
                    : 'Pris på forespørgsel',
                'colours' => $product['colours']
            ];

        }

        return $product;

    }


    // Size variants

    if (get_field('har_storrelsesvarianter', $id)) {

        $sizes = get_field('storrelser', $id) ?: [];

        $labels = [
            'mini' => 'Mini',
            'medium' => 'Medium',
            'xl' => 'XL'
        ];

        foreach ($sizes as $size) {

            if (!isset($labels[$size])) {
                continue;
            }

            $product['variants'][] = [
                'label' => $labels[$size],
                'dimensions' => get_field(
                    $size . '_maal',
                    $id
                ) ?: '',
                'price' => get_field(
                    $size . '_pris',
                    $id
                ) ?: '',
                'discount' => get_field(
                    $size . '_maengdepris',
                    $id
                ) ?: '',
                'colours' => moshuset_get_colours(
                    get_field($size . '_farver', $id)
                )
            ];

        }

        if (!empty($product['variants'])) {

            $product['type'] = 'size';

        }

    }

    return $product;

}