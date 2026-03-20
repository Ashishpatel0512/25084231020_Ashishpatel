<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        DB::statement('SET FOREIGN_KEY_CHECKS=0;');
        DB::table('products')->truncate();
        DB::table('categories')->truncate();
        DB::statement('SET FOREIGN_KEY_CHECKS=1;');

        DB::table('categories')->insert([
            ['name'=>'Electronics',  'description'=>'Electronic gadgets and devices',    'created_at'=>now(),'updated_at'=>now()],
            ['name'=>'Clothing',     'description'=>'Men and Women clothing items',       'created_at'=>now(),'updated_at'=>now()],
            ['name'=>'Groceries',    'description'=>'Daily use food and grocery items',   'created_at'=>now(),'updated_at'=>now()],
            ['name'=>'Furniture',    'description'=>'Home and office furniture',          'created_at'=>now(),'updated_at'=>now()],
            ['name'=>'Sports',       'description'=>'Sports and fitness equipment',       'created_at'=>now(),'updated_at'=>now()],
        ]);

        DB::table('products')->insert([
            ['category_id'=>1,'name'=>'Samsung Galaxy M34','sku'=>'ELC-001','description'=>'6GB RAM, 128GB Storage, 6000mAh battery','price'=>18999,'quantity'=>25,'low_stock_alert'=>5, 'status'=>'active','created_at'=>now(),'updated_at'=>now()],
            ['category_id'=>1,'name'=>'boAt Rockerz 450',  'sku'=>'ELC-002','description'=>'Wireless Bluetooth Headphones 15hr battery','price'=>1299, 'quantity'=>8, 'low_stock_alert'=>10,'status'=>'active','created_at'=>now(),'updated_at'=>now()],
            ['category_id'=>1,'name'=>'HP Laptop 15s',     'sku'=>'ELC-003','description'=>'Intel i5, 8GB RAM, 512GB SSD, Windows 11','price'=>52999,'quantity'=>3, 'low_stock_alert'=>5, 'status'=>'active','created_at'=>now(),'updated_at'=>now()],
            ['category_id'=>2,'name'=>'Men Casual T-Shirt','sku'=>'CLT-001','description'=>'100% Cotton, Available in S/M/L/XL',      'price'=>499,  'quantity'=>50,'low_stock_alert'=>10,'status'=>'active','created_at'=>now(),'updated_at'=>now()],
            ['category_id'=>2,'name'=>'Women Kurti Set',   'sku'=>'CLT-002','description'=>'Designer printed kurti with dupatta',     'price'=>899,  'quantity'=>7, 'low_stock_alert'=>10,'status'=>'active','created_at'=>now(),'updated_at'=>now()],
            ['category_id'=>3,'name'=>'Tata Salt 1kg',     'sku'=>'GRC-001','description'=>'Iodized salt, 1kg pack',                  'price'=>28,   'quantity'=>200,'low_stock_alert'=>20,'status'=>'active','created_at'=>now(),'updated_at'=>now()],
            ['category_id'=>3,'name'=>'Aashirvaad Atta 5kg','sku'=>'GRC-002','description'=>'Whole wheat flour, 5kg pack',            'price'=>245,  'quantity'=>4, 'low_stock_alert'=>15,'status'=>'active','created_at'=>now(),'updated_at'=>now()],
            ['category_id'=>4,'name'=>'Office Chair',      'sku'=>'FRN-001','description'=>'Ergonomic mesh chair with lumbar support','price'=>7499, 'quantity'=>12,'low_stock_alert'=>3, 'status'=>'active','created_at'=>now(),'updated_at'=>now()],
            ['category_id'=>5,'name'=>'Cosco Cricket Bat', 'sku'=>'SPT-001','description'=>'Kashmir willow, full size cricket bat',   'price'=>899,  'quantity'=>2, 'low_stock_alert'=>5, 'status'=>'active','created_at'=>now(),'updated_at'=>now()],
            ['category_id'=>5,'name'=>'Yoga Mat',          'sku'=>'SPT-002','description'=>'Anti-slip 6mm thick yoga mat with bag',   'price'=>599,  'quantity'=>18,'low_stock_alert'=>5, 'status'=>'active','created_at'=>now(),'updated_at'=>now()],
        ]);
    }
}
