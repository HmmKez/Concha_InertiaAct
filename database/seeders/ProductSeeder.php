<?php
namespace Database\Seeders;

use App\Models\Inventory;
use App\Models\Product;
use App\Models\Supplier;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        $suppliers = [
            ['name' => 'TechParts Co.',      'email' => 'contact@techparts.com',   'phone' => '+1-555-0101', 'address' => '123 Tech Ave, Silicon Valley'],
            ['name' => 'GlobalSupply Ltd.',  'email' => 'info@globalsupply.com',   'phone' => '+1-555-0202', 'address' => '456 Trade Blvd, New York'],
            ['name' => 'FastShip Inc.',      'email' => 'sales@fastship.com',      'phone' => '+1-555-0303', 'address' => '789 Logistics St, Chicago'],
        ];

        foreach ($suppliers as $s) {
            Supplier::firstOrCreate(['email' => $s['email']], $s);
        }

        $supplier1 = Supplier::where('email', 'contact@techparts.com')->first();
        $supplier2 = Supplier::where('email', 'info@globalsupply.com')->first();
        $supplier3 = Supplier::where('email', 'sales@fastship.com')->first();

        $products = [
            ['supplier_id' => $supplier1->id, 'name' => 'Wireless Mouse',        'sku' => 'WM-001', 'price' => 29.99,  'category' => 'Electronics',  'description' => 'Ergonomic wireless mouse with 2.4GHz connectivity.'],
            ['supplier_id' => $supplier1->id, 'name' => 'Mechanical Keyboard',   'sku' => 'MK-002', 'price' => 89.99,  'category' => 'Electronics',  'description' => 'Tenkeyless mechanical keyboard with blue switches.'],
            ['supplier_id' => $supplier1->id, 'name' => 'USB-C Hub 7-in-1',      'sku' => 'UC-003', 'price' => 45.00,  'category' => 'Electronics',  'description' => 'Multiport USB-C hub with HDMI, SD, and USB-A ports.'],
            ['supplier_id' => $supplier1->id, 'name' => 'LED Monitor 24"',       'sku' => 'LM-004', 'price' => 199.99, 'category' => 'Electronics',  'description' => 'Full HD IPS panel, 75Hz refresh rate.'],
            ['supplier_id' => $supplier2->id, 'name' => 'Office Chair',          'sku' => 'OC-005', 'price' => 249.00, 'category' => 'Furniture',    'description' => 'Ergonomic mesh back office chair with lumbar support.'],
            ['supplier_id' => $supplier2->id, 'name' => 'Standing Desk',         'sku' => 'SD-006', 'price' => 399.00, 'category' => 'Furniture',    'description' => 'Electric height-adjustable standing desk, 140cm.'],
            ['supplier_id' => $supplier2->id, 'name' => 'Whiteboard 90x60',      'sku' => 'WB-007', 'price' => 59.99,  'category' => 'Office',       'description' => 'Magnetic dry-erase whiteboard with aluminum frame.'],
            ['supplier_id' => $supplier2->id, 'name' => 'Notebook Pack x5',      'sku' => 'NB-008', 'price' => 14.99,  'category' => 'Stationery',   'description' => 'Set of 5 A5 ruled notebooks, 120 pages each.'],
            ['supplier_id' => $supplier3->id, 'name' => 'Webcam 1080p',          'sku' => 'WC-009', 'price' => 79.99,  'category' => 'Electronics',  'description' => 'Full HD webcam with built-in noise-canceling mic.'],
            ['supplier_id' => $supplier3->id, 'name' => 'Headset Pro',           'sku' => 'HS-010', 'price' => 119.00, 'category' => 'Electronics',  'description' => 'Over-ear headset with USB and 3.5mm dual connectivity.'],
            ['supplier_id' => $supplier3->id, 'name' => 'Desk Lamp LED',         'sku' => 'DL-011', 'price' => 34.99,  'category' => 'Office',       'description' => 'Touch-sensitive LED desk lamp with 3 color temperatures.'],
            ['supplier_id' => $supplier3->id, 'name' => 'Cable Management Kit',  'sku' => 'CM-012', 'price' => 19.99,  'category' => 'Accessories',  'description' => 'Velcro straps, cable clips, and sleeves bundle.'],
        ];

        foreach ($products as $p) {
            $product = Product::firstOrCreate(['sku' => $p['sku']], $p);
            // Create inventory for each product if not yet exists
            if (!$product->inventory) {
                Inventory::create([
                    'product_id'    => $product->id,
                    'quantity'      => rand(5, 150),
                    'reorder_level' => rand(5, 20),
                    'location'      => 'Warehouse ' . chr(rand(65, 67)) . ', Shelf ' . rand(1, 10),
                ]);
            }
        }
    }
}