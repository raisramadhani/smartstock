<?php

namespace Tests\Feature;

use App\Models\Product;
use App\Models\ProductVariant;
use App\Models\Size;
use App\Models\StockMovement;
use App\Models\User;
use App\Models\Variant;
use App\Models\VariantSize;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class StockOpnameTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->artisan('migrate:fresh');
    }

    public function test_stock_adjustment_decreases_stock_correctly_when_quantity_is_negative()
    {
        // Create test data
        $product = Product::create(['name' => 'Test Product']);
        $variant = Variant::create(['name' => 'Test Variant']);
        $size = Size::create(['name' => 'M']);
        $productVariant = ProductVariant::create([
            'product_id' => $product->id,
            'variant_id' => $variant->id,
        ]);
        $variantSize = VariantSize::create([
            'product_variant_id' => $productVariant->id,
            'size_id' => $size->id,
            'current_stock' => 15, // System stock is 15
            'production_cost' => 50000,
            'selling_price' => 75000,
        ]);

        // Create stock movement for adjustment with negative quantity
        $stockMovement = StockMovement::create([
            'variant_size_id' => $variantSize->id,
            'quantity' => -1, // Should decrease by 1 (physical=14, system=15, diff=-1)
            'type' => 'adjustment',
            'note' => 'Adjustment by stock opname',
            'production_cost' => 50000,
            'original_price' => 75000,
            'final_price' => 75000,
            'movement_at' => now(),
        ]);

        // Refresh the variant size to get updated stock
        $variantSize->refresh();

        // Assert that the current stock is now 14, not 29
        $this->assertEquals(14, $variantSize->current_stock, 
            "Stock should be 14 after negative adjustment, but got {$variantSize->current_stock}");
    }

    public function test_stock_adjustment_increases_stock_correctly_when_quantity_is_positive()
    {
        // Create test data
        $product = Product::create(['name' => 'Test Product']);
        $variant = Variant::create(['name' => 'Test Variant']);
        $size = Size::create(['name' => 'M']);
        $productVariant = ProductVariant::create([
            'product_id' => $product->id,
            'variant_id' => $variant->id,
        ]);
        $variantSize = VariantSize::create([
            'product_variant_id' => $productVariant->id,
            'size_id' => $size->id,
            'current_stock' => 15, // System stock is 15
            'production_cost' => 50000,
            'selling_price' => 75000,
        ]);

        // Create stock movement for adjustment with positive quantity
        $stockMovement = StockMovement::create([
            'variant_size_id' => $variantSize->id,
            'quantity' => 5, // Should increase by 5 (physical=20, system=15, diff=5)
            'type' => 'adjustment',
            'note' => 'Adjustment by stock opname',
            'production_cost' => 50000,
            'original_price' => 75000,
            'final_price' => 75000,
            'movement_at' => now(),
        ]);

        // Refresh the variant size to get updated stock
        $variantSize->refresh();

        // Assert that the current stock is now 20
        $this->assertEquals(20, $variantSize->current_stock, 
            "Stock should be 20 after positive adjustment, but got {$variantSize->current_stock}");
    }

    public function test_stock_movement_update_handles_negative_quantities_correctly()
    {
        // Create test data
        $product = Product::create(['name' => 'Test Product']);
        $variant = Variant::create(['name' => 'Test Variant']);
        $size = Size::create(['name' => 'M']);
        $productVariant = ProductVariant::create([
            'product_id' => $product->id,
            'variant_id' => $variant->id,
        ]);
        $variantSize = VariantSize::create([
            'product_variant_id' => $productVariant->id,
            'size_id' => $size->id,
            'current_stock' => 15, // System stock is 15
            'production_cost' => 50000,
            'selling_price' => 75000,
        ]);

        // Create initial stock movement
        $stockMovement = StockMovement::create([
            'variant_size_id' => $variantSize->id,
            'quantity' => 0, // Start with 0
            'type' => 'adjustment',
            'note' => 'Initial adjustment',
            'production_cost' => 50000,
            'original_price' => 75000,
            'final_price' => 75000,
            'movement_at' => now(),
        ]);

        $variantSize->refresh();
        $this->assertEquals(15, $variantSize->current_stock, "Stock should remain 15 after 0 adjustment");

        // Update the movement to negative quantity (this triggers updated observer)
        $stockMovement->update(['quantity' => -1]);

        $variantSize->refresh();
        
        // Assert that the current stock is now 14 (15 + (-1) = 14)
        $this->assertEquals(14, $variantSize->current_stock, 
            "Stock should be 14 after updating to negative adjustment, but got {$variantSize->current_stock}");
    }
}