<?php
    $schemaBaseUrl = 'https://caroninfotech.com';
    $schemaGraph = [];

    // Organization schema
    $schemaGraph[] = [
        '@type' => 'Organization',
        '@id' => $schemaBaseUrl . '/#organization',
        'name' => 'Caron Infotech',
        'url' => $schemaBaseUrl . '/',
        'logo' => [
            '@type' => 'ImageObject',
            'url' => $schemaBaseUrl . '/assets/img/logo.svg'
        ],
        'description' => 'Caron Infotech delivers software development, web, mobile, AI, SaaS, eCommerce and digital technology solutions.'
    ];

    // Website schema
    $schemaGraph[] = [
        '@type' => 'WebSite',
        '@id' => $schemaBaseUrl . '/#website',
        'url' => $schemaBaseUrl . '/',
        'name' => 'Caron Infotech',
        'publisher' => [
            '@id' => $schemaBaseUrl . '/#organization'
        ],
        'inLanguage' => 'en'
    ];

    // Service page mapping
    $schemaServices = [
        'saas-development.php' => 'SaaS Development',
        'web-development.php' => 'Web Development',
        'shopify-development.php' => 'Shopify Development',
        'mobile-development.php' => 'Mobile App Development',
        'ui-ux-design.php' => 'UI/UX Design',
        'game-development.php' => 'Game Development',
        'automation-integrations.php' => 'Automation & Integrations',
        'ar-vr-development.php' => 'AR & VR Development',
        'ai-dapps-development.php' => 'AI & DApps Development',
        'blockchain-development.php' => 'Blockchain Development',
        '3d-design-animation.php' => '3D Design & Animation',
        'digital-marketing.php' => 'Digital Marketing'
    ];

    $schemaCurrentPage = basename(
        $_SERVER['SCRIPT_NAME'] ?? 'index.php'
    );

    // Dynamic service schema
    if (isset($schemaServices[$schemaCurrentPage])) {
        $schemaServiceName = $schemaServices[$schemaCurrentPage];
        $schemaServiceUrl = $schemaBaseUrl . '/'
            . pathinfo($schemaCurrentPage, PATHINFO_FILENAME);

        $schemaGraph[] = [
            '@type' => 'Service',
            '@id' => $schemaServiceUrl . '#service',
            'name' => $schemaServiceName,
            'serviceType' => $schemaServiceName,
            'description' => $meta_description ?? $schemaServiceName,
            'url' => $schemaServiceUrl,
            'provider' => [
                '@id' => $schemaBaseUrl . '/#organization'
            ]
        ];

        // Service breadcrumb schema
        $schemaGraph[] = [
            '@type' => 'BreadcrumbList',
            'itemListElement' => [
                [
                    '@type' => 'ListItem',
                    'position' => 1,
                    'name' => 'Home',
                    'item' => $schemaBaseUrl . '/'
                ],
                [
                    '@type' => 'ListItem',
                    'position' => 2,
                    'name' => 'Services',
                    'item' => $schemaBaseUrl . '/services'
                ],
                [
                    '@type' => 'ListItem',
                    'position' => 3,
                    'name' => $schemaServiceName,
                    'item' => $schemaServiceUrl
                ]
            ]
        ];
    }

    $schemaData = [
        '@context' => 'https://schema.org',
        '@graph' => $schemaGraph
    ];

?>

<script type="application/ld+json">
    <?= json_encode(
        $schemaData,
        JSON_UNESCAPED_SLASHES |
        JSON_UNESCAPED_UNICODE |
        JSON_HEX_TAG |
        JSON_PRETTY_PRINT
    ) ?>
</script>