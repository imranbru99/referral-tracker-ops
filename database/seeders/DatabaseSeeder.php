<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\ReferralTrackerOpsRecord;
use App\Models\ReferralTrackerOpsParty;
use App\Models\ReferralTrackerOpsCash;
use App\Models\ReferralTrackerOpsCrew;
use App\Models\ReferralTrackerOpsSupply;
use App\Models\ReferralTrackerOpsDiary;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        foreach (['admin', 'manager', 'staff'] as $role) {
            Role::findOrCreate($role);
        }

        $owner = User::query()->updateOrCreate(
            ['email' => 'admin@example.com'],
            [
                'name' => 'Driftandco Owner',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'phone' => '+5200000330',
            ]
        );
        $owner->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@referral-tracker-ops.test'],
            [
                'name' => 'Mateo Cunha Driftandco',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '+52000003301',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'staff@referral-tracker-ops.test'],
            [
                'name' => 'Sofia Duarte Driftandco',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '+52000003302',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Driftandco',
            'legal_name' => 'Driftandco Referral Tracker',
            'tagline' => 'Referral Tracker in Mexico City',
            'brand_color' => '#1d4ed8',
            'logo_path' => 'brand/logo.svg',
            'country' => 'Mexico',
            'city' => 'Mexico City',
            'currency' => 'MXN',
            'address' => '430 Avenida Reforma, Mexico City, Mexico',
            'timezone' => 'America/Mexico_City',
            'locale' => 'es_MX',
            'company_phone' => '+5200000330',
            'company_email' => 'hello@referral-tracker-ops.test',
            'whatsapp' => '5200000330',
            'service_area' => 'Mexico City, Mexico',
            'tax_name' => 'IVA',
            'tax_rate' => '16',
            'invoice_prefix' => 'DRIF-0330',
        ];
        foreach ($settings as $key => $value) {
            \App\Models\Setting::setValue($key, $value);
        }

                ReferralTrackerOpsRecord::query()->updateOrCreate(
            ['chart_no' => 'Referral Tracker record 1 · Mateo Cunha Driftandco · Driftandco'],
            [
                'chart_no' => 'Referral Tracker record 1 · Mateo Cunha Driftandco · Driftandco',
                'clinician_name' => 'Mateo Cunha Driftandco',
                'fee_amount' => 1510.00,
                'priority_band' => 'low',
                'handler_name' => 'Mateo Cunha Driftandco',
                'source_name' => 'Mateo Cunha Driftandco'
            ]
        );
        ReferralTrackerOpsRecord::query()->updateOrCreate(
            ['chart_no' => 'Referral Tracker record 2 · Sofia Duarte Driftandco · Driftandco'],
            [
                'chart_no' => 'Referral Tracker record 2 · Sofia Duarte Driftandco · Driftandco',
                'clinician_name' => 'Sofia Duarte Driftandco',
                'fee_amount' => 1534.00,
                'priority_band' => 'normal',
                'handler_name' => 'Sofia Duarte Driftandco',
                'source_name' => 'Sofia Duarte Driftandco'
            ]
        );
        ReferralTrackerOpsRecord::query()->updateOrCreate(
            ['chart_no' => 'Referral Tracker record 3 · Camila Cunha Driftandco · Driftandco'],
            [
                'chart_no' => 'Referral Tracker record 3 · Camila Cunha Driftandco · Driftandco',
                'clinician_name' => 'Camila Cunha Driftandco',
                'fee_amount' => 1558.00,
                'priority_band' => 'high',
                'handler_name' => 'Camila Cunha Driftandco',
                'source_name' => 'Camila Cunha Driftandco'
            ]
        );
        ReferralTrackerOpsRecord::query()->updateOrCreate(
            ['chart_no' => 'Referral Tracker record 4 · Andre Duarte Driftandco · Driftandco'],
            [
                'chart_no' => 'Referral Tracker record 4 · Andre Duarte Driftandco · Driftandco',
                'clinician_name' => 'Andre Duarte Driftandco',
                'fee_amount' => 1582.00,
                'priority_band' => 'urgent',
                'handler_name' => 'Andre Duarte Driftandco',
                'source_name' => 'Andre Duarte Driftandco'
            ]
        );
        ReferralTrackerOpsParty::query()->updateOrCreate(
            ['patient_name' => 'Referral Tracker party 1 · Lucia Cunha Driftandco · Driftandco'],
            [
                'patient_name' => 'Referral Tracker party 1 · Lucia Cunha Driftandco · Driftandco',
                'chart_no' => 'Mexico City Chart 1',
                'visit_count' => 62,
                'next_visit' => '2026-12-07',
                'location_name' => 'Lucia Cunha Driftandco',
                'money_amount' => 1521.00
            ]
        );
        ReferralTrackerOpsParty::query()->updateOrCreate(
            ['patient_name' => 'Referral Tracker party 2 · Diego Duarte Driftandco · Driftandco'],
            [
                'patient_name' => 'Referral Tracker party 2 · Diego Duarte Driftandco · Driftandco',
                'chart_no' => 'Mexico City Chart 2',
                'visit_count' => 67,
                'next_visit' => '2026-12-08',
                'location_name' => 'Diego Duarte Driftandco',
                'money_amount' => 1545.00
            ]
        );
        ReferralTrackerOpsParty::query()->updateOrCreate(
            ['patient_name' => 'Referral Tracker party 3 · Valentina Cunha Driftandco · Driftandco'],
            [
                'patient_name' => 'Referral Tracker party 3 · Valentina Cunha Driftandco · Driftandco',
                'chart_no' => 'Mexico City Chart 3',
                'visit_count' => 72,
                'next_visit' => '2026-12-09',
                'location_name' => 'Valentina Cunha Driftandco',
                'money_amount' => 1569.00
            ]
        );
        ReferralTrackerOpsParty::query()->updateOrCreate(
            ['patient_name' => 'Referral Tracker party 4 · Noah Duarte Driftandco · Driftandco'],
            [
                'patient_name' => 'Referral Tracker party 4 · Noah Duarte Driftandco · Driftandco',
                'chart_no' => 'Mexico City Chart 4',
                'visit_count' => 77,
                'next_visit' => '2026-12-10',
                'location_name' => 'Noah Duarte Driftandco',
                'money_amount' => 1593.00
            ]
        );
        ReferralTrackerOpsCash::query()->updateOrCreate(
            ['reference_code' => 'Referral Tracker cash 1 · Isabella Cunha Driftandco · Driftandco'],
            [
                'reference_code' => 'Referral Tracker cash 1 · Isabella Cunha Driftandco · Driftandco',
                'approved_flag' => true,
                'issued_on' => '2026-12-07',
                'tax_amount' => 1532.00,
                'paid_amount' => 1532.00,
                'money_state' => 'draft'
            ]
        );
        ReferralTrackerOpsCash::query()->updateOrCreate(
            ['reference_code' => 'Referral Tracker cash 2 · Leo Duarte Driftandco · Driftandco'],
            [
                'reference_code' => 'Referral Tracker cash 2 · Leo Duarte Driftandco · Driftandco',
                'approved_flag' => false,
                'issued_on' => '2026-12-08',
                'tax_amount' => 1556.00,
                'paid_amount' => 1556.00,
                'money_state' => 'sent'
            ]
        );
        ReferralTrackerOpsCash::query()->updateOrCreate(
            ['reference_code' => 'Referral Tracker cash 3 · Maya Cunha Driftandco · Driftandco'],
            [
                'reference_code' => 'Referral Tracker cash 3 · Maya Cunha Driftandco · Driftandco',
                'approved_flag' => true,
                'issued_on' => '2026-12-09',
                'tax_amount' => 1580.00,
                'paid_amount' => 1580.00,
                'money_state' => 'partial'
            ]
        );
        ReferralTrackerOpsCash::query()->updateOrCreate(
            ['reference_code' => 'Referral Tracker cash 4 · Owen Duarte Driftandco · Driftandco'],
            [
                'reference_code' => 'Referral Tracker cash 4 · Owen Duarte Driftandco · Driftandco',
                'approved_flag' => false,
                'issued_on' => '2026-12-10',
                'tax_amount' => 1604.00,
                'paid_amount' => 1604.00,
                'money_state' => 'paid'
            ]
        );
        ReferralTrackerOpsCrew::query()->updateOrCreate(
            ['station_name' => 'Referral Tracker crew 1 · Mateo Cunha Driftandco · Driftandco'],
            [
                'station_name' => 'Referral Tracker crew 1 · Mateo Cunha Driftandco · Driftandco',
                'review_on' => '2026-12-07',
                'overtime_ok' => true,
                'crew_note' => 'Referral Tracker crew 1 · Mateo Cunha Driftandco · Driftandco is a healthcare row for Driftandco in Mexico City, Mexico. The amount on this row is 1543.00 MXN. It belongs on the Crew · Mexico City book and is not reused by another application.',
                'shift_name' => 'open',
                'hired_on' => '2026-12-07'
            ]
        );
        ReferralTrackerOpsCrew::query()->updateOrCreate(
            ['station_name' => 'Referral Tracker crew 2 · Sofia Duarte Driftandco · Driftandco'],
            [
                'station_name' => 'Referral Tracker crew 2 · Sofia Duarte Driftandco · Driftandco',
                'review_on' => '2026-12-08',
                'overtime_ok' => false,
                'crew_note' => 'Referral Tracker crew 2 · Sofia Duarte Driftandco · Driftandco is a healthcare row for Driftandco in Mexico City, Mexico. The amount on this row is 1567.00 MXN. It belongs on the Crew · Mexico City book and is not reused by another application.',
                'shift_name' => 'mid',
                'hired_on' => '2026-12-08'
            ]
        );
        ReferralTrackerOpsCrew::query()->updateOrCreate(
            ['station_name' => 'Referral Tracker crew 3 · Camila Cunha Driftandco · Driftandco'],
            [
                'station_name' => 'Referral Tracker crew 3 · Camila Cunha Driftandco · Driftandco',
                'review_on' => '2026-12-09',
                'overtime_ok' => true,
                'crew_note' => 'Referral Tracker crew 3 · Camila Cunha Driftandco · Driftandco is a healthcare row for Driftandco in Mexico City, Mexico. The amount on this row is 1591.00 MXN. It belongs on the Crew · Mexico City book and is not reused by another application.',
                'shift_name' => 'close',
                'hired_on' => '2026-12-09'
            ]
        );
        ReferralTrackerOpsCrew::query()->updateOrCreate(
            ['station_name' => 'Referral Tracker crew 4 · Andre Duarte Driftandco · Driftandco'],
            [
                'station_name' => 'Referral Tracker crew 4 · Andre Duarte Driftandco · Driftandco',
                'review_on' => '2026-12-10',
                'overtime_ok' => false,
                'crew_note' => 'Referral Tracker crew 4 · Andre Duarte Driftandco · Driftandco is a healthcare row for Driftandco in Mexico City, Mexico. The amount on this row is 1615.00 MXN. It belongs on the Crew · Mexico City book and is not reused by another application.',
                'shift_name' => 'night',
                'hired_on' => '2026-12-10'
            ]
        );
        ReferralTrackerOpsSupply::query()->updateOrCreate(
            ['sku_code' => 'Referral Tracker supply 1 · Lucia Cunha Driftandco · Driftandco'],
            [
                'sku_code' => 'Referral Tracker supply 1 · Lucia Cunha Driftandco · Driftandco',
                'next_delivery' => '2026-12-07',
                'contact_name' => 'Lucia Cunha Driftandco',
                'contract_until' => '2026-12-07',
                'warehouse_name' => 'Lucia Cunha Driftandco',
                'currency_code' => 'Mexico City Currency 1'
            ]
        );
        ReferralTrackerOpsSupply::query()->updateOrCreate(
            ['sku_code' => 'Referral Tracker supply 2 · Diego Duarte Driftandco · Driftandco'],
            [
                'sku_code' => 'Referral Tracker supply 2 · Diego Duarte Driftandco · Driftandco',
                'next_delivery' => '2026-12-08',
                'contact_name' => 'Diego Duarte Driftandco',
                'contract_until' => '2026-12-08',
                'warehouse_name' => 'Diego Duarte Driftandco',
                'currency_code' => 'Mexico City Currency 2'
            ]
        );
        ReferralTrackerOpsSupply::query()->updateOrCreate(
            ['sku_code' => 'Referral Tracker supply 3 · Valentina Cunha Driftandco · Driftandco'],
            [
                'sku_code' => 'Referral Tracker supply 3 · Valentina Cunha Driftandco · Driftandco',
                'next_delivery' => '2026-12-09',
                'contact_name' => 'Valentina Cunha Driftandco',
                'contract_until' => '2026-12-09',
                'warehouse_name' => 'Valentina Cunha Driftandco',
                'currency_code' => 'Mexico City Currency 3'
            ]
        );
        ReferralTrackerOpsSupply::query()->updateOrCreate(
            ['sku_code' => 'Referral Tracker supply 4 · Noah Duarte Driftandco · Driftandco'],
            [
                'sku_code' => 'Referral Tracker supply 4 · Noah Duarte Driftandco · Driftandco',
                'next_delivery' => '2026-12-10',
                'contact_name' => 'Noah Duarte Driftandco',
                'contract_until' => '2026-12-10',
                'warehouse_name' => 'Noah Duarte Driftandco',
                'currency_code' => 'Mexico City Currency 4'
            ]
        );
        ReferralTrackerOpsDiary::query()->updateOrCreate(
            ['witness_name' => 'Referral Tracker diary 1 · Isabella Cunha Driftandco · Driftandco'],
            [
                'witness_name' => 'Referral Tracker diary 1 · Isabella Cunha Driftandco · Driftandco',
                'minutes_spent' => 62,
                'cost_impact' => 1565.00,
                'diary_note' => 'Referral Tracker diary 1 · Isabella Cunha Driftandco · Driftandco is a healthcare row for Driftandco in Mexico City, Mexico. The amount on this row is 1565.00 MXN. It belongs on the Diary · Driftandco book and is not reused by another application.',
                'happened_at' => '2026-12-07 08:15:00',
                'severity' => 'info'
            ]
        );
        ReferralTrackerOpsDiary::query()->updateOrCreate(
            ['witness_name' => 'Referral Tracker diary 2 · Leo Duarte Driftandco · Driftandco'],
            [
                'witness_name' => 'Referral Tracker diary 2 · Leo Duarte Driftandco · Driftandco',
                'minutes_spent' => 67,
                'cost_impact' => 1589.00,
                'diary_note' => 'Referral Tracker diary 2 · Leo Duarte Driftandco · Driftandco is a healthcare row for Driftandco in Mexico City, Mexico. The amount on this row is 1589.00 MXN. It belongs on the Diary · Driftandco book and is not reused by another application.',
                'happened_at' => '2026-12-08 09:15:00',
                'severity' => 'watch'
            ]
        );
        ReferralTrackerOpsDiary::query()->updateOrCreate(
            ['witness_name' => 'Referral Tracker diary 3 · Maya Cunha Driftandco · Driftandco'],
            [
                'witness_name' => 'Referral Tracker diary 3 · Maya Cunha Driftandco · Driftandco',
                'minutes_spent' => 72,
                'cost_impact' => 1613.00,
                'diary_note' => 'Referral Tracker diary 3 · Maya Cunha Driftandco · Driftandco is a healthcare row for Driftandco in Mexico City, Mexico. The amount on this row is 1613.00 MXN. It belongs on the Diary · Driftandco book and is not reused by another application.',
                'happened_at' => '2026-12-09 10:15:00',
                'severity' => 'act'
            ]
        );
        ReferralTrackerOpsDiary::query()->updateOrCreate(
            ['witness_name' => 'Referral Tracker diary 4 · Owen Duarte Driftandco · Driftandco'],
            [
                'witness_name' => 'Referral Tracker diary 4 · Owen Duarte Driftandco · Driftandco',
                'minutes_spent' => 77,
                'cost_impact' => 1637.00,
                'diary_note' => 'Referral Tracker diary 4 · Owen Duarte Driftandco · Driftandco is a healthcare row for Driftandco in Mexico City, Mexico. The amount on this row is 1637.00 MXN. It belongs on the Diary · Driftandco book and is not reused by another application.',
                'happened_at' => '2026-12-10 11:15:00',
                'severity' => 'stop'
            ]
        );
        
        \App\Models\Post::query()->updateOrCreate(
            ['slug' => 'referral-tracker-ops-open'],
            [
                'title' => 'How Driftandco opens Referral Tracker',
                'excerpt' => 'In Mexico City, Driftandco runs Referral Tracker as the daily book of the clinic, from the first quote to the paid invoice.',
                'body' => 'Driftandco in Mexico City runs Referral Tracker from the six books in the admin. Each book has its own columns and its own sample rows.',
                'is_published' => true,
                'published_at' => now(),
            ]
        );
        \App\Models\KnowledgeArticle::query()->updateOrCreate(
            ['slug' => 'referral-tracker-ops-monday'],
            [
                'title' => 'Referral Tracker Monday checklist',
                'category' => 'healthcare',
                'body' => 'Open Referral Tracker, then Money · Driftandco, then Diary · Driftandco. Close the day when the diary row matches the money row.',
                'is_published' => true,
            ]
        );
    }
}
