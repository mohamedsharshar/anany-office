@props([
    'type' => 'Organization',
    'data' => [],
])

@php
    $siteName = app()->getLocale() == 'ar' ? 'مكتب عناني للمراجعة والاستشارات' : 'Anany Audit & Assurance Firm';
    $siteDescription = app()->getLocale() == 'ar' 
        ? 'مكتب عناني للمراجعة والاستشارات - خدمات المراجعة والتدقيق والضرائب والاستشارات المالية والقانونية'
        : 'Anany Audit & Assurance Firm - Professional audit, tax, financial advisory, and legal consulting services';

    $organizationData = [
        '@context' => 'https://schema.org',
        '@type' => 'ProfessionalService',
        'name' => $siteName,
        'description' => $siteDescription,
        'url' => url('/'),
        'logo' => asset('images/logo.png'),
        'image' => asset('images/og-image.jpg'),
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
