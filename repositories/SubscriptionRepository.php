<?php

declare(strict_types=1);

namespace app\repositories;

use app\dto\base\Save;
use app\dto\base\SearchProvider;
use app\interfaces\SearchModelInterface;
use app\interfaces\SearchProviderInterface;
use app\interfaces\SubscriptionRepositoryInterface;
use app\models\Subscription;
use yii\db\Exception;

final class SubscriptionRepository implements SubscriptionRepositoryInterface
{
    public function __construct(
        protected SearchModelInterface $searchModel
    ) {
    }

    public function findById(int $id): ?Subscription
    {
        return Subscription::findOne($id);
    }

    public function findAll(): array
    {
        return Subscription::find()->all();
    }

    public function save(object $model): bool
    {
        return $model->save();
    }

    public function delete(object $model): bool
    {
        return (bool) $model->delete();
    }

    public function getSubscriberPhonesByAuthorId(int $authorId): array
    {
        return Subscription::find()
            ->where(['author_id' => $authorId])
            ->select('phone')
            ->column();
    }

    /**
     * @throws Exception
     */
    public function subscribe(int $authorId, string $phone): Save
    {
        $subscription = new Subscription();
        $subscription->author_id = $authorId;
        $subscription->phone = $phone;

        return new Save(
            save:  $subscription->save(),
            model: $subscription,
        );
    }

    /**
     * @param array $params
     * @return SearchProviderInterface
     */
    public function search(array $params): SearchProviderInterface
    {
        return new SearchProvider(
            searchModel: $this->searchModel,
            dataProvider: $this->searchModel->search($params)
        );
    }
}



