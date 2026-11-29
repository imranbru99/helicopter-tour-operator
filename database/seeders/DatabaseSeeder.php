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
                'phone' => '(702) 555-1405',
            ]
        );
        $admin->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@rotorvistaheli.example'],
            [
                'name' => 'Sofia Reyes',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '(702) 555-1405',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'desk@rotorvistaheli.example'],
            [
                'name' => 'Marcus Hale',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '(702) 555-1405',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Rotorvista Helicopter Tours',
            'company_phone' => '(702) 555-1405',
            'company_email' => 'hello@rotorvistaheli.example',
            'whatsapp' => '17025551405',
            'service_area' => 'Las Vegas, Grand Canyon helicopter travelers & Southern Nevada aerial groups',
            'tax_rate' => '8.375',
        ];
        foreach ($settings as $key => $value) {
            Setting::setValue($key, $value);
        }

        $products = [
            ['name' => 'Helicopter Tour Brief', 'sku' => 'RV-BRIEF', 'category' => 'service', 'unit_cost' => 70, 'unit_price' => 220, 'stock_qty' => 999],
            ['name' => 'Pad Desk', 'sku' => 'RV-PAD', 'category' => 'service', 'unit_cost' => 160, 'unit_price' => 890, 'stock_qty' => 999],
            ['name' => 'Canyon Stack', 'sku' => 'RV-CANYON', 'category' => 'service', 'unit_cost' => 210, 'unit_price' => 1280, 'stock_qty' => 999],
            ['name' => 'Flight Itinerary', 'sku' => 'RV-PLAN', 'category' => 'service', 'unit_cost' => 55, 'unit_price' => 175, 'stock_qty' => 999],
            ['name' => 'Heli-Kit Routing', 'sku' => 'RV-KIT', 'category' => 'service', 'unit_cost' => 35, 'unit_price' => 95, 'stock_qty' => 999],
            ['name' => 'Headset Credit Pack', 'sku' => 'RV-HEAD', 'category' => 'supplies', 'unit_cost' => 40, 'unit_price' => 0, 'stock_qty' => 36],
            ['name' => 'Travel Insurance Desk Fee', 'sku' => 'RV-INS', 'category' => 'service', 'unit_cost' => 32, 'unit_price' => 145, 'stock_qty' => 999],
            ['name' => 'Flight-Week Support Day', 'sku' => 'RV-SUP', 'category' => 'service', 'unit_cost' => 28, 'unit_price' => 120, 'stock_qty' => 999],
        ];
        foreach ($products as $product) {
            Product::query()->updateOrCreate(['sku' => $product['sku']], $product + ['unit' => 'each', 'is_active' => true]);
        }

        $customers = collect([
            ['name' => 'Maya Ortiz', 'email' => 'maya@example.com', 'phone' => '(702) 555-3401', 'company' => null, 'city' => 'Las Vegas', 'state' => 'NV', 'zip' => '89169', 'address' => '3720 Howard Hughes Pkwy'],
            ['name' => 'Jonah Blake', 'email' => 'jonah@canyonaerial.example', 'phone' => '(702) 555-3410', 'company' => 'Canyon Aerial Club', 'city' => 'Henderson', 'state' => 'NV', 'zip' => '89012', 'address' => '200 S Water St'],
            ['name' => 'Priya Singh', 'email' => 'ops@stripflight.example', 'phone' => '(702) 555-3499', 'company' => 'Strip Flight Net', 'city' => 'Las Vegas', 'state' => 'NV', 'zip' => '89109', 'address' => '3790 Las Vegas Blvd S'],
            ['name' => 'Eli Navarro', 'email' => 'eli.navarro@example.com', 'phone' => '(702) 555-3188', 'company' => null, 'city' => 'Las Vegas', 'state' => 'NV', 'zip' => '89101', 'address' => '300 Stewart Ave'],
            ['name' => 'Grace Kim', 'email' => 'grace@rotorvoyage.example', 'phone' => '(928) 555-3177', 'company' => 'Rotor Voyage League', 'city' => 'Kingman', 'state' => 'AZ', 'zip' => '86401', 'address' => '401 Beale St'],
        ])->map(fn ($c) => Customer::query()->updateOrCreate(['email' => $c['email']], $c));

        $projects = [
            ['customer' => 0, 'title' => 'Brief - Ortiz', 'service_type' => 'brief', 'status' => 'scheduled', 'sq_ft' => 45, 'quoted_amount' => 220],
            ['customer' => 1, 'title' => 'Pad - Canyon Aerial', 'service_type' => 'pad', 'status' => 'in_progress', 'sq_ft' => 90, 'quoted_amount' => 890],
            ['customer' => 2, 'title' => 'Itinerary - Strip Flight', 'service_type' => 'itinerary', 'status' => 'quoted', 'sq_ft' => 60, 'quoted_amount' => 175],
            ['customer' => 3, 'title' => 'Canyon - Navarro', 'service_type' => 'canyon', 'status' => 'completed', 'sq_ft' => 120, 'quoted_amount' => 1280, 'final_amount' => 1280],
            ['customer' => 4, 'title' => 'Heli kit - Rotor Voyage', 'service_type' => 'kit', 'status' => 'invoiced', 'sq_ft' => 30, 'quoted_amount' => 95, 'final_amount' => 95],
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
                    'notes' => 'Seeded demo job for Rotorvista ERP.',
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
                    'tax' => round(($project->final_amount ?? $project->quoted_amount) * (8.375/100), 2),
                    'total' => round(($project->final_amount ?? $project->quoted_amount) * (1+8.375/100), 2),
                    'amount_paid' => in_array($project->status, ['completed', 'invoiced'], true) ? round(($project->final_amount ?? $project->quoted_amount) * (1+8.375/100), 2) : 0,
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
            ['title' => 'Brief - Ortiz'],
            [
                'customer_id' => $customers[0]->id,
                'project_id' => $projectModels[0]->id,
                'type' => 'brief',
                'starts_at' => now()->addDays(1)->setTime(9, 0),
                'ends_at' => now()->addDays(1)->setTime(10, 0),
                'status' => 'scheduled',
                'location' => $customers[0]->address,
            ]
        );
        Appointment::query()->updateOrCreate(
            ['title' => 'Pad - Canyon Aerial'],
            [
                'customer_id' => $customers[1]->id,
                'project_id' => $projectModels[1]->id,
                'type' => 'pad',
                'starts_at' => now()->addDays(2)->setTime(13, 0),
                'ends_at' => now()->addDays(2)->setTime(14, 0),
                'status' => 'confirmed',
                'location' => $customers[1]->address,
            ]
        );

        $posts = [
            [
                'title' => 'Why Heli Briefs Need Pad Windows on Day One',
                'excerpt' => 'A vague route list creates remakes.',
                'cover' => 'https://images.unsplash.com/photo-1569629743817-70ad039b0d0a?auto=format&fit=crop&w=1200&q=80',
                'body' => "Rotorvista keeps weight notes and pad holds on one Las Vegas board.",
            ],
            [
                'title' => 'Flight Itineraries Fail Without Transfer Buffer Times',
                'excerpt' => 'A canyon name alone is not a flight plan.',
                'cover' => 'https://images.unsplash.com/photo-1537462715879-360eeb61a0ad?auto=format&fit=crop&w=1200&q=80',
                'body' => "Itinerary jobs attach photo windows before landing legs.",
            ],
            [
                'title' => 'Heli Kits Need Hand-Off Calendars',
                'excerpt' => 'Group chats lose headset counts.',
                'cover' => 'https://images.unsplash.com/photo-1518834107812-67b0b7c58434?auto=format&fit=crop&w=1200&q=80',
                'body' => "Kit jobs publish pickup windows per flight day.",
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
            ['category' => 'issues', 'title' => 'Weather hold scrubbed after guests arrived', 'body' => "Open the canyon stack, rebook the next pad window, then notify pilots."],
            ['category' => 'issues', 'title' => 'Weight note missing mid-planning', 'body' => "Pull the pad desk, republish FBO contacts, then update call times."],
            ['category' => 'guides', 'title' => 'First helicopter tour brief checklist', 'body' => "1. List dates and party size.
2. Note route style.
3. Share canyon priorities.
4. Flag flight budget band."],
            ['category' => 'guides', 'title' => 'From brief to rotor lift', 'body' => "Brief.
Pad desk.
Canyon stack.
Flight itinerary.
Heli kit.
Flight-week support.
Invoice close."],
            ['category' => 'admin', 'title' => 'Admin ERP quick start', 'body' => "Login at /admin with admin@example.com / password.
1. Add guests.
2. Create helicopter flights.
3. Schedule briefs.
4. Track headset packs.
5. Invoice and record payments.
6. Use AI Studio.
7. Update Settings."],
            ['category' => 'admin', 'title' => 'Roles: Admin, Manager, Staff', 'body' => "Admin: full ERP + settings + users.
Manager: flights, inventory, invoices, scheduling.
Staff: booking status and guest updates."],
            ['category' => 'troubleshoot', 'title' => 'Headset inventory shows zero mid-season', 'body' => "Reconcile issued packs against open flights, restock, and pause add-ons until counts match."],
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
    }
}
