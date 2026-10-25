<?php

namespace App\Services;

use App\Models\Category;
use App\Models\Post;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Cache;

class HomepageCategoryBlocksService
{
    /** @var array<int, int> skip index => small post count */
    private const SMALL_LIMITS = [
        1 => 2,
        2 => 3,
        3 => 3,
        4 => 3,
        5 => 3,
        6 => 3,
        7 => 3,
        8 => 2,
        9 => 10,
    ];

    public static function getBlocks(int $languageId): array
    {
        return Cache::remember('homepage_cat_blocks_'.$languageId, 900, function () use ($languageId) {
            $categories = Category::where('language_id', $languageId)
                ->whereNull('parent_id')
                ->orderBy('id', 'asc')
                ->get();

            $categoryIds = [];
            foreach (array_keys(self::SMALL_LIMITS) as $skip) {
                $cat = $categories->slice($skip, 1)->first();
                if ($cat) {
                    $categoryIds[] = $cat->id;
                }
            }

            $endCat = $categories->slice(9, 1)->first();
            if ($endCat) {
                $categoryIds[] = $endCat->id;
            }

            $postsByCategory = empty($categoryIds)
                ? collect()
                : Post::whereIn('category_id', array_unique($categoryIds))
                    ->where('is_trending', 1)
                    ->where('is_pending', 0)
                    ->where('status', true)
                    ->orderBy('id', 'desc')
                    ->get()
                    ->groupBy('category_id');

            $blocks = [];
            foreach (self::SMALL_LIMITS as $skip => $smallLimit) {
                $blocks[$skip] = self::buildBlock(
                    $categories->slice($skip, 1)->first(),
                    $postsByCategory,
                    $smallLimit
                );
            }

            $blocks['end'] = [
                'category' => $endCat,
                'big'      => collect(),
                'small'    => $endCat
                    ? ($postsByCategory->get($endCat->id, collect()))->take(6)->values()
                    : collect(),
            ];

            return $blocks;
        });
    }

    private static function buildBlock(?Category $category, Collection $postsByCategory, int $smallLimit): array
    {
        if (!$category) {
            return ['category' => null, 'big' => collect(), 'small' => collect()];
        }

        $posts = $postsByCategory->get($category->id, collect());

        return [
            'category' => $category,
            'big'      => $posts->take(1)->values(),
            'small'    => $posts->slice(1, $smallLimit)->values(),
        ];
    }
}
