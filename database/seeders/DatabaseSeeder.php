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
                'phone' => '(602) 555-0914',
            ]
        );
        $admin->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@spectrapaw.example'],
            [
                'name' => 'Sofia Reyes',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '(602) 555-0914',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'lab@spectrapaw.example'],
            [
                'name' => 'Marcus Hale',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '(602) 555-0914',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Spectrapaw Animal Diagnostics',
            'company_phone' => '(602) 555-0914',
            'company_email' => 'hello@spectrapaw.example',
            'whatsapp' => '16025550914',
            'service_area' => 'Phoenix, Scottsdale, Tempe & Valley veterinary clinic referrals',
            'tax_rate' => '8.60',
        ];
        foreach ($settings as $key => $value) {
            Setting::setValue($key, $value);
        }

        $products = [
            ['name' => 'Chemistry Panel — Standard', 'sku' => 'SP-CHEM', 'category' => 'service', 'unit_cost' => 18, 'unit_price' => 48, 'stock_qty' => 999],
            ['name' => 'Hematology CBC', 'sku' => 'SP-HEMA', 'category' => 'service', 'unit_cost' => 14, 'unit_price' => 36, 'stock_qty' => 999],
            ['name' => 'Histopathology Case', 'sku' => 'SP-HIST', 'category' => 'service', 'unit_cost' => 55, 'unit_price' => 145, 'stock_qty' => 999],
            ['name' => 'Cytology Case', 'sku' => 'SP-CYTO', 'category' => 'service', 'unit_cost' => 35, 'unit_price' => 89, 'stock_qty' => 999],
            ['name' => 'PCR Infectious Panel', 'sku' => 'SP-PCR', 'category' => 'service', 'unit_cost' => 42, 'unit_price' => 120, 'stock_qty' => 999],
            ['name' => 'STAT Courier Stop', 'sku' => 'SP-STAT', 'category' => 'service', 'unit_cost' => 25, 'unit_price' => 65, 'stock_qty' => 999],
            ['name' => 'Reagent Pack — Chem', 'sku' => 'SP-REAG', 'category' => 'supplies', 'unit_cost' => 80, 'unit_price' => 0, 'stock_qty' => 40],
            ['name' => 'Cold Pack Kit', 'sku' => 'SP-COLD', 'category' => 'equipment', 'unit_cost' => 6, 'unit_price' => 0, 'stock_qty' => 60],
        ];
        foreach ($products as $product) {
            Product::query()->updateOrCreate(['sku' => $product['sku']], $product + ['unit' => 'each', 'is_active' => true]);
        }

        $customers = collect([
            ['name' => 'Dr. Lena Ortiz', 'email' => 'lena@desertvet.example', 'phone' => '(602) 555-4801', 'company' => 'Desert Vet Clinic', 'city' => 'Phoenix', 'state' => 'AZ', 'zip' => '85018', 'address' => '4200 E Camelback Rd'],
            ['name' => 'Dr. Sam Ruiz', 'email' => 'sam@scottsdalepaw.example', 'phone' => '(480) 555-4810', 'company' => 'Scottsdale Paw Care', 'city' => 'Scottsdale', 'state' => 'AZ', 'zip' => '85251', 'address' => '7000 E Indian School Rd'],
            ['name' => 'Clinic Ops', 'email' => 'ops@tempeanimal.org', 'phone' => '(480) 555-4899', 'company' => 'Tempe Animal Hospital', 'city' => 'Tempe', 'state' => 'AZ', 'zip' => '85281', 'address' => '1000 E University Dr'],
            ['name' => 'Dr. Priya Shah', 'email' => 'priya@valleyer.example', 'phone' => '(602) 555-4188', 'company' => 'Valley ER Vet', 'city' => 'Phoenix', 'state' => 'AZ', 'zip' => '85004', 'address' => '300 E Van Buren St'],
            ['name' => 'Marcus Lee', 'email' => 'marcus@mesahr.example', 'phone' => '(480) 555-4177', 'company' => 'Mesa Pet Group', 'city' => 'Mesa', 'state' => 'AZ', 'zip' => '85201', 'address' => '200 N Centennial Way'],
        ])->map(fn ($c) => Customer::query()->updateOrCreate(['email' => $c['email']], $c));

        $projects = [
            ['customer' => 0, 'title' => 'Chem panel batch — Desert Vet', 'service_type' => 'chem', 'status' => 'scheduled', 'sq_ft' => 24, 'quoted_amount' => 1152],
            ['customer' => 1, 'title' => 'Histo cases — Scottsdale Paw', 'service_type' => 'histo', 'status' => 'in_progress', 'sq_ft' => 6, 'quoted_amount' => 870],
            ['customer' => 2, 'title' => 'PCR panel — Tempe Animal', 'service_type' => 'pcr', 'status' => 'quoted', 'sq_ft' => 10, 'quoted_amount' => 1200],
            ['customer' => 3, 'title' => 'STAT courier — Valley ER', 'service_type' => 'stat', 'status' => 'completed', 'sq_ft' => 4, 'quoted_amount' => 260, 'final_amount' => 260],
            ['customer' => 4, 'title' => 'Cytology — Mesa Pet Group', 'service_type' => 'cyto', 'status' => 'invoiced', 'sq_ft' => 8, 'quoted_amount' => 712, 'final_amount' => 712],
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
                    'notes' => 'Seeded demo job for Spectrapaw ERP.',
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
                    'tax' => round(($project->final_amount ?? $project->quoted_amount) * (8.60/100), 2),
                    'total' => round(($project->final_amount ?? $project->quoted_amount) * (1+8.60/100), 2),
                    'amount_paid' => in_array($project->status, ['completed', 'invoiced'], true) ? round(($project->final_amount ?? $project->quoted_amount) * (1+8.60/100), 2) : 0,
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
            ['title' => 'Courier pickup — Desert Vet'],
            [
                'customer_id' => $customers[0]->id,
                'project_id' => $projectModels[0]->id,
                'type' => 'dispatch',
                'starts_at' => now()->addDays(1)->setTime(8, 0),
                'ends_at' => now()->addDays(1)->setTime(9, 0),
                'status' => 'scheduled',
                'location' => $customers[0]->address,
            ]
        );
        Appointment::query()->updateOrCreate(
            ['title' => 'Path review — Scottsdale Paw'],
            [
                'customer_id' => $customers[1]->id,
                'project_id' => $projectModels[1]->id,
                'type' => 'consult',
                'starts_at' => now()->addDays(2)->setTime(14, 0),
                'ends_at' => now()->addDays(2)->setTime(15, 0),
                'status' => 'confirmed',
                'location' => $customers[1]->address,
            ]
        );

        $posts = [
            [
                'title' => 'Accession Discipline Beats Lost Samples',
                'excerpt' => 'IDs before the fridge door closes.',
                'cover' => 'https://images.unsplash.com/photo-1576086213369-97a306d36557?auto=format&fit=crop&w=1200&q=80',
                'body' => "Spectrapaw barcodes accessions so Phoenix clinics can track TAT without calling three desks.",
            ],
            [
                'title' => 'STAT Courier Windows Explained',
                'excerpt' => 'Same-day is a schedule, not a wish.',
                'cover' => 'https://images.unsplash.com/photo-1582719471259-45b866035b43?auto=format&fit=crop&w=1200&q=80',
                'body' => "We publish courier stops and WhatsApp ETAs on the accession board.",
            ],
            [
                'title' => 'Histopathology Without Fax Chaos',
                'excerpt' => 'Blocks and reports belong together.',
                'cover' => 'https://images.unsplash.com/photo-1532094349884-543bc11b234d?auto=format&fit=crop&w=1200&q=80',
                'body' => "Histo jobs attach slides and delivery status in the ERP.",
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
            ['category' => 'issues', 'title' => 'Hemolyzed chemistry sample', 'body' => "1. Flag accession.
2. Notify clinic.
3. Schedule redraw courier.
4. Note on job."],
            ['category' => 'issues', 'title' => 'STAT courier missed stop', 'body' => "Reroute next window, WhatsApp clinic, and log delay on accession."],
            ['category' => 'guides', 'title' => 'Clinic first submission checklist', 'body' => "1. Label tubes.
2. Complete accession form.
3. Cold-chain if required.
4. Confirm pickup window."],
            ['category' => 'guides', 'title' => 'From pickup to report', 'body' => "Courier.
Accession.
Run.
QC.
Report.
Invoice."],
            ['category' => 'admin', 'title' => 'Admin ERP quick start', 'body' => "Login at /admin with admin@example.com / password.
1. Add clinic clients.
2. Create accession jobs.
3. Schedule courier stops.
4. Track reagents.
5. Invoice and record payments.
6. Use AI Studio.
7. Update Settings."],
            ['category' => 'admin', 'title' => 'Roles: Admin, Manager, Staff', 'body' => "Admin: full ERP + settings + users.
Manager: accessions, inventory, invoices, scheduling.
Staff: lab-facing status updates."],
            ['category' => 'troubleshoot', 'title' => 'Reagent stock shows zero but fridge has kits', 'body' => "Check open accessions holding packs. Reconcile after physical count."],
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
