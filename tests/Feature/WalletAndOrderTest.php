<?php

namespace Tests\Feature;

use App\Models\Asset;
use App\Models\Order;
use App\Models\User;
use Illuminate\Support\Facades\Artisan;
use Tests\TestCase;

class WalletAndOrderTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        Artisan::call('migrate:fresh', ['--force' => true]);
    }

    public function test_guest_is_redirected_from_wallet_to_login(): void
    {
        $this->get('/wallet')->assertRedirect('/login');
    }

    public function test_signed_in_user_sees_zero_mad_wallet(): void
    {
        $user = User::create([
            'name' => 'Test User',
            'email' => 'test@example.com',
            'password' => 'password',
        ]);

        $this->actingAs($user)
            ->get('/wallet')
            ->assertOk()
            ->assertSee('Available balance')
            ->assertSee('0.00 MAD');

        $this->assertDatabaseHas('wallets', [
            'user_id' => $user->id,
            'currency' => 'MAD',
        ]);
    }

    public function test_guest_cannot_place_an_order(): void
    {
        $asset = Asset::create([
            'symbol' => 'ATW',
            'name' => 'Attijariwafa Bank',
            'exchange' => 'Casablanca',
            'is_active' => true,
        ]);

        $this->post('/trading/orders', [
            'asset_id' => $asset->id,
            'type' => 'buy',
            'quantity' => 10,
            'price' => 500,
        ])->assertRedirect('/login');

        $this->assertDatabaseCount('orders', 0);
    }

    public function test_order_is_saved_as_pending_and_does_not_move_wallet_funds(): void
    {
        $user = User::create([
            'name' => 'Test User',
            'email' => 'test@example.com',
            'password' => 'password',
        ]);

        $asset = Asset::create([
            'symbol' => 'ATW',
            'name' => 'Attijariwafa Bank',
            'exchange' => 'Casablanca',
            'is_active' => true,
        ]);

        // Create the wallet with a balance to prove it is not changed by an order.
        $user->wallet()->create(['balance' => 1000, 'currency' => 'MAD']);

        $this->actingAs($user)
            ->post('/trading/orders', [
                'asset_id' => $asset->id,
                'type' => 'buy',
                'quantity' => 10,
                'price' => 500,
            ])
            ->assertRedirect(route('trading.dashboard'));

        $order = Order::first();
        $this->assertNotNull($order);
        $this->assertEquals($user->id, $order->user_id);
        $this->assertEquals('pending', $order->status);
        $this->assertEquals('buy', $order->type);

        $this->assertEquals(1000, (float) $user->wallet()->first()->balance);
    }

    public function test_dashboard_shows_order_form_only_to_signed_in_users(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertSee('Sign in to place an order');

        $user = User::create([
            'name' => 'Test User',
            'email' => 'test@example.com',
            'password' => 'password',
        ]);

        $this->actingAs($user)
            ->get('/')
            ->assertOk()
            ->assertSee('Place an order')
            ->assertSee('Limit price per asset')
            ->assertSee('Orders are saved as pending requests.');
    }
}
