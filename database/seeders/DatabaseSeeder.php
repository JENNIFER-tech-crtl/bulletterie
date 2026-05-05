<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Category;
use App\Models\Event;
use App\Models\TicketType;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Catégories Pro avec images Ticketmaster Style
        $categories = [
            ['name' => 'Concerts', 'icon' => '🎸', 'image' => 'https://images.unsplash.com/photo-1540039155733-5bb30b53aa14?q=80&w=1974&auto=format&fit=crop'],
            ['name' => 'Sports', 'icon' => '⚽', 'image' => 'https://images.unsplash.com/photo-1504450758481-7338eba7524a?q=80&w=2069&auto=format&fit=crop'],
            ['name' => 'Théâtre', 'icon' => '🎭', 'image' => 'https://images.unsplash.com/photo-1503095396549-807a8bc3667c?q=80&w=2071&auto=format&fit=crop'],
            ['name' => 'Festivals', 'icon' => '🎡', 'image' => 'https://images.unsplash.com/photo-1533174072545-7a4b6ad7a6c3?q=80&w=2070&auto=format&fit=crop'],
            ['name' => 'Humour', 'icon' => '🎤', 'image' => 'https://images.unsplash.com/photo-1516280440614-37939bbacd81?q=80&w=2070&auto=format&fit=crop'],
        ];

        foreach ($categories as $cat) {
            Category::updateOrCreate(['name' => $cat['name']], [
                'slug' => Str::slug($cat['name']),
                'icon' => $cat['icon'],
                'image' => $cat['image']
            ]);
        }

        // 2. Création des comptes tests (si inexistants)
        $admin = User::firstOrCreate(['email' => 'admin@eventhub.com'], [
            'name' => 'Admin EventHub',
            'password' => bcrypt('password'),
            'role' => 'Admin'
        ]);

        $organisateur = User::firstOrCreate(['email' => 'org@eventhub.com'], [
            'name' => 'Festiv\'Africa Org',
            'password' => bcrypt('password'),
            'role' => 'Organisateur'
        ]);

        $client = User::firstOrCreate(['email' => 'client@eventhub.com'], [
            'name' => 'Jean Client',
            'password' => bcrypt('password'),
            'role' => 'Client'
        ]);
        
        // 3. Exemple d'événement déjà validé
        $event = Event::create([
            'title' => 'The Rock Legends Tour',
            'slug' => Str::slug('The Rock Legends Tour') . '-' . uniqid(),
            'category_id' => Category::where('name', 'Concerts')->first()->id,
            'date' => now()->addDays(30),
            'venue' => 'Zénith de Paris',
            'city' => 'Paris',
            'description' => 'Un concert exceptionnel regroupant les plus grandes légendes du rock.',
            'thumbnail' => 'https://images.unsplash.com/photo-1493225255756-d9584f8606e9?q=80&w=2070&auto=format&fit=crop',
            'featured' => true,
        ]);

        TicketType::create(['event_id' => $event->id, 'name' => 'Standard', 'price' => 5000, 'capacity' => 200]);
        TicketType::create(['event_id' => $event->id, 'name' => 'VIP', 'price' => 25000, 'capacity' => 50]);
    }
}
