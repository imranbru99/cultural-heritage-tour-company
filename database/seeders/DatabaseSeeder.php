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
                'phone' => '(617) 555-0914',
            ]
        );
        $admin->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@archivaneheritage.example'],
            [
                'name' => 'Sofia Reyes',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '(617) 555-0914',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'ops@archivaneheritage.example'],
            [
                'name' => 'Marcus Hale',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '(617) 555-0914',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Archivane Heritage Tours',
            'company_phone' => '(617) 555-0914',
            'company_email' => 'hello@archivaneheritage.example',
            'whatsapp' => '16175550914',
            'service_area' => 'Boston, Cambridge, Providence & New England heritage corridors',
            'tax_rate' => '6.25',
        ];
        foreach ($settings as $key => $value) {
            Setting::setValue($key, $value);
        }

        $products = [
            ['name' => 'Historic District Walking Seat', 'sku' => 'AH-WALK', 'category' => 'service', 'unit_cost' => 45, 'unit_price' => 145, 'stock_qty' => 999],
            ['name' => 'Museum Curator Morning Seat', 'sku' => 'AH-MUS', 'category' => 'service', 'unit_cost' => 85, 'unit_price' => 280, 'stock_qty' => 999],
            ['name' => 'Architectural Heritage Day Seat', 'sku' => 'AH-ARCH', 'category' => 'service', 'unit_cost' => 95, 'unit_price' => 320, 'stock_qty' => 999],
            ['name' => 'University Archive Visit Seat', 'sku' => 'AH-ARCHV', 'category' => 'service', 'unit_cost' => 120, 'unit_price' => 420, 'stock_qty' => 999],
            ['name' => 'Culinary Heritage Evening Seat', 'sku' => 'AH-CULI', 'category' => 'service', 'unit_cost' => 75, 'unit_price' => 240, 'stock_qty' => 999],
            ['name' => 'Private Scholarly Day', 'sku' => 'AH-SCHOL', 'category' => 'service', 'unit_cost' => 450, 'unit_price' => 1600, 'stock_qty' => 999],
            ['name' => 'Audio Guide Kit', 'sku' => 'AH-AUDIO', 'category' => 'equipment', 'unit_cost' => 12, 'unit_price' => 35, 'stock_qty' => 80],
            ['name' => 'Context Packet Bundle', 'sku' => 'AH-PACK', 'category' => 'supplies', 'unit_cost' => 8, 'unit_price' => 0, 'stock_qty' => 200],
        ];
        foreach ($products as $product) {
            Product::query()->updateOrCreate(['sku' => $product['sku']], $product + ['unit' => 'each', 'is_active' => true]);
        }

        $customers = collect([
            ['name' => 'Julia Hart', 'email' => 'julia@example.com', 'phone' => '(617) 555-7401', 'company' => null, 'city' => 'Boston', 'state' => 'MA', 'zip' => '02114', 'address' => '100 Cambridge St'],
            ['name' => 'Derek Shaw', 'email' => 'derek@beaconhr.example', 'phone' => '(617) 555-7410', 'company' => 'Beacon HR Co', 'city' => 'Cambridge', 'state' => 'MA', 'zip' => '02139', 'address' => '1 Broadway'],
            ['name' => 'Nina Costa', 'email' => 'ops@providencetours.org', 'phone' => '(401) 555-7499', 'company' => 'Providence Tours Club', 'city' => 'Providence', 'state' => 'RI', 'zip' => '02903', 'address' => '1 Park Row'],
            ['name' => 'Sam Okonkwo', 'email' => 'sam.okonkwo@example.com', 'phone' => '(617) 555-4188', 'company' => null, 'city' => 'Boston', 'state' => 'MA', 'zip' => '02116', 'address' => '200 Boylston St'],
            ['name' => 'Elena Ruiz', 'email' => 'elena@harborpress.example', 'phone' => '(617) 555-4177', 'company' => 'Harbor Press', 'city' => 'Boston', 'state' => 'MA', 'zip' => '02210', 'address' => '100 Northern Ave'],
        ])->map(fn ($c) => Customer::query()->updateOrCreate(['email' => $c['email']], $c));

        $projects = [
            ['customer' => 0, 'title' => 'District walk — Hart party', 'service_type' => 'district', 'status' => 'scheduled', 'sq_ft' => 8, 'quoted_amount' => 1160],
            ['customer' => 1, 'title' => 'Museum morning — Beacon HR', 'service_type' => 'museum', 'status' => 'in_progress', 'sq_ft' => 14, 'quoted_amount' => 3920],
            ['customer' => 2, 'title' => 'Architecture day — Providence Club', 'service_type' => 'architecture', 'status' => 'quoted', 'sq_ft' => 10, 'quoted_amount' => 3200],
            ['customer' => 3, 'title' => 'Archive visit — Okonkwo', 'service_type' => 'archive', 'status' => 'completed', 'sq_ft' => 2, 'quoted_amount' => 840, 'final_amount' => 840],
            ['customer' => 4, 'title' => 'Scholarly day — Harbor Press', 'service_type' => 'scholarly', 'status' => 'invoiced', 'sq_ft' => 3, 'quoted_amount' => 4800, 'final_amount' => 4800],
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
                    'notes' => 'Seeded demo job for Archivane ERP.',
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
                    'tax' => round(($project->final_amount ?? $project->quoted_amount) * (6.25/100), 2),
                    'total' => round(($project->final_amount ?? $project->quoted_amount) * (1+6.25/100), 2),
                    'amount_paid' => in_array($project->status, ['completed', 'invoiced'], true) ? round(($project->final_amount ?? $project->quoted_amount) * (1+6.25/100), 2) : 0,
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
            ['title' => 'Curator brief — Beacon HR'],
            [
                'customer_id' => $customers[1]->id,
                'project_id' => $projectModels[1]->id,
                'type' => 'consult',
                'starts_at' => now()->addDays(1)->setTime(9, 0),
                'ends_at' => now()->addDays(1)->setTime(10, 0),
                'status' => 'scheduled',
                'location' => $customers[1]->address,
            ]
        );
        Appointment::query()->updateOrCreate(
            ['title' => 'Route walkthrough — Hart party'],
            [
                'customer_id' => $customers[0]->id,
                'project_id' => $projectModels[0]->id,
                'type' => 'dispatch',
                'starts_at' => now()->addDays(2)->setTime(8, 0),
                'ends_at' => now()->addDays(2)->setTime(9, 0),
                'status' => 'confirmed',
                'location' => $customers[0]->address,
            ]
        );

        $posts = [
            [
                'title' => 'Why Site Permits Belong on the Tour Job',
                'excerpt' => 'Timed entries sell out.',
                'cover' => 'https://images.unsplash.com/photo-1499856871958-5b9627545d1a?auto=format&fit=crop&w=1200&q=80',
                'body' => "Archivane keeps permit windows and guide notes on one ERP board.",
            ],
            [
                'title' => 'Curator Notes Guests Actually Read',
                'excerpt' => 'Context beats trivia.',
                'cover' => 'https://images.unsplash.com/photo-1502602898657-3e91760cbb34?auto=format&fit=crop&w=1200&q=80',
                'body' => "We attach one-page briefs before museum mornings.",
            ],
            [
                'title' => 'Audio Kits That Return After the Walk',
                'excerpt' => 'Headphones walk off routes.',
                'cover' => 'https://images.unsplash.com/photo-1461838239441-4475121c0b7d?auto=format&fit=crop&w=1200&q=80',
                'body' => "Kits decrement against completed tours.",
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
            ['category' => 'issues', 'title' => 'Timed entry sold out after deposit', 'body' => "1. Check alternate windows.
2. Update tour job.
3. Offer overflow site.
4. Note guest preference."],
            ['category' => 'issues', 'title' => 'Audio kit missing after walk', 'body' => "Recount kits, check open tours still holding gear, adjust after count."],
            ['category' => 'guides', 'title' => 'First heritage tour checklist', 'body' => "1. Comfortable shoes.
2. Timed-entry tickets.
3. Soft bag for packets.
4. Arrive 15 minutes early."],
            ['category' => 'guides', 'title' => 'From deposit to museum morning', 'body' => "Deposit.
Permits.
Curator brief.
Audio kits.
Walk.
Invoice close."],
            ['category' => 'admin', 'title' => 'Admin ERP quick start', 'body' => "Login at /admin with admin@example.com / password.
1. Add guests.
2. Create tour jobs.
3. Schedule briefs.
4. Track audio kits and packets.
5. Invoice and record payments.
6. Use AI Studio.
7. Update Settings."],
            ['category' => 'admin', 'title' => 'Roles: Admin, Manager, Staff', 'body' => "Admin: full ERP + settings + users.
Manager: tours, inventory, invoices, scheduling.
Staff: desk-facing status updates."],
            ['category' => 'troubleshoot', 'title' => 'Audio kit stock shows zero', 'body' => "Check open tours still holding kits. Return after walks. Adjust after count."],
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
