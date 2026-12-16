<?php
namespace App\Services;

use App\Models\AuditLog;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;
use App\Models\User;

class AuditService
{
    public static function log(
        string $event,
        string $module,
        ?string $description = null,
        ?Model $subject = null,
        ?array $oldValues = null,
        ?array $newValues = null,
        ?string $identifier = null
    ): AuditLog {
        $request = request();

        $userId = Auth::id();

        // Evitar referencias a usuarios que ya no existen.
        if ($userId !== null && !User::whereKey($userId)->exists()) {
            $userId = null;
        }

        return AuditLog::create([
            'user_id' => $userId,
            'event' => $event,
            'module' => $module,
            'description' => $description,
            'subject_type' => $subject?->getMorphClass(),
            'subject_id' => $subject?->getKey(),
            'old_values' => self::cleanSensitiveData($oldValues),
            'new_values' => self::cleanSensitiveData($newValues),
            'ip_address' => $request->ip(),
            'user_agent' => $request->userAgent(),
            'url' => $request->fullUrl(),
            'http_method' => $request->method(),
            'identifier' => $identifier,
        ]);
    }

    private static function cleanSensitiveData(?array $data): ?array
    {
        if ($data === null) {
            return null;
        }

        $sensitiveFields = [
            'password',
            'password_confirmation',
            'remember_token',
            'token',
            'access_token',
            'refresh_token',
            'secret',
            'api_key',
        ];

        foreach ($data as $key => $value) {
            if (in_array(strtolower((string) $key), $sensitiveFields, true)) {
                unset($data[$key]);
                continue;
            }

            if (is_array($value)) {
                $data[$key] = self::cleanSensitiveData($value);
            }
        }

        return $data;
    }
}