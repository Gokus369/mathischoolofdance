<?php

namespace App\Models;

use CodeIgniter\Model;

class RegistrationModel extends Model
{
    /** URL slug => class name. The order matches the class cards on the home page. */
    public const CLASSES = [
        'bharatanatyam'  => 'Bharatanatyam',
        'mohiniyattam'   => 'Mohiniyattam',
        'semi-classical' => 'Semi-classical',
        'bollywood'      => 'Bollywood',
    ];

    public const LEVELS  = ['Complete beginner', 'Some experience', 'Advanced'];
    public const FORMATS = ['In person', 'Online', 'Either'];
    public const DAYS    = ['Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat', 'Sun'];
    public const TIMES   = ['Morning', 'Afternoon', 'Evening', 'Any time'];
    public const HEARD   = ['Instagram', 'Friend or family', 'Google', 'A performance or event', 'Other'];

    /** status => label shown in the admin */
    public const STATUSES = [
        'new'       => 'New',
        'contacted' => 'Contacted',
        'enrolled'  => 'Enrolled',
        'declined'  => 'Closed',
    ];

    protected $table         = 'registrations';
    protected $returnType    = 'array';
    protected $useTimestamps = true;
    protected $allowedFields = [
        'class_name', 'level', 'format', 'student_name', 'date_of_birth', 'guardian_name',
        'email', 'phone', 'location', 'preferred_days', 'preferred_time', 'heard_from',
        'notes', 'photo_consent', 'status', 'admin_notes', 'ip_address',
    ];

    public function newCount(): int
    {
        return $this->where('status', 'new')->countAllResults();
    }

    /** @return array<string,int> status => count */
    public function statusCounts(): array
    {
        $counts = array_fill_keys(array_keys(self::STATUSES), 0);
        foreach ($this->select('status, COUNT(*) AS n')->groupBy('status')->findAll() as $row) {
            $counts[$row['status']] = (int) $row['n'];
        }

        return $counts;
    }

    /** Age in whole years on the given date (today by default). */
    public static function age(string $dob, ?string $on = null): int
    {
        return (new \DateTimeImmutable($dob))->diff(new \DateTimeImmutable($on ?? 'today'))->y;
    }
}
