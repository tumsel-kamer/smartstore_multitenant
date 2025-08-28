<?php

namespace Tests\Unit\Models;

use App\Models\BankAccount;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class BankAccountTest extends TestCase
{
    use RefreshDatabase;

    public function test_bank_account_belongs_to_user()
    {
        $user = User::factory()->create();
        $account = BankAccount::factory()->for($user)->create();

        $this->assertInstanceOf(User::class, $account->user);
        $this->assertEquals($user->id, $account->user->id);
    }

    public function test_formatted_balance_accessor()
    {
        $account = BankAccount::factory()->create([
            'balance' => 1234.56,
            'currency' => 'XAF'
        ]);

        $this->assertEquals('1,234.56 XAF', $account->formatted_balance);
    }

    public function test_status_text_accessor()
    {
        $activeAccount = BankAccount::factory()->create(['is_active' => true]);
        $inactiveAccount = BankAccount::factory()->create(['is_active' => false]);

        $this->assertEquals('Actif', $activeAccount->status_text);
        $this->assertEquals('Inactif', $inactiveAccount->status_text);
    }

    public function test_account_type_text_accessor()
    {
        $checkingAccount = BankAccount::factory()->create(['account_type' => 'checking']);
        $savingsAccount = BankAccount::factory()->create(['account_type' => 'savings']);
        $mobileMoneyAccount = BankAccount::factory()->create(['account_type' => 'mobile_money']);

        $this->assertEquals('Compte Courant', $checkingAccount->account_type_text);
        $this->assertEquals('Compte Épargne', $savingsAccount->account_type_text);
        $this->assertEquals('Mobile Money', $mobileMoneyAccount->account_type_text);
    }

    public function test_active_scope()
    {
        BankAccount::factory()->count(3)->create(['is_active' => true]);
        BankAccount::factory()->count(2)->create(['is_active' => false]);

        $activeAccounts = BankAccount::active()->get();

        $this->assertCount(3, $activeAccounts);
        $this->assertTrue($activeAccounts->every(fn($account) => $account->is_active));
    }

    public function test_inactive_scope()
    {
        BankAccount::factory()->count(3)->create(['is_active' => true]);
        BankAccount::factory()->count(2)->create(['is_active' => false]);

        $inactiveAccounts = BankAccount::inactive()->get();

        $this->assertCount(2, $inactiveAccounts);
        $this->assertTrue($inactiveAccounts->every(fn($account) => !$account->is_active));
    }

    public function test_update_balance_method()
    {
        $account = BankAccount::factory()->create(['balance' => 1000]);

        // Test addition
        $account->updateBalance(500, 'add');
        $this->assertEquals(1500, $account->balance);

        // Test subtraction
        $account->updateBalance(200, 'subtract');
        $this->assertEquals(1300, $account->balance);

        // Test set
        $account->updateBalance(800, 'set');
        $this->assertEquals(800, $account->balance);
    }

    public function test_can_be_deleted_method()
    {
        $account = BankAccount::factory()->create();

        // Sans transactions, peut être supprimé
        $this->assertTrue($account->canBeDeleted());

        // Avec des dépôts ou transactions, ne peut pas être supprimé
        // (nécessiterait les modèles BankDeposit et BankTransaction)
    }

    public function test_get_account_types_static_method()
    {
        $types = BankAccount::getAccountTypes();

        $this->assertIsArray($types);
        $this->assertArrayHasKey('checking', $types);
        $this->assertArrayHasKey('savings', $types);
        $this->assertArrayHasKey('mobile_money', $types);
    }

    public function test_get_common_currencies_static_method()
    {
        $currencies = BankAccount::getCommonCurrencies();

        $this->assertIsArray($currencies);
        $this->assertArrayHasKey('XAF', $currencies);
        $this->assertArrayHasKey('EUR', $currencies);
        $this->assertArrayHasKey('USD', $currencies);
    }
}