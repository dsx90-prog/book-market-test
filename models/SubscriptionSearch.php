<?php

declare(strict_types=1);

namespace app\models;

use app\interfaces\SearchModelInterface;
use yii\base\Model;
use yii\data\ActiveDataProvider;

class SubscriptionSearch extends Subscription implements SearchModelInterface
{
    public function rules(): array
    {
        return [
            [['id', 'author_id'], 'integer'],
            [['phone', 'created_at'], 'safe'],
        ];
    }

    public function scenarios(): array
    {
        return Model::scenarios();
    }

    public function search($params): ActiveDataProvider
    {
        $query = Subscription::find()->joinWith('author');

        $dataProvider = new ActiveDataProvider([
            'query' => $query,
            'sort' => [
                'defaultOrder' => ['created_at' => SORT_DESC],
                'attributes' => [
                    'id',
                    'author_id' => [
                        'asc' => ['author.full_name' => SORT_ASC],
                        'desc' => ['author.full_name' => SORT_DESC],
                        'label' => 'Автор',
                        'default' => SORT_ASC
                    ],
                    'phone',
                    'created_at',
                ]
            ],
        ]);

        $this->load($params);

        if (!$this->validate()) {
            return $dataProvider;
        }

        // Grid filtering conditions
        $query->andFilterWhere([
            'id' => $this->id,
            'author_id' => $this->author_id,
        ]);

        $query->andFilterWhere(['like', 'phone', $this->phone]);

        if (!empty($this->created_at)) {
            $query->andFilterWhere(['>=', 'subscription.created_at', strtotime($this->created_at . ' 00:00:00')]);
            $query->andFilterWhere(['<', 'subscription.created_at', strtotime($this->created_at . ' 23:59:59') + 1]);
        }

        return $dataProvider;
    }
}
