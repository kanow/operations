<?php

namespace Kanow\Operations\Service;

use Kanow\Operations\Domain\Model\Category;
use Kanow\Operations\Domain\Repository\CategoryRepository;
use TYPO3\CMS\Extbase\Persistence\ObjectStorage;
use TYPO3\CMS\Extbase\Persistence\QueryInterface;
use TYPO3\CMS\Extbase\Persistence\QueryResultInterface;

/***************************************************************
 *  Copyright notice
 *
 *  (c) 2019 "Karsten Nowak <captnnowi@gmx.de>"
 *  All rights reserved
 *
 *  This script is part of the TYPO3 project. The TYPO3 project is
 *  free software; you can redistribute it and/or modify
 *  it under the terms of the GNU General Public License as published by
 *  the Free Software Foundation; either version 3 of the License, or
 *  (at your option) any later version.
 *
 *  The GNU General Public License can be found at
 *  http://www.gnu.org/copyleft/gpl.html.
 *
 *  This script is distributed in the hope that it will be useful,
 *  but WITHOUT ANY WARRANTY; without even the implied warranty of
 *  MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE.  See the
 *  GNU General Public License for more details.
 *
 *  This copyright notice MUST APPEAR in all copies of the script!
 ***************************************************************/

/**
 * @license http://www.gnu.org/licenses/gpl.html GNU General Public License, version 3 or later
 */
class CategoryService
{
    /**
     * @var CategoryRepository
     */
    protected $categoryRepository;

    public function __construct(CategoryRepository $categoryRepository)
    {
        $this->categoryRepository = $categoryRepository;
    }

    /**
     * Finds all descendants of a given category
     *
     * @param Category $parentCategory
     * @return ObjectStorage
     */
    public function findAllDescendants(Category $parentCategory): ObjectStorage
    {
        $this->categoryRepository->setDefaultOrderings(['title' => QueryInterface::ORDER_ASCENDING]);
        $allCategories = $this->categoryRepository->findAll();

        $storage = $this->buildStorageFromQuery($allCategories);
        return $this->findDescendantsRecursive($parentCategory, $storage);
    }

    /**
     * Recursively finds descendants of a category
     *
     * Every category is visited only once, so the traversal also ends if the stored
     * parent relations contain a cycle (e.g. a category that is its own parent).
     *
     * @param ObjectStorage<Category> $storage
     * @return ObjectStorage<Category>
     */
    protected function findDescendantsRecursive(Category $parentCategory, ObjectStorage $storage): ObjectStorage
    {
        /** @var ObjectStorage<Category> $resultStorage */
        $resultStorage = new ObjectStorage();
        $stack = [$parentCategory];
        $visited = [$this->getIdentifier($parentCategory) => true];

        while ($stack !== []) {
            $currentRoot = array_pop($stack);
            foreach ($this->findUnvisitedChildren($currentRoot, $storage, $visited) as $identifier => $child) {
                $visited[$identifier] = true;
                $resultStorage->attach($child);
                $stack[] = $child;
            }
        }

        return $resultStorage;
    }

    /**
     * Finds the children of a category, which were not found before
     *
     * @param ObjectStorage<Category> $storage
     * @param array<string, true> $visited identifiers of the categories that were already found
     * @return array<string, Category> children by their identifier
     */
    protected function findUnvisitedChildren(Category $parentCategory, ObjectStorage $storage, array $visited): array
    {
        $parentIdentifier = $this->getIdentifier($parentCategory);
        $children = [];
        foreach ($storage as $category) {
            $identifier = $this->getIdentifier($category);
            $parent = $category->getParent();
            if ($parent instanceof Category && !isset($visited[$identifier]) && $this->getIdentifier($parent) === $parentIdentifier) {
                $children[$identifier] = $category;
            }
        }
        return $children;
    }

    /**
     * Identifies a category by its uid, so that different objects of the same record
     * are treated as one category. Categories without uid (not persisted) are identified
     * by their object.
     */
    protected function getIdentifier(Category $category): string
    {
        return (string)($category->getUid() ?? 'object_' . spl_object_id($category));
    }

    /**
     * Builds an object storage from a query
     *
     * @param QueryResultInterface|Category[] $query The query or array of categories
     * @return ObjectStorage The resulting object storage
     */
    protected function buildStorageFromQuery(QueryResultInterface $query): ObjectStorage
    {
        $storage = new ObjectStorage();
        foreach ($query as $category) {
            if ($category->getParent() !== null) {
                $storage->attach($category);
            }
        }
        return $storage;
    }
}
