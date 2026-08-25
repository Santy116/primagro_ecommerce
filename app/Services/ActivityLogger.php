<?php

namespace App\Services;

use App\Models\ActivityLog;
use App\Models\User;
use BackedEnum;
use DateTimeInterface;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Stringable;

class ActivityLogger
{
    /**
     * Menyimpan aktivitas pengguna ke audit log.
     */
    public static function log(
        string $activity,
        ?string $description = null,
        ?Model $model = null,
        array $oldValues = [],
        array $newValues = [],
        ?User $actor = null
    ): ActivityLog {
        $authenticatedUser = $actor;

        if (! $authenticatedUser) {
            $currentUser = Auth::user();

            if ($currentUser instanceof User) {
                $authenticatedUser = $currentUser;
            }
        }

        $cleanOldValues = self::sanitize($oldValues);
        $cleanNewValues = self::sanitize($newValues);

        return ActivityLog::create([
            'user_id' => $authenticatedUser?->id,
            'role' => $authenticatedUser?->role
                ? Str::limit($authenticatedUser->role, 30, '')
                : null,

            'activity' => Str::limit($activity, 100, ''),
            'description' => $description,

            'table_name' => $model
                ? Str::limit($model->getTable(), 100, '')
                : null,

            'record_id' => $model?->getKey(),

            'old_values' => $cleanOldValues !== []
                ? $cleanOldValues
                : null,

            'new_values' => $cleanNewValues !== []
                ? $cleanNewValues
                : null,

            'ip_address' => self::ipAddress(),
            'user_agent' => self::userAgent(),
        ]);
    }

    /**
     * Membersihkan data sensitif sebelum masuk ke audit log.
     */
    private static function sanitize(array $values): array
    {
        $sanitized = [];

        foreach ($values as $key => $value) {
            if (self::isSensitiveKey((string) $key)) {
                continue;
            }

            if (is_array($value)) {
                $sanitized[$key] = self::sanitize($value);

                continue;
            }

            $sanitized[$key] = self::normalizeValue($value);
        }

        return $sanitized;
    }

    /**
     * Field sensitif tidak boleh disimpan ke audit log.
     */
    private static function isSensitiveKey(string $key): bool
    {
        $key = Str::lower($key);

        $sensitiveKeys = [
            'password',
            'password_confirmation',
            'current_password',
            'new_password',
            'new_password_confirmation',
            'remember_token',
            '_token',
            'api_token',
            'access_token',
            'refresh_token',
            'authorization',
            'cookie',
            'secret',
            'client_secret',
            'two_factor_secret',
            'two_factor_recovery_codes',
        ];

        if (in_array($key, $sensitiveKeys, true)) {
            return true;
        }

        return Str::contains($key, [
            'password',
            'token',
            'secret',
            'authorization',
            'cookie',
        ]);
    }

    /**
     * Mengubah nilai menjadi format yang aman disimpan sebagai JSON.
     */
    private static function normalizeValue(mixed $value): mixed
    {
        if ($value instanceof DateTimeInterface) {
            return $value->format('Y-m-d H:i:s');
        }

        if ($value instanceof BackedEnum) {
            return $value->value;
        }

        if ($value instanceof Stringable) {
            return (string) $value;
        }

        if (is_object($value)) {
            return method_exists($value, 'toArray')
                ? self::sanitize($value->toArray())
                : get_class($value);
        }

        return $value;
    }

    /**
     * Ambil IP hanya pada HTTP request.
     */
    private static function ipAddress(): ?string
    {
        if (app()->runningInConsole()) {
            return null;
        }

        return request()->ip();
    }

    /**
     * Ambil informasi browser/perangkat hanya pada HTTP request.
     */
    private static function userAgent(): ?string
    {
        if (app()->runningInConsole()) {
            return null;
        }

        return request()->userAgent();
    }
}