<?php

/*
|--------------------------------------------------------------------------
| Costa Living — site content not (yet) stored in the database
|--------------------------------------------------------------------------
| Marketing copy, placeholder images and contact settings used by the public
| frontend. Everything marked PLACEHOLDER should be replaced with real content
| (or moved into the database) before launch.
*/

$unsplash = fn (string $id, int $w = 1200) => "https://images.unsplash.com/{$id}?auto=format&fit=crop&w={$w}&q=85";

return [

    // Digits only, with country code, e.g. 919876543210. Leave empty and the
    // WhatsApp buttons fall back to the contact page.
    'whatsapp_number' => env('COSTA_WHATSAPP_NUMBER', ''),
    'whatsapp_message' => 'Hi Costa Living, I would like to book a stay.',

    'email' => 'stay@costaliving.in',
    'instagram' => 'https://instagram.com/costalivingbangalore',
    'tagline' => 'Stay Beyond Ordinary',

    'hero' => [
        'eyebrow' => 'Premium stays in Bangalore',
        'title' => 'Stay Beyond Ordinary.',
        'image' => $unsplash('photo-1611892440504-42a792e24d32', 2400), // PLACEHOLDER photo
        'highlights' => ['Serviced Apartments', 'Hotel Rooms', 'Colive & PG', 'Short Stays'],
    ],

    // Options for the search bar's location field. The value is sent as ?area=,
    // which the stays page already filters on.
    'search_areas' => ['Indiranagar', 'Koramangala', 'Whitefield', 'Jayanagar'],

    // PLACEHOLDER: stay categories, starting prices and photos are not in the data yet.
    'stay_types' => [
        ['title' => 'Hotel Rooms', 'icon' => 'bed', 'subtitle' => 'From ₹899 / night', 'image' => $unsplash('photo-1618773928121-c32242e63f39', 900)],
        ['title' => 'Serviced Apartments', 'icon' => 'home', 'subtitle' => 'From ₹2,500 / night', 'image' => $unsplash('photo-1600210492486-724fe5c67fb0', 900)],
        ['title' => 'Colive / PG', 'icon' => 'users', 'subtitle' => 'From ₹10,000 / month', 'image' => $unsplash('photo-1593062096033-9a26b09da705', 900)],
        ['title' => 'Special Stays', 'icon' => 'bath', 'subtitle' => 'Jacuzzi · Balcony · City View', 'image' => $unsplash('photo-1578683010236-d716f9a3f461', 900)],
    ],

    'amenities' => [
        ['icon' => 'wifi', 'label' => 'High-Speed Wi-Fi'],
        ['icon' => 'kitchen', 'label' => 'Kitchen & Dining'],
        ['icon' => 'broom', 'label' => 'Housekeeping'],
        ['icon' => 'shield', 'label' => 'Safe & Secure'],
        ['icon' => 'headset', 'label' => '24/7 Guest Support'],
    ],

    // Header "Properties" dropdown: slugs of homes that exist in SiteController.
    // PLACEHOLDER: update when the real properties (Costa Élan, Costa Vera, Nexus Inn) are added.
    'nav_properties' => [
        ['label' => 'The Sunroom', 'slug' => 'the-sunroom'],
        ['label' => 'Casa Carmine', 'slug' => 'casa-carmine'],
        ['label' => 'The Canopy', 'slug' => 'the-canopy'],
    ],

    // PLACEHOLDER: there is no offers page yet, so "Offers" points at the contact page.
    'offers_url' => null,
];
