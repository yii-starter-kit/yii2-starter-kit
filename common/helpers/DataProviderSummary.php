<?php

declare(strict_types=1);

namespace common\helpers;

use Yii;
use yii\data\DataProviderInterface;
use yii\helpers\ArrayHelper;
use yii\helpers\Html;

/**
 * Renders the "Showing x-y of N" summary under a grid or list view.
 *
 * Replaces the global data-provider summary helper that used to live in
 * `common/helpers.php`. The markup and the translation messages are unchanged.
 */
final class DataProviderSummary
{
    /**
     * This class is a namespace for static helpers and is never instantiated.
     */
    private function __construct()
    {
    }

    /**
     * Renders any data provider summary text.
     *
     * @param DataProviderInterface $dataProvider The provider to summarise.
     * @param array $options The HTML attributes for the container tag of the summary text.
     * @return string The HTML summary text, or an empty string when there are no rows.
     */
    public static function text(DataProviderInterface $dataProvider, array $options = []): string
    {
        $count = $dataProvider->getCount();
        if ($count <= 0) {
            return '';
        }
        $tag = ArrayHelper::remove($options, 'tag', 'div');
        if (($pagination = $dataProvider->getPagination()) !== false) {
            $totalCount = $dataProvider->getTotalCount();
            $begin = $pagination->getPage() * $pagination->pageSize + 1;
            $end = $begin + $count - 1;
            if ($begin > $end) {
                $begin = $end;
            }
            $page = $pagination->getPage() + 1;
            $pageCount = $pagination->pageCount;
            return Html::tag($tag, Yii::t('yii', 'Showing <b>{begin, number}-{end, number}</b> of <b>{totalCount, number}</b> {totalCount, plural, one{item} other{items}}.', [
                    'begin' => $begin,
                    'end' => $end,
                    'count' => $count,
                    'totalCount' => $totalCount,
                    'page' => $page,
                    'pageCount' => $pageCount,
                ]), $options);
        }

        $begin = $page = $pageCount = 1;
        $end = $totalCount = $count;
        return Html::tag($tag, Yii::t('yii', 'Total <b>{count, number}</b> {count, plural, one{item} other{items}}.', [
            'begin' => $begin,
            'end' => $end,
            'count' => $count,
            'totalCount' => $totalCount,
            'page' => $page,
            'pageCount' => $pageCount,
        ]), $options);
    }
}
