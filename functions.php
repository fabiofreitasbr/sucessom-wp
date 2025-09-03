<?php

require_once 'inc/load.php';

/* Links */
$argVar = array(
    'titleSite' => 'Sucessom',

    'email' => 'mailto:contato@sucessom.com.br',
    'emailShow' => 'contato@sucessom.com.br',

    'phone' => 'tel:+55221982012209',
    'phoneShow' => '(21) 98201-2209',

    'whatsapp' => 'https://wa.me/5521982012209',
    'whatsappShow' => '(21) 98201-2209',

    'facebook' => 'https://www.facebook.com/exferamidia',
    'facebookShow' => '/exferamidia',

    'linkedin' => 'https://www.linkedin.com/company/exfera-midia',
    'linkedinShow' => '/exfera-midia',

    'instagram' => 'https://www.instagram.com/exferamidia',
    'instagramShow' => '@exferamidia',

    'youtube' => 'https://www.youtube.com/',
    'youtubeShow' => '',

    'site' => '',
    'siteShow' => '',

    'maps' => 'https://maps.app.goo.gl/6sEZ5vW6L18dThQt7',
    'address1' => 'R. Alice, 160 - Laranjeiras, Rio de Janeiro - RJ, 22241-020',
);

InfoVar::save($argVar);
