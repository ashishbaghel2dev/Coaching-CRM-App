<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class AppNotification extends Model
{
    protected $fillable = [
        'user_id',
        'role',
        'type',
        'title',
        'message',
        'action_url',
        'read_at',
    ];

    protected $casts = [
        'read_at' => 'datetime',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function getAdminActionUrlAttribute(): ?string
    {
        $student = $this->user_id
            ? Student::where('user_id', $this->user_id)->first(['id', 'first_name', 'last_name', 'admission_number', 'program_type'])
            : null;

        if ($this->type === 'fee') {
            $query = [];
            $status = $this->actionQueryValue('status');

            if (in_array($status, ['paid', 'unpaid', 'partial'], true)) {
                $query['status'] = $status;
            }

            if ($student) {
                $query['search'] = trim($student->first_name.' '.$student->last_name) ?: $student->admission_number;
                $query['program_type'] = $student->program_type;
            }

            return route('fees.index', $query);
        }

        if ($this->type === 'attendance') {
            $query = [];
            $date = $this->actionQueryValue('date') ?: $this->actionQueryValue('from');

            if ($date) {
                $query['date'] = $date;
            }

            if ($student) {
                $query['search'] = trim($student->first_name.' '.$student->last_name) ?: $student->admission_number;
            }

            return route('attendance.index', $query);
        }

        if ($this->type === 'warning') {
            return $this->action_url ?: route('notifications.index');
        }

        return $this->isAdminSafeActionUrl($this->action_url) ? $this->action_url : null;
    }

    public function getAdminActionLabelAttribute(): string
    {
        return match ($this->type) {
            'fee' => 'View Fees',
            'attendance' => 'View Attendance',
            'warning' => 'Resolve',
            default => 'Open',
        };
    }

    private function actionQueryValue(string $key): ?string
    {
        if (! $this->action_url) {
            return null;
        }

        $query = parse_url($this->action_url, PHP_URL_QUERY);

        if (! $query) {
            return null;
        }

        parse_str($query, $params);

        return isset($params[$key]) && is_scalar($params[$key]) ? (string) $params[$key] : null;
    }

    private function isAdminSafeActionUrl(?string $url): bool
    {
        return is_string($url)
            && $url !== ''
            && (Str::startsWith($url, url('/dashboard')) || Str::startsWith($url, '/dashboard'));
    }
}
