<?php
require __DIR__ . '/vendor/autoload.php';
$app = require_once __DIR__ . '/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Http\Kernel::class);
$kernel->handle(Illuminate\Http\Request::capture());

use App\Models\Equipment;

$items = Equipment::all();
$data = [];
foreach ($items as $item) {
    $data[] = [
        'id' => $item->id,
        'name' => $item->name,
        'model' => $item->model,
        'status' => $item->status,
        'assigned_to' => $item->assigned_to,
        'updated_at' => $item->updated_at->toDateTimeString()
    ];
}
file_put_contents('dump.json', json_encode($data, JSON_PRETTY_PRINT));
echo "Dumped " . count($data) . " items to dump.json\n";
