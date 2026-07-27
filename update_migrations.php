<?php

$migrationsDir = __DIR__ . '/database/migrations';
$files = scandir($migrationsDir);

function updateMigration($file, $tableName, $newSchema) {
    global $migrationsDir;
    $path = $migrationsDir . '/' . $file;
    $content = file_get_contents($path);
    
    $pattern = "/Schema::create\('$tableName', function \(Blueprint \\\$table\) \{(.*?)\}\);/s";
    $replacement = "Schema::create('$tableName', function (Blueprint \$table) {\n$newSchema\n        });";
    
    $newContent = preg_replace($pattern, $replacement, $content);
    file_put_contents($path, $newContent);
}

foreach ($files as $file) {
    if (str_ends_with($file, 'create_admins_table.php')) {
        updateMigration($file, 'admins', "            \$table->id();\n            \$table->foreignId('user_id')->constrained('users')->cascadeOnDelete();\n            \$table->timestamps();");
    } elseif (str_ends_with($file, 'create_members_table.php')) {
        updateMigration($file, 'members', "            \$table->id();\n            \$table->foreignId('user_id')->constrained('users')->cascadeOnDelete();\n            \$table->integer('number_of_plots')->default(0);\n            \$table->timestamps();");
    } elseif (str_ends_with($file, 'create_volunteers_table.php')) {
        updateMigration($file, 'volunteers', "            \$table->id();\n            \$table->foreignId('member_id')->constrained('members')->cascadeOnDelete();\n            \$table->integer('hoursWorked')->default(0);\n            \$table->integer('completedTasks')->default(0);\n            \$table->timestamps();");
    } elseif (str_ends_with($file, 'create_plot_lodgers_table.php')) {
        updateMigration($file, 'plot_lodgers', "            \$table->id();\n            \$table->foreignId('member_id')->constrained('members')->cascadeOnDelete();\n            \$table->integer('numberOfLeases')->default(0);\n            \$table->timestamps();");
    } elseif (str_ends_with($file, 'create_managers_table.php')) {
        updateMigration($file, 'managers', "            \$table->id();\n            \$table->foreignId('user_id')->constrained('users')->cascadeOnDelete();\n            \$table->string('specialty')->nullable();\n            \$table->timestamps();");
    } elseif (str_ends_with($file, 'create_agricultural_engineers_table.php')) {
        updateMigration($file, 'agricultural_engineers', "            \$table->id();\n            \$table->foreignId('manager_id')->constrained('managers')->cascadeOnDelete();\n            \$table->timestamps();");
    } elseif (str_ends_with($file, 'create_inventory_managers_table.php')) {
        updateMigration($file, 'inventory_managers', "            \$table->id();\n            \$table->foreignId('manager_id')->constrained('managers')->cascadeOnDelete();\n            \$table->timestamps();");
    } elseif (str_ends_with($file, 'create_marketplace_managers_table.php')) {
        updateMigration($file, 'marketplace_managers', "            \$table->id();\n            \$table->foreignId('manager_id')->constrained('managers')->cascadeOnDelete();\n            \$table->timestamps();");
    }
}
echo "Users domain migrations updated.\n";
