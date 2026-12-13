<?php

namespace App\Rules;

use App\Models\User;
use Closure;
use Illuminate\Contracts\Validation\ValidationRule;

/**
 * A courier owner's email may match a courier account on another courier, but not a
 * platform account. Central login has no courier to pick, so a shared address there
 * would be ambiguous.
 */
class NotAPlatformAccountEmail implements ValidationRule
{
    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        $isPlatformAccount = User::query()
            ->withoutGlobalScope('tenant')
            ->whereNull('tenant_id')
            ->where('email', $value)
            ->exists();

        if ($isPlatformAccount) {
            $fail('That email is already used for a platform account. Please use another address.');
        }
    }
}
