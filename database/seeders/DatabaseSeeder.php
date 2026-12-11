<?php

namespace Database\Seeders;

use App\Models\Book;
use App\Models\Category;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@kalakata.test'],
            [
                'name' => 'Admin Kala & Kata',
                'role' => 'admin',
                'password' => Hash::make('password'),
            ]
        );

        User::updateOrCreate(
            ['email' => 'staff@kalakata.test'],
            [
                'name' => 'Staff Kala & Kata',
                'role' => 'staff',
                'password' => Hash::make('password'),
            ]
        );

        $categories = [
            'Novel Fiksi',
            'Sejarah & Budaya',
            'Sains & Teknologi',
            'Pengembangan Diri',
        ];

        $categoryIds = [];
        foreach ($categories as $name) {
            $category = Category::firstOrCreate(['nama_kategori' => $name]);
            $categoryIds[$name] = $category->id;
        }

        if (Book::count() === 0) {
            $books = [
                [
                    'judul' => 'Laut Bercerita',
                    'penulis' => 'Leila S. Chudori',
                    'penerbit' => 'Kepustakaan Populer Gramedia',
                    'category_id' => $categoryIds['Novel Fiksi'],
                    'harga' => 115000,
                    'stok' => 12,
                ],
                [
                    'judul' => 'Bumi Manusia',
                    'penulis' => 'Pramoedya Ananta Toer',
                    'penerbit' => 'Lentera Dipantara',
                    'category_id' => $categoryIds['Novel Fiksi'],
                    'harga' => 135000,
                    'stok' => 4,
                ],
                [
                    'judul' => 'Cantik Itu Luka',
                    'penulis' => 'Eka Kurniawan',
                    'penerbit' => 'Gramedia Pustaka Utama',
                    'category_id' => $categoryIds['Novel Fiksi'],
                    'harga' => 125000,
                    'stok' => 8,
                ],
                [
                    'judul' => 'Sapiens: Riwayat Singkat Umat Manusia',
                    'penulis' => 'Yuval Noah Harari',
                    'penerbit' => 'Kepustakaan Populer Gramedia',
                    'category_id' => $categoryIds['Sejarah & Budaya'],
                    'harga' => 145000,
                    'stok' => 3,
                ],
                [
                    'judul' => 'Sejarah Dunia yang Disembunyikan',
                    'penulis' => 'Jonathan Black',
                    'penerbit' => 'Pustaka Alvabet',
                    'category_id' => $categoryIds['Sejarah & Budaya'],
                    'harga' => 160000,
                    'stok' => 6,
                ],
                [
                    'judul' => 'Clean Code',
                    'penulis' => 'Robert C. Martin',
                    'penerbit' => 'Pearson',
                    'category_id' => $categoryIds['Sains & Teknologi'],
                    'harga' => 280000,
                    'stok' => 2,
                ],
                [
                    'judul' => 'Cosmos',
                    'penulis' => 'Carl Sagan',
                    'penerbit' => 'Kepustakaan Populer Gramedia',
                    'category_id' => $categoryIds['Sains & Teknologi'],
                    'harga' => 130000,
                    'stok' => 10,
                ],
                [
                    'judul' => 'Atomic Habits',
                    'penulis' => 'James Clear',
                    'penerbit' => 'Gramedia Pustaka Utama',
                    'category_id' => $categoryIds['Pengembangan Diri'],
                    'harga' => 108000,
                    'stok' => 15,
                ],
                [
                    'judul' => 'Filosofi Teras',
                    'penulis' => 'Henry Manampiring',
                    'penerbit' => 'Kompas',
                    'category_id' => $categoryIds['Pengembangan Diri'],
                    'harga' => 98000,
                    'stok' => 5,
                ],
            ];

            foreach ($books as $book) {
                Book::create($book);
            }
        }
    }
}
