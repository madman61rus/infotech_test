#!/bin/bash

echo "🔄 Refreshing migrations..."

# Drop all tables
echo "📋 Dropping all tables..."
docker compose exec php php yii migrate/down all --interactive=0

# Re-run all migrations
echo "⬆️  Re-running all migrations..."
docker compose exec php php yii migrate --interactive=0

echo "✅ Migration refresh completed!"
