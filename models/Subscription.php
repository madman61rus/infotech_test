<?php

namespace app\models;

use Yii;
use yii\db\ActiveRecord;
use yii\behaviors\TimestampBehavior;

/**
 * This is the model class for table "subscriptions".
 *
 * @property int $id
 * @property int|null $user_id
 * @property string $phone
 * @property int $author_id
 * @property int $created_at
 * @property int $updated_at
 *
 * @property User $user
 * @property Author $author
 */
class Subscription extends ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'subscriptions';
    }

    /**
     * {@inheritdoc}
     */
    public function behaviors()
    {
        return [
            TimestampBehavior::class,
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['phone', 'author_id'], 'required'],
            [['user_id', 'author_id', 'created_at', 'updated_at'], 'integer'],
            [['phone'], 'string', 'max' => 20],
            [['phone'], 'match', 'pattern' => '/^\+7\d{10}$/', 'message' => 'Номер телефона должен быть в формате +7XXXXXXXXXX'],
            [['user_id'], 'exist', 'skipOnError' => true, 'targetClass' => User::class, 'targetAttribute' => ['user_id' => 'id']],
            [['author_id'], 'exist', 'skipOnError' => true, 'targetClass' => Author::class, 'targetAttribute' => ['author_id' => 'id']],
            [['user_id', 'author_id'], 'unique', 'targetAttribute' => ['user_id', 'author_id'], 'message' => 'Вы уже подписаны на этого автора'],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'user_id' => 'Пользователь',
            'phone' => 'Номер телефона',
            'author_id' => 'Автор',
            'created_at' => 'Дата подписки',
            'updated_at' => 'Дата обновления',
        ];
    }

    /**
     * Gets query for [[User]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getUser()
    {
        return $this->hasOne(User::class, ['id' => 'user_id']);
    }

    /**
     * Gets query for [[Author]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getAuthor()
    {
        return $this->hasOne(Author::class, ['id' => 'author_id']);
    }

    /**
     * Check if user is already subscribed to author
     * @param int|null $userId
     * @param int $authorId
     * @return bool
     */
    public static function isSubscribed($userId, $authorId)
    {
        return static::find()
            ->where(['user_id' => $userId, 'author_id' => $authorId])
            ->exists();
    }

    /**
     * Get subscriptions for author
     * @param int $authorId
     * @return static[]
     */
    public static function getSubscriptionsForAuthor($authorId)
    {
        return static::find()
            ->where(['author_id' => $authorId])
            ->all();
    }

    /**
     * Get unique phone numbers for author (to avoid duplicate SMS)
     * @param int $authorId
     * @return array
     */
    public static function getUniquePhonesForAuthor($authorId)
    {
        return static::find()
            ->select('phone')
            ->where(['author_id' => $authorId])
            ->distinct()
            ->column();
    }
}
