<?php

namespace app\models;

use Yii;
use yii\db\ActiveRecord;
use yii\behaviors\TimestampBehavior;
use app\models\SoftDeleteBehavior;

/**
 * This is the model class for table "books".
 *
 * @property int $id
 * @property string $title
 * @property int|null $year_of_release
 * @property string|null $description
 * @property string|null $isbn
 * @property string|null $photo
 * @property int|null $created_at
 * @property int|null $updated_at
 * @property int|null $deleted_at
 *
 * @property BookAuthor[] $bookAuthors
 * @property Author[] $authors
 */
class Book extends ActiveRecord
{
    public $authorIds = []; // Виртуальное поле для мультиселекта авторов
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'books';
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
     * Override to exclude virtual attributes
     */
    public function attributes()
    {
        $attributes = parent::attributes();
        // Исключаем виртуальные поля из списка атрибутов
        return array_diff($attributes, ['authorIds']);
    }

    /**
     * Override load to handle authorIds separately
     */
    public function load($data, $formName = null)
    {
        $scope = $formName === null ? $this->formName() : $formName;
        if ($scope === '' && !empty($data)) {
            $this->setAttributes($data);
            return true;
        } elseif (isset($data[$scope])) {
            $this->setAttributes($data[$scope]);
            
            // Обрабатываем authorIds отдельно
            if (isset($data[$scope]['authorIds'])) {
                $this->authorIds = $data[$scope]['authorIds'];
            }
            
            return true;
        }
        return false;
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['title'], 'required'],
            [['year_of_release', 'created_at', 'updated_at', 'deleted_at'], 'integer'],
            [['description'], 'string'],
            [['title', 'isbn', 'photo'], 'string', 'max' => 255],
            [['isbn'], 'unique'],
            [['authorIds'], 'safe', 'skipOnEmpty' => true],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'title' => 'Название',
            'year_of_release' => 'Год издания',
            'description' => 'Описание',
            'isbn' => 'ISBN',
            'photo' => 'Фото',
            'authorIds' => 'Авторы',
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
        return $this->hasMany(BookAuthor::class, ['book_id' => 'id']);
    }

    /**
     * Gets query for [[Authors]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getAuthors()
    {
        return $this->hasMany(Author::class, ['id' => 'author_id'])
            ->viaTable('book_author', ['book_id' => 'id']);
    }

    /**
     * Get authors names as string
     *
     * @return string
     */
    public function getAuthorsString()
    {
        $authors = [];
        foreach ($this->authors as $author) {
            $authors[] = $author->getFullName();
        }
        return implode(', ', $authors);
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

    /**
     * Load author IDs after find
     */
    public function afterFind()
    {
        parent::afterFind();
        if (!$this->isNewRecord) {
            $this->authorIds = $this->getAuthors()->select('id')->column();
        }
    }


    /**
     * Save author relationships after save
     */
    public function afterSave($insert, $changedAttributes)
    {
        parent::afterSave($insert, $changedAttributes);
        
        if (!empty($this->authorIds) && is_array($this->authorIds)) {
            // Удаляем старые связи
            BookAuthor::deleteAll(['book_id' => $this->id]);
            
            // Добавляем новые связи
            foreach ($this->authorIds as $authorId) {
                if (!empty($authorId)) {
                    $bookAuthor = new BookAuthor();
                    $bookAuthor->book_id = $this->id;
                    $bookAuthor->author_id = $authorId;
                    $bookAuthor->save();
                }
            }
        }
    }
}
