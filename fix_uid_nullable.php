<?php
require __DIR__ . '/vendor/autoload.php';
$app = require_once __DIR__ . '/bootstrap/app.php';
$app->make(\Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use Illuminate\Support\Facades\DB;

try {
    DB::statement("ALTER TABLE members MODIFY COLUMN uid VARCHAR(100) NULL");
    // Also drop the unique index and re-add it to allow multiple NULLs
    // MySQL allows multiple NULLs in a unique index, so this is fine as-is
    echo "SUCCESS: uid column is now nullable.\n";

    // Verify
    $col = DB::select("SHOW COLUMNS FROM members LIKE 'uid'");
    echo "Column info: ";
    print_r($col);
} catch (\Exception $e) {
    echo "ERROR: " . $e->getMessage() . "\n";
}
