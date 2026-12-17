<?php
/**
 * Copyright © Mage2Expert. All rights reserved.
 */
declare(strict_types=1);

namespace Mage2Expert\HyvaCompatGiftCard\Plugin;

use Hyva\Theme\ViewModel\StoreConfig;

/**
 * Hyvä's cart totals are ordered by "sales/totals_sort", where unknown codes sort first.
 * Give the gift card row a place after tax and before the grand total, unless the
 * store already configured one. Only Hyvä templates use this view model, so Luma's
 * totals order is not affected.
 */
class GiftCardTotalSortOrder
{
    private const TOTAL_CODE = 'mage2expert_giftcard';
    private const SORT_ORDER = 90;

    /**
     * Add the gift card total to the totals sort configuration.
     *
     * @param StoreConfig $subject
     * @param mixed $result
     * @param mixed $path
     * @return mixed
     * @SuppressWarnings(PHPMD.UnusedFormalParameter)
     */
    public function afterGetStoreConfig(StoreConfig $subject, $result, $path)
    {
        if ($path === 'sales/totals_sort' && is_array($result) && !isset($result[self::TOTAL_CODE])) {
            $result[self::TOTAL_CODE] = self::SORT_ORDER;
        }

        return $result;
    }
}
