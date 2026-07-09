<?php

namespace Database\Seeders;

use App\Models\Service;
use App\Models\TourPackage;
use Illuminate\Database\Seeder;

class RandotCompanyContentSeeder extends Seeder
{
    public function run(): void
    {
        $services = [
            [
                'slug' => 'fully-managed-group-tours',
                'name' => 'Fully-Managed Group Tours',
                'subtitle' => 'Complete tour operation',
                'marketing_badge' => 'Core Service',
                'description' => 'Complete multi-day tour management for travel agencies, corporate groups, and medium to large passenger groups.',
                'detailed_description' => 'Randot Travel coordinates airport pick-up and drop-off, hotels, sightseeing, restaurants, cruise and rail experiences, attraction tickets, guides, tour leaders, and long-distance coach services.',
                'sort_order' => 1,
                'is_active' => true,
                'name_fr' => 'Circuits de groupe entièrement gérés',
                'name_fil' => 'Fully-Managed Group Tours',
                'name_ar' => 'رحلات جماعية مُدارة بالكامل',
                'subtitle_fr' => 'Organisation complète des circuits',
                'subtitle_fil' => 'Complete tour operation',
                'subtitle_ar' => 'تشغيل كامل للرحلات',
                'marketing_badge_fr' => 'Service principal',
                'marketing_badge_fil' => 'Core Service',
                'marketing_badge_ar' => 'خدمة أساسية',
                'description_fr' => 'Gestion complète de circuits de plusieurs jours pour agences de voyage, groupes d’entreprise et groupes moyens à grands.',
                'description_fil' => 'Complete multi-day tour management para sa travel agencies, corporate groups, at medium hanggang large passenger groups.',
                'description_ar' => 'إدارة كاملة لرحلات متعددة الأيام لوكالات السفر، والمجموعات المؤسسية، والمجموعات المتوسطة والكبيرة.',
            ],
            [
                'slug' => 'multi-country-european-itineraries',
                'name' => 'Multi-Country European Itineraries',
                'subtitle' => 'Europe, UK and Scandinavia',
                'marketing_badge' => 'Featured',
                'description' => 'Structured routes across several European countries, built for efficient group travel and smooth operations.',
                'detailed_description' => 'Randot Travel specialises in Western Europe, United Kingdom, and Scandinavian routes, with carefully planned transfers, sightseeing, shopping time, hotels, meals, and local experiences.',
                'sort_order' => 2,
                'is_active' => true,
                'name_fr' => 'Itinéraires européens multi-pays',
                'name_fil' => 'Multi-Country European Itineraries',
                'name_ar' => 'برامج أوروبية متعددة الدول',
                'subtitle_fr' => 'Europe, Royaume-Uni et Scandinavie',
                'subtitle_fil' => 'Europe, UK at Scandinavia',
                'subtitle_ar' => 'أوروبا، المملكة المتحدة واسكندنافيا',
                'marketing_badge_fr' => 'Mis en avant',
                'marketing_badge_fil' => 'Featured',
                'marketing_badge_ar' => 'مميز',
                'description_fr' => 'Routes structurées à travers plusieurs pays européens, conçues pour des voyages de groupe efficaces et des opérations fluides.',
                'description_fil' => 'Structured routes across several countries in Europe, built for efficient group travel and smooth operations.',
                'description_ar' => 'مسارات منظمة عبر عدة دول أوروبية، مصممة لرحلات جماعية فعالة وعمليات سلسة.',
            ],
            [
                'slug' => 'cruise-and-rail-experiences',
                'name' => 'Cruise & Rail Experiences',
                'subtitle' => 'Premium transport experiences',
                'marketing_badge' => 'Scenic',
                'description' => 'Cruise and rail experiences integrated into group itineraries.',
                'detailed_description' => 'Examples include cruise and scenic rail experiences adapted to the confirmed route and group needs.',
                'sort_order' => 3,
                'is_active' => true,
            ],
            [
                'slug' => 'hotel-and-restaurant-coordination',
                'name' => 'Hotel & Restaurant Coordination',
                'subtitle' => 'Group comfort and dining',
                'marketing_badge' => 'Support',
                'description' => 'Hotel and restaurant coordination for smooth group travel.',
                'detailed_description' => 'The company supports convenient hotel locations, group-friendly dining options, guest satisfaction, and smooth check-in/check-out processes.',
                'sort_order' => 4,
                'is_active' => true,
            ],
            [
                'slug' => 'tailor-made-corporate-tour',
                'name' => 'Tailor-Made Corporate Tour',
                'subtitle' => 'Custom group programs',
                'marketing_badge' => 'Custom',
                'description' => 'Custom travel programs for companies and travel agencies.',
                'detailed_description' => 'Clients can request changes to routes, hotels, meals, transport, sightseeing, business stops, shopping time, or special group needs.',
                'sort_order' => 5,
                'is_active' => true,
            ],
            [
                'slug' => 'vip-tour',
                'name' => 'VIP Tour',
                'subtitle' => 'Private and premium travel',
                'marketing_badge' => 'VIP',
                'description' => 'Premium private travel support for families, executives, and high-value clients.',
                'detailed_description' => 'VIP requests may include private mobility, elevated hotel standards, privacy, special assistance, and custom arrangements.',
                'sort_order' => 6,
                'is_active' => true,
            ],
        ];

        foreach ($services as $serviceData) {
            foreach (['name', 'subtitle', 'marketing_badge', 'description', 'detailed_description'] as $field) {
                if (array_key_exists($field, $serviceData) && ! array_key_exists($field . '_vi', $serviceData)) {
                    $serviceData[$field . '_vi'] = $serviceData[$field];
                }
            }

            Service::updateOrCreate(['slug' => $serviceData['slug']], $serviceData);
        }

        $multiCountry = Service::where('slug', 'multi-country-european-itineraries')->first();

        $packages = [
            [
                'slug' => 'western-europe-group-tour-8-days',
                'title' => 'Western Europe Group Tour - 8 Days',
                'subtitle' => 'France, Switzerland and Italy',
                'description' => 'A multi-country Western Europe group itinerary covering France, Switzerland and Italy with city tours, shopping time, cultural visits, and coordinated coach logistics.',
                'long_description' => 'A professional sample route for group clients who want a polished Western Europe travel experience without exposing every operational detail publicly.',
                'duration_days' => 8,
                'destination' => 'France, Switzerland & Italy',
                'price_range' => 'On request',
                'highlights' => 'Multi-country Western Europe route|Balanced sightseeing and shopping time|Group-friendly hotels, transfers and meals',
                'itinerary' => 'Paris and Eastern France experience|Switzerland city and nature highlights|Northern Italy and Rome overview',
                'inclusions' => 'Airport pick-up and drop-off coordination|Hotel booking support|Daily sightseeing planning|Restaurant coordination|Coach transportation planning|Local guide and tour leader support',
                'exclusions' => 'International flights|Visa fees|Personal expenses|Travel insurance unless requested|Optional activities not confirmed in writing',
                'image' => 'images/packages/western-europe-group-tour.jpg',
                'sort_order' => 1,
                'is_featured' => true,
                'is_active' => true,
            ],
            [
                'slug' => 'united-kingdom-group-tour-8-days',
                'title' => 'United Kingdom Group Tour - 8 Days',
                'subtitle' => 'England and Scotland',
                'description' => 'A structured UK group itinerary covering key city, cultural, and shopping experiences with professional coach coordination.',
                'long_description' => 'A complete UK sample route for travel agencies and group operators, presented publicly with a concise itinerary to protect detailed planning ideas.',
                'duration_days' => 8,
                'destination' => 'England & Scotland',
                'price_range' => 'On request',
                'highlights' => 'England and Scotland group route|Major city visits with cultural stops|Comfortable coach movement and shopping time',
                'itinerary' => 'London and Windsor experience|Northern England and Scotland route|Historic towns and shopping stop',
                'inclusions' => 'Airport pick-up and drop-off coordination|Hotel booking support|Daily sightseeing planning|Restaurant coordination|Coach transportation planning|Local guide and tour leader support',
                'exclusions' => 'International flights|Visa fees|Personal expenses|Travel insurance unless requested|Optional activities not confirmed in writing',
                'image' => 'images/packages/united-kingdom-group-tour.jpg',
                'sort_order' => 2,
                'is_featured' => true,
                'is_active' => true,
            ],
            [
                'slug' => 'scandinavia-group-tour-9-days',
                'title' => 'Scandinavia Group Tour - 9 Days',
                'subtitle' => 'Finland, Sweden, Norway and Denmark',
                'description' => 'A premium Scandinavian group itinerary combining city sightseeing, cruises, scenic nature, and multi-country travel coordination.',
                'long_description' => 'A polished Nordic sample route for group clients, kept concise publicly to protect the company’s operational route planning.',
                'duration_days' => 9,
                'destination' => 'Finland, Sweden, Norway & Denmark',
                'price_range' => 'On request',
                'highlights' => 'Nordic multi-country experience|City visits, cruise and scenic nature|Premium coordination for group travel',
                'itinerary' => 'Finland and Sweden highlights|Norway nature and city experience|Denmark and Malmö overview',
                'inclusions' => 'Airport pick-up and drop-off coordination|Hotel booking support|Daily sightseeing planning|Restaurant coordination|Coach transportation planning|Cruise and rail coordination|Local guide and tour leader support',
                'exclusions' => 'International flights|Visa fees|Personal expenses|Travel insurance unless requested|Optional activities not confirmed in writing',
                'image' => 'images/packages/scandinavia-group-tour.jpg',
                'sort_order' => 3,
                'is_featured' => true,
                'is_active' => true,
            ],
        ];

        foreach ($packages as $packageData) {
            foreach (['title', 'subtitle', 'description', 'long_description', 'destination', 'highlights', 'itinerary', 'inclusions', 'exclusions'] as $field) {
                if (array_key_exists($field, $packageData) && ! array_key_exists($field . '_vi', $packageData)) {
                    $packageData[$field . '_vi'] = $packageData[$field];
                }
            }

            TourPackage::updateOrCreate(
                ['slug' => $packageData['slug']],
                array_merge($packageData, ['service_id' => $multiCountry?->id])
            );
        }
    }
}
