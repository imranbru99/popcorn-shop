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
                'phone' => '(512) 555-0212',
            ]
        );
        $admin->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@kernelcrest.example'],
            [
                'name' => 'Sofia Reyes',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '(512) 555-0212',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'kitchen@kernelcrest.example'],
            [
                'name' => 'Marcus Hale',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '(512) 555-0212',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Kernelcrest Popcorn Co',
            'company_phone' => '(512) 555-0212',
            'company_email' => 'hello@kernelcrest.example',
            'whatsapp' => '15125550212',
            'service_area' => 'Austin, Round Rock, Cedar Park & Hill Country venues',
            'tax_rate' => '8.25',
        ];
        foreach ($settings as $key => $value) {
            Setting::setValue($key, $value);
        }

        $products = [
            ['name' => 'Butter Kettle Batch (lb)', 'sku' => 'PC-BUT-LB', 'category' => 'retail', 'unit_cost' => 1.2, 'unit_price' => 6.5, 'stock_qty' => 200],
            ['name' => 'Chile Lime Batch (lb)', 'sku' => 'PC-CHL-LB', 'category' => 'retail', 'unit_cost' => 1.4, 'unit_price' => 7.5, 'stock_qty' => 160],
            ['name' => 'Caramel Crunch Tin', 'sku' => 'PC-CAR-TIN', 'category' => 'gifts', 'unit_cost' => 4.5, 'unit_price' => 18, 'stock_qty' => 90],
            ['name' => 'Corporate Gift Tin', 'sku' => 'PC-GFT-TIN', 'category' => 'gifts', 'unit_cost' => 5.2, 'unit_price' => 24, 'stock_qty' => 70],
            ['name' => 'Wholesale Bag 5lb', 'sku' => 'PC-WS-5', 'category' => 'wholesale', 'unit_cost' => 8, 'unit_price' => 28, 'stock_qty' => 50],
            ['name' => 'Event Cart Day', 'sku' => 'PC-CART-1', 'category' => 'service', 'unit_cost' => 120, 'unit_price' => 450, 'stock_qty' => 999],
            ['name' => 'Flavor R&D Sample Pack', 'sku' => 'PC-RD-1', 'category' => 'service', 'unit_cost' => 15, 'unit_price' => 55, 'stock_qty' => 999],
            ['name' => 'Tin Lid Pack (50)', 'sku' => 'PC-LID-50', 'category' => 'supplies', 'unit_cost' => 12, 'unit_price' => 0, 'stock_qty' => 40],
        ];
        foreach ($products as $product) {
            Product::query()->updateOrCreate(['sku' => $product['sku']], $product + ['unit' => 'each', 'is_active' => true]);
        }

        $customers = collect([
            ['name' => 'Maya Ortiz', 'email' => 'maya@example.com', 'phone' => '(512) 555-3301', 'company' => null, 'city' => 'Austin', 'state' => 'TX', 'zip' => '78702', 'address' => '1100 E 5th St'],
            ['name' => 'Jonah Blake', 'email' => 'ops@sxswvenues.example', 'phone' => '(512) 555-3310', 'company' => 'Eastside Venues', 'city' => 'Austin', 'state' => 'TX', 'zip' => '78701', 'address' => '200 Congress Ave'],
            ['name' => 'Priya Singh', 'email' => 'priya@hillcountryfilms.example', 'phone' => '(512) 555-3399', 'company' => 'Hill Country Films', 'city' => 'Austin', 'state' => 'TX', 'zip' => '78704', 'address' => '1600 S Lamar'],
            ['name' => 'Eli Navarro', 'email' => 'eli.navarro@example.com', 'phone' => '(512) 555-3188', 'company' => null, 'city' => 'Round Rock', 'state' => 'TX', 'zip' => '78664', 'address' => '300 E Main'],
            ['name' => 'Grace Kim', 'email' => 'grace@cedarparkevents.example', 'phone' => '(512) 555-3177', 'company' => 'Cedar Park Events', 'city' => 'Cedar Park', 'state' => 'TX', 'zip' => '78613', 'address' => '450 Cypress Creek'],
        ])->map(fn ($c) => Customer::query()->updateOrCreate(['email' => $c['email']], $c));

        $projects = [
            ['customer' => 0, 'title' => 'Wedding tin flight — butter + caramel', 'service_type' => 'catering', 'status' => 'scheduled', 'sq_ft' => 40, 'quoted_amount' => 820],
            ['customer' => 1, 'title' => 'Venue wholesale restock — 5lb bags', 'service_type' => 'wholesale', 'status' => 'in_progress', 'sq_ft' => 80, 'quoted_amount' => 1120],
            ['customer' => 2, 'title' => 'Film set cart — night shoot', 'service_type' => 'event', 'status' => 'quoted', 'sq_ft' => 1, 'quoted_amount' => 650],
            ['customer' => 3, 'title' => 'Corporate holiday gift tins', 'service_type' => 'gifts', 'status' => 'completed', 'sq_ft' => 120, 'quoted_amount' => 2880, 'final_amount' => 2750],
            ['customer' => 4, 'title' => 'Chile lime R&D for summer board', 'service_type' => 'rd', 'status' => 'invoiced', 'sq_ft' => 10, 'quoted_amount' => 220, 'final_amount' => 210],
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
                    'notes' => 'Seeded demo job for Kernelcrest ERP.',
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
                    'tax' => round(($project->final_amount ?? $project->quoted_amount) * (8.25/100), 2),
                    'total' => round(($project->final_amount ?? $project->quoted_amount) * (1+8.25/100), 2),
                    'amount_paid' => in_array($project->status, ['completed', 'invoiced'], true) ? round(($project->final_amount ?? $project->quoted_amount) * (1+8.25/100), 2) : 0,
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
            ['title' => 'Tin drop — Ortiz wedding'],
            [
                'customer_id' => $customers[0]->id,
                'project_id' => $projectModels[0]->id,
                'type' => 'delivery',
                'starts_at' => now()->addDays(1)->setTime(14, 0),
                'ends_at' => now()->addDays(1)->setTime(15, 0),
                'status' => 'scheduled',
                'location' => $customers[0]->address,
            ]
        );
        Appointment::query()->updateOrCreate(
            ['title' => 'Cart setup — Eastside Venues'],
            [
                'customer_id' => $customers[1]->id,
                'project_id' => $projectModels[1]->id,
                'type' => 'event',
                'starts_at' => now()->addDays(2)->setTime(16, 0),
                'ends_at' => now()->addDays(2)->setTime(18, 0),
                'status' => 'confirmed',
                'location' => $customers[1]->address,
            ]
        );

        $posts = [
            [
                'title' => 'How We Keep Kettle Batches Crunchy for Catering',
                'excerpt' => 'Moisture control matters more than fancy toppings.',
                'cover' => 'https://images.unsplash.com/photo-1578849278619-e73505e9610f?auto=format&fit=crop&w=1200&q=80',
                'body' => "Kernelcrest logs pop time, cool racks, and tin seal windows so catering crunch survives the drive.",
            ],
            [
                'title' => 'Wholesale Bags vs Scoop Retail Inventory',
                'excerpt' => 'One kernel stock, two channels — without overselling.',
                'cover' => 'https://images.unsplash.com/photo-1585435557343-3b092031a831?auto=format&fit=crop&w=1200&q=80',
                'body' => "Wholesale holds and scoop trays share ERP counts so cafes and walk-ins stay honest.",
            ],
            [
                'title' => 'Building a Corporate Gift Tin Program',
                'excerpt' => 'Artwork, allergens, and ship dates before the kettle runs.',
                'cover' => 'https://images.unsplash.com/photo-1505686994434-e3cc5abf1330?auto=format&fit=crop&w=1200&q=80',
                'body' => "Gift programs fail when labels lag production — we lock tin specs before the first batch.",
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
            ['category' => 'issues', 'title' => 'Caramel tin arrived soft', 'body' => "1. Check seal time vs humidity.
2. Offer remake tin.
3. Log cool-rack duration.
4. Adjust next catering pack window."],
            ['category' => 'issues', 'title' => 'Wholesale bag short on chile lime', 'body' => "Pause partner holds, recount stock, reprioritize R&D vs retail, and notify buyer of ETA."],
            ['category' => 'guides', 'title' => 'Event cart prep checklist', 'body' => "1. Confirm power.
2. Stage flavor bins.
3. Pack lids and scoops.
4. Load waiver and cash drawer notes."],
            ['category' => 'guides', 'title' => 'From order to sealed tin', 'body' => "Quote.
Deposit.
Pop.
Cool.
Pack.
Label.
Deliver.
Invoice."],
            ['category' => 'admin', 'title' => 'Admin ERP quick start', 'body' => "Login at /admin with admin@example.com / password.
1. Add customers.
2. Create an order/batch.
3. Schedule delivery or cart.
4. Track tin inventory.
5. Invoice and record payments.
6. Use AI Studio.
7. Update Settings."],
            ['category' => 'admin', 'title' => 'Roles: Admin, Manager, Staff', 'body' => "Admin: full ERP + settings + users.
Manager: orders, inventory, invoices, scheduling.
Staff: kitchen and delivery updates."],
            ['category' => 'troubleshoot', 'title' => 'Tin SKU shows available but shelves empty', 'body' => "Return unused catering holds. Adjust stock after count. Check open gift programs."],
            ['category' => 'troubleshoot', 'title' => 'Chatbot giving demo answers only', 'body' => "Add OPENAI_API_KEY or GEMINI_API_KEY to .env, then clear config cache."],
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
