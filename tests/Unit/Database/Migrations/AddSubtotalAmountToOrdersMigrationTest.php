<?php

namespace Tests\Unit\Database\Migrations;

use App\Models\Customer;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class AddSubtotalAmountToOrdersMigrationTest extends TestCase
{
    use RefreshDatabase;

    /**
     * The migration instance.
     *
     * @var \Illuminate\Database\Migrations\Migration
     */
    protected $migration;

    /**
     * Set up the test environment.
     */
    protected function setUp(): void
    {
        parent::setUp();

        // Instantiate the migration class by including the file.
        // For named migration classes, instantiate directly.
        $migrationClass = \Database\Migrations\AddSubtotalAmountToOrdersTable::class;
        $this->migration = new $migrationClass();
    }

    /**
     * Test that the migration adds the column and correctly backfills the data.
     *
     * @return void
     */
    public function test_migration_adds_column_and_calculates_subtotal(): void
    {
        // 1. ARRANGE: Set up the initial database state before the migration.
        // We need a customer and some products for the order items.
        Customer::factory()->create(); // Required by Order factory
        Product::factory()->count(2)->create(); // Required by OrderItem factory

        // Create an order. The 'subtotal_amount' column does not exist yet.
        $order = Order::factory()->create(['subtotal_amount' => null]);

        // Create associated order items.
        OrderItem::factory()->create([
            'order_id' => $order->id,
            'quantity' => 2,
            'unit_price' => 150.00, // 2 * 150 = 300
        ]);
        OrderItem::factory()->create([
            'order_id' => $order->id,
            'quantity' => 1,
            'unit_price' => 50.50,  // 1 * 50.50 = 50.50
        ]);

        // The expected subtotal is 300 + 50.50 = 350.50
        $expectedSubtotal = 350.50;

        // 2. ACT: Run the 'up' method of the migration.
        $this->migration->up();

        // 3. ASSERT: Verify the results.

        // Assert that the column was added to the 'orders' table.
        $this->assertTrue(Schema::hasColumn('orders', 'subtotal_amount'));

        // Refresh the model instance from the database to get the new data.
        $order->refresh();

        // Assert that the subtotal was calculated and saved correctly.
        $this->assertEquals($expectedSubtotal, $order->subtotal_amount);
    }

    /**
     * Test that the migration handles an order with no items.
     *
     * @return void
     */
    public function test_migration_handles_order_with_no_items(): void
    {
        // 1. ARRANGE: Create an order without any items.
        Customer::factory()->create();
        $orderWithNoItems = Order::factory()->create(['subtotal_amount' => null]);

        // 2. ACT: Run the 'up' method of the migration.
        $this->migration->up();

        // 3. ASSERT: Verify the results.
        $this->assertTrue(Schema::hasColumn('orders', 'subtotal_amount'));

        // Refresh the model instance.
        $orderWithNoItems->refresh();

        // Assert that the subtotal is 0.00.
        $this->assertEquals(0.00, $orderWithNoItems->subtotal_amount);
    }

    /**
     * Test that the migration correctly backfills multiple orders.
     *
     * @return void
     */
    public function test_migration_backfills_multiple_orders(): void
    {
        // 1. ARRANGE: Create multiple orders with different items.
        Customer::factory()->create();
        Product::factory()->count(3)->create();

        // Order 1
        $order1 = Order::factory()->create(['subtotal_amount' => null]);
        OrderItem::factory()->create([
            'order_id' => $order1->id,
            'quantity' => 1,
            'unit_price' => 100.00, // Subtotal: 100.00
        ]);

        // Order 2 (no items)
        $order2 = Order::factory()->create(['subtotal_amount' => null]);

        // Order 3
        $order3 = Order::factory()->create(['subtotal_amount' => null]);
        OrderItem::factory()->create([
            'order_id' => $order3->id,
            'quantity' => 3,
            'unit_price' => 25.00, // 75.00
        ]);
        OrderItem::factory()->create([
            'order_id' => $order3->id,
            'quantity' => 2,
            'unit_price' => 10.00,  // 20.00
        ]); // Subtotal: 95.00

        // Order 4 (with a zero-quantity item)
        $order4 = Order::factory()->create(['subtotal_amount' => null]);
        OrderItem::factory()->create([
            'order_id' => $order4->id,
            'quantity' => 5,
            'unit_price' => 10.00, // 50.00
        ]);
        OrderItem::factory()->create([
            'order_id' => $order4->id,
            'quantity' => 0, // This should not affect the total
            'unit_price' => 1000.00,
        ]); // Subtotal: 50.00

        // 2. ACT: Run the migration.
        $this->migration->up();

        // 3. ASSERT: Check each order's subtotal.
        $this->assertEquals(100.00, $order1->fresh()->subtotal_amount);
        $this->assertEquals(0.00, $order2->fresh()->subtotal_amount);
        $this->assertEquals(95.00, $order3->fresh()->subtotal_amount);
        $this->assertEquals(50.00, $order4->fresh()->subtotal_amount);
    }


    /**
     * Test that the 'down' migration correctly removes the column.
     *
     * @return void
     */
    public function test_rollback_migration_drops_column(): void
    {
        // 1. ARRANGE: First, run the 'up' migration to ensure the column exists.
        $this->migration->up();
        $this->assertTrue(Schema::hasColumn('orders', 'subtotal_amount'));

        // 2. ACT: Run the 'down' method of the migration.
        $this->migration->down();

        // 3. ASSERT: Verify that the column has been removed.
        $this->assertFalse(Schema::hasColumn('orders', 'subtotal_amount'));
    }
}
