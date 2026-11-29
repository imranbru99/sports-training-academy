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
                'phone' => '(404) 555-0653',
            ]
        );
        $admin->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@peakforgeathletics.example'],
            [
                'name' => 'Sofia Reyes',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '(404) 555-0653',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'coach@peakforgeathletics.example'],
            [
                'name' => 'Marcus Hale',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '(404) 555-0653',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Peakforge Athletics',
            'company_phone' => '(404) 555-0653',
            'company_email' => 'hello@peakforgeathletics.example',
            'whatsapp' => '14045550653',
            'service_area' => 'Atlanta, Decatur, Marietta & Metro Atlanta',
            'tax_rate' => '8.90',
        ];
        foreach ($settings as $key => $value) {
            Setting::setValue($key, $value);
        }

        $products = [
            ['name' => 'Athlete Assessment', 'sku' => 'ATH-ASSESS', 'category' => 'service', 'unit_cost' => 60, 'unit_price' => 120, 'stock_qty' => 100],
            ['name' => 'Strength Block (8 sessions)', 'sku' => 'ATH-STR8', 'category' => 'service', 'unit_cost' => 320, 'unit_price' => 640, 'stock_qty' => 40],
            ['name' => 'Skill Camp Seat', 'sku' => 'ATH-CAMP', 'category' => 'service', 'unit_cost' => 90, 'unit_price' => 180, 'stock_qty' => 80],
            ['name' => 'Team Booking (2-hr)', 'sku' => 'ATH-TEAM', 'category' => 'service', 'unit_cost' => 200, 'unit_price' => 400, 'stock_qty' => 30],
            ['name' => 'Speed & Agility Block', 'sku' => 'ATH-SPD', 'category' => 'service', 'unit_cost' => 280, 'unit_price' => 560, 'stock_qty' => 35],
            ['name' => 'Performance Testing Battery', 'sku' => 'ATH-TEST', 'category' => 'service', 'unit_cost' => 80, 'unit_price' => 160, 'stock_qty' => 60],
            ['name' => 'Youth Foundations Month', 'sku' => 'ATH-YTH', 'category' => 'service', 'unit_cost' => 150, 'unit_price' => 300, 'stock_qty' => 50],
            ['name' => 'Resistance Band Pack', 'sku' => 'ATH-BAND', 'category' => 'supplies', 'unit_cost' => 12, 'unit_price' => 28, 'stock_qty' => 90],
        ];
        foreach ($products as $product) {
            Product::query()->updateOrCreate(['sku' => $product['sku']], $product + ['unit' => 'each', 'is_active' => true]);
        }

        $customers = collect([
            ['name' => 'Tyler Grant', 'email' => 'tyler@decaturhoops.example', 'phone' => '(404) 555-7701', 'company' => 'Decatur Hoops Club', 'city' => 'Decatur', 'state' => 'GA', 'zip' => '30030', 'address' => '300 E Ponce de Leon'],
            ['name' => 'Aisha Rahman', 'email' => 'aisha@mariettasoftball.example', 'phone' => '(404) 555-7710', 'company' => 'Marietta Softball', 'city' => 'Marietta', 'state' => 'GA', 'zip' => '30060', 'address' => '480 Powder Springs St'],
            ['name' => 'Noah Brooks', 'email' => 'noah@atlantatrack.example', 'phone' => '(404) 555-7799', 'company' => 'Atlanta Track Collective', 'city' => 'Atlanta', 'state' => 'GA', 'zip' => '30308', 'address' => '675 Ponce de Leon'],
            ['name' => 'Sam Rivera', 'email' => 'sam.rivera@example.com', 'phone' => '(404) 555-7788', 'company' => null, 'city' => 'Atlanta', 'state' => 'GA', 'zip' => '30318', 'address' => '1000 Marietta St'],
            ['name' => 'Jordan Lee', 'email' => 'jordan@eastsidefc.example', 'phone' => '(404) 555-7777', 'company' => 'Eastside FC Academy', 'city' => 'Atlanta', 'state' => 'GA', 'zip' => '30316', 'address' => '1200 Memorial Dr'],
        ])->map(fn ($c) => Customer::query()->updateOrCreate(['email' => $c['email']], $c));

        $projects = [
            ['customer' => 0, 'title' => 'Strength block — Decatur Hoops', 'service_type' => 'strength', 'status' => 'scheduled', 'sq_ft' => 8, 'quoted_amount' => 640],
            ['customer' => 1, 'title' => 'Skill camp — Marietta Softball', 'service_type' => 'camp', 'status' => 'in_progress', 'sq_ft' => 12, 'quoted_amount' => 2160],
            ['customer' => 2, 'title' => 'Team booking — Atlanta Track', 'service_type' => 'team', 'status' => 'quoted', 'sq_ft' => 4, 'quoted_amount' => 1600],
            ['customer' => 3, 'title' => 'Speed block — Rivera', 'service_type' => 'speed', 'status' => 'completed', 'sq_ft' => 8, 'quoted_amount' => 560, 'final_amount' => 550],
            ['customer' => 4, 'title' => 'Youth month — Eastside FC', 'service_type' => 'youth', 'status' => 'invoiced', 'sq_ft' => 1, 'quoted_amount' => 300, 'final_amount' => 300],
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
                    'notes' => 'Seeded demo job for Peakforge ERP.',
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
                    'tax' => round(($project->final_amount ?? $project->quoted_amount) * (8.90/100), 2),
                    'total' => round(($project->final_amount ?? $project->quoted_amount) * (1+8.90/100), 2),
                    'amount_paid' => in_array($project->status, ['completed', 'invoiced'], true) ? round(($project->final_amount ?? $project->quoted_amount) * (1+8.90/100), 2) : 0,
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
            ['title' => 'Athlete assess — Decatur Hoops'],
            [
                'customer_id' => $customers[0]->id,
                'project_id' => $projectModels[0]->id,
                'type' => 'consult',
                'starts_at' => now()->addDays(1)->setTime(7, 0),
                'ends_at' => now()->addDays(1)->setTime(8, 0),
                'status' => 'scheduled',
                'location' => $customers[0]->address,
            ]
        );
        Appointment::query()->updateOrCreate(
            ['title' => 'Camp walkthrough — Marietta'],
            [
                'customer_id' => $customers[1]->id,
                'project_id' => $projectModels[1]->id,
                'type' => 'review',
                'starts_at' => now()->addDays(2)->setTime(16, 0),
                'ends_at' => now()->addDays(2)->setTime(17, 0),
                'status' => 'confirmed',
                'location' => $customers[1]->address,
            ]
        );

        $posts = [
            [
                'title' => 'Strength Blocks That Survive Season Chaos',
                'excerpt' => 'Change orders beat guesswork.',
                'cover' => 'https://images.unsplash.com/photo-1517836357463-d25dfeac3438?auto=format&fit=crop&w=1200&q=80',
                'body' => "Peakforge logs mid-season tweaks on the athlete card so testing stays honest.",
            ],
            [
                'title' => 'Camps With Real Capacity',
                'excerpt' => 'Floor space is a system.',
                'cover' => 'https://images.unsplash.com/photo-1571019614242-c5c5dee9f50b?auto=format&fit=crop&w=1200&q=80',
                'body' => "Roster caps and lanes share one engagement so coaches stop overbooking.",
            ],
            [
                'title' => 'Team Bookings Without Invoice Fog',
                'excerpt' => 'Facility hours need a job.',
                'cover' => 'https://images.unsplash.com/photo-1461896836934-ffe607ba6851?auto=format&fit=crop&w=1200&q=80',
                'body' => "Team sessions invoice against seats and hours on the same card.",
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
            ['category' => 'issues', 'title' => 'Athlete missing testing day', 'body' => "1. Reschedule on the engagement.
2. Keep prior baselines.
3. Note injury flags.
4. Confirm with coach."],
            ['category' => 'issues', 'title' => 'Camp roster over capacity', 'body' => "Pause signups, confirm floor lanes, move overflow to next camp date."],
            ['category' => 'guides', 'title' => 'Preparing for a Peakforge assess', 'body' => "1. Share sport and season.
2. List injury history.
3. Bring prior test notes.
4. Confirm availability."],
            ['category' => 'guides', 'title' => 'From assess to first block', 'body' => "Assess.
Program.
Sessions.
Retest.
Invoice."],
            ['category' => 'admin', 'title' => 'Admin ERP quick start', 'body' => "Login at /admin with admin@example.com / password.
1. Add athletes/teams.
2. Create a training job.
3. Schedule sessions.
4. Track gear.
5. Invoice and record payments.
6. Use AI Studio.
7. Update Settings."],
            ['category' => 'admin', 'title' => 'Roles: Admin, Manager, Staff', 'body' => "Admin: full ERP + settings + users.
Manager: jobs, inventory, invoices, scheduling.
Staff: session notes and appointment updates."],
            ['category' => 'troubleshoot', 'title' => 'Band pack inventory shows zero', 'body' => "Return unused packs. Adjust after count. Check open camps holding stock."],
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
