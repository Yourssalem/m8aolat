<?php
// Quick diagnostic script - run via: php diagnostic.php
chdir(__DIR__);
require 'vendor/autoload.php';

$app = require 'bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

echo "=== DATABASE DIAGNOSTIC ===\n\n";

// 1. Test connection
try {
    \DB::connection()->getPdo();
    echo "✅ DB Connected: " . \DB::connection()->getDatabaseName() . "\n";
} catch (\Exception $e) {
    echo "❌ DB FAILED: " . $e->getMessage() . "\n";
    exit(1);
}

// 2. Check tables exist
$tables = ['projects', 'clients', 'settings', 'contact_messages'];
foreach ($tables as $table) {
    $exists = \Schema::hasTable($table);
    echo ($exists ? "✅" : "❌") . " Table '$table': " . ($exists ? "EXISTS" : "MISSING") . "\n";
}

echo "\n=== TABLE COLUMNS ===\n";

// 3. Check projects columns
echo "\nProjects columns: ";
$cols = \Schema::getColumnListing('projects');
echo implode(', ', $cols) . "\n";

echo "\nClients columns: ";
$cols = \Schema::getColumnListing('clients');
echo implode(', ', $cols) . "\n";

echo "\nContact Messages columns: ";
$cols = \Schema::getColumnListing('contact_messages');
echo implode(', ', $cols) . "\n";

echo "\n=== DATA COUNTS ===\n";
echo "Projects total:    " . \App\Models\Project::count() . "\n";
echo "Projects published:" . \App\Models\Project::where('is_published', true)->count() . "\n";
echo "Clients total:     " . \App\Models\Client::count() . "\n";
echo "Clients active:    " . \App\Models\Client::where('is_active', true)->count() . "\n";
echo "Settings total:    " . \App\Models\Setting::count() . "\n";
echo "Messages total:    " . \App\Models\ContactMessage::count() . "\n";

echo "\n=== LATEST PROJECTS ===\n";
$projs = \App\Models\Project::orderBy('id', 'desc')->take(3)->get();
if ($projs->isEmpty()) {
    echo "(none)\n";
} else {
    foreach ($projs as $p) {
        echo "  - [{$p->id}] \"{$p->title}\" | type={$p->type} | published=" . ($p->is_published ? 'YES' : 'NO') . " | thumbnail=" . ($p->thumbnail ?: $p->thumbnail_path ?: 'none') . "\n";
    }
}

echo "\n=== LATEST CLIENTS ===\n";
$clients = \App\Models\Client::orderBy('id', 'desc')->take(3)->get();
if ($clients->isEmpty()) {
    echo "(none)\n";
} else {
    foreach ($clients as $c) {
        echo "  - [{$c->id}] \"{$c->name}\" | active=" . ($c->is_active ? 'YES' : 'NO') . " | logo_path=" . ($c->logo_path ?: 'none') . "\n";
    }
}

echo "\n=== SETTINGS ===\n";
$settings = \App\Models\Setting::all();
if ($settings->isEmpty()) {
    echo "(none - settings table is EMPTY)\n";
} else {
    foreach ($settings as $s) {
        echo "  [{$s->key}] = \"{$s->value}\"\n";
    }
}

echo "\n=== STORAGE SYMLINK ===\n";
$symlink = public_path('storage');
echo is_link($symlink) ? "✅ Storage symlink exists\n" : "❌ Storage symlink MISSING\n";

echo "\n=== MODEL FILLABLE CHECK ===\n";
$project = new \App\Models\Project();
echo "Project fillable: " . implode(', ', $project->getFillable()) . "\n";

$client = new \App\Models\Client();
echo "Client fillable: " . implode(', ', $client->getFillable()) . "\n";

$msg = new \App\Models\ContactMessage();
echo "ContactMessage fillable: " . implode(', ', $msg->getFillable()) . "\n";

echo "\n=== DONE ===\n";
