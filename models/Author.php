<?php

namespace app\models;

use Yii;
use yii\db\ActiveRecord;
use yii\behaviors\TimestampBehavior;
use app\models\SoftDeleteBehavior;

/**
 * This is the model class for table "authors".
 *
 * @property int $id
 * @property string $name
 * @property string $lastname
 * @property string|null $surname
 * @property int|null $created_at
 * @property int|null $updated_at
 * @property int|null $deleted_at
 *
 * @property BookAuthor[] $bookAuthors
 * @property Book[] $books
 */
class Author extends ActiveRecord
{
    public $book_count; // Виртуальное поле для подсчета книг
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'authors';
    }

    /**
     * {@inheritdoc}
     */
    public function behaviors()
    {
        return [
            TimestampBehavior::class,
            SoftDeleteBehavior::class,
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['name', 'lastname'], 'required', 'message' => 'Поле "{attribute}" обязательно для заполнения'],
            [['name'], 'string', 'max' => 50, 'message' => 'Имя не должно превышать 50 символов'],
            [['lastname'], 'string', 'max' => 50, 'message' => 'Фамилия не должна превышать 50 символов'],
            [['surname'], 'string', 'max' => 50, 'message' => 'Отчество не должно превышать 50 символов'],
            [['created_at', 'updated_at', 'deleted_at'], 'integer'],
            [['book_count'], 'safe'], // Виртуальное поле для подсчета
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'name' => 'Имя',
            'lastname' => 'Фамилия',
            'surname' => 'Отчество',
            'created_at' => 'Создано',
            'updated_at' => 'Обновлено',
            'deleted_at' => 'Удалено',
        ];
    }

    /**
     * Gets query for [[BookAuthors]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getBookAuthors()
    {
        return $this->hasMany(BookAuthor::class, ['author_id' => 'id']);
    }

    /**
     * Gets query for [[Books]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getBooks()
    {
        return $this->hasMany(Book::class, ['id' => 'book_id'])
            ->viaTable('book_author', ['author_id' => 'id']);
    }

    /**
     * Get full name
     *
     * @return string
     */
    public function getFullName()
    {
        $parts = [$this->lastname, $this->name];
        if ($this->surname) {
            $parts[] = $this->surname;
        }
        return implode(' ', $parts);
    }

    /**
     * Override find() to exclude soft deleted records by default
     */
    public static function find()
    {
        return parent::find()->andWhere(['deleted_at' => null]);
    }

    /**
     * Find including soft deleted records
     */
    public static function findWithDeleted()
    {
        return parent::find();
    }

    /**
     * Find only soft deleted records
     */
    public static function findDeleted()
    {
        return parent::find()->andWhere(['not', ['deleted_at' => null]]);
    }

    /**
     * Soft delete the record
     */
    public function softDelete()
    {
        $this->deleted_at = time();
        return $this->save(false);
    }

    /**
     * Restore soft deleted record
     */
    public function restore()
    {
        $this->deleted_at = null;
        return $this->save(false);
    }

    /**
     * Check if record is soft deleted
     */
    public function isDeleted()
    {
        return $this->deleted_at !== null;
    }
}
