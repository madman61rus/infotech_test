<?php

namespace app\models;

use yii\base\Behavior;
use yii\db\ActiveRecord;

/**
 * SoftDeleteBehavior provides soft delete functionality for ActiveRecord models.
 */
class SoftDeleteBehavior extends Behavior
{
    /**
     * @var string the attribute that stores the deletion timestamp
     */
    public $deletedAtAttribute = 'deleted_at';

    /**
     * @var callable|string the value that will be used to mark the record as deleted.
     * This can be a callable that returns the value, or a scalar value.
     * If not set, it will use the current timestamp.
     */
    public $deletedAtValue;

    /**
     * {@inheritdoc}
     */
    public function events()
    {
        return [
            ActiveRecord::EVENT_BEFORE_DELETE => 'beforeDelete',
        ];
    }

    /**
     * Marks the record as deleted instead of actually deleting it.
     * @param \yii\base\Event $event
     */
    public function beforeDelete($event)
    {
        $owner = $this->owner;
        $deletedAtAttribute = $this->deletedAtAttribute;
        
        if ($owner->hasAttribute($deletedAtAttribute)) {
            $owner->$deletedAtAttribute = $this->deletedAtValue ?: time();
            $owner->save(false);
            $event->isValid = false; // Prevent actual deletion
        }
    }

    /**
     * Restores a soft deleted record.
     * @return bool whether the restoration was successful
     */
    public function restore()
    {
        $owner = $this->owner;
        $deletedAtAttribute = $this->deletedAtAttribute;
        
        if ($owner->hasAttribute($deletedAtAttribute)) {
            $owner->$deletedAtAttribute = null;
            return $owner->save(false);
        }
        
        return false;
    }

    /**
     * Checks if the record is soft deleted.
     * @return bool whether the record is soft deleted
     */
    public function isDeleted()
    {
        $owner = $this->owner;
        $deletedAtAttribute = $this->deletedAtAttribute;
        
        return $owner->hasAttribute($deletedAtAttribute) && $owner->$deletedAtAttribute !== null;
    }
}
