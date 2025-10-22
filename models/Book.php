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
    public $photoFile; // Виртуальное поле для загрузки файла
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
            [['title', 'year_of_release'], 'required', 'message' => 'Поле "{attribute}" обязательно для заполнения'],
            [['title'], 'string', 'max' => 100, 'message' => 'Название не должно превышать 100 символов'],
            [['description'], 'string', 'max' => 1000, 'message' => 'Описание не должно превышать 1000 символов'],
            [['year_of_release'], 'integer', 'min' => 1455, 'max' => date('Y'), 'tooBig' => 'Год издания не может быть больше текущего года', 'tooSmall' => 'Год издания не может быть раньше 1455 года (изобретение книгопечатания)'],
            [['year_of_release', 'created_at', 'updated_at', 'deleted_at'], 'integer'],
            [['isbn', 'photo'], 'string', 'max' => 255],
            [['isbn'], 'unique', 'message' => 'Книга с таким ISBN уже существует'],
            [['authorIds'], 'required', 'message' => 'Необходимо выбрать хотя бы одного автора'],
            [['authorIds'], 'validateAuthors'],
            [['photoFile'], 'file', 'skipOnEmpty' => true, 'extensions' => 'png, jpg, jpeg, gif', 'maxSize' => 5 * 1024 * 1024, 'message' => 'Файл должен быть изображением (PNG, JPG, JPEG, GIF) размером не более 5MB'], // 5MB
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
     * Validate authors exist in database
     */
    public function validateAuthors($attribute, $params)
    {
        if (!empty($this->authorIds) && is_array($this->authorIds)) {
            $existingAuthors = Author::find()
                ->where(['id' => $this->authorIds])
                ->andWhere(['deleted_at' => null])
                ->count();
            
            if ($existingAuthors !== count($this->authorIds)) {
                $this->addError($attribute, 'Выбранные авторы не существуют или были удалены');
            }
        }
    }

    /**
     * Upload photo file
     */
    public function uploadPhoto()
    {
        if ($this->photoFile) {
            $uploadPath = Yii::getAlias('@webroot/uploads/books/');
            
            // Создаем директорию если не существует
            if (!is_dir($uploadPath)) {
                mkdir($uploadPath, 0755, true);
            }
            
            // Генерируем уникальное имя файла
            $fileName = uniqid() . '_' . $this->photoFile->baseName . '.' . $this->photoFile->extension;
            $filePath = $uploadPath . $fileName;
            
            if ($this->photoFile->saveAs($filePath)) {
                // Удаляем старое фото если есть
                if ($this->photo && file_exists(Yii::getAlias('@webroot/uploads/books/') . $this->photo)) {
                    unlink(Yii::getAlias('@webroot/uploads/books/') . $this->photo);
                }
                
                $this->photo = $fileName;
                return true;
            }
        }
        return false;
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
        
        // Отправляем уведомления подписчикам при создании новой книги
        if ($insert) {
            $this->notifySubscribers();
        }
    }
    
    /**
     * Notify subscribers about new book
     */
    private function notifySubscribers()
    {
        if (empty($this->authorIds) || !is_array($this->authorIds)) {
            return;
        }
        
        // Получаем уникальные номера телефонов всех подписчиков авторов этой книги
        $allPhones = [];
        foreach ($this->authorIds as $authorId) {
            $phones = \app\models\Subscription::getUniquePhonesForAuthor($authorId);
            $allPhones = array_merge($allPhones, $phones);
        }
        
        // Убираем дубликаты
        $allPhones = array_unique($allPhones);
        
        if (empty($allPhones)) {
            return;
        }
        
        // Формируем сообщение
        $authors = Author::find()->where(['id' => $this->authorIds])->all();
        $authorNames = [];
        foreach ($authors as $author) {
            $authorNames[] = $author->getFullName();
        }
        
        $message = "📚 Новая книга: \"{$this->title}\" от " . implode(', ', $authorNames) . " ({$this->year_of_release} г.)";
        
        // Отправляем SMS всем подписчикам
        foreach ($allPhones as $phone) {
            $this->sendNotificationSms($phone, $message);
        }
    }
    
    /**
     * Send notification SMS
     * @param string $phone
     * @param string $message
     */
    private function sendNotificationSms($phone, $message)
    {
        $config = require Yii::getAlias('@app/config/sms.php');
        $smsConfig = $config['smspilot'];
        
        $url = $smsConfig['api_url'] . '?' . http_build_query([
            'send' => $message,
            'to' => $phone,
            'from' => $smsConfig['sender'],
            'apikey' => $smsConfig['api_key'],
            'format' => 'json',
            'lang' => 'ru'
        ]);
        
        try {
            $response = file_get_contents($url);
            $data = json_decode($response, true);
            
            if (isset($data['error'])) {
                Yii::error("SMS notification error for {$phone}: " . ($data['error']['description_ru'] ?? $data['error']['description']));
            }
        } catch (\Exception $e) {
            Yii::error("SMS notification failed for {$phone}: " . $e->getMessage());
        }
    }
}
