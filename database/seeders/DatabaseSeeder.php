<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\PaymentTrackerAutoRecord;
use App\Models\PaymentTrackerAutoParty;
use App\Models\PaymentTrackerAutoCash;
use App\Models\PaymentTrackerAutoCrew;
use App\Models\PaymentTrackerAutoSupply;
use App\Models\PaymentTrackerAutoDiary;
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
                'name' => 'Nimbusloft Owner',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'phone' => '+97700000740',
            ]
        );
        $owner->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@payment-tracker-auto.test'],
            [
                'name' => 'Amina Ali Nimbusloft',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '+977000007401',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'staff@payment-tracker-auto.test'],
            [
                'name' => 'Yusuf Akter Nimbusloft',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '+977000007402',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Nimbusloft',
            'legal_name' => 'Nimbusloft Payment Tracker Auto',
            'tagline' => 'Payment Tracker Auto in Kathmandu',
            'brand_color' => '#334155',
            'logo_path' => 'brand/logo.svg',
            'country' => 'Nepal',
            'city' => 'Kathmandu',
            'currency' => 'NPR',
            'address' => '840 Durbar Marg, Kathmandu, Nepal',
            'timezone' => 'Asia/Kathmandu',
            'locale' => 'ne_NP',
            'company_phone' => '+97700000740',
            'company_email' => 'hello@payment-tracker-auto.test',
            'whatsapp' => '97700000740',
            'service_area' => 'Kathmandu, Nepal',
            'tax_name' => 'VAT',
            'tax_rate' => '13',
            'invoice_prefix' => 'NIMB-0740',
        ];
        foreach ($settings as $key => $value) {
            \App\Models\Setting::setValue($key, $value);
        }

                PaymentTrackerAutoRecord::query()->updateOrCreate(
            ['job_card' => 'Payment Tracker Auto record 1 · Amina Ali Nimbusloft · Nimbusloft'],
            [
                'job_card' => 'Payment Tracker Auto record 1 · Amina Ali Nimbusloft · Nimbusloft',
                'plate_no' => 'Kathmandu Plate 1',
                'opened_on' => '2026-12-12',
                'external_ref' => 'Kathmandu External reference 1',
                'renewal_on' => '2026-12-12',
                'source_name' => 'Amina Ali Nimbusloft'
            ]
        );
        PaymentTrackerAutoRecord::query()->updateOrCreate(
            ['job_card' => 'Payment Tracker Auto record 2 · Yusuf Akter Nimbusloft · Nimbusloft'],
            [
                'job_card' => 'Payment Tracker Auto record 2 · Yusuf Akter Nimbusloft · Nimbusloft',
                'plate_no' => 'Kathmandu Plate 2',
                'opened_on' => '2026-12-13',
                'external_ref' => 'Kathmandu External reference 2',
                'renewal_on' => '2026-12-13',
                'source_name' => 'Yusuf Akter Nimbusloft'
            ]
        );
        PaymentTrackerAutoRecord::query()->updateOrCreate(
            ['job_card' => 'Payment Tracker Auto record 3 · Noor Ali Nimbusloft · Nimbusloft'],
            [
                'job_card' => 'Payment Tracker Auto record 3 · Noor Ali Nimbusloft · Nimbusloft',
                'plate_no' => 'Kathmandu Plate 3',
                'opened_on' => '2026-12-14',
                'external_ref' => 'Kathmandu External reference 3',
                'renewal_on' => '2026-12-14',
                'source_name' => 'Noor Ali Nimbusloft'
            ]
        );
        PaymentTrackerAutoRecord::query()->updateOrCreate(
            ['job_card' => 'Payment Tracker Auto record 4 · Farid Akter Nimbusloft · Nimbusloft'],
            [
                'job_card' => 'Payment Tracker Auto record 4 · Farid Akter Nimbusloft · Nimbusloft',
                'plate_no' => 'Kathmandu Plate 4',
                'opened_on' => '2026-12-15',
                'external_ref' => 'Kathmandu External reference 4',
                'renewal_on' => '2026-12-15',
                'source_name' => 'Farid Akter Nimbusloft'
            ]
        );
        PaymentTrackerAutoParty::query()->updateOrCreate(
            ['account_name' => 'Payment Tracker Auto party 1 · Hana Ali Nimbusloft · Nimbusloft'],
            [
                'account_name' => 'Payment Tracker Auto party 1 · Hana Ali Nimbusloft · Nimbusloft',
                'contact_name' => 'Hana Ali Nimbusloft',
                'due_on' => '2026-12-12',
                'channel_name' => 'Hana Ali Nimbusloft',
                'quantity_count' => 22,
                'approved_flag' => true
            ]
        );
        PaymentTrackerAutoParty::query()->updateOrCreate(
            ['account_name' => 'Payment Tracker Auto party 2 · Imran Akter Nimbusloft · Nimbusloft'],
            [
                'account_name' => 'Payment Tracker Auto party 2 · Imran Akter Nimbusloft · Nimbusloft',
                'contact_name' => 'Imran Akter Nimbusloft',
                'due_on' => '2026-12-13',
                'channel_name' => 'Imran Akter Nimbusloft',
                'quantity_count' => 27,
                'approved_flag' => false
            ]
        );
        PaymentTrackerAutoParty::query()->updateOrCreate(
            ['account_name' => 'Payment Tracker Auto party 3 · Sadia Ali Nimbusloft · Nimbusloft'],
            [
                'account_name' => 'Payment Tracker Auto party 3 · Sadia Ali Nimbusloft · Nimbusloft',
                'contact_name' => 'Sadia Ali Nimbusloft',
                'due_on' => '2026-12-14',
                'channel_name' => 'Sadia Ali Nimbusloft',
                'quantity_count' => 32,
                'approved_flag' => true
            ]
        );
        PaymentTrackerAutoParty::query()->updateOrCreate(
            ['account_name' => 'Payment Tracker Auto party 4 · Rahim Akter Nimbusloft · Nimbusloft'],
            [
                'account_name' => 'Payment Tracker Auto party 4 · Rahim Akter Nimbusloft · Nimbusloft',
                'contact_name' => 'Rahim Akter Nimbusloft',
                'due_on' => '2026-12-15',
                'channel_name' => 'Rahim Akter Nimbusloft',
                'quantity_count' => 37,
                'approved_flag' => false
            ]
        );
        PaymentTrackerAutoCash::query()->updateOrCreate(
            ['payer_name' => 'Payment Tracker Auto cash 1 · Lamia Ali Nimbusloft · Nimbusloft'],
            [
                'payer_name' => 'Payment Tracker Auto cash 1 · Lamia Ali Nimbusloft · Nimbusloft',
                'paid_amount' => 4522.00,
                'money_state' => 'draft',
                'reference_code' => 'Kathmandu Reference 1',
                'receipt_sent' => true,
                'money_note' => 'Payment Tracker Auto cash 1 · Lamia Ali Nimbusloft · Nimbusloft is a automotive row for Nimbusloft in Kathmandu, Nepal. The amount on this row is 4522.00 NPR. It belongs on the Money · Nimbusloft book and is not reused by another application.'
            ]
        );
        PaymentTrackerAutoCash::query()->updateOrCreate(
            ['payer_name' => 'Payment Tracker Auto cash 2 · Kabir Akter Nimbusloft · Nimbusloft'],
            [
                'payer_name' => 'Payment Tracker Auto cash 2 · Kabir Akter Nimbusloft · Nimbusloft',
                'paid_amount' => 4546.00,
                'money_state' => 'sent',
                'reference_code' => 'Kathmandu Reference 2',
                'receipt_sent' => false,
                'money_note' => 'Payment Tracker Auto cash 2 · Kabir Akter Nimbusloft · Nimbusloft is a automotive row for Nimbusloft in Kathmandu, Nepal. The amount on this row is 4546.00 NPR. It belongs on the Money · Nimbusloft book and is not reused by another application.'
            ]
        );
        PaymentTrackerAutoCash::query()->updateOrCreate(
            ['payer_name' => 'Payment Tracker Auto cash 3 · Nusrat Ali Nimbusloft · Nimbusloft'],
            [
                'payer_name' => 'Payment Tracker Auto cash 3 · Nusrat Ali Nimbusloft · Nimbusloft',
                'paid_amount' => 4570.00,
                'money_state' => 'partial',
                'reference_code' => 'Kathmandu Reference 3',
                'receipt_sent' => true,
                'money_note' => 'Payment Tracker Auto cash 3 · Nusrat Ali Nimbusloft · Nimbusloft is a automotive row for Nimbusloft in Kathmandu, Nepal. The amount on this row is 4570.00 NPR. It belongs on the Money · Nimbusloft book and is not reused by another application.'
            ]
        );
        PaymentTrackerAutoCash::query()->updateOrCreate(
            ['payer_name' => 'Payment Tracker Auto cash 4 · Tariq Akter Nimbusloft · Nimbusloft'],
            [
                'payer_name' => 'Payment Tracker Auto cash 4 · Tariq Akter Nimbusloft · Nimbusloft',
                'paid_amount' => 4594.00,
                'money_state' => 'paid',
                'reference_code' => 'Kathmandu Reference 4',
                'receipt_sent' => false,
                'money_note' => 'Payment Tracker Auto cash 4 · Tariq Akter Nimbusloft · Nimbusloft is a automotive row for Nimbusloft in Kathmandu, Nepal. The amount on this row is 4594.00 NPR. It belongs on the Money · Nimbusloft book and is not reused by another application.'
            ]
        );
        PaymentTrackerAutoCrew::query()->updateOrCreate(
            ['role_title' => 'Payment Tracker Auto crew 1 · Amina Ali Nimbusloft · Nimbusloft'],
            [
                'role_title' => 'Payment Tracker Auto crew 1 · Amina Ali Nimbusloft · Nimbusloft',
                'active_crew' => true,
                'badge_code' => 'Kathmandu Badge 1',
                'crew_note' => 'Payment Tracker Auto crew 1 · Amina Ali Nimbusloft · Nimbusloft is a automotive row for Nimbusloft in Kathmandu, Nepal. The amount on this row is 4533.00 NPR. It belongs on the Crew · Kathmandu book and is not reused by another application.',
                'emergency_name' => 'Amina Ali Nimbusloft',
                'language_name' => 'Amina Ali Nimbusloft'
            ]
        );
        PaymentTrackerAutoCrew::query()->updateOrCreate(
            ['role_title' => 'Payment Tracker Auto crew 2 · Yusuf Akter Nimbusloft · Nimbusloft'],
            [
                'role_title' => 'Payment Tracker Auto crew 2 · Yusuf Akter Nimbusloft · Nimbusloft',
                'active_crew' => false,
                'badge_code' => 'Kathmandu Badge 2',
                'crew_note' => 'Payment Tracker Auto crew 2 · Yusuf Akter Nimbusloft · Nimbusloft is a automotive row for Nimbusloft in Kathmandu, Nepal. The amount on this row is 4557.00 NPR. It belongs on the Crew · Kathmandu book and is not reused by another application.',
                'emergency_name' => 'Yusuf Akter Nimbusloft',
                'language_name' => 'Yusuf Akter Nimbusloft'
            ]
        );
        PaymentTrackerAutoCrew::query()->updateOrCreate(
            ['role_title' => 'Payment Tracker Auto crew 3 · Noor Ali Nimbusloft · Nimbusloft'],
            [
                'role_title' => 'Payment Tracker Auto crew 3 · Noor Ali Nimbusloft · Nimbusloft',
                'active_crew' => true,
                'badge_code' => 'Kathmandu Badge 3',
                'crew_note' => 'Payment Tracker Auto crew 3 · Noor Ali Nimbusloft · Nimbusloft is a automotive row for Nimbusloft in Kathmandu, Nepal. The amount on this row is 4581.00 NPR. It belongs on the Crew · Kathmandu book and is not reused by another application.',
                'emergency_name' => 'Noor Ali Nimbusloft',
                'language_name' => 'Noor Ali Nimbusloft'
            ]
        );
        PaymentTrackerAutoCrew::query()->updateOrCreate(
            ['role_title' => 'Payment Tracker Auto crew 4 · Farid Akter Nimbusloft · Nimbusloft'],
            [
                'role_title' => 'Payment Tracker Auto crew 4 · Farid Akter Nimbusloft · Nimbusloft',
                'active_crew' => false,
                'badge_code' => 'Kathmandu Badge 4',
                'crew_note' => 'Payment Tracker Auto crew 4 · Farid Akter Nimbusloft · Nimbusloft is a automotive row for Nimbusloft in Kathmandu, Nepal. The amount on this row is 4605.00 NPR. It belongs on the Crew · Kathmandu book and is not reused by another application.',
                'emergency_name' => 'Farid Akter Nimbusloft',
                'language_name' => 'Farid Akter Nimbusloft'
            ]
        );
        PaymentTrackerAutoSupply::query()->updateOrCreate(
            ['sku_code' => 'Payment Tracker Auto supply 1 · Hana Ali Nimbusloft · Nimbusloft'],
            [
                'sku_code' => 'Payment Tracker Auto supply 1 · Hana Ali Nimbusloft · Nimbusloft',
                'pack_qty' => 22,
                'last_cost' => 4544.00,
                'next_delivery' => '2026-12-12',
                'quality_ok' => true,
                'currency_code' => 'Kathmandu Currency 1'
            ]
        );
        PaymentTrackerAutoSupply::query()->updateOrCreate(
            ['sku_code' => 'Payment Tracker Auto supply 2 · Imran Akter Nimbusloft · Nimbusloft'],
            [
                'sku_code' => 'Payment Tracker Auto supply 2 · Imran Akter Nimbusloft · Nimbusloft',
                'pack_qty' => 27,
                'last_cost' => 4568.00,
                'next_delivery' => '2026-12-13',
                'quality_ok' => false,
                'currency_code' => 'Kathmandu Currency 2'
            ]
        );
        PaymentTrackerAutoSupply::query()->updateOrCreate(
            ['sku_code' => 'Payment Tracker Auto supply 3 · Sadia Ali Nimbusloft · Nimbusloft'],
            [
                'sku_code' => 'Payment Tracker Auto supply 3 · Sadia Ali Nimbusloft · Nimbusloft',
                'pack_qty' => 32,
                'last_cost' => 4592.00,
                'next_delivery' => '2026-12-14',
                'quality_ok' => true,
                'currency_code' => 'Kathmandu Currency 3'
            ]
        );
        PaymentTrackerAutoSupply::query()->updateOrCreate(
            ['sku_code' => 'Payment Tracker Auto supply 4 · Rahim Akter Nimbusloft · Nimbusloft'],
            [
                'sku_code' => 'Payment Tracker Auto supply 4 · Rahim Akter Nimbusloft · Nimbusloft',
                'pack_qty' => 37,
                'last_cost' => 4616.00,
                'next_delivery' => '2026-12-15',
                'quality_ok' => false,
                'currency_code' => 'Kathmandu Currency 4'
            ]
        );
        PaymentTrackerAutoDiary::query()->updateOrCreate(
            ['owner_name' => 'Payment Tracker Auto diary 1 · Lamia Ali Nimbusloft · Nimbusloft'],
            [
                'owner_name' => 'Payment Tracker Auto diary 1 · Lamia Ali Nimbusloft · Nimbusloft',
                'follow_up_on' => '2026-12-12',
                'entry_body' => 'Payment Tracker Auto diary 1 · Lamia Ali Nimbusloft · Nimbusloft is a automotive row for Nimbusloft in Kathmandu, Nepal. The amount on this row is 4555.00 NPR. It belongs on the Diary · Nimbusloft book and is not reused by another application.',
                'severity' => 'info',
                'public_flag' => true,
                'happened_at' => '2026-12-12 08:15:00'
            ]
        );
        PaymentTrackerAutoDiary::query()->updateOrCreate(
            ['owner_name' => 'Payment Tracker Auto diary 2 · Kabir Akter Nimbusloft · Nimbusloft'],
            [
                'owner_name' => 'Payment Tracker Auto diary 2 · Kabir Akter Nimbusloft · Nimbusloft',
                'follow_up_on' => '2026-12-13',
                'entry_body' => 'Payment Tracker Auto diary 2 · Kabir Akter Nimbusloft · Nimbusloft is a automotive row for Nimbusloft in Kathmandu, Nepal. The amount on this row is 4579.00 NPR. It belongs on the Diary · Nimbusloft book and is not reused by another application.',
                'severity' => 'watch',
                'public_flag' => false,
                'happened_at' => '2026-12-13 09:15:00'
            ]
        );
        PaymentTrackerAutoDiary::query()->updateOrCreate(
            ['owner_name' => 'Payment Tracker Auto diary 3 · Nusrat Ali Nimbusloft · Nimbusloft'],
            [
                'owner_name' => 'Payment Tracker Auto diary 3 · Nusrat Ali Nimbusloft · Nimbusloft',
                'follow_up_on' => '2026-12-14',
                'entry_body' => 'Payment Tracker Auto diary 3 · Nusrat Ali Nimbusloft · Nimbusloft is a automotive row for Nimbusloft in Kathmandu, Nepal. The amount on this row is 4603.00 NPR. It belongs on the Diary · Nimbusloft book and is not reused by another application.',
                'severity' => 'act',
                'public_flag' => true,
                'happened_at' => '2026-12-14 10:15:00'
            ]
        );
        PaymentTrackerAutoDiary::query()->updateOrCreate(
            ['owner_name' => 'Payment Tracker Auto diary 4 · Tariq Akter Nimbusloft · Nimbusloft'],
            [
                'owner_name' => 'Payment Tracker Auto diary 4 · Tariq Akter Nimbusloft · Nimbusloft',
                'follow_up_on' => '2026-12-15',
                'entry_body' => 'Payment Tracker Auto diary 4 · Tariq Akter Nimbusloft · Nimbusloft is a automotive row for Nimbusloft in Kathmandu, Nepal. The amount on this row is 4627.00 NPR. It belongs on the Diary · Nimbusloft book and is not reused by another application.',
                'severity' => 'stop',
                'public_flag' => false,
                'happened_at' => '2026-12-15 11:15:00'
            ]
        );
        
        \App\Models\Post::query()->updateOrCreate(
            ['slug' => 'payment-tracker-auto-open'],
            [
                'title' => 'How Nimbusloft opens Payment Tracker Auto',
                'excerpt' => 'Payment Tracker Auto at Nimbusloft is how a Kathmandu garage opens the day: who is booked, what is owed, and what is running low.',
                'body' => 'Nimbusloft in Kathmandu runs Payment Tracker Auto from the six books in the admin. Each book has its own columns and its own sample rows.',
                'is_published' => true,
                'published_at' => now(),
            ]
        );
        \App\Models\KnowledgeArticle::query()->updateOrCreate(
            ['slug' => 'payment-tracker-auto-monday'],
            [
                'title' => 'Payment Tracker Auto Monday checklist',
                'category' => 'automotive',
                'body' => 'Open Payment Tracker Auto, then Money · Nimbusloft, then Diary · Nimbusloft. Close the day when the diary row matches the money row.',
                'is_published' => true,
            ]
        );
    }
}
