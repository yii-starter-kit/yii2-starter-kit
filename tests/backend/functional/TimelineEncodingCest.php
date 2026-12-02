<?php

namespace tests\backend\functional;

use tests\backend\FunctionalTester;
use Yii;

/**
 * The timeline and the user menu encode user-controlled names.
 */
class TimelineEncodingCest
{
    private const ADMINISTRATOR_ID = 1;

    private const MARKUP = '<img src=x onerror=alert(1)>';
    private const ENCODED_MARKUP = '&lt;img src=x onerror=alert(1)&gt;';

    private const APPLICATION = 'encoding-check';

    /** @var array|null user_profile columns of the administrator, restored in _after */
    private $profile;

    public function _before(FunctionalTester $I)
    {
        $this->deleteRows();
        $this->profile = (new \yii\db\Query())
            ->select(['firstname', 'lastname'])
            ->from('{{%user_profile}}')
            ->where(['user_id' => self::ADMINISTRATOR_ID])
            ->one() ?: null;
        $I->amLoggedInAs(self::ADMINISTRATOR_ID);
    }

    public function _after(FunctionalTester $I)
    {
        $this->deleteRows();
        if ($this->profile !== null) {
            Yii::$app->db->createCommand()
                ->update('{{%user_profile}}', $this->profile, ['user_id' => self::ADMINISTRATOR_ID])
                ->execute();
        }
    }

    public function timelineEncodesPublicIdentity(FunctionalTester $I)
    {
        $I->wantTo('see encoded names in the signup and delete timeline events');

        $now = time() + 60;
        $this->insertEvent('signup', [
            'public_identity' => self::MARKUP,
            'user_id' => self::ADMINISTRATOR_ID,
            'created_at' => $now,
        ], $now);
        $this->insertEvent('delete', [
            'public_identity' => self::MARKUP,
            'user_id' => self::ADMINISTRATOR_ID,
            'deleted_at' => $now,
        ], $now - 1);

        $I->amOnPage('/');
        $I->seeResponseCodeIs(200);
        $I->seeInSource(self::ENCODED_MARKUP);
        $I->dontSeeInSource(self::MARKUP);
    }

    public function timelineEncodesGenericEvent(FunctionalTester $I)
    {
        $I->wantTo('see encoded event fields in the generic timeline item');

        $now = time() + 60;
        Yii::$app->db->createCommand()->insert('{{%timeline_event}}', [
            'application' => self::APPLICATION,
            'category' => self::MARKUP,
            'event' => self::MARKUP,
            'data' => '[]',
            'created_at' => $now,
        ])->execute();

        $I->amOnPage('/');
        $I->seeResponseCodeIs(200);
        $I->seeInSource(self::ENCODED_MARKUP);
        $I->dontSeeInSource(self::MARKUP);
    }

    public function userMenuEncodesPublicIdentity(FunctionalTester $I)
    {
        $I->wantTo('see an encoded name in the backend user menu');

        Yii::$app->db->createCommand()
            ->update('{{%user_profile}}', ['firstname' => self::MARKUP, 'lastname' => null], ['user_id' => self::ADMINISTRATOR_ID])
            ->execute();

        $I->amOnPage('/');
        $I->seeResponseCodeIs(200);
        $I->seeInSource(self::ENCODED_MARKUP);
        $I->dontSeeInSource(self::MARKUP);
    }

    private function insertEvent(string $event, array $data, int $createdAt): void
    {
        Yii::$app->db->createCommand()->insert('{{%timeline_event}}', [
            'application' => self::APPLICATION,
            'category' => 'user',
            'event' => $event,
            'data' => json_encode($data),
            'created_at' => $createdAt,
        ])->execute();
    }

    private function deleteRows(): void
    {
        Yii::$app->db->createCommand()
            ->delete('{{%timeline_event}}', ['application' => self::APPLICATION])
            ->execute();
    }
}
