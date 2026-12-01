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
                'phone' => '(408) 555-4604',
            ]
        );
        $admin->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@pixelcampusonline.example'],
            [
                'name' => 'Sofia Reyes',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '(408) 555-4604',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'support@pixelcampusonline.example'],
            [
                'name' => 'Marcus Hale',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '(408) 555-4604',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Pixelcampus Online University',
            'company_phone' => '(408) 555-4604',
            'company_email' => 'hello@pixelcampusonline.example',
            'whatsapp' => '14085554604',
            'service_area' => 'San Jose, Santa Clara, Sunnyvale, Palo Alto & Silicon Valley',
            'tax_rate' => '0.00',
        ];
        foreach ($settings as $key => $value) {
            Setting::setValue($key, $value);
        }

        $products = [
            ['name' => 'Annual Online Tuition', 'sku' => 'POU-UG-TU', 'category' => 'service', 'unit_cost' => 110, 'unit_price' => 11890, 'stock_qty' => 999],
            ['name' => 'Live Cohort Term Pass', 'sku' => 'POU-LIVE', 'category' => 'service', 'unit_cost' => 95, 'unit_price' => 1650, 'stock_qty' => 999],
            ['name' => 'Digital Admissions Fee', 'sku' => 'POU-ADM', 'category' => 'service', 'unit_cost' => 100, 'unit_price' => 70, 'stock_qty' => 999],
            ['name' => 'Async Module Library Access', 'sku' => 'POU-ASYNC', 'category' => 'service', 'unit_cost' => 200, 'unit_price' => 420, 'stock_qty' => 999],
            ['name' => 'Tech Support Priority Pack', 'sku' => 'POU-TECH', 'category' => 'service', 'unit_cost' => 80, 'unit_price' => 99, 'stock_qty' => 999],
            ['name' => 'Stackable Certificate Track', 'sku' => 'POU-STACK', 'category' => 'service', 'unit_cost' => 55, 'unit_price' => 640, 'stock_qty' => 999],
            ['name' => 'Webcam & Headset Loaner Kit', 'sku' => 'POU-HW', 'category' => 'supplies', 'unit_cost' => 60, 'unit_price' => 0, 'stock_qty' => 42],
            ['name' => 'Verified Digital Badge Issuance', 'sku' => 'POU-BDG', 'category' => 'supplies', 'unit_cost' => 250, 'unit_price' => 0, 'stock_qty' => 18],
        ];
        foreach ($products as $product) {
            Product::query()->updateOrCreate(['sku' => $product['sku']], $product + ['unit' => 'each', 'is_active' => true]);
        }

        $customers = collect([
            ['name' => 'Tessa Okonkwo', 'email' => 'tessa.okonkwo@example.com', 'phone' => '(408) 555-4741', 'company' => null, 'city' => 'San Jose', 'state' => 'CA', 'zip' => '95113', 'address' => '200 S Market St'],
            ['name' => 'Silicon Valley Talent Guild', 'email' => 'talent@svtalentguild.example', 'phone' => '(408) 555-4750', 'company' => 'Silicon Valley Talent Guild', 'city' => 'Santa Clara', 'state' => 'CA', 'zip' => '95050', 'address' => '800 Lafayette St'],
            ['name' => 'Noah Kim', 'email' => 'noah.kim@example.com', 'phone' => '(408) 555-4729', 'company' => null, 'city' => 'Sunnyvale', 'state' => 'CA', 'zip' => '94086', 'address' => '44 Codec Lane'],
            ['name' => 'Palo Alto Skills Exchange', 'email' => 'skills@paskills.example', 'phone' => '(408) 555-4718', 'company' => 'Palo Alto Skills Exchange', 'city' => 'Palo Alto', 'state' => 'CA', 'zip' => '94301', 'address' => '90 University Ave'],
            ['name' => 'Bay Area Workforce Grid', 'email' => 'workforce@baygrid.example', 'phone' => '(408) 555-4707', 'company' => 'Bay Area Workforce Grid', 'city' => 'San Jose', 'state' => 'CA', 'zip' => '95110', 'address' => '500 W San Carlos St'],
        ])->map(fn ($c) => Customer::query()->updateOrCreate(['email' => $c['email']], $c));

        $projects = [
            ['customer' => 0, 'title' => 'Digital admissions — Okonkwo', 'service_type' => 'admissions', 'status' => 'scheduled', 'sq_ft' => 1, 'quoted_amount' => 70],
            ['customer' => 1, 'title' => 'Live cohort term — Talent Guild', 'service_type' => 'undergraduate', 'status' => 'in_progress', 'sq_ft' => 28, 'quoted_amount' => 46200],
            ['customer' => 2, 'title' => 'Async module track — Kim', 'service_type' => 'graduate', 'status' => 'quoted', 'sq_ft' => 6, 'quoted_amount' => 2520],
            ['customer' => 3, 'title' => 'Credential badges — Skills Exchange', 'service_type' => 'housing', 'status' => 'completed', 'sq_ft' => 12, 'quoted_amount' => 216, 'final_amount' => 216],
            ['customer' => 4, 'title' => 'Stackable certs — Workforce Grid', 'service_type' => 'continuing', 'status' => 'invoiced', 'sq_ft' => 35, 'quoted_amount' => 22400, 'final_amount' => 22400],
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
                    'notes' => 'Seeded demo job for Pixelcampus ERP.',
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
                    'tax' => round(($project->final_amount ?? $project->quoted_amount) * (0.00/100), 2),
                    'total' => round(($project->final_amount ?? $project->quoted_amount) * (1+0.00/100), 2),
                    'amount_paid' => in_array($project->status, ['completed', 'invoiced'], true) ? round(($project->final_amount ?? $project->quoted_amount) * (1+0.00/100), 2) : 0,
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
            ['title' => 'Online admissions review — Tessa Okonkwo'],
            [
                'customer_id' => $customers[0]->id,
                'project_id' => $projectModels[0]->id,
                'type' => 'admissions',
                'starts_at' => now()->addDays(1)->setTime(10, 0),
                'ends_at' => now()->addDays(1)->setTime(11, 0),
                'status' => 'scheduled',
                'location' => $customers[0]->address,
            ]
        );
        Appointment::query()->updateOrCreate(
            ['title' => 'Tech support — Noah Kim'],
            [
                'customer_id' => $customers[2]->id,
                'project_id' => $projectModels[3]->id,
                'type' => 'student_services',
                'starts_at' => now()->addDays(2)->setTime(14, 0),
                'ends_at' => now()->addDays(2)->setTime(15, 0),
                'status' => 'confirmed',
                'location' => $customers[2]->address,
            ]
        );

        $posts = [
            [
                'title' => 'Live Cohort Attendance Should Feed Credentials',
                'excerpt' => 'Participation rubrics need registrar visibility.',
                'cover' => 'https://images.unsplash.com/photo-1497633762265-9d179a990aa6?auto=format&fit=crop&w=1200&q=80',
                'body' => "Pixelcampus logs cohort attendance to the same ERP row badge desks audit.",
            ],
            [
                'title' => 'Async Modules Need Shared Competency Maps',
                'excerpt' => 'Instructors and credential teams must align.',
                'cover' => 'https://images.unsplash.com/photo-1524174226616-22c86f2dfbd6?auto=format&fit=crop&w=1200&q=80',
                'body' => "ERP competency maps sync quiz thresholds both teams trust.",
            ],
            [
                'title' => 'Tech Tickets Belong on the Learner Timeline',
                'excerpt' => 'Support history should inform proctor escalations.',
                'cover' => 'https://images.unsplash.com/photo-1434030214721-072634204663?auto=format&fit=crop&w=1200&q=80',
                'body' => "LMS tickets and proctor flags merge on one learner dashboard.",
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
            ['category' => 'issues', 'title' => 'Learner locked out of live cohort room', 'body' => "1. Reset LMS session.
2. Verify timezone.
3. Test webcam.
4. Log support resolution."],
            ['category' => 'issues', 'title' => 'Badge issuance blocked by async hold', 'body' => "Complete pending quiz; update competency row; reissue badge job."],
            ['category' => 'guides', 'title' => 'First week in an online cohort', 'body' => "1. Complete digital admissions.
2. Join live orientation.
3. Download async library.
4. Book tech check.
5. Save badge wallet."],
            ['category' => 'guides', 'title' => 'Stacking certificates into a degree', 'body' => "Finish stackable track.
Apply for degree map.
Transfer ERP profile.
Meet credentials adviser."],
            ['category' => 'admin', 'title' => 'Admin ERP quick start', 'body' => "Login at /admin with admin@example.com / password.
1. Add learners and cohorts.
2. Create admissions and module jobs.
3. Schedule live sessions.
4. Track headset loaners and badges.
5. Invoice tuition.
6. Use AI Studio.
7. Update Settings."],
            ['category' => 'admin', 'title' => 'Roles: Admin, Manager, Staff', 'body' => "Admin: full ERP + settings + users.
Manager: cohorts, credentials, invoices, modules.
Staff: tech support and appointment updates."],
            ['category' => 'issues', 'title' => 'Headset loaner kit shows negative stock', 'body' => "Recount loaners; close open tickets; adjust SKU and notify cohort leads."],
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
    }
}
