<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

class CreateCurrentStockDetailsView extends Migration
{
    public function up(): void
    {
        DB::statement("DROP VIEW IF EXISTS current_stock_details");

        DB::statement("
            CREATE VIEW current_stock_details AS
            SELECT
                vs.id AS variant_size_id,
                p.name AS product_name,
                v.name AS variant_name,
                s.name AS size_name,
                SUM(CASE WHEN sm.type = 'sold' THEN sm.quantity ELSE 0 END) AS stock_sold,
                SUM(CASE WHEN sm.type = 'production_in' THEN sm.quantity ELSE 0 END) AS stock_production_in,
                SUM(CASE WHEN sm.type = 'return_in' THEN sm.quantity ELSE 0 END) AS stock_return_in,
                SUM(CASE WHEN sm.type = 'adjustment' THEN sm.quantity ELSE 0 END) AS stock_adjustment,
                SUM(sm.quantity) AS total_stock
            FROM
                stock_movements sm
            JOIN
                variant_sizes vs ON vs.id = sm.variant_size_id
            JOIN
                products p ON p.id = vs.product_variant_id
            JOIN
                product_variants pv ON pv.id = vs.product_variant_id
            JOIN
                variants v ON v.id = pv.variant_id
            JOIN
                sizes s ON s.id = vs.size_id
            GROUP BY
                vs.id, p.name, v.name, s.name;
        ");
    }

    public function down(): void
    {
        DB::statement("DROP VIEW IF EXISTS current_stock_details");
    }
}
