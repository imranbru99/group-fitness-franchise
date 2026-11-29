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
                'phone' => '(615) 555-0243',
            ]
        );
        $admin->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@beatpack.example'],
            [
                'name' => 'Sofia Reyes',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '(615) 555-0243',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'franchise@beatpack.example'],
            [
                'name' => 'Marcus Hale',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '(615) 555-0243',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Beatpack Fitness Franchise',
            'company_phone' => '(615) 555-0243',
            'company_email' => 'hello@beatpack.example',
            'whatsapp' => '16155550243',
            'service_area' => 'Nashville HQ · US franchise territories',
            'tax_rate' => '9.25',
        ];
        foreach ($settings as $key => $value) {
            Setting::setValue($key, $value);
        }

        $products = [
            ['name' => 'Territory Deposit Kit', 'sku' => 'FR-TERR-DEP', 'category' => 'franchise', 'unit_cost' => 2500, 'unit_price' => 15000, 'stock_qty' => 22],
            ['name' => 'Class Format USB Pack', 'sku' => 'FR-FMT-1', 'category' => 'curriculum', 'unit_cost' => 40, 'unit_price' => 0, 'stock_qty' => 120],
            ['name' => 'Instructor Academy Seat', 'sku' => 'FR-ACA-1', 'category' => 'training', 'unit_cost' => 180, 'unit_price' => 450, 'stock_qty' => 80],
            ['name' => 'Launch Marketing Bundle', 'sku' => 'FR-MKT-1', 'category' => 'marketing', 'unit_cost' => 90, 'unit_price' => 650, 'stock_qty' => 40],
            ['name' => 'Equipment Starter Crate', 'sku' => 'FR-EQ-CRATE', 'category' => 'equipment', 'unit_cost' => 1200, 'unit_price' => 4800, 'stock_qty' => 15],
            ['name' => 'Branded Mat Pack (20)', 'sku' => 'RTL-MAT-20', 'category' => 'retail', 'unit_cost' => 80, 'unit_price' => 240, 'stock_qty' => 50],
            ['name' => 'Royalty Ops Month', 'sku' => 'FR-ROY-M', 'category' => 'service', 'unit_cost' => 200, 'unit_price' => 0, 'stock_qty' => 999],
            ['name' => 'Music License Assist', 'sku' => 'FR-MUS-1', 'category' => 'service', 'unit_cost' => 35, 'unit_price' => 120, 'stock_qty' => 999],
        ];
        foreach ($products as $product) {
            Product::query()->updateOrCreate(['sku' => $product['sku']], $product + ['unit' => 'each', 'is_active' => true]);
        }

        $customers = collect([
            ['name' => 'Ava Mitchell', 'email' => 'ava@musiccityfit.example', 'phone' => '(615) 555-3401', 'company' => 'Music City Fit LLC', 'city' => 'Nashville', 'state' => 'TN', 'zip' => '37203', 'address' => '900 Broadway'],
            ['name' => 'Jordan Lee', 'email' => 'jordan@franklinstudio.example', 'phone' => '(615) 555-3410', 'company' => 'Franklin Studio Group', 'city' => 'Franklin', 'state' => 'TN', 'zip' => '37064', 'address' => '200 2nd Ave S'],
            ['name' => 'Priya Shah', 'email' => 'priya@midtnowners.example', 'phone' => '(615) 555-3499', 'company' => 'Mid TN Owners', 'city' => 'Murfreesboro', 'state' => 'TN', 'zip' => '37130', 'address' => '100 W Main St'],
            ['name' => 'Chris Nguyen', 'email' => 'chris@southeastfit.example', 'phone' => '(404) 555-3488', 'company' => 'Southeast Fit Partners', 'city' => 'Atlanta', 'state' => 'GA', 'zip' => '30308', 'address' => '50 Peachtree St'],
            ['name' => 'Elena Brooks', 'email' => 'elena@gulfcoaststudios.example', 'phone' => '(813) 555-3477', 'company' => 'Gulf Coast Studios', 'city' => 'Tampa', 'state' => 'FL', 'zip' => '33602', 'address' => '400 N Ashley Dr'],
        ])->map(fn ($c) => Customer::query()->updateOrCreate(['email' => $c['email']], $c));

        $projects = [
            ['customer' => 0, 'title' => 'Territory open — Music City Fit', 'service_type' => 'territory', 'status' => 'scheduled', 'sq_ft' => 1, 'quoted_amount' => 15000],
            ['customer' => 1, 'title' => 'Format pack — Franklin Studio', 'service_type' => 'format', 'status' => 'in_progress', 'sq_ft' => 3, 'quoted_amount' => 2100],
            ['customer' => 2, 'title' => 'Academy seats — Mid TN', 'service_type' => 'academy', 'status' => 'quoted', 'sq_ft' => 8, 'quoted_amount' => 3600],
            ['customer' => 3, 'title' => 'Launch kit — Southeast Fit', 'service_type' => 'launch', 'status' => 'completed', 'sq_ft' => 1, 'quoted_amount' => 650, 'final_amount' => 650],
            ['customer' => 4, 'title' => 'Equipment crate — Gulf Coast', 'service_type' => 'equipment', 'status' => 'invoiced', 'sq_ft' => 1, 'quoted_amount' => 4800, 'final_amount' => 4800],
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
                    'notes' => 'Seeded demo job for Beatpack ERP.',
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
                    'tax' => round(($project->final_amount ?? $project->quoted_amount) * (9.25/100), 2),
                    'total' => round(($project->final_amount ?? $project->quoted_amount) * (1+9.25/100), 2),
                    'amount_paid' => in_array($project->status, ['completed', 'invoiced'], true) ? round(($project->final_amount ?? $project->quoted_amount) * (1+9.25/100), 2) : 0,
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
            ['title' => 'Franchise call — Music City Fit'],
            [
                'customer_id' => $customers[0]->id,
                'project_id' => $projectModels[0]->id,
                'type' => 'discovery',
                'starts_at' => now()->addDays(1)->setTime(10, 0),
                'ends_at' => now()->addDays(1)->setTime(11, 0),
                'status' => 'scheduled',
                'location' => $customers[0]->address,
            ]
        );
        Appointment::query()->updateOrCreate(
            ['title' => 'Academy weekend — Mid TN'],
            [
                'customer_id' => $customers[2]->id,
                'project_id' => $projectModels[2]->id,
                'type' => 'training',
                'starts_at' => now()->addDays(2)->setTime(9, 0),
                'ends_at' => now()->addDays(2)->setTime(17, 0),
                'status' => 'confirmed',
                'location' => $customers[2]->address,
            ]
        );

        $posts = [
            [
                'title' => 'What a Beatpack Territory Includes',
                'excerpt' => 'Maps, milestones, and kits.',
                'cover' => 'https://images.unsplash.com/photo-1518611012118-696072aa579a?auto=format&fit=crop&w=1200&q=80',
                'body' => "Exclusivity windows and deposit schedules live on the franchise file.",
            ],
            [
                'title' => 'Class Formats Owners Can Teach Week One',
                'excerpt' => 'Scripts beat improvisation.',
                'cover' => 'https://images.unsplash.com/photo-1571902943202-507ec2618e8f?auto=format&fit=crop&w=1200&q=80',
                'body' => "HIIT and strength packs ship with room diagrams and music notes.",
            ],
            [
                'title' => 'Royalty Ops Without Spreadsheet Panic',
                'excerpt' => 'Reporting periods belong in ERP.',
                'cover' => 'https://images.unsplash.com/photo-1540497077202-7c8a3999166f?auto=format&fit=crop&w=1200&q=80',
                'body' => "Beatpack invoices royalties next to location performance notes.",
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
            ['category' => 'issues', 'title' => 'Launch delay after build-out slip', 'body' => "1. Update milestone dates.
2. Hold marketing calendar.
3. Reschedule academy seats.
4. Notify territory owners."],
            ['category' => 'issues', 'title' => 'Instructor shortage at opening', 'body' => "Pull academy waitlist, schedule refreshers, adjust class grid temporarily."],
            ['category' => 'guides', 'title' => 'Prep checklist before territory deposit', 'body' => "1. Review exclusivity map.
2. Confirm build-out budget.
3. Lock opening window.
4. Order starter crate."],
            ['category' => 'guides', 'title' => 'From discovery to royalty month one', 'body' => "Discovery.
Deposit.
Build-out.
Academy.
Launch.
Royalty cycle."],
            ['category' => 'admin', 'title' => 'Admin ERP quick start', 'body' => "Login at /admin with admin@example.com / password.
1. Add franchisees.
2. Create a territory job.
3. Schedule academy dates.
4. Track kit inventory.
5. Invoice deposits and royalties.
6. Use AI Studio.
7. Update Settings."],
            ['category' => 'admin', 'title' => 'Roles: Admin, Manager, Staff', 'body' => "Admin: full ERP + settings + users.
Manager: territories, kits, invoices, scheduling.
Staff: academy notes and appointment updates."],
            ['category' => 'troubleshoot', 'title' => 'Equipment crate inventory shows zero', 'body' => "Return crates from completed openings. Adjust after warehouse count. Check open territories."],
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
