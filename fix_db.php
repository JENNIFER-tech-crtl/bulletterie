<?php
require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\Category;

$cats = Category::all();
foreach($cats as $cat) {
    echo $cat->id . " - " . $cat->name . " (" . $cat->slug . ")\n";
}

// If there are duplicate Sports or Musique, we will delete the ones without events or merge them.
$musique = Category::where('name', 'like', '%Musique%')->get();
foreach($musique as $m) {
    if ($m->events()->count() == 0) {
        $m->delete();
        echo "Deleted empty Musique ID {$m->id}\n";
    }
}

$sport = Category::where('name', 'like', '%Sport%')->get();
foreach($sport as $s) {
    if ($s->events()->count() == 0 || $s->name === 'Sport') {
        $s->delete();
        echo "Deleted empty Sport ID {$s->id}\n";
    }
}
