<?php

declare(strict_types=1);

namespace app\models;

use app\interfaces\ModelInterface;
use yii\db\ActiveRecord;
use yii\behaviors\TimestampBehavior;

/**
 * This is the model class for table "subscription".
 *
 * @property int $id
 * @property int $author_id
 * @property string $phone
 * @property int $created_at
 *
 * @property Author $author
 */
class Subscription extends ActiveRecord implements ModelInterface
{
    public static function tableName(): string
    {
        return '{{%subscription}}';
    }

    public function behaviors(): array
    {
        return [
            [
                'class' => TimestampBehavior::class,
                'updatedAtAttribute' => false,
            ],
        ];
    }

    public function rules(): array
    {
        return [
            [['author_id', 'phone'], 'required'],
            [['author_id'], 'integer'],
            [['phone'], 'string', 'max' => 20],
            ['phone', 'match', 'pattern' => '/^\+?[0-9\s\-\(\)]{10,20}$/', 'message' => 'Неверный формат номера телефона'],
            [['author_id'], 'exist', 'skipOnError' => true, 'targetClass' => Author::class, 'targetAttribute' => ['author_id' => 'id']],
            [['author_id', 'phone'], 'unique', 'targetAttribute' => ['author_id', 'phone'], 'message' => 'Вы уже подписаны на этого автора'],
        ];
    }

    public function attributeLabels(): array
    {
        return [
            'id' => 'ID',
            'author_id' => 'Автор',
            'phone' => 'Номер телефона',
            'created_at' => 'Дата подписки',
        ];
    }

    public function beforeValidate(): bool
    {
        if (parent::beforeValidate()) {
            $this->setPhone($this->phone);
            return true;
        }
        return false;
    }

    /**
     * Sets and formats the phone number by removing all non-digit characters
     * @param string|null $phone The phone number to set
     * @return string The formatted phone number with only digits
     */
    public function setPhone(?string $phone): string
    {
        if ($phone) {
            return $this->phone = preg_replace('/[^0-9+]/', '', $this->phone);
        }
        return '';
    }

    public function getAuthor(): \yii\db\ActiveQuery
    {
        return $this->hasOne(Author::class, ['id' => 'author_id']);
    }

    public function getId(): int
    {
        return $this->id;
    }
}


