<?php

namespace Database\Seeders;

use App\Models\Experience;
use Illuminate\Database\Seeder;

class ExperienceSeeder extends Seeder
{
    public function run(): void
    {
        $entries = [
            [
                'company_name' => 'FTL Enterprises Limited (FTL Group)',
                'designation' => 'Tech Lead',
                'city' => 'Hyderabad',
                'state' => null,
                'worked_from_month' => 'June',
                'worked_from_year' => 2026,
                'worked_to_month' => null,
                'worked_to_year' => null,
                'is_present' => true,
                'roles_and_responsibilities' => '<ul><li>Led development of an interior design Web CRM covering lead and customer management, quotations, estimates, project workflows and progress tracking.</li><li>Developed and managed a subscription platform for film artists and professionals, and contributed to the JobsChoose web application with APIs for mobile integration.</li><li>Led backend and API development for Allout Guru, a classified marketplace mobile app, including listings and user workflows.</li></ul>',
                'ctc' => null,
                'is_active' => true,
                'show_description_on_resume' => true,
            ],
            [
                'company_name' => 'Espirit Technologies Pvt Ltd',
                'designation' => 'Senior PHP Developer',
                'city' => 'Hyderabad',
                'state' => null,
                'worked_from_month' => 'August',
                'worked_from_year' => 2023,
                'worked_to_month' => 'May',
                'worked_to_year' => 2026,
                'is_present' => false,
                'roles_and_responsibilities' => '<ul><li>Led a subscription tracking product using Vue.js, Express, Firebase and Plaid, integrating banking data, transaction synchronization, renewal reminders and spending insights.</li><li>Developed a headless WordPress solution with Nuxt.js and ACF REST APIs, enabling flexible, block-based dynamic page creation.</li><li>Delivered complex features, API integrations and performance improvements while supporting troubleshooting and mentoring the development team.</li></ul>',
                'ctc' => null,
                'is_active' => true,
                'show_description_on_resume' => true,
            ],
            [
                'company_name' => 'Thinkbee Technologies',
                'designation' => 'PHP Full-Stack Developer',
                'city' => 'Hyderabad',
                'state' => null,
                'worked_from_month' => 'January',
                'worked_from_year' => 2022,
                'worked_to_month' => 'August',
                'worked_to_year' => 2023,
                'is_present' => false,
                'roles_and_responsibilities' => null,
                'ctc' => null,
                'is_active' => true,
                'show_description_on_resume' => false,
            ],
            [
                'company_name' => 'Venturewise Technologies Pvt Ltd',
                'designation' => 'Senior Software Engineer',
                'city' => 'Hyderabad',
                'state' => null,
                'worked_from_month' => 'March',
                'worked_from_year' => 2018,
                'worked_to_month' => 'December',
                'worked_to_year' => 2021,
                'is_present' => false,
                'roles_and_responsibilities' => null,
                'ctc' => null,
                'is_active' => true,
                'show_description_on_resume' => false,
            ],
            [
                'company_name' => 'CES Technologies Pvt Ltd',
                'designation' => 'Software Engineer',
                'city' => null,
                'state' => null,
                'worked_from_month' => 'July',
                'worked_from_year' => 2016,
                'worked_to_month' => 'February',
                'worked_to_year' => 2018,
                'is_present' => false,
                'roles_and_responsibilities' => null,
                'ctc' => null,
                'is_active' => true,
                'show_description_on_resume' => false,
            ],
        ];

        foreach ($entries as $entry) {
            Experience::query()->updateOrCreate(
                [
                    'company_name' => $entry['company_name'],
                    'designation' => $entry['designation'],
                    'worked_from_year' => $entry['worked_from_year'],
                ],
                $entry,
            );
        }
    }
}
