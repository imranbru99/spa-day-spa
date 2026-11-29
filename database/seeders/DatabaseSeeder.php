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
                'phone' => '(480) 555-0414',
            ]
        );
        $admin->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@calmreed.example'],
            [
                'name' => 'Sofia Reyes',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '(480) 555-0414',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'front@calmreed.example'],
            [
                'name' => 'Marcus Hale',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '(480) 555-0414',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Calmreed Day Spa',
            'company_phone' => '(480) 555-0414',
            'company_email' => 'hello@calmreed.example',
            'whatsapp' => '14805550414',
            'service_area' => 'Scottsdale, Paradise Valley, Tempe & East Valley',
            'tax_rate' => '8.05',
        ];
        foreach ($settings as $key => $value) {
            Setting::setValue($key, $value);
        }

        $products = [
            ['name' => 'Swedish 60 Ticket', 'sku' => 'CR-SW60', 'category' => 'service', 'unit_cost' => 30, 'unit_price' => 110, 'stock_qty' => 999],
            ['name' => 'Deep Tissue 60', 'sku' => 'CR-DT60', 'category' => 'service', 'unit_cost' => 35, 'unit_price' => 125, 'stock_qty' => 999],
            ['name' => 'Custom Facial', 'sku' => 'CR-FAC', 'category' => 'service', 'unit_cost' => 28, 'unit_price' => 135, 'stock_qty' => 999],
            ['name' => 'Couples Suite 60', 'sku' => 'CR-CPL', 'category' => 'service', 'unit_cost' => 70, 'unit_price' => 240, 'stock_qty' => 999],
            ['name' => 'Massage Oil Liter', 'sku' => 'SUP-OIL', 'category' => 'supplies', 'unit_cost' => 18, 'unit_price' => 0, 'stock_qty' => 40],
            ['name' => 'Facial Serum Retail', 'sku' => 'RTL-SER', 'category' => 'retail', 'unit_cost' => 22, 'unit_price' => 68, 'stock_qty' => 36],
            ['name' => 'Body Lotion Retail', 'sku' => 'RTL-LOT', 'category' => 'retail', 'unit_cost' => 12, 'unit_price' => 38, 'stock_qty' => 44],
            ['name' => 'Suite Linens Pack', 'sku' => 'EQ-LIN', 'category' => 'equipment', 'unit_cost' => 25, 'unit_price' => 0, 'stock_qty' => 20],
        ];
        foreach ($products as $product) {
            Product::query()->updateOrCreate(['sku' => $product['sku']], $product + ['unit' => 'each', 'is_active' => true]);
        }

        $customers = collect([
            ['name' => 'Elena Vasquez', 'email' => 'elena@example.com', 'phone' => '(480) 555-3301', 'company' => null, 'city' => 'Scottsdale', 'state' => 'AZ', 'zip' => '85251', 'address' => '7000 E Camelback Rd'],
            ['name' => 'Tom Bridger', 'email' => 'tom@pvretreats.example', 'phone' => '(480) 555-3310', 'company' => 'PV Retreats', 'city' => 'Paradise Valley', 'state' => 'AZ', 'zip' => '85253', 'address' => '5400 E Lincoln Dr'],
            ['name' => 'Sara Okonkwo', 'email' => 'ops@tempewell.example', 'phone' => '(480) 555-3399', 'company' => 'Tempe Wellness Co', 'city' => 'Tempe', 'state' => 'AZ', 'zip' => '85281', 'address' => '200 E 5th St'],
            ['name' => 'Derek Holt', 'email' => 'derek.holt@example.com', 'phone' => '(480) 555-3188', 'company' => null, 'city' => 'Scottsdale', 'state' => 'AZ', 'zip' => '85254', 'address' => '15000 N Scottsdale Rd'],
            ['name' => 'Priya Shah', 'email' => 'priya@eastvalleyhr.example', 'phone' => '(480) 555-3177', 'company' => 'East Valley HR', 'city' => 'Mesa', 'state' => 'AZ', 'zip' => '85201', 'address' => '100 N Center St'],
        ])->map(fn ($c) => Customer::query()->updateOrCreate(['email' => $c['email']], $c));

        $projects = [
            ['customer' => 0, 'title' => 'Deep tissue series — Vasquez', 'service_type' => 'deep', 'status' => 'scheduled', 'sq_ft' => 4, 'quoted_amount' => 500],
            ['customer' => 1, 'title' => 'Couples suite — PV Retreats', 'service_type' => 'couples', 'status' => 'in_progress', 'sq_ft' => 1, 'quoted_amount' => 240],
            ['customer' => 2, 'title' => 'Facial package — Tempe Wellness', 'service_type' => 'facial', 'status' => 'quoted', 'sq_ft' => 3, 'quoted_amount' => 405],
            ['customer' => 3, 'title' => 'Swedish 60 — Holt', 'service_type' => 'swedish', 'status' => 'completed', 'sq_ft' => 1, 'quoted_amount' => 110, 'final_amount' => 110],
            ['customer' => 4, 'title' => 'Half-day package — East Valley HR', 'service_type' => 'package', 'status' => 'invoiced', 'sq_ft' => 1, 'quoted_amount' => 285, 'final_amount' => 280],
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
                    'notes' => 'Seeded demo job for Calmreed ERP.',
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
                    'tax' => round(($project->final_amount ?? $project->quoted_amount) * (8.05/100), 2),
                    'total' => round(($project->final_amount ?? $project->quoted_amount) * (1+8.05/100), 2),
                    'amount_paid' => in_array($project->status, ['completed', 'invoiced'], true) ? round(($project->final_amount ?? $project->quoted_amount) * (1+8.05/100), 2) : 0,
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
            ['title' => 'Deep tissue — Vasquez'],
            [
                'customer_id' => $customers[0]->id,
                'project_id' => $projectModels[0]->id,
                'type' => 'service',
                'starts_at' => now()->addDays(1)->setTime(10, 0),
                'ends_at' => now()->addDays(1)->setTime(11, 0),
                'status' => 'scheduled',
                'location' => $customers[0]->address,
            ]
        );
        Appointment::query()->updateOrCreate(
            ['title' => 'Couples suite — PV Retreats'],
            [
                'customer_id' => $customers[1]->id,
                'project_id' => $projectModels[1]->id,
                'type' => 'service',
                'starts_at' => now()->addDays(2)->setTime(15, 0),
                'ends_at' => now()->addDays(2)->setTime(16, 0),
                'status' => 'confirmed',
                'location' => $customers[1]->address,
            ]
        );

        $posts = [
            [
                'title' => 'Desert Skin Needs Different Facial Logic',
                'excerpt' => 'Dry air and sun change product choices.',
                'cover' => 'https://images.unsplash.com/photo-1540555700478-4be289fbecef?auto=format&fit=crop&w=1200&q=80',
                'body' => "Calmreed facial notes track climate reality — not coastal defaults.",
            ],
            [
                'title' => 'Why Room Buffers Matter',
                'excerpt' => 'Overbooking steals the reset.',
                'cover' => 'https://images.unsplash.com/photo-1544161515-4ab6ce6db874?auto=format&fit=crop&w=1200&q=80',
                'body' => "We protect transition time so sessions end calmly.",
            ],
            [
                'title' => 'Building a Massage Series That Sticks',
                'excerpt' => 'One visit helps; a series compounds.',
                'cover' => 'https://images.unsplash.com/photo-1515377905703-c4788e51af15?auto=format&fit=crop&w=1200&q=80',
                'body' => "Preference maps make each session a refinement.",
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
            ['category' => 'issues', 'title' => 'Sore after deep tissue', 'body' => "Hydrate. Gentle movement next day. Tell the therapist to adjust zones next visit."],
            ['category' => 'issues', 'title' => 'Facial felt too rich for desert climate', 'body' => "Ask for lighter textures. Update skin notes on your profile."],
            ['category' => 'guides', 'title' => 'Prep for spa day', 'body' => "1. Arrive early.
2. Skip heavy meals.
3. Share injuries and preferences.
4. Silence phones."],
            ['category' => 'guides', 'title' => 'From welcome to checkout', 'body' => "Check-in.
Consultation.
Service.
Water and rest.
Retail optional.
Rebook."],
            ['category' => 'admin', 'title' => 'Admin ERP quick start', 'body' => "Login at /admin with admin@example.com / password.
1. Add guests.
2. Create a suite booking.
3. Schedule therapists.
4. Track oils and retail.
5. Invoice and record payments.
6. Use AI Studio.
7. Update Settings."],
            ['category' => 'admin', 'title' => 'Roles: Admin, Manager, Staff', 'body' => "Admin: full ERP + settings + users.
Manager: bookings, inventory, invoices, scheduling.
Staff: room notes and appointment updates."],
            ['category' => 'troubleshoot', 'title' => 'Suite double-booked in calendar', 'body' => "Check buffers. Reassign rooms. Confirm therapist availability before saving."],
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
