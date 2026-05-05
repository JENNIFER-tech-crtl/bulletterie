<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Event;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    public function show($id)
    {
        $category = Category::findOrFail($id);
        
        $events = Event::with('ticketTypes')
            ->where('category_id', $id)
            ->where('status', 'published')
            ->latest()
            ->get();

        return view('categories.show', compact('category', 'events'));
    }
}
