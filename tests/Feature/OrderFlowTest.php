<?php

namespace Tests\Feature;

use App\Mail\BookingEnquiry;
use App\Mail\NewOrderAdmin;
use App\Mail\OrderApproved;
use App\Mail\OrderRejected;
use App\Models\Order;
use App\Models\Package;
use App\Models\User;
use App\Services\PresetZip;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;
use ZipArchive;

class OrderFlowTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);
        Storage::fake('local');
        Mail::fake();
    }

    private function png(): string
    {
        $im = imagecreatetruecolor(10, 10);
        ob_start();
        imagepng($im);

        return base64_encode(ob_get_clean());
    }

    private function orderPayload(array $over = []): array
    {
        return array_merge([
            'package' => 'sk8', 'name' => 'Rahim Ahmed', 'phone' => '01712345678', 'email' => 'Rahim@Gmail.com',
            'method' => 'bKash', 'sender' => '01812345678', 'trxId' => '9kj4xq2b7m', 'mime' => 'image/png', 'file' => $this->png(),
        ], $over);
    }

    private function admin(): User
    {
        return User::factory()->create(['email' => 'admin@example.com']);
    }

    private function sampleXmp(string $name = 'Indoor'): string
    {
        return "<x:xmpmeta xmlns:x=\"adobe:ns:meta/\">\n <rdf:RDF>\n  <rdf:Description crs:Version=\"15.0\">\n   <crs:Name>\n    <rdf:Alt>\n     <rdf:li xml:lang=\"x-default\">{$name}</rdf:li>\n    </rdf:Alt>\n   </crs:Name>\n   <crs:Group>\n    <rdf:Alt>\n     <rdf:li xml:lang=\"x-default\">SK</rdf:li>\n    </rdf:Alt>\n   </crs:Group>\n  </rdf:Description>\n </rdf:RDF>\n</x:xmpmeta>";
    }

    public function test_pages_render_with_packages_and_payment_numbers(): void
    {
        $this->get('/')->assertOk()->assertSee('GTM-M9GHXBDG')->assertSee('csrf-token', false);
        $this->get('/presets.html')->assertOk()->assertSee('01835951645')->assertSee('"id":"bundle"', false);
        $this->get('/presets')->assertOk();
    }

    public function test_order_is_saved_and_admin_is_emailed(): void
    {
        $res = $this->postJson('/order', $this->orderPayload())->assertOk()->assertJson(['ok' => true]);
        $order = Order::where('code', $res->json('orderId'))->firstOrFail();

        $this->assertSame('pending', $order->status);
        $this->assertSame('9KJ4XQ2B7M', $order->trx_id);
        $this->assertSame('rahim@gmail.com', $order->email);
        $this->assertSame(499, $order->amount);
        Storage::disk('local')->assertExists($order->screenshot_path);
        Mail::assertSent(NewOrderAdmin::class, fn ($m) => $m->hasTo('help.limelightstudio@gmail.com'));
    }

    public function test_duplicate_trx_and_bad_input_are_refused(): void
    {
        $this->postJson('/order', $this->orderPayload())->assertOk();
        $this->postJson('/order', $this->orderPayload())->assertStatus(422)->assertJson(['ok' => false]);
        $this->postJson('/order', $this->orderPayload(['trxId' => 'NEW12345', 'phone' => '123']))->assertStatus(422);
        $this->postJson('/order', $this->orderPayload(['trxId' => 'NEW12346', 'file' => base64_encode('not an image')]))->assertStatus(422);
        $this->postJson('/order', $this->orderPayload(['trxId' => 'NEW12347', 'package' => 'nope']))->assertStatus(422);
        $this->postJson('/order', $this->orderPayload(['method' => 'Bank', 'trxId' => 'CBL/2026/88', 'sender' => 'Rahim, BRAC']))->assertOk();
        $this->assertSame(2, Order::count());
    }

    public function test_two_step_checkout_order_first_then_payment(): void
    {
        Mail::fake();
        $step1 = $this->postJson('/order', ['package' => 'bundle', 'name' => 'Rahim Ahmed', 'phone' => '+880 1712-345678', 'email' => 'Rahim@Yahoo.com'])
            ->assertOk()->assertJson(['ok' => true, 'amount' => 699]);
        $code = $step1->json('orderId');
        $token = $step1->json('token');
        $order = Order::where('code', $code)->firstOrFail();
        $this->assertSame('unpaid', $order->status);
        $this->assertSame('01712345678', $order->phone);
        $this->assertSame('rahim@yahoo.com', $order->email);          // any email is fine, not only Gmail
        $this->assertNull($order->trx_id);
        Mail::assertNothingSent();                                    // studio is emailed only once payment is sent

        // every bad field comes back at once, keyed by field
        $bad = $this->postJson('/order', ['package' => 'bundle', 'name' => 'R', 'phone' => '123', 'email' => 'x'])->assertStatus(422);
        $this->assertEqualsCanonicalizing(['name', 'phone', 'email'], array_keys($bad->json('errors')));

        // wrong token cannot pay someone else's order
        $this->postJson("/order/{$code}/pay", ['token' => 'nope', 'method' => 'bKash', 'sender' => '01712345678', 'trxId' => 'ABC12345XY'])->assertStatus(422);
        $this->postJson("/order/{$code}/pay", ['token' => $token, 'method' => 'bKash', 'sender' => '017', 'trxId' => 'x'])
            ->assertStatus(422)->assertJsonStructure(['errors' => ['sender', 'trxId']]);

        // screenshot is optional
        $this->postJson("/order/{$code}/pay", ['token' => $token, 'method' => 'bKash', 'sender' => '01712345678', 'trxId' => 'abc12345xy'])->assertOk();
        $order->refresh();
        $this->assertSame('pending', $order->status);
        $this->assertSame('ABC12345XY', $order->trx_id);
        $this->assertNull($order->screenshot_path);
        $this->assertNotNull($order->paid_at);
        $this->assertNull($order->pay_token);
        Mail::assertSent(NewOrderAdmin::class, 1);

        // paying twice is harmless; another order cannot reuse the TrxID
        $this->postJson("/order/{$code}/pay", ['token' => $token, 'method' => 'bKash', 'sender' => '01712345678', 'trxId' => 'ABC12345XY'])->assertStatus(422);
        $s2 = $this->postJson('/order', ['package' => 'sk8', 'name' => 'Karim', 'phone' => '01812345678', 'email' => 'k@example.com'])->json();
        $this->postJson("/order/{$s2['orderId']}/pay", ['token' => $s2['token'], 'method' => 'Nagad', 'sender' => '01812345678', 'trxId' => 'ABC12345XY'])
            ->assertStatus(422)->assertJsonStructure(['errors' => ['trxId']]);

        // admin sees the unpaid order with a WhatsApp reminder
        $this->actingAs($this->admin())->get('/admin/orders?status=unpaid')->assertOk()->assertSee($s2['orderId']);
        $this->get('/admin/orders/'.$s2['orderId'])->assertOk()->assertSee('WhatsApp reminder')->assertSee('Not sent yet');
        $this->get('/admin/orders/'.$code)->assertOk()->assertSee('No screenshot');
        $this->get('/admin')->assertOk()->assertSee('1 not paid yet');
    }

    public function test_admin_pages_need_login(): void
    {
        $this->get('/admin')->assertRedirect('/admin/login');
        $this->get('/admin/orders')->assertRedirect('/admin/login');
        $this->post('/admin/login', ['email' => 'admin@example.com', 'password' => 'wrong'])->assertSessionHasErrors('email');

        $this->admin();
        $this->post('/admin/login', ['email' => 'admin@example.com', 'password' => 'password'])->assertRedirect('/admin/orders');
        $this->get('/admin')->assertOk()->assertSee('Overview')->assertSee('Sales by package');
    }

    public function test_approve_sends_personal_zip_and_link(): void
    {
        $pkg = Package::where('slug', 'sk8')->first();
        Storage::disk('local')->put($pkg->filesDir().'/SK Signature/a.xmp', $this->sampleXmp('A'));
        Storage::disk('local')->put($pkg->filesDir().'/SK Signature/b.xmp', $this->sampleXmp('B'));

        $code = $this->postJson('/order', $this->orderPayload())->json('orderId');
        $order = Order::where('code', $code)->first();

        $this->actingAs($this->admin())->get("/admin/orders/{$code}")->assertOk()->assertSee('9KJ4XQ2B7M');
        $this->get("/admin/orders/{$code}/screenshot")->assertOk();
        $this->post("/admin/orders/{$code}/approve")->assertRedirect()->assertSessionHas('ok');

        $order->refresh();
        $this->assertSame('approved', $order->status);
        $this->assertNotNull($order->delivered_at);
        Mail::assertSent(OrderApproved::class, fn ($m) => $m->hasTo('rahim@gmail.com') && $m->zipPath !== null);

        // Signed download link works and contains the buyer's name in the preset group.
        $res = $this->get($order->downloadUrl())->assertOk();
        $file = $res->baseResponse->getFile()->getPathname();
        $zip = new ZipArchive;
        $zip->open($file);
        $xmp = $zip->getFromName('SK Signature/a.xmp');
        $this->assertStringContainsString('SK Signature — Rahim Ahmed ('.$code.')', $xmp);
        $this->assertStringContainsString('Licensed to rahim@gmail.com', $xmp);
        $this->assertSame(1, $order->fresh()->download_count);

        // A tampered link is refused.
        $this->get($order->downloadUrl().'x')->assertForbidden();
    }

    public function test_reject_emails_buyer_with_reason_and_link_stops(): void
    {
        $code = $this->postJson('/order', $this->orderPayload())->json('orderId');
        $this->actingAs($this->admin())->post("/admin/orders/{$code}/reject", ['note' => 'TrxID mile ni'])->assertSessionHas('ok');

        $order = Order::where('code', $code)->first();
        $this->assertSame('rejected', $order->status);
        $this->assertSame('TrxID mile ni', $order->note);
        Mail::assertSent(OrderRejected::class);
        $this->get($order->downloadUrl())->assertStatus(410);
    }

    public function test_booking_is_saved_and_emailed_and_managed_in_admin(): void
    {
        Mail::fake();
        $res = $this->postJson('/booking', ['name' => 'Karim Uddin', 'phone' => '+8801712345678', 'date' => '2027-01-15', 'pkg' => 'Core 2', 'msg' => 'Holud'])
            ->assertOk()->assertJson(['ok' => true]);
        Mail::assertSent(BookingEnquiry::class, fn ($m) => $m->b['phone'] === '01712345678');
        $this->postJson('/booking', ['name' => 'K', 'phone' => '1'])->assertStatus(422);

        $code = $res->json('bookingId');
        $e = \App\Models\Enquiry::where('code', $code)->firstOrFail();
        $this->assertSame('01712345678', $e->phone);
        $this->assertSame('2027-01-15', $e->event_date->format('Y-m-d'));
        $this->assertSame('new', $e->status);

        $this->get('/admin/enquiries')->assertRedirect('/admin/login');
        $this->actingAs($this->admin())->get('/admin/enquiries')->assertOk()->assertSee($code);
        $this->get('/admin')->assertSee('Event enquiries')->assertSee($code);
        $this->get("/admin/enquiries/{$code}")->assertOk()->assertSee('Karim Uddin')->assertSee('Holud');
        $this->put("/admin/enquiries/{$code}", ['status' => 'booked', 'admin_note' => 'Advance paid'])->assertSessionHas('ok');
        $this->assertSame('booked', $e->fresh()->status);
        $this->assertNotNull($e->fresh()->contacted_at);
        $this->put("/admin/enquiries/{$code}", ['status' => 'nope'])->assertSessionHasErrors('status');
    }

    public function test_package_and_settings_edits_show_on_site(): void
    {
        $this->actingAs($this->admin());
        $this->put('/admin/packages/sk8', [
            'name_bn' => 'নতুন নাম', 'name_en' => 'SK', 'price' => 599, 'group_label' => 'Limelight SK',
            'features' => "এক\nদুই", 'is_active' => 1,
        ])->assertSessionHas('ok');
        $this->put('/admin/settings', [
            'admin_email' => 'orders@example.com', 'bkash_number' => '01999999999', 'nagad_number' => '01623957895',
            'bank_account' => '1', 'bank_account_name' => 'L', 'bank_name' => 'B', 'bank_branch' => 'G', 'download_days' => 5,
        ])->assertSessionHas('ok');

        $this->get('/presets')->assertSee('নতুন নাম')->assertSee('"p":599', false)->assertSee('01999999999');
    }

    public function test_personalize_adds_group_when_missing(): void
    {
        $xml = str_replace(["   <crs:Group>\n    <rdf:Alt>\n     <rdf:li xml:lang=\"x-default\">SK</rdf:li>\n    </rdf:Alt>\n   </crs:Group>\n"], '', $this->sampleXmp());
        $out = PresetZip::personalize($xml, 'Tag & Co', 'a@b.com', 'LL1');
        $this->assertStringContainsString('<rdf:li xml:lang="x-default">Tag &amp; Co</rdf:li>', $out);
        $this->assertStringContainsString('<!-- Licensed to a@b.com | Order LL1', $out);
    }
}
