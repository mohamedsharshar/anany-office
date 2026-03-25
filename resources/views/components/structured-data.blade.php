@props([
    'type' => 'Organization',
    'data' => [],
])

@php
    $siteName = \App\Support\SiteBranding::siteName();
    $siteDescription = app()->getLocale() == 'ar' 
        ? $siteName . ' - خدمات مهنية متكاملة في التدقيق والمراجعة والضرائب والاستشارات.'
        : $siteName . ' - Integrated professional services in audit, tax, and advisory.';

    $organizationData = [
        '@context' => 'https://schema.org',
        '@type' => 'ProfessionalService',
        'name' => $siteName,
        'description' => $siteDescription,
        'url' => url('/'),
        'logo' => \App\Support\SiteBranding::logoUrl(),
        'image' => \App\Support\SiteBranding::logoUrl(),
        'telephone' => ['+20 2 38958522', '+20 11 25350555', '+20 10 99664443'],
        'email' => 'anany_a@ananygroup.org',
        'address' => [
            '@type' => 'PostalAddress',
            'streetAddress' => 'Zayed Dunes',
            'addressLocality' => 'Sheikh Zayed City',
            'addressRegion' => 'Giza',
            'addressCountry' => 'EG',
        ],
        'geo' => [
            '@type' => 'GeoCoordinates',
            'latitude' => '30.0444',
            'longitude' => '31.2357',
        ],
        'openingHoursSpecification' => [
            '@type' => 'OpeningHoursSpecification',
            'dayOfWeek' => ['Sunday', 'Monday', 'Tuesday', 'Wednesday', 'Thursday'],
            'opens' => '09:00',
            'closes' => '17:00',
        ],
        'sameAs' => [
            'https://www.linkedin.com/company/anany-office',
            'https://www.facebook.com/ananyoffice',
        ],
        'priceRange' => '$$',
        'areaServed' => [
            '@type' => 'Country',
            'name' => 'Egypt',
        ],
        'serviceType' => [
            'Audit & Assurance',
            'Tax Services',
            'Financial Advisory',
            'Corporate Setup',
            'Legal Services',
            'ISO Training & Certification',
        ],
    ];

    $finalData = array_merge($organizationData, $data);
@endphp

<script type="application/ld+json">
{!! json_encode($finalData, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT) !!}
</script>
