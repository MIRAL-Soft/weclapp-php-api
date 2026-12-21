<?php

declare(strict_types=1);

namespace miralsoft\weclapp\api\Tests\Unit\Resource;

use GuzzleHttp\Client as GuzzleClient;
use GuzzleHttp\Handler\MockHandler;
use GuzzleHttp\HandlerStack;
use GuzzleHttp\Middleware;
use GuzzleHttp\Psr7\Response;
use miralsoft\weclapp\api\Client\WeclappClient;
use miralsoft\weclapp\api\Config\WeclappConfig;
use miralsoft\weclapp\api\DTO\AddressDTO;
use miralsoft\weclapp\api\DTO\BusinessTimesDayOffDTO;
use miralsoft\weclapp\api\DTO\ReminderRecurringEventDTO;
use miralsoft\weclapp\api\DTO\TicketPoolingGroupMemberDTO;
use miralsoft\weclapp\api\DTO\WorkScheduleDayDTO;
use miralsoft\weclapp\api\DTO\WorkScheduleProfileAssignmentDTO;
use miralsoft\weclapp\api\DTO\WorkingTimeRuleAssignmentDTO;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

/**
 * The staff, messaging and permission entities added in 2.2.0.
 *
 * The payloads are shaped after records read from a live tenant, with every name, number and
 * contact detail replaced by an invented one: an employee record in particular is personal data,
 * and none of a real one belongs in a test fixture. Fields the tenant leaves empty are exercised
 * as null, so that what it does not populate is written down rather than assumed.
 */
class StaffAndMessagingResourcesTest extends TestCase
{
    /**
     * Accessor on WeclappClient, endpoint, DTO class.
     *
     * @return array<string, array{string, string, class-string}>
     */
    public static function resources(): array
    {
        $dto = 'miralsoft\weclapp\api\DTO\\';

        return [
            'notification'        => ['notifications', 'notification', $dto . 'NotificationDTO'],
            'reminder'            => ['reminders', 'reminder', $dto . 'ReminderDTO'],
            'mailTemplate'        => ['mailTemplates', 'mailTemplate', $dto . 'MailTemplateDTO'],
            'userRole'            => ['userRoles', 'userRole', $dto . 'UserRoleDTO'],
            'employee'            => ['employees', 'employee', $dto . 'EmployeeDTO'],
            'businessHolidays'    => ['businessHolidays', 'businessHolidays', $dto . 'BusinessHolidaysDTO'],
            'workScheduleProfile' => [
                'workScheduleProfiles',
                'workScheduleProfile',
                $dto . 'WorkScheduleProfileDTO',
            ],
            'ticketPoolingGroup'  => [
                'ticketPoolingGroups',
                'ticketPoolingGroup',
                $dto . 'TicketPoolingGroupDTO',
            ],
        ];
    }

    /**
     * @param list<Response> $responses
     * @param array<int, array<string, mixed>> $history
     */
    private function makeClient(array $responses, array &$history): WeclappClient
    {
        $stack = HandlerStack::create(new MockHandler($responses));
        $stack->push(Middleware::history($history));

        return new WeclappClient(
            new WeclappConfig(tenant: 'test', token: 'fake-value', maxRetries: 0),
            guzzle: new GuzzleClient(['handler' => $stack, 'http_errors' => false]),
        );
    }

    /**
     * @param array<string, mixed> $payload
     * @param array<int, array<string, mixed>> $history
     */
    private function clientFor(array $payload, array &$history): WeclappClient
    {
        return $this->makeClient([new Response(200, [], (string) json_encode($payload))], $history);
    }

    /**
     * @param list<array<string, mixed>> $rows
     * @param array<int, array<string, mixed>> $history
     */
    private function clientForList(array $rows, array &$history): WeclappClient
    {
        return $this->makeClient(
            [new Response(200, [], (string) json_encode(['result' => $rows]))],
            $history,
        );
    }

    /**
     * @param array<int, array<string, mixed>> $history
     */
    private function query(array $history, int $i = 0): string
    {
        return urldecode((string) $history[$i]['request']->getUri()->getQuery());
    }

    #[DataProvider('resources')]
    public function test_each_resource_reads_its_own_endpoint_and_returns_its_own_dto(
        string $accessor,
        string $endpoint,
        string $dtoClass,
    ): void {
        $history = [];
        $client  = $this->clientFor(['id' => '1', 'version' => '1'], $history);

        $dto = $client->$accessor()->find('1');

        self::assertInstanceOf($dtoClass, $dto);
        self::assertSame('1', $dto->id);
        self::assertStringContainsString(
            '/' . $endpoint . '/id/1',
            (string) $history[0]['request']->getUri()->getPath(),
        );
    }

    public function test_a_notification_points_at_its_record_by_name_and_id(): void
    {
        $history = [];
        $client  = $this->clientFor([
            'id' => '700054', 'version' => '1', 'title' => 'A new financial year was created',
            'description' => 'Created from the previous one at the turn of the year.',
            'createdDate' => 1701555200000, 'lastModifiedDate' => 1701641600000,
            'entityName' => 'financialYear', 'entityId' => '700053',
            'priority' => 'NORMAL', 'read' => true,
        ], $history);

        $notification = $client->notifications()->find('700054');

        self::assertSame('financialYear', $notification->entityName);
        self::assertSame('700053', $notification->entityId);
        self::assertSame('NORMAL', $notification->priority);
        self::assertTrue($notification->read);
    }

    public function test_unread_notifications_are_filtered_and_sorted_newest_first(): void
    {
        $history = [];
        $client  = $this->clientForList([['id' => '1', 'title' => 'Something', 'read' => false]], $history);

        $unread = $client->notifications()->findUnread();

        self::assertCount(1, $unread);
        self::assertFalse($unread[0]->read);
        self::assertStringContainsString('read-eq=false', $this->query($history));
        self::assertStringContainsString('sort=-createdDate', $this->query($history));
    }

    public function test_a_reminder_hydrates_its_repeat_pattern(): void
    {
        $history = [];
        $client  = $this->clientFor([
            'id' => '700035', 'version' => '1', 'subject' => 'Example reminder',
            'message' => '<p>Example message.</p>',
            'createdDate' => 1700518400000, 'lastModifiedDate' => 1700864000000,
            'entityName' => 'recurringInvoice', 'entityId' => '700034', 'userId' => '700006',
            'sendType' => 'MAIL', 'lastReminderSentDate' => 1700777600000,
            'additionalRecipients' => [],
            'recurringEvent' => [
                'eventType' => 'MONTHLY', 'eventInterval' => 1,
                'eventOccurrenceCount' => 12, 'repeatOn' => '1',
            ],
        ], $history);

        $reminder = $client->reminders()->find('700035');

        self::assertSame('recurringInvoice', $reminder->entityName);
        self::assertSame('MAIL', $reminder->sendType);
        self::assertNull($reminder->reminderDate, 'a reminder that already fired carries no due date here');
        self::assertInstanceOf(ReminderRecurringEventDTO::class, $reminder->recurringEvent);
        self::assertSame('MONTHLY', $reminder->recurringEvent->eventType);
        self::assertSame(1, $reminder->recurringEvent->eventInterval);
        self::assertSame(12, $reminder->recurringEvent->eventOccurrenceCount);
        self::assertNull($reminder->recurringEvent->endsOnDate);
    }

    public function test_a_reminder_that_fires_once_has_no_repeat_pattern(): void
    {
        $history = [];
        $client  = $this->clientFor([
            'id' => '700036', 'version' => '0', 'subject' => 'Second example reminder',
            'createdDate' => 1700518400000, 'lastModifiedDate' => 1700518400000,
            'userId' => '700006', 'additionalRecipients' => [],
        ], $history);

        $reminder = $client->reminders()->find('700036');

        self::assertNull($reminder->recurringEvent);
        self::assertSame([], $reminder->additionalRecipients);
    }

    public function test_reminders_of_one_user_are_filtered_and_sorted_by_due_date(): void
    {
        $history = [];
        $client  = $this->clientForList([], $history);

        $client->reminders()->findByUserId('700006');

        self::assertStringContainsString('userId-eq=700006', $this->query($history));
        self::assertStringContainsString('sort=reminderDate', $this->query($history));
    }

    public function test_a_mail_template_maps_its_subject_body_and_kind(): void
    {
        $history = [];
        $client  = $this->clientFor([
            'id' => '700033', 'version' => '5', 'name' => 'Example template',
            'subject' => 'Example subject', 'text' => '<p>Please find your invoice attached.</p>',
            'createdDate' => 1700432000000, 'lastModifiedDate' => 1701468800000,
            'creatorId' => '700006', 'type' => 'EMAIL', 'useAsDefault' => false,
        ], $history);

        $template = $client->mailTemplates()->find('700033');

        self::assertSame('Example subject', $template->subject);
        self::assertSame('EMAIL', $template->type);
        self::assertSame('700006', $template->creatorId);
        self::assertFalse($template->useAsDefault);
        self::assertNull($template->toEmailAddresses, 'the reference tenant prefills no recipients');
    }

    public function test_mail_templates_are_filtered_by_kind(): void
    {
        $history = [];
        $client  = $this->clientForList([], $history);

        $client->mailTemplates()->findByType('LETTER');

        self::assertStringContainsString('type-eq=LETTER', $this->query($history));
    }

    public function test_a_user_role_carries_its_permission_keys_as_plain_strings(): void
    {
        $history = [];
        $client  = $this->clientFor([
            'id' => '700056', 'version' => '3', 'name' => 'Accounting administrator',
            'createdDate' => 1701900800000, 'lastModifiedDate' => 1702678400000,
            'allPermissionsEnabled' => false, 'includedUserRoles' => [['id' => '700057']],
            'permissions' => ['entity-accountDetermination-read', 'entity-accountDetermination-update'],
        ], $history);

        $role = $client->userRoles()->find('700056');

        self::assertFalse($role->allPermissionsEnabled);
        self::assertSame(
            ['entity-accountDetermination-read', 'entity-accountDetermination-update'],
            $role->permissions,
        );
        self::assertSame(
            [['id' => '700057']],
            $role->includedUserRoles,
            'weclapp returns an included role as a bare id reference, and so does this DTO',
        );
    }

    public function test_a_user_role_is_looked_up_by_its_name(): void
    {
        $history = [];
        $client  = $this->clientForList([['id' => '700056', 'name' => 'Accounting administrator']], $history);

        $role = $client->userRoles()->findByName('Accounting administrator');

        self::assertNotNull($role);
        self::assertSame('700056', $role->id);
        self::assertStringContainsString('name-eq=Accounting administrator', $this->query($history));
    }

    /**
     * @return array<string, mixed>
     */
    private function employeeRow(): array
    {
        return [
            'id' => '700064', 'version' => '1', 'employeeNumber' => '700002', 'userId' => '700006',
            'createdDate' => 1702505600000, 'lastModifiedDate' => 1702592000000,
            'businessHolidaysId' => '700047', 'employmentStatus' => 'ACTIVE',
            'employmentType' => 'INTERNAL', 'gender' => 'UNDEFINED', 'incomeTaxClass' => 'CLASS_1',
            'privateAddress' => [
                'id' => '700067', 'version' => '0', 'street1' => 'Musterweg 1',
                'city' => 'Musterstadt', 'zipcode' => '12345', 'countryCode' => 'DE',
            ],
            'workScheduleProfileAssignments' => [[
                'id' => '700065', 'version' => '0', 'workScheduleProfileId' => '700061',
                'createdDate' => 1702505600000, 'lastModifiedDate' => 1702505600000,
                'startDate' => 1702419200000,
            ]],
            'workingTimeRuleAssignments' => [[
                'id' => '700066', 'version' => '0', 'workingTimeRuleId' => '700063',
                'createdDate' => 1702505600000, 'lastModifiedDate' => 1702505600000,
                'startDate' => 1702419200000, 'endDate' => 1800000000000,
            ]],
        ];
    }

    public function test_an_employee_hydrates_its_address_and_its_assignments(): void
    {
        $history = [];
        $client  = $this->clientFor($this->employeeRow(), $history);

        $employee = $client->employees()->find('700064');

        self::assertSame('700002', $employee->employeeNumber);
        self::assertSame('700006', $employee->userId);
        self::assertSame('ACTIVE', $employee->employmentStatus);

        self::assertInstanceOf(AddressDTO::class, $employee->privateAddress);
        self::assertSame('Musterstadt', $employee->privateAddress->city);

        self::assertCount(1, $employee->workScheduleProfileAssignments);
        self::assertInstanceOf(
            WorkScheduleProfileAssignmentDTO::class,
            $employee->workScheduleProfileAssignments[0],
        );
        self::assertSame('700061', $employee->workScheduleProfileAssignments[0]->workScheduleProfileId);
        self::assertNull(
            $employee->workScheduleProfileAssignments[0]->endDate,
            'an assignment that still applies has no end date',
        );

        self::assertCount(1, $employee->workingTimeRuleAssignments);
        self::assertInstanceOf(
            WorkingTimeRuleAssignmentDTO::class,
            $employee->workingTimeRuleAssignments[0],
        );
        self::assertSame(1800000000000, $employee->workingTimeRuleAssignments[0]->endDate);
    }

    public function test_an_employee_leaves_the_personal_fields_the_tenant_omits_as_null(): void
    {
        $history = [];
        $client  = $this->clientFor($this->employeeRow(), $history);

        $employee = $client->employees()->find('700064');

        self::assertNull($employee->socialSecurityNumber);
        self::assertNull($employee->taxNumber);
        self::assertNull($employee->religion);
        self::assertNull($employee->birthDate);
        self::assertNull($employee->healthInsuranceName);
        self::assertNull($employee->supervisorId);
    }

    public function test_an_employee_without_a_home_address_reads_it_as_null(): void
    {
        $history = [];
        $client  = $this->clientFor([
            'id' => '700064', 'version' => '1', 'employeeNumber' => '700002', 'userId' => '700006',
            'createdDate' => 1702505600000, 'lastModifiedDate' => 1702592000000,
        ], $history);

        $employee = $client->employees()->find('700064');

        self::assertNull($employee->privateAddress, 'the reference tenant holds no home address');
        self::assertSame([], $employee->workScheduleProfileAssignments);
        self::assertSame([], $employee->workingTimeRuleAssignments);
    }

    public function test_an_employee_is_found_by_user_and_by_personnel_number(): void
    {
        $history = [];
        $client  = $this->makeClient([
            new Response(200, [], (string) json_encode(['result' => [['id' => '700064']]])),
            new Response(200, [], (string) json_encode(['result' => [['id' => '700064']]])),
            new Response(200, [], (string) json_encode(['result' => []])),
        ], $history);

        self::assertNotNull($client->employees()->findByUserId('700006'));
        self::assertNotNull($client->employees()->findByEmployeeNumber('700002'));
        self::assertNull($client->employees()->findByUserId('999'));

        self::assertStringContainsString('userId-eq=700006', $this->query($history, 0));
        self::assertStringContainsString('employeeNumber-eq=700002', $this->query($history, 1));
    }

    public function test_a_holiday_calendar_hydrates_the_days_that_are_not_worked(): void
    {
        $history = [];
        $client  = $this->clientFor([
            'id' => '700047', 'version' => '0', 'name' => 'General business holidays',
            'description' => 'Generated from the previous holiday settings',
            'createdDate' => 1701123200000, 'lastModifiedDate' => 1701123200000,
            'businessTimesDayOffs' => [[
                'id' => '700048', 'version' => '0', 'businessHolidaysId' => '700047',
                'createdDate' => 1701123200000, 'lastModifiedDate' => 1701123200000,
                'dayOffDate' => 1703462400000, 'dayOffTimePeriod' => 'ALL_DAY',
                'description' => 'Christmas Day',
            ]],
        ], $history);

        $calendar = $client->businessHolidays()->find('700047');

        self::assertSame('General business holidays', $calendar->name);
        self::assertCount(1, $calendar->businessTimesDayOffs);
        self::assertInstanceOf(BusinessTimesDayOffDTO::class, $calendar->businessTimesDayOffs[0]);
        self::assertSame('ALL_DAY', $calendar->businessTimesDayOffs[0]->dayOffTimePeriod);
        self::assertSame(1703462400000, $calendar->businessTimesDayOffs[0]->dayOffDate);
        self::assertNull(
            $calendar->businessTimesDayOffs[0]->employeeId,
            'a day off without an employee applies to the whole calendar',
        );
    }

    public function test_a_work_schedule_profile_hydrates_its_days(): void
    {
        $history = [];
        $client  = $this->clientFor([
            'id' => '700061', 'version' => '0', 'name' => 'Standard',
            'description' => 'Generated business hours',
            'createdDate' => 1702246400000, 'lastModifiedDate' => 1702246400000,
            'type' => 'TICKET_SERVICE_LEVEL_AGREEMENT', 'weeklyWorkDays' => 5,
            'weeklyWorkDurationInMinutes' => 700016,
            'workScheduleDays' => [[
                'id' => '700062', 'version' => '0', 'day' => 'MONDAY',
                'createdDate' => 1702332800000, 'lastModifiedDate' => 1702332800000,
                'startTimeInMinutes' => 480, 'endTimeInMinutes' => 700003,
                'breakDurationInMinutes' => 60, 'workDurationInMinutes' => 480,
            ]],
        ], $history);

        $profile = $client->workScheduleProfiles()->find('700061');

        self::assertSame('TICKET_SERVICE_LEVEL_AGREEMENT', $profile->type);
        self::assertSame(5, $profile->weeklyWorkDays);
        self::assertCount(1, $profile->workScheduleDays);
        self::assertInstanceOf(WorkScheduleDayDTO::class, $profile->workScheduleDays[0]);
        self::assertSame('MONDAY', $profile->workScheduleDays[0]->day);
        self::assertSame(480, $profile->workScheduleDays[0]->startTimeInMinutes);
        self::assertSame(700003, $profile->workScheduleDays[0]->endTimeInMinutes);
    }

    public function test_work_schedule_profiles_are_filtered_by_kind(): void
    {
        $history = [];
        $client  = $this->clientForList([], $history);

        $client->workScheduleProfiles()->findByType('USER');

        self::assertStringContainsString('type-eq=USER', $this->query($history));
    }

    public function test_a_ticket_pooling_group_hydrates_its_members(): void
    {
        $history = [];
        $client  = $this->clientFor([
            'id' => '700010', 'version' => '0', 'name' => 'Example organisation',
            'createdDate' => 1576627200000, 'lastModifiedDate' => 1576627200000,
            'ticketCategories' => [['id' => '700011']],
            'ticketPoolingGroupMembers' => [[
                'id' => '700012', 'version' => '0', 'ticketPoolingGroupId' => '700010',
                'createdDate' => 1576627200000, 'lastModifiedDate' => 1576627200000,
                'userId' => '700006',
            ]],
        ], $history);

        $group = $client->ticketPoolingGroups()->find('700010');

        self::assertSame('Example organisation', $group->name);
        self::assertSame([['id' => '700011']], $group->ticketCategories);
        self::assertCount(1, $group->ticketPoolingGroupMembers);
        self::assertInstanceOf(
            TicketPoolingGroupMemberDTO::class,
            $group->ticketPoolingGroupMembers[0],
        );
        self::assertSame('700006', $group->ticketPoolingGroupMembers[0]->userId);
    }
}
