<?php

namespace Database\Seeders;

use App\Models\Appointment;
use App\Models\Customer;
use App\Models\Invoice;
use App\Models\KnowledgeArticle;
use App\Models\Payment;
use App\Models\Post;
use App\Models\Product;
use App\Models\Project;
use App\Models\Setting;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Spatie\Permission\Models\Role;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        foreach (['admin', 'manager', 'staff'] as $role) {
            Role::findOrCreate($role);
        }

        $admin = User::query()->updateOrCreate(
            ['email' => 'admin@example.com'],
            [
                'name' => 'Admin',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'phone' => '(312) 555-0192',
            ]
        );
        $admin->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@veilstrip.example'],
            [
                'name' => 'Sofia Reyes',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '(312) 555-0192',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'field@veilstrip.example'],
            [
                'name' => 'Marcus Hale',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '(312) 555-0192',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Veilstrip Abatement',
            'company_phone' => '(312) 555-0192',
            'company_email' => 'hello@veilstrip.example',
            'whatsapp' => '13125550192',
            'service_area' => 'Chicago, Evanston, Oak Park, Naperville & Chicagoland',
            'tax_rate' => '10.25',
        ];
        foreach ($settings as $key => $value) {
            Setting::setValue($key, $value);
        }

        $products = [
            ['name' => 'Tyvek Coverall (XL)', 'sku' => 'ABA-TYV-XL', 'category' => 'ppe', 'unit_cost' => 6, 'unit_price' => 14, 'stock_qty' => 200],
            ['name' => 'Respirator Cartridge Pair', 'sku' => 'ABA-RESP-P', 'category' => 'ppe', 'unit_cost' => 9, 'unit_price' => 22, 'stock_qty' => 120],
            ['name' => 'Asbestos Waste Bag (pack)', 'sku' => 'ABA-BAG-50', 'category' => 'waste', 'unit_cost' => 28, 'unit_price' => 65, 'stock_qty' => 40],
            ['name' => 'Negative Air Filter', 'sku' => 'ABA-NAF-1', 'category' => 'air', 'unit_cost' => 55, 'unit_price' => 120, 'stock_qty' => 24],
            ['name' => 'Lead Wipe Kit', 'sku' => 'ABA-LEAD-WK', 'category' => 'sampling', 'unit_cost' => 18, 'unit_price' => 42, 'stock_qty' => 50],
            ['name' => 'Encapsulant 5gal', 'sku' => 'ABA-ENC-5', 'category' => 'materials', 'unit_cost' => 85, 'unit_price' => 175, 'stock_qty' => 16],
            ['name' => 'Abatement Labor Hour', 'sku' => 'SVC-ABA-HR', 'category' => 'service', 'unit_cost' => 65, 'unit_price' => 115, 'stock_qty' => 999],
            ['name' => 'Glove-Bag Kit', 'sku' => 'ABA-GB-KIT', 'category' => 'tools', 'unit_cost' => 40, 'unit_price' => 95, 'stock_qty' => 30],
        ];
        foreach ($products as $product) {
            Product::query()->updateOrCreate(['sku' => $product['sku']], $product + ['unit' => 'each', 'is_active' => true]);
        }

        $customers = collect([
            ['name' => 'Dana Ortiz', 'email' => 'dana@rivernorthgc.example', 'phone' => '(312) 555-4401', 'company' => 'River North GC', 'city' => 'Chicago', 'state' => 'IL', 'zip' => '60654', 'address' => '400 N Wells St'],
            ['name' => 'Sam Okonkwo', 'email' => 'sam@evanstonhousing.example', 'phone' => '(847) 555-4410', 'company' => 'Evanston Housing Auth', 'city' => 'Evanston', 'state' => 'IL', 'zip' => '60201', 'address' => '1600 Ridge Ave'],
            ['name' => 'Helen Park', 'email' => 'helen@oakparkschools.example', 'phone' => '(708) 555-4499', 'company' => 'Oak Park Schools', 'city' => 'Oak Park', 'state' => 'IL', 'zip' => '60302', 'address' => '970 Madison St'],
            ['name' => 'Theo Brandt', 'email' => 'theo.brandt@example.com', 'phone' => '(630) 555-4488', 'company' => null, 'city' => 'Naperville', 'state' => 'IL', 'zip' => '60540', 'address' => '200 E 5th Ave'],
            ['name' => 'Riley Chen', 'email' => 'riley@midwestmgt.example', 'phone' => '(312) 555-4477', 'company' => 'Midwest Property Mgmt', 'city' => 'Chicago', 'state' => 'IL', 'zip' => '60622', 'address' => '1600 N Milwaukee Ave'],
        ])->map(fn ($c) => Customer::query()->updateOrCreate(['email' => $c['email']], $c));

        $projects = [
            ['customer' => 0, 'title' => 'Office floor tile ACM — Wells', 'service_type' => 'tile', 'status' => 'scheduled', 'sq_ft' => 12000, 'quoted_amount' => 24800],
            ['customer' => 1, 'title' => 'Housing TSI pipe strip', 'service_type' => 'pipe', 'status' => 'in_progress', 'sq_ft' => 800, 'quoted_amount' => 18600],
            ['customer' => 2, 'title' => 'School window lead abate', 'service_type' => 'lead', 'status' => 'quoted', 'sq_ft' => 64, 'quoted_amount' => 9200],
            ['customer' => 3, 'title' => 'Home popcorn encapsulate', 'service_type' => 'encap', 'status' => 'completed', 'sq_ft' => 1800, 'quoted_amount' => 3400, 'final_amount' => 3300],
            ['customer' => 4, 'title' => 'Multi-unit clearance support', 'service_type' => 'clearance', 'status' => 'invoiced', 'sq_ft' => 22000, 'quoted_amount' => 5600, 'final_amount' => 5600],
        ];

        $projectModels = [];
        foreach ($projects as $i => $p) {
            $customer = $customers[$p['customer']];
            $projectModels[] = Project::query()->updateOrCreate(
                ['job_number' => 'JOB-26'.str_pad((string) ($i + 1), 3, '0', STR_PAD_LEFT)],
                [
                    'customer_id' => $customer->id,
                    'title' => $p['title'],
                    'service_type' => $p['service_type'],
                    'status' => $p['status'],
                    'sq_ft' => $p['sq_ft'],
                    'quoted_amount' => $p['quoted_amount'],
                    'final_amount' => $p['final_amount'] ?? null,
                    'start_date' => now()->subDays(10 - $i)->toDateString(),
                    'site_address' => trim(($customer->address ?? '').', '.$customer->city.', '.$customer->state),
                    'notes' => 'Seeded demo job for Veilstrip ERP.',
                ]
            );
        }

        foreach ([0, 1, 3, 4] as $idx) {
            $project = $projectModels[$idx];
            $invoice = Invoice::query()->updateOrCreate(
                ['invoice_number' => 'INV-26'.str_pad((string) ($idx + 1), 3, '0', STR_PAD_LEFT)],
                [
                    'customer_id' => $project->customer_id,
                    'project_id' => $project->id,
                    'issue_date' => now()->subDays(8 - $idx)->toDateString(),
                    'due_date' => now()->addDays(14)->toDateString(),
                    'subtotal' => $project->final_amount ?? $project->quoted_amount,
                    'tax' => round(($project->final_amount ?? $project->quoted_amount) * (10.25/100), 2),
                    'total' => round(($project->final_amount ?? $project->quoted_amount) * (1+10.25/100), 2),
                    'amount_paid' => in_array($project->status, ['completed', 'invoiced'], true) ? round(($project->final_amount ?? $project->quoted_amount) * (1+10.25/100), 2) : 0,
                    'status' => in_array($project->status, ['completed', 'invoiced'], true) ? 'paid' : 'sent',
                ]
            );

            if ($invoice->status === 'paid') {
                Payment::query()->updateOrCreate(
                    ['reference' => 'PMT-'.$invoice->invoice_number],
                    [
                        'invoice_id' => $invoice->id,
                        'amount' => $invoice->total,
                        'paid_at' => now()->subDays(3)->toDateString(),
                        'method' => 'card',
                        'notes' => 'Demo payment',
                    ]
                );
            }
        }

        Appointment::query()->updateOrCreate(
            ['title' => 'Containment set — River North'],
            [
                'customer_id' => $customers[0]->id,
                'project_id' => $projectModels[0]->id,
                'type' => 'containment',
                'starts_at' => now()->addDays(1)->setTime(7, 0),
                'ends_at' => now()->addDays(1)->setTime(11, 0),
                'status' => 'scheduled',
                'location' => $customers[0]->address,
            ]
        );
        Appointment::query()->updateOrCreate(
            ['title' => 'Pipe strip — Evanston'],
            [
                'customer_id' => $customers[1]->id,
                'project_id' => $projectModels[1]->id,
                'type' => 'abatement',
                'starts_at' => now()->addDays(2)->setTime(6, 0),
                'ends_at' => now()->addDays(2)->setTime(15, 0),
                'status' => 'confirmed',
                'location' => $customers[1]->address,
            ]
        );

        $posts = [
            [
                'title' => 'Containment Is the Job',
                'excerpt' => 'Negative air before the first cut.',
                'cover' => 'https://images.unsplash.com/photo-1581092918056-0c4c3fae4e1f?auto=format&fit=crop&w=1200&q=80',
                'body' => "Veilstrip logs barrier photos and filter changes so reopen is not a debate.",
            ],
            [
                'title' => 'Lead Work Needs a Wipe Plan',
                'excerpt' => 'Clearance windows beat guesswork.',
                'cover' => 'https://images.unsplash.com/photo-1581092160562-40aa08e78837?auto=format&fit=crop&w=1200&q=80',
                'body' => "We schedule HEPA and wipe steps before painters arrive.",
            ],
            [
                'title' => 'What Owners See in Our Job File',
                'excerpt' => 'Manifests and photos in one place.',
                'cover' => 'https://images.unsplash.com/photo-1504328345606-18bbc8c9d7d1?auto=format&fit=crop&w=1200&q=80',
                'body' => "ERP records keep waste and clearance notes attached to the address.",
            ],
        ];
        foreach ($posts as $post) {
            Post::query()->updateOrCreate(
                ['slug' => Str::slug($post['title'])],
                [
                    'title' => $post['title'],
                    'excerpt' => $post['excerpt'],
                    'body' => $post['body'],
                    'cover_image' => $post['cover'],
                    'is_published' => true,
                    'published_at' => now()->subDays(random_int(2, 20)),
                ]
            );
        }

        $articles = [
            ['category' => 'issues', 'title' => 'Negative air alarm during shift', 'body' => "1. Stop disturbance.
2. Check poly seals and filter.
3. Restore pressure.
4. Log the event on the job."],
            ['category' => 'issues', 'title' => 'Clearance delayed after abatement', 'body' => "Confirm third-party schedule, leave area sealed, notify GC of reopen window."],
            ['category' => 'guides', 'title' => 'Owner prep for abatement week', 'body' => "1. Clear work zone.
2. Confirm pets and HVAC isolation.
3. Share survey pages.
4. Plan alternate access."],
            ['category' => 'guides', 'title' => 'From survey to reopen', 'body' => "Review survey.
Contain.
Remove.
Clean.
Clearance.
Invoice."],
            ['category' => 'admin', 'title' => 'Admin ERP quick start', 'body' => "Login at /admin with admin@example.com / password.
1. Add clients.
2. Create an abatement job.
3. Schedule containment.
4. Track PPE and waste kits.
5. Invoice and record payments.
6. Use AI Studio.
7. Update Settings."],
            ['category' => 'admin', 'title' => 'Roles: Admin, Manager, Staff', 'body' => "Admin: full ERP + settings + users.
Manager: jobs, inventory, invoices, scheduling.
Staff: field notes and appointment updates."],
            ['category' => 'troubleshoot', 'title' => 'Inventory shows zero coveralls', 'body' => "Return kits on completed jobs. Adjust after count. Check open containments holding stock."],
            ['category' => 'troubleshoot', 'title' => 'Chatbot giving demo answers only', 'body' => "Demo mode is expected without API keys. Add OPENAI_API_KEY or GEMINI_API_KEY to .env, then clear config cache."],
        ];
        foreach ($articles as $article) {
            KnowledgeArticle::query()->updateOrCreate(
                ['slug' => Str::slug($article['title'])],
                [
                    'title' => $article['title'],
                    'category' => $article['category'],
                    'body' => $article['body'],
                    'is_published' => true,
                ]
            );
        }

        $this->call(BusinessOpsSeeder::class);
    }
}
