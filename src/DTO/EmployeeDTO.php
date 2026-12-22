<?php

declare(strict_types=1);

namespace miralsoft\weclapp\api\DTO;

use DateTimeImmutable;

/**
 * A member of staff: the personnel record behind a user account.
 *
 * An employee is not a user. The user is the login; the employee is the person, and the two
 * are tied together by userId. The specification requires userId.
 *
 * Much of this record is personal data in the sense of the data protection law of the tenant's
 * country: date and place of birth, religion, tax and social security numbers, health
 * insurance, private address and private contact details. weclapp returns whichever of them
 * the tenant has filled in, and this DTO carries them through unchanged. Read it only where
 * the task needs it, keep it out of logs, and do not hand it on further than the task
 * requires.
 *
 * Endpoint: /api/v2/employee
 *
 * @see \miralsoft\weclapp\api\Resource\EmployeeResource
 * @see \miralsoft\weclapp\api\DTO\UserDTO
 * @see \miralsoft\weclapp\api\DTO\WorkScheduleProfileAssignmentDTO
 * @see \miralsoft\weclapp\api\DTO\WorkingTimeRuleAssignmentDTO
 */
final class EmployeeDTO extends AbstractDTO
{
    /**
     * @param string                                 $id                             Internal weclapp ID (readOnly).
     * @param string                                 $version                        Optimistic locking version string
     *                                                                               (readOnly).
     * @param int                                    $createdDate                    Creation timestamp in epoch
     *                                                                               milliseconds (readOnly).
     * @param int                                    $lastModifiedDate               Last modification timestamp in
     *                                                                               epoch milliseconds (readOnly).
     * @param string                                 $employeeNumber                 The personnel number, e.g. "1001"
     *                                                                               (readOnly).
     * @param string                                 $userId                         ID of the user account this person
     *                                                                               logs in with.
     * @param string|null                            $supervisorId                   ID of the employee this person
     *                                                                               reports to.
     * @param string|null                            $department                     Department, as free text.
     * @param string|null                            $office                         Place of work, as free text.
     * @param string|null                            $employmentStatus               "ACTIVE", "INACTIVE", "ONBOARDING"
     *                                                                               or "LEAVE_OF_ABSENCE".
     * @param string|null                            $employmentType                 "INTERNAL" or "EXTERNAL".
     * @param string|null                            $occupationType                 "MAIN_OCCUPATION" or
     *                                                                               "SECONDARY_OCCUPATION".
     * @param string|null                            $salaryType                     "FIXED_SALARY" or "HOURLY_SALARY".
     * @param int|null                               $entryDate                      First day of employment, in epoch
     *                                                                               milliseconds.
     * @param int|null                               $exitDate                       Last day of employment, in epoch
     *                                                                               milliseconds.
     * @param int|null                               $endOfProbationPeriodDate       End of the probation period, in
     *                                                                               epoch milliseconds.
     * @param int|null                               $enrollmentCertValidUntilDate   How long the enrolment certificate
     *                                                                               holds, in epoch milliseconds.
     * @param int|null                               $birthDate                      Date of birth, in epoch
     *                                                                               milliseconds. Personal data.
     * @param string|null                            $placeOfBirth                   Place of birth. Personal data.
     * @param string|null                            $gender                         "FEMALE", "MALE", "DIVERSE" or
     *                                                                               "UNDEFINED". Personal data.
     * @param string|null                            $salutation                     "MR", "MRS", "COMPANY", "FAMILY" or
     *                                                                               "NO_SALUTATION".
     * @param string|null                            $nationalityCountryCode         ISO country code of the
     *                                                                               nationality. Personal data.
     * @param string|null                            $marriageStatus                 "MARRIED" or "NOT_MARRIED".
     *                                                                               Personal data.
     * @param string|null                            $childAllowance                 Child allowance factor, as a
     *                                                                               decimal string. Personal data.
     * @param string|null                            $religion                       Religious affiliation for church
     *                                                                               tax, as one of the 19 keys the
     *                                                                               schema lists. Personal data.
     * @param string|null                            $incomeTaxClass                 "CLASS_1" through "CLASS_6".
     *                                                                               Personal data.
     * @param string|null                            $taxNumber                      Tax number. Personal data.
     * @param string|null                            $socialSecurityNumber           Social security number. Personal
     *                                                                               data.
     * @param string|null                            $healthInsuranceName            Name of the health insurer.
     *                                                                               Personal data.
     * @param string|null                            $healthInsuranceType            "PUBLIC", "PRIVATE" or "OTHER".
     *                                                                               Personal data.
     * @param string|null                            $highestEducationLevel          "NONE", "SECONDARY_SCHOOL",
     *                                                                               "SECONDARY_OR_EQUIVALENT" or
     *                                                                               "HIGH_SCHOOL".
     * @param string|null                            $highestProfessionalEducation   Highest professional qualification,
     *                                                                               e.g. "BACHELOR" or "DOCTORATE". The
     *                                                                               schema lists six of them.
     * @param string|null                            $businessPhoneNumber            Business telephone number.
     * @param string|null                            $businessMobileNumber           Business mobile number.
     * @param string|null                            $businessFaxNumber              Business fax number.
     * @param string|null                            $privatePhoneNumber             Private telephone number. Personal
     *                                                                               data.
     * @param string|null                            $privateEmailAddress            Private email address. Personal
     *                                                                               data.
     * @param string|null                            $emergencyContact               Who to call in an emergency, as
     *                                                                               free text. Personal data.
     * @param AddressDTO|null                        $privateAddress                 Home address, or null when none is
     *                                                                               held. Personal data.
     * @param string|null                            $businessHolidaysId             ID of the business holidays
     *                                                                               calendar that applies to this
     *                                                                               person.
     * @param list<WorkScheduleProfileAssignmentDTO> $workScheduleProfileAssignments Which work schedule profile applied
     *                                                                               over which stretch of time.
     * @param list<WorkingTimeRuleAssignmentDTO>     $workingTimeRuleAssignments     Which working time rule applied
     *                                                                               over which stretch of time.
     */
    public function __construct(
        public readonly string $id,
        public readonly string $version,
        public readonly int $createdDate,
        public readonly int $lastModifiedDate,
        public readonly string $employeeNumber,
        public readonly string $userId,
        public readonly ?string $supervisorId,
        public readonly ?string $department,
        public readonly ?string $office,
        public readonly ?string $employmentStatus,
        public readonly ?string $employmentType,
        public readonly ?string $occupationType,
        public readonly ?string $salaryType,
        public readonly ?int $entryDate,
        public readonly ?int $exitDate,
        public readonly ?int $endOfProbationPeriodDate,
        public readonly ?int $enrollmentCertValidUntilDate,
        public readonly ?int $birthDate,
        public readonly ?string $placeOfBirth,
        public readonly ?string $gender,
        public readonly ?string $salutation,
        public readonly ?string $nationalityCountryCode,
        public readonly ?string $marriageStatus,
        public readonly ?string $childAllowance,
        public readonly ?string $religion,
        public readonly ?string $incomeTaxClass,
        public readonly ?string $taxNumber,
        public readonly ?string $socialSecurityNumber,
        public readonly ?string $healthInsuranceName,
        public readonly ?string $healthInsuranceType,
        public readonly ?string $highestEducationLevel,
        public readonly ?string $highestProfessionalEducation,
        public readonly ?string $businessPhoneNumber,
        public readonly ?string $businessMobileNumber,
        public readonly ?string $businessFaxNumber,
        public readonly ?string $privatePhoneNumber,
        public readonly ?string $privateEmailAddress,
        public readonly ?string $emergencyContact,
        public readonly ?AddressDTO $privateAddress,
        public readonly ?string $businessHolidaysId,
        public readonly array $workScheduleProfileAssignments,
        public readonly array $workingTimeRuleAssignments,
    ) {
    }

    /**
     * Create a EmployeeDTO from a raw weclapp API response array.
     *
     * @param array<string, mixed> $data
     */
    public static function fromArray(array $data): static
    {
        $privateAddress = isset($data['privateAddress']) && is_array($data['privateAddress'])
            ? AddressDTO::fromArray($data['privateAddress'])
            : null;

        return new static(
            id:                             self::str($data, 'id'),
            version:                        self::str($data, 'version'),
            createdDate:                    self::int($data, 'createdDate'),
            lastModifiedDate:               self::int($data, 'lastModifiedDate'),
            employeeNumber:                 self::str($data, 'employeeNumber'),
            userId:                         self::str($data, 'userId'),
            supervisorId:                   self::strOrNull($data, 'supervisorId'),
            department:                     self::strOrNull($data, 'department'),
            office:                         self::strOrNull($data, 'office'),
            employmentStatus:               self::strOrNull($data, 'employmentStatus'),
            employmentType:                 self::strOrNull($data, 'employmentType'),
            occupationType:                 self::strOrNull($data, 'occupationType'),
            salaryType:                     self::strOrNull($data, 'salaryType'),
            entryDate:                      self::intOrNull($data, 'entryDate'),
            exitDate:                       self::intOrNull($data, 'exitDate'),
            endOfProbationPeriodDate:       self::intOrNull($data, 'endOfProbationPeriodDate'),
            enrollmentCertValidUntilDate:   self::intOrNull($data, 'enrollmentCertValidUntilDate'),
            birthDate:                      self::intOrNull($data, 'birthDate'),
            placeOfBirth:                   self::strOrNull($data, 'placeOfBirth'),
            gender:                         self::strOrNull($data, 'gender'),
            salutation:                     self::strOrNull($data, 'salutation'),
            nationalityCountryCode:         self::strOrNull($data, 'nationalityCountryCode'),
            marriageStatus:                 self::strOrNull($data, 'marriageStatus'),
            childAllowance:                 self::strOrNull($data, 'childAllowance'),
            religion:                       self::strOrNull($data, 'religion'),
            incomeTaxClass:                 self::strOrNull($data, 'incomeTaxClass'),
            taxNumber:                      self::strOrNull($data, 'taxNumber'),
            socialSecurityNumber:           self::strOrNull($data, 'socialSecurityNumber'),
            healthInsuranceName:            self::strOrNull($data, 'healthInsuranceName'),
            healthInsuranceType:            self::strOrNull($data, 'healthInsuranceType'),
            highestEducationLevel:          self::strOrNull($data, 'highestEducationLevel'),
            highestProfessionalEducation:   self::strOrNull($data, 'highestProfessionalEducation'),
            businessPhoneNumber:            self::strOrNull($data, 'businessPhoneNumber'),
            businessMobileNumber:           self::strOrNull($data, 'businessMobileNumber'),
            businessFaxNumber:              self::strOrNull($data, 'businessFaxNumber'),
            privatePhoneNumber:             self::strOrNull($data, 'privatePhoneNumber'),
            privateEmailAddress:            self::strOrNull($data, 'privateEmailAddress'),
            emergencyContact:               self::strOrNull($data, 'emergencyContact'),
            privateAddress:                 $privateAddress,
            businessHolidaysId:             self::strOrNull($data, 'businessHolidaysId'),
            workScheduleProfileAssignments: array_map(
                static fn(array $item) => WorkScheduleProfileAssignmentDTO::fromArray($item),
                self::arr($data, 'workScheduleProfileAssignments'),
            ),
            workingTimeRuleAssignments:     array_map(
                static fn(array $item) => WorkingTimeRuleAssignmentDTO::fromArray($item),
                self::arr($data, 'workingTimeRuleAssignments'),
            ),
        );
    }

    /**
     * Returns the creation date as a DateTimeImmutable object in UTC.
     */
    public function getCreatedAt(): ?DateTimeImmutable
    {
        return self::dateFromEpochMs(['createdDate' => $this->createdDate], 'createdDate');
    }

    /**
     * Returns the last modification date as a DateTimeImmutable object in UTC.
     */
    public function getLastModifiedAt(): ?DateTimeImmutable
    {
        return self::dateFromEpochMs(['lastModifiedDate' => $this->lastModifiedDate], 'lastModifiedDate');
    }

    /**
     * Returns $entryDate as a DateTimeImmutable object in UTC, or null when it is not set.
     */
    public function getEntryDate(): ?DateTimeImmutable
    {
        return self::dateFromEpochMs(['entryDate' => $this->entryDate], 'entryDate');
    }

    /**
     * Returns $exitDate as a DateTimeImmutable object in UTC, or null when it is not set.
     */
    public function getExitDate(): ?DateTimeImmutable
    {
        return self::dateFromEpochMs(['exitDate' => $this->exitDate], 'exitDate');
    }

    /**
     * Returns $endOfProbationPeriodDate as a DateTimeImmutable object in UTC, or null when it is not set.
     */
    public function getEndOfProbationPeriodDate(): ?DateTimeImmutable
    {
        return self::dateFromEpochMs(
            ['endOfProbationPeriodDate' => $this->endOfProbationPeriodDate],
            'endOfProbationPeriodDate',
        );
    }

    /**
     * Returns $enrollmentCertValidUntilDate as a DateTimeImmutable object in UTC, or null when it is not set.
     */
    public function getEnrollmentCertValidUntilDate(): ?DateTimeImmutable
    {
        return self::dateFromEpochMs(
            ['enrollmentCertValidUntilDate' => $this->enrollmentCertValidUntilDate],
            'enrollmentCertValidUntilDate',
        );
    }

    /**
     * Returns $birthDate as a DateTimeImmutable object in UTC, or null when it is not set.
     */
    public function getBirthDate(): ?DateTimeImmutable
    {
        return self::dateFromEpochMs(['birthDate' => $this->birthDate], 'birthDate');
    }
}
