<?php

namespace App\Concerns;

use App\Models\User;
use App\Support\Tenancy\TenantManager;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Database\Query\Builder;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Unique;

trait ProfileValidationRules
{
    /**
     * Get the validation rules used to validate user profiles.
     *
     * @return array<string, array<int, ValidationRule|array<mixed>|string>>
     */
    protected function profileRules(?int $userId = null): array
    {
        return [
            'name' => $this->nameRules(),
            'email' => $this->emailRules($userId),
        ];
    }

    /**
     * Get the validation rules used to validate user names.
     *
     * @return array<int, ValidationRule|array<mixed>|string>
     */
    protected function nameRules(): array
    {
        return ['required', 'string', 'max:255'];
    }

    /**
     * Get the validation rules used to validate user emails.
     *
     * @return array<int, ValidationRule|array<mixed>|string>
     */
    protected function emailRules(?int $userId = null): array
    {
        return [
            'required',
            'string',
            'email',
            'max:255',
            $this->tenantEmailUniqueRule($userId),
        ];
    }

    /**
     * An email only has to be unique within one courier, so two couriers can
     * each have a user with the same address. On the platform domain (no
     * tenant bound) the check covers platform accounts only.
     *
     * The rule must be scoped by hand: the BelongsToTenant global scope does
     * not apply to validator queries, so an unscoped check treated the whole
     * users table as one pool.
     */
    protected function tenantEmailUniqueRule(?int $ignoreId = null): Unique
    {
        $tenantId = app(TenantManager::class)->id();

        $rule = Rule::unique(User::class)->where(
            fn (Builder $query) => $tenantId === null
                ? $query->whereNull('tenant_id')
                : $query->where('tenant_id', $tenantId),
        );

        return $ignoreId === null ? $rule : $rule->ignore($ignoreId);
    }
}
