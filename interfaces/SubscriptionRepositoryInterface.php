<?php

declare(strict_types=1);

namespace app\interfaces;

use app\dto\base\Save;
use app\models\Subscription;

interface SubscriptionRepositoryInterface extends RepositoryInterface
{
    public function findById(int $id): ?Subscription;
    
    /**
     * @return array<int, string> Array of phone numbers
     */
    public function getSubscriberPhonesByAuthorId(int $authorId): array;
    
    public function subscribe(int $authorId, string $phone): Save;

    /**
     * @param array $params
     * @return SearchProviderInterface
     */
    public function search(array $params): SearchProviderInterface;
}

