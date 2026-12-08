<?php

/*
|--------------------------------------------------------------------------
| Editable website content
|--------------------------------------------------------------------------
|
| Every text and image on the public website that is not a list (services,
| reviews, events) is defined here. The admin page "Website > Page content" is
| built from this file, the seeder fills in the defaults, and the public API
| (GET /api/v1/site/settings) returns it.
|
| To add a new editable text: add a field below, run
| "php artisan db:seed --class=SiteSeeder", and read it in Next.js.
|
| Field types: text, textarea, lines (one item per line), url, email, image.
| 'public' => false keeps a field out of the public API.
|
*/

return [

    'brand' => [
        'label' => 'Brand (name, logo, tagline)',
        'fields' => [
            'name' => ['label' => 'Website name', 'type' => 'text', 'default' => 'Festiva'],
            'tagline' => ['label' => 'Tagline', 'type' => 'text', 'default' => 'Event planning, beautifully done'],
            'logo' => ['label' => 'Logo', 'type' => 'image', 'default' => null, 'help' => 'Shown in the header. Leave empty to show the name as text.'],
        ],
    ],

    'hero' => [
        'label' => 'Home page: top banner',
        'fields' => [
            'eyebrow' => ['label' => 'Small line above the title', 'type' => 'text', 'default' => 'Weddings · Corporate · Celebrations'],
            'title' => ['label' => 'Title', 'type' => 'text', 'default' => 'Celebrations you will remember for years'],
            'subtitle' => ['label' => 'Text under the title', 'type' => 'textarea', 'default' => 'From intimate gatherings to grand weddings, we plan every detail so you can enjoy every moment.'],
            'primary_label' => ['label' => 'Main button: text', 'type' => 'text', 'default' => 'Plan my event'],
            'primary_url' => ['label' => 'Main button: link', 'type' => 'url', 'default' => '/contact', 'help' => 'A page such as /contact, or a full address starting with https://'],
            'secondary_label' => ['label' => 'Second button: text', 'type' => 'text', 'default' => 'See our work'],
            'secondary_url' => ['label' => 'Second button: link', 'type' => 'url', 'default' => '/events'],
            'image' => ['label' => 'Background image', 'type' => 'image', 'default' => null, 'help' => 'Wide photo, at least 1600 px across.'],
        ],
    ],

    'stats' => [
        'label' => 'Home page: numbers strip',
        'fields' => [
            'item1_value' => ['label' => 'Number 1', 'type' => 'text', 'default' => '500+'],
            'item1_label' => ['label' => 'Label 1', 'type' => 'text', 'default' => 'Events delivered'],
            'item2_value' => ['label' => 'Number 2', 'type' => 'text', 'default' => '320+'],
            'item2_label' => ['label' => 'Label 2', 'type' => 'text', 'default' => 'Happy clients'],
            'item3_value' => ['label' => 'Number 3', 'type' => 'text', 'default' => '9'],
            'item3_label' => ['label' => 'Label 3', 'type' => 'text', 'default' => 'Years of experience'],
            'item4_value' => ['label' => 'Number 4', 'type' => 'text', 'default' => '4.9/5'],
            'item4_label' => ['label' => 'Label 4', 'type' => 'text', 'default' => 'Average client rating'],
        ],
    ],

    'about' => [
        'label' => 'Home page: about us',
        'fields' => [
            'title' => ['label' => 'Title', 'type' => 'text', 'default' => 'Planned with care, delivered without stress'],
            'text' => ['label' => 'Text', 'type' => 'textarea', 'default' => "We are a small team of planners, designers and coordinators who treat every event as if it were our own. We listen first, plan carefully and stay with you until the last guest leaves.\n\nWhether it is a family function for fifty or a conference for five hundred, you get one point of contact, a clear plan and no surprises."],
            'points' => ['label' => 'Highlights (one per line)', 'type' => 'lines', 'default' => "One dedicated planner for your whole event\nTrusted vendors, checked by us\nClear schedule and day-of coordination\nHonest advice, no pressure"],
            'image' => ['label' => 'Photo', 'type' => 'image', 'default' => null, 'help' => 'Tall photo works best.'],
        ],
    ],

    'home' => [
        'label' => 'Home page: section headings',
        'fields' => [
            'services_title' => ['label' => 'Services: title', 'type' => 'text', 'default' => 'What we do'],
            'services_subtitle' => ['label' => 'Services: text', 'type' => 'text', 'default' => 'Everything your event needs, handled by one team.'],
            'events_title' => ['label' => 'Previous events: title', 'type' => 'text', 'default' => 'Moments we have created'],
            'events_subtitle' => ['label' => 'Previous events: text', 'type' => 'text', 'default' => 'A few of the celebrations we are proud of.'],
            'reviews_title' => ['label' => 'Reviews: title', 'type' => 'text', 'default' => 'Kind words from our clients'],
            'reviews_subtitle' => ['label' => 'Reviews: text', 'type' => 'text', 'default' => 'What people say after the party is over.'],
            'cta_title' => ['label' => 'Bottom banner: title', 'type' => 'text', 'default' => 'Planning something special?'],
            'cta_text' => ['label' => 'Bottom banner: text', 'type' => 'text', 'default' => 'Tell us about your event and we will get back to you within one working day.'],
            'cta_button' => ['label' => 'Bottom banner: button text', 'type' => 'text', 'default' => 'Talk to us'],
        ],
    ],

    'pages' => [
        'label' => 'Other pages: titles and intro text',
        'fields' => [
            'services_title' => ['label' => 'Services page: title', 'type' => 'text', 'default' => 'Our services'],
            'services_intro' => ['label' => 'Services page: intro', 'type' => 'textarea', 'default' => 'Pick one service or combine several. We shape every plan around your guests, your style and your schedule.'],
            'events_title' => ['label' => 'Previous events page: title', 'type' => 'text', 'default' => 'Our previous events'],
            'events_intro' => ['label' => 'Previous events page: intro', 'type' => 'textarea', 'default' => 'A look at some of the weddings, parties and corporate events we have planned.'],
            'reviews_title' => ['label' => 'Reviews page: title', 'type' => 'text', 'default' => 'Client reviews'],
            'reviews_intro' => ['label' => 'Reviews page: intro', 'type' => 'textarea', 'default' => 'Honest feedback from the people we have worked with.'],
            'contact_title' => ['label' => 'Contact page: title', 'type' => 'text', 'default' => 'Contact us'],
            'contact_intro' => ['label' => 'Contact page: intro', 'type' => 'textarea', 'default' => 'Tell us a little about your event. We reply within one working day.'],
        ],
    ],

    'contact' => [
        'label' => 'Contact details',
        'fields' => [
            'address' => ['label' => 'Address', 'type' => 'textarea', 'default' => "12, Celebration Street, Anna Nagar\nChennai 600040"],
            'phone' => ['label' => 'Phone', 'type' => 'text', 'default' => '+91 98765 43210'],
            'email' => ['label' => 'Email shown on the website', 'type' => 'email', 'default' => 'hello@festiva.example'],
            'hours' => ['label' => 'Opening hours', 'type' => 'textarea', 'default' => "Mon – Sat: 9:30 am – 7:00 pm\nSunday: by appointment"],
            'notify_email' => ['label' => 'Send me an email when a message arrives', 'type' => 'email', 'default' => '', 'public' => false, 'help' => 'Private, never shown on the website. Leave empty to get no email.'],
        ],
    ],

    'social' => [
        'label' => 'Social links',
        'fields' => [
            'instagram' => ['label' => 'Instagram', 'type' => 'url', 'default' => ''],
            'facebook' => ['label' => 'Facebook', 'type' => 'url', 'default' => ''],
            'youtube' => ['label' => 'YouTube', 'type' => 'url', 'default' => ''],
            'whatsapp' => ['label' => 'WhatsApp link', 'type' => 'url', 'default' => '', 'help' => 'For example https://wa.me/919876543210'],
        ],
    ],

    'footer' => [
        'label' => 'Footer',
        'fields' => [
            'text' => ['label' => 'Short description', 'type' => 'textarea', 'default' => 'We plan weddings, corporate events and celebrations with care, from the first idea to the last dance.'],
            'copyright' => ['label' => 'Copyright line', 'type' => 'text', 'default' => 'All rights reserved.'],
        ],
    ],

    'seo' => [
        'label' => 'Search engines and sharing',
        'fields' => [
            'title' => ['label' => 'Page title', 'type' => 'text', 'default' => 'Festiva: event planning for weddings, corporate events and celebrations'],
            'description' => ['label' => 'Description', 'type' => 'textarea', 'default' => 'Festiva plans weddings, corporate events, birthdays and anniversaries from start to finish. See our work and get in touch.'],
            'image' => ['label' => 'Image for link previews', 'type' => 'image', 'default' => null, 'help' => '1200 x 630 px is ideal.'],
        ],
    ],

];
