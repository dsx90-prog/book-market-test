<?php

declare(strict_types=1);

namespace app\models;

use yii\base\InvalidConfigException;
use yii\db\ActiveQuery;
use yii\db\ActiveRecord;
use yii\behaviors\TimestampBehavior;
use yii\helpers\ArrayHelper;
use yii\web\UploadedFile;

/**
 * This is the model class for table "book".
 *
 * @property int $id
 * @property string $title
 * @property int $year
 * @property string|null $description
 * @property string $isbn
 * @property string|null $cover_image
 * @property int $created_at
 * @property int $updated_at
 *
 * @property Author[] $authors
 */
class Book extends ActiveRecord
{
    public array $author_ids = [];

    /**
     * @var UploadedFile|null
     */
    public $imageFile;

    public static function tableName(): string
    {
        return '{{%book}}';
    }

    public function behaviors(): array
    {
        return [
            TimestampBehavior::class,
        ];
    }

    public function rules(): array
    {
        return [
            [['title', 'year', 'isbn'], 'required'],
            [['year'], 'integer'],
            [['year'], 'integer', 'min' => 1000, 'max' => (int)date('Y') + 1],
            [['description'], 'string'],
            [['title'], 'string', 'max' => 255],
            [['cover_image'], 'string', 'max' => 255],
            [['isbn'], 'string', 'max' => 20],
            [['isbn'], 'unique'],
            [['author_ids'], 'required', 'message' => 'Необходимо выбрать хотя бы одного автора'],
            [['author_ids'], 'each', 'rule' => ['integer']],
            [['imageFile'], 'file', 
                'skipOnEmpty' => true, 
                'extensions' => 'png, jpg, jpeg',
                'mimeTypes' => 'image/jpeg, image/png',
                'maxSize' => 5 * 1024 * 1024, // 5MB
                'tooBig' => 'Файл не должен превышать 5MB',
            ],
            [['title', 'description', 'isbn'], 'filter', 'filter' => 'trim'],
            [['title', 'description'], 'filter', 'filter' => 'strip_tags'],
        ];
    }

    public function attributeLabels(): array
    {
        return [
            'id' => 'ID',
            'title' => 'Название книги',
            'year' => 'Год выпуска',
            'description' => 'Описание',
            'isbn' => 'ISBN',
            'cover_image' => 'Обложка книги',
            'author_ids' => 'Авторы',
            'created_at' => 'Создано',
            'updated_at' => 'Обновлено',
        ];
    }

    /**
     * @return ActiveQuery
     * @throws InvalidConfigException
     */
    public function getAuthors(): ActiveQuery
    {
        return $this->hasMany(Author::class, ['id' => 'author_id'])
            ->viaTable('{{%book_author}}', ['book_id' => 'id'])
            ->orderBy(['{{%author}}.full_name' => SORT_ASC]);
    }
    
    /**
     * @inheritdoc
     */
    public function fields(): array
    {
        $fields = parent::fields();
        $fields['author_ids'] = 'author_ids';
        return $fields;
    }

    /**
     * Gets author IDs for the book with eager loading support
     * @return array
     * @throws InvalidConfigException
     */
    public function getAuthorIds(): array
    {
        if (!empty($this->author_ids)) {
            return $this->author_ids;
        }
        
        if ($this->isRelationPopulated('authors')) {
            return ArrayHelper::getColumn($this->authors, 'id');
        }
        
        return $this->getAuthors()->select('id')->column();
    }
}


