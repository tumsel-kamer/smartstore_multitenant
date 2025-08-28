<?php

namespace Tests\Feature\Banking;

use App\Models\BankAccount;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;

class BankAccountTest extends TestCase
{
    use RefreshDatabase, WithFaker;

    protected User $user;

    protected function setUp(): void
    {
        parent::setUp();
        $this->user = User::factory()->create();
    }

    public function test_user_can_view_bank_accounts_index()
    {
        $accounts = BankAccount::factory()->count(3)->for($this->user)->create();

        $response = $this->actingAs($this->user)
                        ->get(route('banking.accounts.index'));

        $response->assertStatus(200);
        $response->assertViewIs('banking.accounts.index');
        $response->assertViewHas('accounts');
    }

    public function test_user_can_create_bank_account()
    {
        $accountData = [
            'account_name' => 'Test Account',
            'account_number' => '1234567890',
            'bank_name' => 'Test Bank',
            'account_type' => 'checking',
            'currency' => 'XAF',
            'initial_balance' => 1000.00,
            'is_active' => true,
            'notes' => 'Test notes'
        ];

        $response = $this->actingAs($this->user)
                        ->post(route('banking.accounts.store'), $accountData);

        $response->assertRedirect();
        $this->assertDatabaseHas('bank_accounts', [
            'account_name' => 'Test Account',
            'account_number' => '1234567890',
            'user_id' => $this->user->id
        ]);
    }

    public function test_user_can_view_bank_account_details()
    {
        $account = BankAccount::factory()->for($this->user)->create();

        $response = $this->actingAs($this->user)
                        ->get(route('banking.accounts.show', $account));

        $response->assertStatus(200);
        $response->assertViewIs('banking.accounts.show');
        $response->assertViewHas('account', $account);
    }

    public function test_user_can_update_bank_account()
    {
        $account = BankAccount::factory()->for($this->user)->create();
        
        $updateData = [
            'account_name' => 'Updated Account Name',
            'account_number' => $account->account_number,
            'bank_name' => $account->bank_name,
            'account_type' => $account->account_type,
            'currency' => $account->currency,
            'balance' => 2000.00,
            'is_active' => false
        ];

        $response = $this->actingAs($this->user)
                        ->put(route('banking.accounts.update', $account), $updateData);

        $response->assertRedirect();
        $this->assertDatabaseHas('bank_accounts', [
            'id' => $account->id,
            'account_name' => 'Updated Account Name',
            'is_active' => false
        ]);
    }

    public function test_user_can_toggle_account_status()
    {
        $account = BankAccount::factory()->for($this->user)->create(['is_active' => true]);

        $response = $this->actingAs($this->user)
                        ->patch(route('banking.accounts.toggle-status', $account));

        $response->assertRedirect();
        $account->refresh();
        $this->assertFalse($account->is_active);
    }

    public function test_user_cannot_view_other_users_accounts()
    {
        $otherUser = User::factory()->create();
        $account = BankAccount::factory()->for($otherUser)->create();

        $response = $this->actingAs($this->user)
                        ->get(route('banking.accounts.show', $account));

        $response->assertStatus(403);
    }

    public function test_account_number_must_be_unique()
    {
        BankAccount::factory()->for($this->user)->create(['account_number' => '1234567890']);

        $accountData = [
            'account_name' => 'Test Account 2',
            'account_number' => '1234567890', // Même numéro
            'bank_name' => 'Test Bank',
            'account_type' => 'checking',
            'currency' => 'XAF',
        ];

        $response = $this->actingAs($this->user)
                        ->post(route('banking.accounts.store'), $accountData);

        $response->assertSessionHasErrors('account_number');
    }

    public function test_account_validation_rules()
    {
        $response = $this->actingAs($this->user)
                        ->post(route('banking.accounts.store'), []);

        $response->assertSessionHasErrors([
            'account_name',
            'account_number',
            'bank_name',
            'account_type',
            'currency'
        ]);
    }

    public function test_account_can_be_deleted_when_no_transactions()
    {
        $account = BankAccount::factory()->for($this->user)->create();

        $this->assertTrue($account->canBeDeleted());

        $response = $this->actingAs($this->user)
                        ->delete(route('banking.accounts.destroy', $account));

        $response->assertRedirect();
        $this->assertSoftDeleted('bank_accounts', ['id' => $account->id]);
    }
}