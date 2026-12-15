<?php

namespace App\Http\Controllers;

use App\Models\ServiceCatalog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

/**
 * إدارة دليل الخدمات من لوحة الإدارة: إضافة خدمة، تعديلها، وإيقافها أو إعادة تفعيلها.
 * الكتابة للإدارة فقط عبر سياسة ServiceCatalogPolicy.
 */
class AdminServiceController extends Controller
{
    public function store(Request $request)
    {
        Gate::authorize('create', ServiceCatalog::class);

        $service = ServiceCatalog::create($this->validated($request));

        return back()->with('status', 'تمت إضافة الخدمة: ' . $service->service_name . '.');
    }

    public function update(Request $request, ServiceCatalog $service)
    {
        Gate::authorize('update', $service);

        $service->update($this->validated($request));

        return back()->with('status', 'تم تحديث الخدمة: ' . $service->service_name . '.');
    }

    public function toggle(ServiceCatalog $service)
    {
        Gate::authorize('update', $service);

        $service->update(['is_active' => ! $service->is_active]);

        return back()->with('status', ($service->is_active ? 'تم تفعيل الخدمة: ' : 'تم إيقاف الخدمة: ') . $service->service_name . '.');
    }

    private function validated(Request $request): array
    {
        $data = $request->validate([
            'service_name' => ['required', 'string', 'min:3', 'max:180'],
            'category' => ['required', 'string', 'min:3', 'max:120'],
            'description' => ['nullable', 'string', 'max:2000'],
            'default_price' => ['nullable', 'numeric', 'min:0', 'max:999999'],
        ], [], [
            'service_name' => 'اسم الخدمة',
            'category' => 'التصنيف',
            'description' => 'الوصف',
            'default_price' => 'السعر',
        ]);

        $data['is_active'] = $request->boolean('is_active');

        return $data;
    }
}
