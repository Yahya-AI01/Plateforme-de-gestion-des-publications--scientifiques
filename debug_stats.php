<?php
require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

$pubs = App\Models\Publication::count();
$profs = App\Models\Professor::count();
$equipes = App\Models\Equipe::count();

echo "Publications: " . $pubs . PHP_EOL;
echo "Professors: " . $profs . PHP_EOL;
echo "Equipes: " . $equipes . PHP_EOL;

// Check publication data
$pubsByType = App\Models\Publication::selectRaw('type, COUNT(*) as total')
    ->whereNotNull('type')
    ->groupBy('type')
    ->get();

echo "\nPublications by Type: " . json_encode($pubsByType->toArray()) . PHP_EOL;

// Check professors
$profsByGrade = App\Models\Professor::selectRaw('grade, COUNT(*) as total')
    ->whereNotNull('grade')
    ->groupBy('grade')
    ->get();

echo "Professors by Grade: " . json_encode($profsByGrade->toArray()) . PHP_EOL;
