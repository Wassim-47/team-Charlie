<?php

namespace Database\Seeders;

use App\Models\Service;
use App\Models\TourPackage;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class TourismSeeder extends Seeder
{
    public function run(): void
    {
        $services = [
            [
                'name' => 'EU Tour',
                'subtitle' => 'European group journeys for business clients',
                'marketing_badge' => 'Most requested',
                'description' => 'Premium European travel packages for companies, groups, delegations, and professional clients.',
                'detailed_description' => 'EU Tour packages are designed for organized groups that need a smooth, elegant, and professionally managed European travel experience. Each program can be used as a ready-made package or as the base for a customized corporate journey.',
                'image' => 'images/services/eu-tour.jpg',
                'sort_order' => 1,
                'packages' => [
                    [
                        'title' => 'EU Tour 10 Days',
                        'subtitle' => 'Essential Europe Program',
                        'description' => 'A compact European route for companies that want a premium short travel experience.',
                        'long_description' => 'This 10-day program is ideal for business groups who want a well-balanced European experience with hotels, transport, guided visits, and smooth coordination.',
                        'duration_days' => 10,
                        'destination' => 'Europe',
                        'price_range' => 'On request',
                        'highlights' => 'Premium hotel options|Private group transportation|Professional travel coordination|Guided city experiences',
                        'itinerary' => 'Arrival and hotel check-in|City discovery and group activities|Corporate-friendly sightseeing|Free time for shopping or meetings|Departure assistance',
                        'inclusions' => 'Hotel booking support|Transportation coordination|Tour guide support|Travel planning assistance',
                        'exclusions' => 'Flight tickets|Visa fees|Personal expenses|Extra private services',
                        'image' => 'images/packages/eu-tour-10.jpg',
                        'is_featured' => true,
                        'sort_order' => 1,
                    ],
                    [
                        'title' => 'EU Tour 13 Days',
                        'subtitle' => 'Balanced European Experience',
                        'description' => 'A longer European journey with more destinations and a smoother luxury pace.',
                        'long_description' => 'This package gives business groups more time to enjoy each destination while maintaining professional organization and comfort.',
                        'duration_days' => 13,
                        'destination' => 'Europe',
                        'price_range' => 'On request',
                        'highlights' => 'Multi-city itinerary|Premium transfers|Business group coordination|Curated cultural activities',
                        'itinerary' => 'Arrival and welcome assistance|Multiple European city visits|Guided tours and corporate activities|Optional business meeting support|Final shopping and departure',
                        'inclusions' => 'Hotel coordination|Private transport planning|Local guide support|Group travel management',
                        'exclusions' => 'Flights|Visa fees|Personal shopping|Luxury upgrades not requested',
                        'image' => 'images/packages/eu-tour-13.jpg',
                        'is_featured' => true,
                        'sort_order' => 2,
                    ],
                    [
                        'title' => 'EU Tour 15 Days',
                        'subtitle' => 'Extended Europe Program',
                        'description' => 'A complete European experience for groups wanting a richer itinerary.',
                        'long_description' => 'The 15-day EU Tour is made for companies and groups that want a full European experience with room for more destinations, more activities, and better pacing.',
                        'duration_days' => 15,
                        'destination' => 'Europe',
                        'price_range' => 'On request',
                        'highlights' => 'Extended itinerary|Premium hotels|Private transfers|Group assistance',
                        'itinerary' => 'Arrival and premium check-in|European city route|Cultural and leisure activities|Optional corporate events|Departure coordination',
                        'inclusions' => 'Accommodation support|Transportation planning|Guide coordination|Group support',
                        'exclusions' => 'Flights|Visa fees|Personal expenses|Special VIP services',
                        'image' => 'images/packages/eu-tour-15.jpg',
                        'is_featured' => false,
                        'sort_order' => 3,
                    ],
                ],
            ],
            [
                'name' => 'Scandinavian Tour',
                'subtitle' => 'Northern Europe with refined coordination',
                'marketing_badge' => 'Premium route',
                'description' => 'Scandinavian tour packages for companies, business groups, and private delegations.',
                'detailed_description' => 'Scandinavian Tour packages focus on clean planning, premium destinations, organized group movement, and a refined travel rhythm suitable for business clients.',
                'image' => 'images/services/scandinavian-tour.jpg',
                'sort_order' => 2,
                'packages' => [
                    [
                        'title' => 'Scandinavian Tour 10 Days',
                        'subtitle' => 'Nordic Business Journey',
                        'description' => 'A focused Nordic travel program for companies and groups.',
                        'long_description' => 'This 10-day Scandinavian route is designed for business groups that want a polished Northern Europe experience with efficient planning and premium coordination.',
                        'duration_days' => 10,
                        'destination' => 'Scandinavia',
                        'price_range' => 'On request',
                        'highlights' => 'Nordic destinations|Premium transport|Business-friendly schedule|Local guide support',
                        'itinerary' => 'Arrival and hotel check-in|Nordic city visits|Guided cultural experiences|Group activities|Departure support',
                        'inclusions' => 'Hotel support|Transportation planning|Guide coordination|Travel assistance',
                        'exclusions' => 'Flights|Visa fees|Personal purchases|Private luxury add-ons',
                        'image' => 'images/packages/scandinavian-10.jpg',
                        'is_featured' => true,
                        'sort_order' => 4,
                    ],
                    [
                        'title' => 'Scandinavian Tour 14 Days',
                        'subtitle' => 'Complete Nordic Route',
                        'description' => 'A longer Scandinavian program with more destinations and comfort.',
                        'long_description' => 'The 14-day Scandinavian package gives groups more time for destination discovery, business-friendly activities, and a premium travel rhythm.',
                        'duration_days' => 14,
                        'destination' => 'Scandinavia',
                        'price_range' => 'On request',
                        'highlights' => 'Extended Nordic route|Hotel coordination|Private transfers|Group management',
                        'itinerary' => 'Arrival and orientation|Multiple Nordic destinations|Guided activities|Optional corporate activities|Departure assistance',
                        'inclusions' => 'Accommodation coordination|Transport planning|Guide support|Group management',
                        'exclusions' => 'Flights|Visa fees|Personal expenses|Special private services',
                        'image' => 'images/packages/scandinavian-14.jpg',
                        'is_featured' => false,
                        'sort_order' => 5,
                    ],
                ],
            ],
            [
                'name' => 'UK Tour',
                'subtitle' => 'Professional travel across the United Kingdom',
                'marketing_badge' => 'Corporate classic',
                'description' => 'United Kingdom travel packages for companies, delegations, and organized groups.',
                'detailed_description' => 'UK Tour packages are made for groups that need a reliable, polished, and business-friendly program across the United Kingdom.',
                'image' => 'images/services/uk-tour.jpg',
                'sort_order' => 3,
                'packages' => [
                    [
                        'title' => 'UK Tour 10 Days',
                        'subtitle' => 'Classic UK Corporate Tour',
                        'description' => 'A professional UK itinerary designed for group travel and comfort.',
                        'long_description' => 'This 10-day UK program is built for companies and groups who want a structured travel experience with the possibility of meetings, cultural visits, and premium coordination.',
                        'duration_days' => 10,
                        'destination' => 'United Kingdom',
                        'price_range' => 'On request',
                        'highlights' => 'UK city route|Private transportation|Hotel booking|Travel assistance',
                        'itinerary' => 'Arrival and check-in|City visits|Optional meeting support|Leisure and cultural activities|Departure coordination',
                        'inclusions' => 'Hotel support|Transport planning|Guide coordination|Travel assistance',
                        'exclusions' => 'Flights|Visa fees|Personal spending|Special private upgrades',
                        'image' => 'images/packages/uk-tour-10.jpg',
                        'is_featured' => true,
                        'sort_order' => 6,
                    ],
                    [
                        'title' => 'UK Tour 14 Days',
                        'subtitle' => 'Extended UK Experience',
                        'description' => 'A longer United Kingdom program for corporate and group clients.',
                        'long_description' => 'This extended UK package offers a fuller itinerary, more destination time, and better space for business or leisure additions.',
                        'duration_days' => 14,
                        'destination' => 'United Kingdom',
                        'price_range' => 'On request',
                        'highlights' => 'Extended UK itinerary|Premium hotel options|Group coordination|Guided experiences',
                        'itinerary' => 'Arrival and welcome|Extended UK route|Guided city experiences|Corporate or leisure activities|Departure assistance',
                        'inclusions' => 'Accommodation support|Transport planning|Guide support|Group coordination',
                        'exclusions' => 'Flights|Visa fees|Personal expenses|VIP upgrades',
                        'image' => 'images/packages/uk-tour-14.jpg',
                        'is_featured' => false,
                        'sort_order' => 7,
                    ],
                ],
            ],
            [
                'name' => 'Tailor-Made Corporate Tour',
                'subtitle' => 'Custom travel solutions for companies',
                'marketing_badge' => 'Fully flexible',
                'description' => 'Customized corporate tours for companies that want to modify an existing package or build a complete private business travel program.',
                'detailed_description' => 'Tailor-Made Corporate Tours can include adding more days, adding new destinations, upgrading hotels, arranging private transportation, adding business meetings, special dinners, team activities, event support, or creating a full itinerary from zero.',
                'image' => 'images/services/tailor-made.jpg',
                'sort_order' => 4,
                'packages' => [],
            ],
            [
                'name' => 'VIP Tour',
                'subtitle' => 'Luxury private travel experiences',
                'marketing_badge' => 'Private luxury',
                'description' => 'Premium private travel for individuals and families looking for luxury, privacy, discretion, and personal assistance.',
                'detailed_description' => 'VIP Tours are built around the client’s personal wishes. The client can request luxury hotels, private cars, private guides, security, staff, private jet support, exclusive activities, or any special arrangements they desire.',
                'image' => 'images/services/vip-tour.jpg',
                'sort_order' => 5,
                'packages' => [],
            ],
        ];

        foreach ($services as $serviceData) {
            $service = Service::updateOrCreate(
                ['slug' => Str::slug($serviceData['name'])],
                [
                    'name' => $serviceData['name'],
                    'subtitle' => $serviceData['subtitle'],
                    'marketing_badge' => $serviceData['marketing_badge'],
                    'description' => $serviceData['description'],
                    'detailed_description' => $serviceData['detailed_description'],
                    'image' => $serviceData['image'],
                    'sort_order' => $serviceData['sort_order'],
                    'is_active' => true,
                ]
            );

            foreach ($serviceData['packages'] as $packageData) {
                TourPackage::updateOrCreate(
                    ['slug' => Str::slug($packageData['title'])],
                    [
                        'service_id' => $service->id,
                        'title' => $packageData['title'],
                        'subtitle' => $packageData['subtitle'],
                        'description' => $packageData['description'],
                        'long_description' => $packageData['long_description'],
                        'duration_days' => $packageData['duration_days'],
                        'destination' => $packageData['destination'],
                        'price_range' => $packageData['price_range'],
                        'highlights' => $packageData['highlights'],
                        'itinerary' => $packageData['itinerary'],
                        'inclusions' => $packageData['inclusions'],
                        'exclusions' => $packageData['exclusions'],
                        'image' => $packageData['image'],
                        'is_featured' => $packageData['is_featured'],
                        'sort_order' => $packageData['sort_order'],
                        'is_active' => true,
                    ]
                );
            }
        }
    }
}