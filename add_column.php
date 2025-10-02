<?php

require __DIR__ . '/vendor/autoload.php';

$app = require_once __DIR__ . '/bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;

try {
    // Check if column exists
    $columns = Schema::getColumnListing('books');
    
    if (in_array('cover_image', $columns)) {
        echo "Column 'cover_image' already exists!\n";
    } else {
        Schema::table('books', function (Blueprint $table) {
            $table->string('cover_image')->nullable()->after('sinopsis');
        });
        echo "Column 'cover_image' added successfully!\n";
    }
    
    // Show all columns
    echo "\nCurrent columns in books table:\n";
    foreach ($columns as $column) {
        echo "- $column\n";
    }
    
} catch (Exception $e) {
    echo "Error: " . $e->getMessage() . "\n";
}
