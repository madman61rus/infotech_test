<?php

namespace app\models;

use Yii;
use yii\base\Model;
use yii\data\ActiveDataProvider;

/**
 * BookSearch represents the model behind the search form of `app\models\Book`.
 */
class BookSearch extends Book
{
    public $authorName; // Поле для поиска по авторам
    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['year_of_release'], 'integer'],
            [['title', 'description', 'isbn', 'photo', 'authorName'], 'safe'],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function scenarios()
    {
        // bypass scenarios() implementation in the parent class
        return Model::scenarios();
    }

    /**
     * Creates data provider instance with search query applied
     *
     * @param array $params
     *
     * @return ActiveDataProvider
     */
    public function search($params)
    {
        // Создаем запрос без SoftDeleteBehavior
        $query = Book::find()->where(['books.deleted_at' => null]);

        $dataProvider = new ActiveDataProvider([
            'query' => $query,
        ]);

        $this->load($params);

        if (!$this->validate()) {
            return $dataProvider;
        }

        // grid filtering conditions
        $query->andFilterWhere([
            'year_of_release' => $this->year_of_release,
        ]);

        $query->andFilterWhere(['like', 'title', $this->title])
            ->andFilterWhere(['like', 'description', $this->description])
            ->andFilterWhere(['like', 'isbn', $this->isbn])
            ->andFilterWhere(['like', 'photo', $this->photo]);

        // Поиск по авторам
        if (!empty($this->authorName)) {
            $query->innerJoin('book_author', 'books.id = book_author.book_id')
                ->innerJoin('authors', 'book_author.author_id = authors.id AND authors.deleted_at IS NULL')
                ->andWhere(['or',
                    ['like', 'authors.name', $this->authorName],
                    ['like', 'authors.lastname', $this->authorName],
                    ['like', 'authors.surname', $this->authorName]
                ]);
        }

        return $dataProvider;
    }
}
