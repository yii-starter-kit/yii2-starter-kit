<?php

namespace common\models\query;

use common\models\UserToken;
use yii\db\ActiveQuery;

/**
 * Class UserTokenQuery
 * @package common\models\query
 * @author Eugene Terentev <eugene@terentev.net>
 *
 * @extends ActiveQuery<UserToken>
 */
class UserTokenQuery extends ActiveQuery
{
    /**
     * @return $this
     */
    public function notExpired()
    {
        $this->andWhere(['>', 'expire_at', time()]);
        return $this;
    }

    /**
     * @param $type
     * @return $this
     */
    public function byType($type)
    {
        $this->andWhere(['type' => $type]);
        return $this;
    }

    /**
     * @param $token
     * @return $this
     */
    public function byToken($token)
    {
        $this->andWhere(['token' => $token]);
        return $this;
    }
}