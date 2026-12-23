<?php

namespace Database\Seeders;

use App\Models\Product;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $drinks = [
            // --- កាហ្វេ (Coffee) ---
            [
                'name' => 'កាហ្វេទឹកដោះគោទឹកកក',
                'category' => 'coffee',
                'price' => 2.25,
                'description' => 'គ្រាប់កាហ្វេលីងថ្មីៗ លាយជាមួយទឹកដោះគោខាប់រសជាតិឈ្ងុយឆ្ងាញ់',
                'image' => 'https://images.unsplash.com/photo-1517701550927-30cf4ba1dba5?w=600',
                'is_popular' => true,
            ],
            [
                'name' => 'អាមេរីកាណូទឹកកក (Iced Americano)',
                'category' => 'coffee',
                'price' => 2.00,
                'description' => 'អេសប្រេសូសុទ្ធលាយទឹកត្រជាក់ រសជាតិកាហ្វេច្បាស់ មិនផ្អែម',
                'image' => 'https://images.unsplash.com/photo-1514432324607-a09d9b4aefdd?w=600',
                'is_popular' => false,
            ],
            [
                'name' => 'កាហ្វេឡាតេ (Iced Latte)',
                'category' => 'coffee',
                'price' => 2.50,
                'description' => 'កាហ្វេអេសប្រេសូផ្សំជាមួយទឹកដោះគោស្រស់ត្រជាក់ ទន់ភ្លន់ងាយផឹក',
                'image' => 'https://images.unsplash.com/photo-1461023058943-07fcbe16d735?w=600',
                'is_popular' => true,
            ],
            [
                'name' => 'ម៉ូកាសូកូឡាទឹកកក (Iced Mocha)',
                'category' => 'coffee',
                'price' => 2.75,
                'description' => 'ការរួមបញ្ចូលគ្នារវាងកាហ្វេក្រអូប និងសូកូឡាផ្អែមឈ្ងុយ',
                'image' => 'https://images.unsplash.com/photo-1578314675249-a6910f80cc4e?w=600',
                'is_popular' => false,
            ],

            // --- តែទឹកដោះគោ (Milk Tea) ---
            [
                'name' => 'តែទឹកដោះគោគុជស្ករត្នោត',
                'category' => 'Brown Sugar Milk Tea',
                'price' => 2.75,
                'description' => 'តែខ្មៅក្រអូបឈ្ងុយ លាយទឹកដោះគោស្រស់ និងគុជស្ករត្នោតទន់ស្វិត',
                'image' => 'https://images.unsplash.com/photo-1558857563-b371033873b8?w=600',
                'is_popular' => true,
            ],
            [
                'name' => 'តែក្រហមទឹកដោះគោទឹកកក',
                'category' => 'milk_tea',
                'price' => 2.25,
                'description' => 'តែពណ៌ក្រហមឈ្ងុយ លាយទឹកដោះគោខាប់និងទឹកដោះគោស្រស់',
                'image' => 'https://images.unsplash.com/photo-1576092768241-dec231879fc3?w=600',
                'is_popular' => true,
            ],
            [
                'name' => 'តែបៃតងទឹកដោះគោទឹកកក',
                'category' => 'Green Tea',
                'price' => 2.25,
                'description' => 'ក្លិនតែបៃតងក្រអូបប្រហើរ រសជាតិផ្អែមល្មម ផឹកហើយស្រស់ស្រាយ',
                'image' => 'https://tse2.mm.bing.net/th/id/OIP.fvKcKNkhh2KN0PbNDGFdzgHaJQ?r=0&w=1080&h=1350&rs=1&pid=ImgDetMain&o=7&rm=3',
                'is_popular' => false,
            ],

            // --- ភេសជ្ជៈពិសេស / ម៉ាត់ឆា (Special) ---
            [
                'name' => 'តែបៃតងម៉ាត់ឆាឡាតេ (Matcha Latte)',
                'category' => 'special',
                'price' => 3.00,
                'description' => 'ម្សៅតែបៃតងជប៉ុនសុទ្ធ ក្រឡុកជាមួយទឹកដោះគោស្រស់',
                'image' => 'https://images.unsplash.com/photo-1515823064-d6e0c04616a7?w=600',
                'is_popular' => true,
            ],
            [
                'name' => 'សូកូឡាហ្វូមឈីស (Chocolate Cheese Foam)',
                'category' => 'special',
                'price' => 2.85,
                'description' => 'សូកូឡាខាប់ឈ្ងុយ គ្របពីលើដោយហ្វូមឈីសប្រៃផ្អែមទន់រលោង',
                'image' => 'https://images.unsplash.com/photo-1542990253-0d0f5be5f0ed?w=600',
                'is_popular' => false,
            ],
            [
                'name' => 'តែទឹកដោះគោ/ដូងក្រអូប (Coconut Milk Tea)',
                'category' => 'special',
                'price' => 2.75,
                'description' => 'ក្លិនដូងក្រអូបឈ្ងុយ លាយជាមួយតែនិងទឹកដោះគោត្រជាក់',
                'image' => 'https://images.unsplash.com/photo-1544787219-7f47ccb76574?w=600',
                'is_popular' => false,
            ],

            // --- ទឹកផ្លែឈើ (Juice) ---
            [
                'name' => 'ទឹកផាសិនក្រូចឆ្មារទឹកឃ្មុំ',
                'category' => 'juice',
                'price' => 2.00,
                'description' => 'ផ្លែផាសិនស្រស់ៗ ជួយបំបាត់ភាពស្រេកទឹក និងផ្តល់ភាពស្រស់ថ្លា',
                'image' => 'https://images.unsplash.com/photo-1513558161293-cdaf765ed2fd?w=600',
                'is_popular' => false,
            ],
            [
                'name' => 'ទឹកស្ត្របឺរីសូដាត្រជាក់ (Strawberry Soda)',
                'category' => 'juice',
                'price' => 2.25,
                'description' => 'ស្ត្របឺរីផ្អែមជូរ ផ្សំជាមួយសូដាត្រជាក់ហ្គាស ជួយឱ្យស្រស់ស្រាយភ្លាមៗ',
                'image' => 'https://images.unsplash.com/photo-1497534446932-c925b458314e?w=600',
                'is_popular' => true,
            ],
        ];

        foreach ($drinks as $drink) {
            Product::firstOrCreate(['name' => $drink['name']], $drink);
        }
    }
}