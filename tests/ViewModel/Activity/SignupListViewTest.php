<?php

declare(strict_types=1);

namespace App\Tests\ViewModel\Activity;

use App\Entity\Activity\Activity;
use App\Entity\Activity\ActivityRevision;
use App\Entity\Activity\SignupList;
use App\ViewModel\Activity\SignupListView;
use DateTimeImmutable;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\TestCase;
use ReflectionProperty;
use Symfony\Contracts\Translation\TranslatorInterface;

#[CoversClass(SignupListView::class)]
final class SignupListViewTest extends TestCase
{
    public function testMembersOnlyExternalUrlIsHiddenFromLoggedOutVisitors(): void
    {
        $list = $this->externalList(onlyGEWIS: true);
        $translator = self::createStub(TranslatorInterface::class);

        $guest = SignupListView::fromSignupList(
            $list,
            false,
            null,
            $translator,
        );
        $member = SignupListView::fromSignupList(
            $list,
            true,
            8000,
            $translator,
        );

        self::assertTrue($guest->isExternal);
        self::assertNull($guest->externalUrl);
        self::assertTrue($member->isExternal);
        self::assertSame(
            'https://example.org/external-signup',
            $member->externalUrl,
        );
    }

    public function testPublicExternalUrlIsVisibleToLoggedOutVisitors(): void
    {
        $list = $this->externalList(onlyGEWIS: false);
        $translator = self::createStub(TranslatorInterface::class);

        $guest = SignupListView::fromSignupList(
            $list,
            false,
            null,
            $translator,
        );

        self::assertTrue($guest->isExternal);
        self::assertSame(
            'https://example.org/external-signup',
            $guest->externalUrl,
        );
    }

    private function externalList(bool $onlyGEWIS): SignupList
    {
        $activity = new Activity();
        new ReflectionProperty(
            Activity::class,
            'id',
        )->setValue(
            $activity,
            1,
        );

        $revision = new ActivityRevision();
        $activity->addRevision($revision);

        $list = new SignupList();
        new ReflectionProperty(
            SignupList::class,
            'id',
        )->setValue(
            $list,
            10,
        );
        $list->name->updateValues(
            'Extern',
            'External',
        );
        $list->openDate = new DateTimeImmutable('-1 hour');
        $list->closeDate = new DateTimeImmutable('+1 day');
        $list->onlyGEWIS = $onlyGEWIS;
        $list->externalUrl = 'https://example.org/external-signup';
        $revision->addSignupList($list);

        return $list;
    }
}
