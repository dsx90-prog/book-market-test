<?php

declare(strict_types=1);

namespace app\services;

use app\dto\base\Save;
use app\dto\base\SearchProvider;
use app\interfaces\SubscriptionRepositoryInterface;
use app\models\Subscription;

final readonly class SubscriptionService
{
    public function __construct(
        private SubscriptionRepositoryInterface $subscriptionRepository
    ) {}

    public function findById(int $id): ?Subscription
    {
        return $this->subscriptionRepository->findById($id);
    }

    public function getSubscribersByAuthor(int $authorId): array
    {
        return $this->subscriptionRepository->getSubscriberPhonesByAuthorId($authorId);
    }

    public function subscribe(int $authorId, string $phone): Save
    {
        return $this->subscriptionRepository->subscribe($authorId, $phone);
    }

    public function delete(int $id): bool
    {
        $model = $this->findById($id);
        if ($model === null) {
            return false;
        }
        return $this->subscriptionRepository->delete($model->getPrimaryKey());
    }

    public function search(array $queryParams): SearchProvider
    {
        return $this->subscriptionRepository->search($queryParams);
    }
}



