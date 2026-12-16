<?php

namespace App\Notifications\Concerns;

use App\Models\Tenant;
use App\Support\Tenancy\TenantConfig;
use Illuminate\Notifications\Messages\MailMessage;

/**
 * Laravel's default notification mail view hardcodes config('app.name') in
 * the header logo, footer copyright and default salutation, so every
 * courier's customer emails were branded "CourierOS" instead of the courier
 * they actually shipped with. This swaps in a per-tenant header/footer/from
 * name without touching the global app.name config (which would leak across
 * tenants on a long-running queue worker).
 */
trait BrandsMailForTenant
{
    protected function brandMailMessage(MailMessage $mail, ?Tenant $tenant, TenantConfig $tenantConfig): MailMessage
    {
        $brandName = $tenant?->name ?? $tenantConfig->name();
        $brandUrl = $tenant ? $tenant->url() : config('app.url');

        return $mail
            ->from(config('mail.from.address'), $brandName)
            ->markdown('mail.tenant-notification', [
                'brandName' => $brandName,
                'brandUrl' => $brandUrl,
            ]);
    }
}
