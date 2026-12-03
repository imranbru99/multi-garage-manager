<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\MultiGarageManagerRecord;
use App\Models\MultiGarageManagerParty;
use App\Models\MultiGarageManagerCash;
use App\Models\MultiGarageManagerCrew;
use App\Models\MultiGarageManagerSupply;
use App\Models\MultiGarageManagerDiary;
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
                'name' => 'Quarryloft Owner',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'phone' => '+100000743',
            ]
        );
        $owner->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@multi-garage-manager.test'],
            [
                'name' => 'Mateo Ibarra Quarryloft',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '+1000007431',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'staff@multi-garage-manager.test'],
            [
                'name' => 'Sofia Fernandes Quarryloft',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '+1000007432',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Quarryloft',
            'legal_name' => 'Quarryloft Multi Garage Manager',
            'tagline' => 'Multi Garage Manager in Toronto',
            'brand_color' => '#be123c',
            'logo_path' => 'brand/logo.svg',
            'country' => 'Canada',
            'city' => 'Toronto',
            'currency' => 'CAD',
            'address' => '843 Queen Street, Toronto, Canada',
            'timezone' => 'America/Toronto',
            'locale' => 'en_CA',
            'company_phone' => '+100000743',
            'company_email' => 'hello@multi-garage-manager.test',
            'whatsapp' => '100000743',
            'service_area' => 'Toronto, Canada',
            'tax_name' => 'HST',
            'tax_rate' => '13',
            'invoice_prefix' => 'QUAR-0743',
        ];
        foreach ($settings as $key => $value) {
            \App\Models\Setting::setValue($key, $value);
        }

                MultiGarageManagerRecord::query()->updateOrCreate(
            ['job_card' => 'Multi Garage Manager record 1 · Mateo Ibarra Quarryloft · Quarryloft'],
            [
                'job_card' => 'Multi Garage Manager record 1 · Mateo Ibarra Quarryloft · Quarryloft',
                'plate_no' => 'Toronto Plate 1',
                'due_on' => '2026-12-15',
                'priority_band' => 'low',
                'money_amount' => 4557.00,
                'approved_flag' => true
            ]
        );
        MultiGarageManagerRecord::query()->updateOrCreate(
            ['job_card' => 'Multi Garage Manager record 2 · Sofia Fernandes Quarryloft · Quarryloft'],
            [
                'job_card' => 'Multi Garage Manager record 2 · Sofia Fernandes Quarryloft · Quarryloft',
                'plate_no' => 'Toronto Plate 2',
                'due_on' => '2026-12-16',
                'priority_band' => 'normal',
                'money_amount' => 4581.00,
                'approved_flag' => false
            ]
        );
        MultiGarageManagerRecord::query()->updateOrCreate(
            ['job_card' => 'Multi Garage Manager record 3 · Camila Ibarra Quarryloft · Quarryloft'],
            [
                'job_card' => 'Multi Garage Manager record 3 · Camila Ibarra Quarryloft · Quarryloft',
                'plate_no' => 'Toronto Plate 3',
                'due_on' => '2026-12-17',
                'priority_band' => 'high',
                'money_amount' => 4605.00,
                'approved_flag' => true
            ]
        );
        MultiGarageManagerRecord::query()->updateOrCreate(
            ['job_card' => 'Multi Garage Manager record 4 · Andre Fernandes Quarryloft · Quarryloft'],
            [
                'job_card' => 'Multi Garage Manager record 4 · Andre Fernandes Quarryloft · Quarryloft',
                'plate_no' => 'Toronto Plate 4',
                'due_on' => '2026-12-18',
                'priority_band' => 'urgent',
                'money_amount' => 4629.00,
                'approved_flag' => false
            ]
        );
        MultiGarageManagerParty::query()->updateOrCreate(
            ['account_name' => 'Multi Garage Manager party 1 · Lucia Ibarra Quarryloft · Quarryloft'],
            [
                'account_name' => 'Multi Garage Manager party 1 · Lucia Ibarra Quarryloft · Quarryloft',
                'contact_name' => 'Lucia Ibarra Quarryloft',
                'due_on' => '2026-12-15',
                'channel_name' => 'Lucia Ibarra Quarryloft',
                'balance_due' => 4568.00,
                'approved_flag' => true
            ]
        );
        MultiGarageManagerParty::query()->updateOrCreate(
            ['account_name' => 'Multi Garage Manager party 2 · Diego Fernandes Quarryloft · Quarryloft'],
            [
                'account_name' => 'Multi Garage Manager party 2 · Diego Fernandes Quarryloft · Quarryloft',
                'contact_name' => 'Diego Fernandes Quarryloft',
                'due_on' => '2026-12-16',
                'channel_name' => 'Diego Fernandes Quarryloft',
                'balance_due' => 4592.00,
                'approved_flag' => false
            ]
        );
        MultiGarageManagerParty::query()->updateOrCreate(
            ['account_name' => 'Multi Garage Manager party 3 · Valentina Ibarra Quarryloft · Quarryloft'],
            [
                'account_name' => 'Multi Garage Manager party 3 · Valentina Ibarra Quarryloft · Quarryloft',
                'contact_name' => 'Valentina Ibarra Quarryloft',
                'due_on' => '2026-12-17',
                'channel_name' => 'Valentina Ibarra Quarryloft',
                'balance_due' => 4616.00,
                'approved_flag' => true
            ]
        );
        MultiGarageManagerParty::query()->updateOrCreate(
            ['account_name' => 'Multi Garage Manager party 4 · Noah Fernandes Quarryloft · Quarryloft'],
            [
                'account_name' => 'Multi Garage Manager party 4 · Noah Fernandes Quarryloft · Quarryloft',
                'contact_name' => 'Noah Fernandes Quarryloft',
                'due_on' => '2026-12-18',
                'channel_name' => 'Noah Fernandes Quarryloft',
                'balance_due' => 4640.00,
                'approved_flag' => false
            ]
        );
        MultiGarageManagerCash::query()->updateOrCreate(
            ['payer_name' => 'Multi Garage Manager cash 1 · Isabella Ibarra Quarryloft · Quarryloft'],
            [
                'payer_name' => 'Multi Garage Manager cash 1 · Isabella Ibarra Quarryloft · Quarryloft',
                'paid_amount' => 4579.00,
                'chase_on' => '2026-12-15',
                'receipt_sent' => true,
                'late_fee' => 4579.00,
                'money_note' => 'Multi Garage Manager cash 1 · Isabella Ibarra Quarryloft · Quarryloft is a automotive row for Quarryloft in Toronto, Canada. The amount on this row is 4579.00 CAD. It belongs on the Money · Quarryloft book and is not reused by another application.'
            ]
        );
        MultiGarageManagerCash::query()->updateOrCreate(
            ['payer_name' => 'Multi Garage Manager cash 2 · Leo Fernandes Quarryloft · Quarryloft'],
            [
                'payer_name' => 'Multi Garage Manager cash 2 · Leo Fernandes Quarryloft · Quarryloft',
                'paid_amount' => 4603.00,
                'chase_on' => '2026-12-16',
                'receipt_sent' => false,
                'late_fee' => 4603.00,
                'money_note' => 'Multi Garage Manager cash 2 · Leo Fernandes Quarryloft · Quarryloft is a automotive row for Quarryloft in Toronto, Canada. The amount on this row is 4603.00 CAD. It belongs on the Money · Quarryloft book and is not reused by another application.'
            ]
        );
        MultiGarageManagerCash::query()->updateOrCreate(
            ['payer_name' => 'Multi Garage Manager cash 3 · Maya Ibarra Quarryloft · Quarryloft'],
            [
                'payer_name' => 'Multi Garage Manager cash 3 · Maya Ibarra Quarryloft · Quarryloft',
                'paid_amount' => 4627.00,
                'chase_on' => '2026-12-17',
                'receipt_sent' => true,
                'late_fee' => 4627.00,
                'money_note' => 'Multi Garage Manager cash 3 · Maya Ibarra Quarryloft · Quarryloft is a automotive row for Quarryloft in Toronto, Canada. The amount on this row is 4627.00 CAD. It belongs on the Money · Quarryloft book and is not reused by another application.'
            ]
        );
        MultiGarageManagerCash::query()->updateOrCreate(
            ['payer_name' => 'Multi Garage Manager cash 4 · Owen Fernandes Quarryloft · Quarryloft'],
            [
                'payer_name' => 'Multi Garage Manager cash 4 · Owen Fernandes Quarryloft · Quarryloft',
                'paid_amount' => 4651.00,
                'chase_on' => '2026-12-18',
                'receipt_sent' => false,
                'late_fee' => 4651.00,
                'money_note' => 'Multi Garage Manager cash 4 · Owen Fernandes Quarryloft · Quarryloft is a automotive row for Quarryloft in Toronto, Canada. The amount on this row is 4651.00 CAD. It belongs on the Money · Quarryloft book and is not reused by another application.'
            ]
        );
        MultiGarageManagerCrew::query()->updateOrCreate(
            ['role_title' => 'Multi Garage Manager crew 1 · Mateo Ibarra Quarryloft · Quarryloft'],
            [
                'role_title' => 'Multi Garage Manager crew 1 · Mateo Ibarra Quarryloft · Quarryloft',
                'review_on' => '2026-12-15',
                'overtime_ok' => true,
                'badge_code' => 'Toronto Badge 1',
                'crew_note' => 'Multi Garage Manager crew 1 · Mateo Ibarra Quarryloft · Quarryloft is a automotive row for Quarryloft in Toronto, Canada. The amount on this row is 4590.00 CAD. It belongs on the Crew · Toronto book and is not reused by another application.',
                'emergency_name' => 'Mateo Ibarra Quarryloft'
            ]
        );
        MultiGarageManagerCrew::query()->updateOrCreate(
            ['role_title' => 'Multi Garage Manager crew 2 · Sofia Fernandes Quarryloft · Quarryloft'],
            [
                'role_title' => 'Multi Garage Manager crew 2 · Sofia Fernandes Quarryloft · Quarryloft',
                'review_on' => '2026-12-16',
                'overtime_ok' => false,
                'badge_code' => 'Toronto Badge 2',
                'crew_note' => 'Multi Garage Manager crew 2 · Sofia Fernandes Quarryloft · Quarryloft is a automotive row for Quarryloft in Toronto, Canada. The amount on this row is 4614.00 CAD. It belongs on the Crew · Toronto book and is not reused by another application.',
                'emergency_name' => 'Sofia Fernandes Quarryloft'
            ]
        );
        MultiGarageManagerCrew::query()->updateOrCreate(
            ['role_title' => 'Multi Garage Manager crew 3 · Camila Ibarra Quarryloft · Quarryloft'],
            [
                'role_title' => 'Multi Garage Manager crew 3 · Camila Ibarra Quarryloft · Quarryloft',
                'review_on' => '2026-12-17',
                'overtime_ok' => true,
                'badge_code' => 'Toronto Badge 3',
                'crew_note' => 'Multi Garage Manager crew 3 · Camila Ibarra Quarryloft · Quarryloft is a automotive row for Quarryloft in Toronto, Canada. The amount on this row is 4638.00 CAD. It belongs on the Crew · Toronto book and is not reused by another application.',
                'emergency_name' => 'Camila Ibarra Quarryloft'
            ]
        );
        MultiGarageManagerCrew::query()->updateOrCreate(
            ['role_title' => 'Multi Garage Manager crew 4 · Andre Fernandes Quarryloft · Quarryloft'],
            [
                'role_title' => 'Multi Garage Manager crew 4 · Andre Fernandes Quarryloft · Quarryloft',
                'review_on' => '2026-12-18',
                'overtime_ok' => false,
                'badge_code' => 'Toronto Badge 4',
                'crew_note' => 'Multi Garage Manager crew 4 · Andre Fernandes Quarryloft · Quarryloft is a automotive row for Quarryloft in Toronto, Canada. The amount on this row is 4662.00 CAD. It belongs on the Crew · Toronto book and is not reused by another application.',
                'emergency_name' => 'Andre Fernandes Quarryloft'
            ]
        );
        MultiGarageManagerSupply::query()->updateOrCreate(
            ['sku_code' => 'Multi Garage Manager supply 1 · Lucia Ibarra Quarryloft · Quarryloft'],
            [
                'sku_code' => 'Multi Garage Manager supply 1 · Lucia Ibarra Quarryloft · Quarryloft',
                'pack_qty' => 25,
                'last_cost' => 4601.00,
                'contact_name' => 'Lucia Ibarra Quarryloft',
                'warehouse_name' => 'Lucia Ibarra Quarryloft',
                'tax_number' => 'Toronto Tax number 1'
            ]
        );
        MultiGarageManagerSupply::query()->updateOrCreate(
            ['sku_code' => 'Multi Garage Manager supply 2 · Diego Fernandes Quarryloft · Quarryloft'],
            [
                'sku_code' => 'Multi Garage Manager supply 2 · Diego Fernandes Quarryloft · Quarryloft',
                'pack_qty' => 30,
                'last_cost' => 4625.00,
                'contact_name' => 'Diego Fernandes Quarryloft',
                'warehouse_name' => 'Diego Fernandes Quarryloft',
                'tax_number' => 'Toronto Tax number 2'
            ]
        );
        MultiGarageManagerSupply::query()->updateOrCreate(
            ['sku_code' => 'Multi Garage Manager supply 3 · Valentina Ibarra Quarryloft · Quarryloft'],
            [
                'sku_code' => 'Multi Garage Manager supply 3 · Valentina Ibarra Quarryloft · Quarryloft',
                'pack_qty' => 35,
                'last_cost' => 4649.00,
                'contact_name' => 'Valentina Ibarra Quarryloft',
                'warehouse_name' => 'Valentina Ibarra Quarryloft',
                'tax_number' => 'Toronto Tax number 3'
            ]
        );
        MultiGarageManagerSupply::query()->updateOrCreate(
            ['sku_code' => 'Multi Garage Manager supply 4 · Noah Fernandes Quarryloft · Quarryloft'],
            [
                'sku_code' => 'Multi Garage Manager supply 4 · Noah Fernandes Quarryloft · Quarryloft',
                'pack_qty' => 40,
                'last_cost' => 4673.00,
                'contact_name' => 'Noah Fernandes Quarryloft',
                'warehouse_name' => 'Noah Fernandes Quarryloft',
                'tax_number' => 'Toronto Tax number 4'
            ]
        );
        MultiGarageManagerDiary::query()->updateOrCreate(
            ['owner_name' => 'Multi Garage Manager diary 1 · Isabella Ibarra Quarryloft · Quarryloft'],
            [
                'owner_name' => 'Multi Garage Manager diary 1 · Isabella Ibarra Quarryloft · Quarryloft',
                'follow_up_on' => '2026-12-15',
                'witness_name' => 'Isabella Ibarra Quarryloft',
                'minutes_spent' => 25,
                'public_flag' => true,
                'happened_at' => '2026-12-15 08:15:00'
            ]
        );
        MultiGarageManagerDiary::query()->updateOrCreate(
            ['owner_name' => 'Multi Garage Manager diary 2 · Leo Fernandes Quarryloft · Quarryloft'],
            [
                'owner_name' => 'Multi Garage Manager diary 2 · Leo Fernandes Quarryloft · Quarryloft',
                'follow_up_on' => '2026-12-16',
                'witness_name' => 'Leo Fernandes Quarryloft',
                'minutes_spent' => 30,
                'public_flag' => false,
                'happened_at' => '2026-12-16 09:15:00'
            ]
        );
        MultiGarageManagerDiary::query()->updateOrCreate(
            ['owner_name' => 'Multi Garage Manager diary 3 · Maya Ibarra Quarryloft · Quarryloft'],
            [
                'owner_name' => 'Multi Garage Manager diary 3 · Maya Ibarra Quarryloft · Quarryloft',
                'follow_up_on' => '2026-12-17',
                'witness_name' => 'Maya Ibarra Quarryloft',
                'minutes_spent' => 35,
                'public_flag' => true,
                'happened_at' => '2026-12-17 10:15:00'
            ]
        );
        MultiGarageManagerDiary::query()->updateOrCreate(
            ['owner_name' => 'Multi Garage Manager diary 4 · Owen Fernandes Quarryloft · Quarryloft'],
            [
                'owner_name' => 'Multi Garage Manager diary 4 · Owen Fernandes Quarryloft · Quarryloft',
                'follow_up_on' => '2026-12-18',
                'witness_name' => 'Owen Fernandes Quarryloft',
                'minutes_spent' => 40,
                'public_flag' => false,
                'happened_at' => '2026-12-18 11:15:00'
            ]
        );
        
        \App\Models\Post::query()->updateOrCreate(
            ['slug' => 'multi-garage-manager-open'],
            [
                'title' => 'How Quarryloft opens Multi Garage Manager',
                'excerpt' => 'Quarryloft\'s Multi Garage Manager is the automotive record: a customer, a job, a price, and the person who did the work.',
                'body' => 'Quarryloft in Toronto runs Multi Garage Manager from the six books in the admin. Each book has its own columns and its own sample rows.',
                'is_published' => true,
                'published_at' => now(),
            ]
        );
        \App\Models\KnowledgeArticle::query()->updateOrCreate(
            ['slug' => 'multi-garage-manager-monday'],
            [
                'title' => 'Multi Garage Manager Monday checklist',
                'category' => 'automotive',
                'body' => 'Open Multi Garage Manager, then Money · Quarryloft, then Diary · Quarryloft. Close the day when the diary row matches the money row.',
                'is_published' => true,
            ]
        );
    }
}
