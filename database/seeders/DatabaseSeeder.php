<?php

namespace Database\Seeders;

use App\Models\Author;
use App\Models\Book;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Create authors manually
        $author1 = Author::create([
            'name' => 'Gabriel García Márquez',
            'nationality' => 'Colombiana'
        ]);
        
        $author2 = Author::create([
            'name' => 'Mario Vargas Llosa',
            'nationality' => 'Peruana'
        ]);
        
        $author3 = Author::create([
            'name' => 'Isabel Allende',
            'nationality' => 'Chilena'
        ]);
        
        // Create books for author 1
        Book::create([
            'title' => 'Cien años de soledad',
            'summary' => 'Historia de la familia Buendía a lo largo de siete generaciones en el pueblo ficticio de Macondo.',
            'cover' => null,
            'author_id' => $author1->id
        ]);
        
        Book::create([
            'title' => 'El amor en los tiempos del cólera',
            'summary' => 'Historia de amor entre Florentino Ariza y Fermina Daza.',
            'cover' => null,
            'author_id' => $author1->id
        ]);
        
        // Create books for author 2
        Book::create([
            'title' => 'La ciudad y los perros',
            'summary' => 'Historia ambientada en el Colegio Militar Leoncio Prado.',
            'cover' => null,
            'author_id' => $author2->id
        ]);
        
        // Create books for author 3
        Book::create([
            'title' => 'La casa de los espíritus',
            'summary' => 'Historia de la familia Trueba a lo largo de cuatro generaciones.',
            'cover' => null,
            'author_id' => $author3->id
        ]);
    }
}