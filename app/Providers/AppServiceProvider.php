<?php

namespace App\Providers;

use Illuminate\Support\Facades\Gate;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * سياسة الملكية لكل موديل: صاحب السجل يعدّله، والإدارة تعدّل أي سجل.
     * السياسات كلها ترث App\Policies\OwnershipPolicy.
     */
    private const POLICIES = [
        \App\Models\User::class => \App\Policies\UserPolicy::class,
        \App\Models\ProviderProfile::class => \App\Policies\ProviderProfilePolicy::class,
        \App\Models\LabProfile::class => \App\Policies\LabProfilePolicy::class,
        \App\Models\PharmacyProfile::class => \App\Policies\PharmacyProfilePolicy::class,
        \App\Models\ServiceCatalog::class => \App\Policies\ServiceCatalogPolicy::class,
        \App\Models\ProviderAvailability::class => \App\Policies\ProviderAvailabilityPolicy::class,
        \App\Models\ServiceBooking::class => \App\Policies\ServiceBookingPolicy::class,
        \App\Models\LabBooking::class => \App\Policies\LabBookingPolicy::class,
        \App\Models\LabBookingTest::class => \App\Policies\LabBookingTestPolicy::class,
        \App\Models\LabResult::class => \App\Policies\LabResultPolicy::class,
        \App\Models\PharmacyOrder::class => \App\Policies\PharmacyOrderPolicy::class,
        \App\Models\PharmacyOrderItem::class => \App\Policies\PharmacyOrderItemPolicy::class,
        \App\Models\EmergencyRequest::class => \App\Policies\EmergencyRequestPolicy::class,
        \App\Models\Review::class => \App\Policies\ReviewPolicy::class,
        \App\Models\Complaint::class => \App\Policies\ComplaintPolicy::class,
        \App\Models\Notification::class => \App\Policies\NotificationPolicy::class,
        \App\Models\CustomerFavorite::class => \App\Policies\CustomerFavoritePolicy::class,
        \App\Models\BookingStatusHistory::class => \App\Policies\BookingStatusHistoryPolicy::class,
    ];

    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        foreach (self::POLICIES as $model => $policy) {
            Gate::policy($model, $policy);
        }
    }
}
