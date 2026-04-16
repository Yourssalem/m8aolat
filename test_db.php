<?php
require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use App\Models\Project;
use App\Models\Client;
use App\Models\Setting;
use App\Models\ContactMessage;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

echo "=== DATABASE DIAGNOSTIC ===\n\n";

// 1. Test connection
try {
    DB::connection()->getPdo();
    echo "[OK] Database connected: " . DB::connection()->getDatabaseName() . "\n";
} catch (\Exception $e) {
    echo "[FAIL] DB connection: " . $e->getMessage() . "\n";
    exit(1);
}

// 2. Check tables exist
$tables = ['projects', 'clients', 'settings', 'contact_messages'];
foreach ($tables as $t) {
    echo Schema::hasTable($t) ? "[OK] Table '$t' exists\n" : "[FAIL] Table '$t' MISSING\n";
}

// 3. Check columns
echo "\n=== COLUMNS CHECK ===\n";
$projectCols = Schema::getColumnListing('projects');
echo "projects columns: " . implode(', ', $projectCols) . "\n";
$clientCols = Schema::getColumnListing('clients');
echo "clients columns: " . implode(', ', $clientCols) . "\n";
$settingCols = Schema::getColumnListing('settings');
echo "settings columns: " . implode(', ', $settingCols) . "\n";
$msgCols = Schema::getColumnListing('contact_messages');
echo "contact_messages columns: " . implode(', ', $msgCols) . "\n";

// 4. Test CRUD
echo "\n=== CRUD TEST ===\n";

// Test Project create
try {
    $p = Project::create([
        'title' => 'DB Test Project',
        'slug' => 'db-test-' . time(),
        'type' => 'image',
        'is_published' => true,
        'sort_order' => 0,
    ]);
    echo "[OK] Project created, ID: {$p->id}\n";
    $p->delete();
    echo "[OK] Project deleted\n";
} catch (\Exception $e) {
    echo "[FAIL] Project create: " . $e->getMessage() . "\n";
}

// Test Client create
try {
    $c = Client::create([
        'name' => 'DB Test Client',
        'icon' => 'fas fa-building',
        'is_active' => true,
        'sort_order' => 0,
    ]);
    echo "[OK] Client created, ID: {$c->id}\n";
    $c->delete();
    echo "[OK] Client deleted\n";
} catch (\Exception $e) {
    echo "[FAIL] Client create: " . $e->getMessage() . "\n";
}

// Test Setting
try {
    Setting::set('test_key', 'test_value');
    $val = Setting::get('test_key');
    echo $val === 'test_value' ? "[OK] Setting set/get works\n" : "[FAIL] Setting get returned: $val\n";
    Setting::where('key', 'test_key')->delete();
} catch (\Exception $e) {
    echo "[FAIL] Setting: " . $e->getMessage() . "\n";
}

// 5. Current data counts
echo "\n=== CURRENT DATA ===\n";
echo "Projects: " . Project::count() . "\n";
echo "Clients: " . Client::count() . "\n";
echo "Settings: " . Setting::count() . "\n";
echo "Messages: " . ContactMessage::count() . "\n";

// 6. Check Project fillable vs columns
echo "\n=== FILLABLE CHECK ===\n";
$pModel = new Project();
$missingFillable = array_diff($projectCols, array_merge($pModel->getFillable(), ['id', 'created_at', 'updated_at']));
if (!empty($missingFillable)) {
    echo "[WARN] Project columns NOT in fillable: " . implode(', ', $missingFillable) . "\n";
} else {
    echo "[OK] Project fillable matches columns\n";
}

$cModel = new Client();
$missingFillable2 = array_diff($clientCols, array_merge($cModel->getFillable(), ['id', 'created_at', 'updated_at']));
if (!empty($missingFillable2)) {
    echo "[WARN] Client columns NOT in fillable: " . implode(', ', $missingFillable2) . "\n";
} else {
    echo "[OK] Client fillable matches columns\n";
}

echo "\n=== DONE ===\n";
