<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        $updates = [
            'western-europe-group-tour-8-days' => [
                'highlights' => 'Multi-country Western Europe route|Balanced sightseeing and shopping time|Group-friendly hotels, transfers and meals',
                'itinerary' => 'Paris and Eastern France experience|Switzerland city and nature highlights|Northern Italy and Rome overview',
                'highlights_fr' => 'Route multi-pays en Europe de l’Ouest|Équilibre entre visites et temps libre|Hôtels, transferts et repas adaptés aux groupes',
                'itinerary_fr' => 'Expérience Paris et Est de la France|Moments forts en Suisse|Aperçu du Nord de l’Italie et de Rome',
                'highlights_fil' => 'Multi-country Western Europe route|Balanced sightseeing and shopping time|Group-friendly hotels, transfers and meals',
                'itinerary_fil' => 'Paris and Eastern France experience|Switzerland city and nature highlights|Northern Italy and Rome overview',
                'highlights_ar' => 'مسار متعدد الدول في أوروبا الغربية|توازن بين الزيارات ووقت التسوق|فنادق وتنقلات ووجبات مناسبة للمجموعات',
                'itinerary_ar' => 'تجربة باريس وشرق فرنسا|أبرز معالم سويسرا|نظرة عامة على شمال إيطاليا وروما',
            ],
            'united-kingdom-group-tour-8-days' => [
                'highlights' => 'England and Scotland group route|Major city visits with cultural stops|Comfortable coach movement and shopping time',
                'itinerary' => 'London and Windsor experience|Northern England and Scotland route|Historic towns and shopping stop',
                'highlights_fr' => 'Circuit de groupe Angleterre et Écosse|Grandes villes avec étapes culturelles|Transport en autocar confortable et temps shopping',
                'itinerary_fr' => 'Expérience Londres et Windsor|Route Nord de l’Angleterre et Écosse|Villes historiques et shopping',
                'highlights_fil' => 'England and Scotland group route|Major city visits with cultural stops|Comfortable coach movement and shopping time',
                'itinerary_fil' => 'London and Windsor experience|Northern England and Scotland route|Historic towns and shopping stop',
                'highlights_ar' => 'مسار جماعي في إنجلترا واسكتلندا|زيارات لأهم المدن ومحطات ثقافية|تنقل مريح بالحافلة ووقت للتسوق',
                'itinerary_ar' => 'تجربة لندن وويندسور|مسار شمال إنجلترا واسكتلندا|مدن تاريخية وتوقف للتسوق',
            ],
            'scandinavia-group-tour-9-days' => [
                'highlights' => 'Nordic multi-country experience|City visits, cruise and scenic nature|Premium coordination for group travel',
                'itinerary' => 'Finland and Sweden highlights|Norway nature and city experience|Denmark and Malmö overview',
                'highlights_fr' => 'Expérience nordique multi-pays|Villes, croisière et nature panoramique|Coordination premium pour groupes',
                'itinerary_fr' => 'Moments forts Finlande et Suède|Nature et villes de Norvège|Aperçu Danemark et Malmö',
                'highlights_fil' => 'Nordic multi-country experience|City visits, cruise and scenic nature|Premium coordination for group travel',
                'itinerary_fil' => 'Finland and Sweden highlights|Norway nature and city experience|Denmark and Malmö overview',
                'highlights_ar' => 'تجربة شمالية متعددة الدول|زيارات مدن ورحلة بحرية وطبيعة خلابة|تنسيق مميز لسفر المجموعات',
                'itinerary_ar' => 'أبرز معالم فنلندا والسويد|تجربة طبيعة ومدن النرويج|نظرة عامة على الدنمارك ومالمو',
            ],
        ];

        foreach ($updates as $slug => $data) {
            DB::table('tour_packages')->where('slug', $slug)->update($data);
        }
    }

    public function down(): void
    {
        // This migration intentionally does not restore detailed public itineraries.
    }
};
