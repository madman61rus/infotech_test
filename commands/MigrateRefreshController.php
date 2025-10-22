<?php

namespace app\commands;

use Yii;
use yii\console\Controller;
use yii\console\ExitCode;
use yii\db\Migration;

/**
 * MigrateRefreshController provides migration refresh functionality.
 */
class MigrateRefreshController extends Controller
{
    /**
     * Refresh all migrations (drop all tables and re-run migrations).
     * This command will:
     * 1. Drop all tables
     * 2. Re-run all migrations
     * 
     * @return int
     */
    public function actionIndex()
    {
        $this->stdout("Refreshing migrations...\n");
        
        // Step 1: Drop all tables
        $this->stdout("Dropping all tables...\n");
        $this->dropAllTables();
        
        // Step 2: Re-run all migrations
        $this->stdout("Re-running all migrations...\n");
        $exitCode = $this->runMigrations();
        
        if ($exitCode === ExitCode::OK) {
            $this->stdout("Migration refresh completed successfully!\n");
        } else {
            $this->stderr("Migration refresh failed!\n");
        }
        
        return $exitCode;
    }
    
    /**
     * Drop all tables in the database
     */
    protected function dropAllTables()
    {
        $db = Yii::$app->db;
        $schema = $db->getSchema();
        
        // Get all table names
        $tables = $schema->getTableNames();
        
        // Drop tables in reverse order to handle foreign key constraints
        $tables = array_reverse($tables);
        
        foreach ($tables as $table) {
            $this->stdout("Dropping table: {$table}\n");
            $db->createCommand()->dropTable($table)->execute();
        }
        
        $this->stdout("All tables dropped.\n");
    }
    
    /**
     * Run all migrations
     * @return int
     */
    protected function runMigrations()
    {
        $migrateController = new \yii\console\controllers\MigrateController('migrate', Yii::$app);
        $migrateController->interactive = false;
        
        return $migrateController->actionUp();
    }
}
