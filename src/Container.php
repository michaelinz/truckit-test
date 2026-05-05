<?php

declare(strict_types=1);

namespace App;

use App\Controller\AutosuggestController;
use App\Repository\InMemoryItemRepository;
use App\Repository\ItemRepositoryInterface;
use App\Service\ItemSearchService;
use App\Service\SearchServiceInterface;
use Symfony\Component\DependencyInjection\ContainerBuilder;
use Symfony\Component\DependencyInjection\Reference;

final class Container
{
    private ContainerBuilder $builder;

    public function __construct()
    {
        $this->builder = new ContainerBuilder();
        $this->register();
        $this->builder->compile();
    }

    private function register(): void
    {
        $this->builder
            ->register(InMemoryItemRepository::class, InMemoryItemRepository::class);

        $this->builder
            ->setAlias(ItemRepositoryInterface::class, InMemoryItemRepository::class)
            ->setPublic(false);

        $this->builder
            ->register(ItemSearchService::class, ItemSearchService::class)
            ->addArgument(new Reference(ItemRepositoryInterface::class));

        $this->builder
            ->setAlias(SearchServiceInterface::class, ItemSearchService::class)
            ->setPublic(false);

        $this->builder
            ->register(AutosuggestController::class, AutosuggestController::class)
            ->addArgument(new Reference(SearchServiceInterface::class))
            ->setPublic(true);
    }

    public function getController(): AutosuggestController
    {
        /** @var AutosuggestController */
        return $this->builder->get(AutosuggestController::class);
    }
}
