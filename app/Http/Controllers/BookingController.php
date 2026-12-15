<?php

namespace App\Http\Controllers;

use App\Models\LabBooking;
use App\Models\LabBookingTest;
use App\Models\Notification;
use App\Models\PharmacyOrder;
use App\Models\PharmacyOrderItem;
use App\Models\ServiceBooking;
use App\Models\ServiceCatalog;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;

/**
 * إنشاء الطلبات من صفحات العميل: طلب خدمة، حجز تحليل، وطلب دواء.
 * كل طلب يُحفظ في قاعدة البيانات ويُرسل إشعارًا للعميل وللجهة المستلمة.
 */
class BookingController extends Controller
{
    public function service(Request $request)
    {
        Gate::authorize('create', ServiceBooking::class);

        $data = $request->validate([
            'service_id' => ['required', 'integer', Rule::exists('service_catalog', 'id')->where('is_active', true)],
            'provider' => ['nullable', 'string', Rule::exists('users', 'public_id')->where('role', 'provider')],
            'date' => ['required', 'date', 'after_or_equal:today'],
            'phone' => ['required', 'regex:/^01[0125][0-9]{8}$/'],
            'city' => ['required', 'string', 'max:100'],
            'area' => ['required', 'string', 'max:120'],
            'address' => ['required', 'string', 'max:255'],
            'notes' => ['nullable', 'string', 'max:1000'],
        ], [], $this->labels());

        $user = $request->user();
        $service = ServiceCatalog::findOrFail($data['service_id']);
        $provider = empty($data['provider']) ? null : User::where('public_id', $data['provider'])->where('role', 'provider')->first();

        $booking = ServiceBooking::create([
            'booking_code' => $this->code('CH'),
            'customer_id' => $user->id,
            'provider_user_id' => $provider?->id,
            'service_id' => $service->id,
            'service_name_snapshot' => $service->service_name,
            'customer_name' => $user->full_name,
            'phone' => $data['phone'],
            'governorate' => $user->governorate,
            'city' => $data['city'],
            'area' => $data['area'],
            'address' => $data['address'],
            'booking_date' => $data['date'],
            'notes' => $data['notes'] ?? null,
            'price' => $service->default_price,
            'status' => 'بانتظار موافقة مقدم الخدمة',
        ]);

        if ($provider) {
            $this->notify($provider->id, 'طلب خدمة جديد', 'وصلك طلب جديد رقم ' . $booking->booking_code . ' من ' . $user->full_name . '.', 'service', $booking->booking_code);
        }

        $this->notify($user->id, 'تم إرسال طلبك', 'تم حفظ طلبك رقم ' . $booking->booking_code . ' وهو الآن بانتظار موافقة مقدم الخدمة.', 'service', $booking->booking_code);

        return back()->with('status', 'تم إرسال طلبك بنجاح. رقم الطلب: ' . $booking->booking_code);
    }

    public function lab(Request $request)
    {
        Gate::authorize('create', LabBooking::class);

        $data = $request->validate([
            'labId' => ['required', 'string', Rule::exists('users', 'public_id')->where('role', 'lab')],
            'patientName' => ['required', 'string', 'min:3', 'max:150'],
            'tests' => ['required', 'string', 'max:1000'],
            'serviceType' => ['required', 'string', 'max:120'],
            'address' => ['required', 'string', 'max:255'],
            'phone' => ['required', 'regex:/^01[0125][0-9]{8}$/'],
            'date' => ['required', 'date', 'after_or_equal:today'],
            'notes' => ['nullable', 'string', 'max:1000'],
        ], [], $this->labels());

        $user = $request->user();
        $lab = User::where('public_id', $data['labId'])->where('role', 'lab')->firstOrFail();

        $booking = LabBooking::create([
            'booking_code' => $this->code('LB'),
            'customer_id' => $user->id,
            'lab_user_id' => $lab->id,
            'patient_name' => $data['patientName'],
            'phone' => $data['phone'],
            'service_type' => $data['serviceType'],
            'address' => $data['address'],
            'governorate' => $user->governorate,
            'city' => $user->city,
            'area' => $user->area,
            'appointment_date' => $data['date'],
            'status' => 'بانتظار تأكيد المعمل',
            'notes' => $data['notes'] ?? null,
        ]);

        foreach ($this->lines($data['tests']) as $test) {
            LabBookingTest::create(['lab_booking_id' => $booking->id, 'test_name' => $test]);
        }

        $this->notify($lab->id, 'حجز تحليل جديد', 'وصلك حجز تحليل جديد رقم ' . $booking->booking_code . ' للمريض ' . $data['patientName'] . '.', 'lab', $booking->booking_code);
        $this->notify($user->id, 'تم إرسال حجز التحليل', 'تم حفظ حجزك رقم ' . $booking->booking_code . ' وهو الآن بانتظار تأكيد المعمل.', 'lab', $booking->booking_code);

        return back()->with('status', 'تم إرسال حجز التحليل. رقم الحجز: ' . $booking->booking_code);
    }

    public function pharmacy(Request $request)
    {
        Gate::authorize('create', PharmacyOrder::class);

        $data = $request->validate([
            'pharmacy' => ['nullable', 'string', Rule::exists('users', 'public_id')->where('role', 'pharmacy')],
            'patientName' => ['required', 'string', 'min:3', 'max:150'],
            'medicines' => ['required', 'string', 'max:2000'],
            'prescription' => ['nullable', 'string', 'max:2000'],
            'address' => ['required', 'string', 'max:255'],
            'phone' => ['required', 'regex:/^01[0125][0-9]{8}$/'],
        ], [], $this->labels());

        $user = $request->user();
        $pharmacy = empty($data['pharmacy']) ? null : User::where('public_id', $data['pharmacy'])->where('role', 'pharmacy')->first();

        $order = PharmacyOrder::create([
            'order_code' => $this->code('PHR'),
            'customer_id' => $user->id,
            'pharmacy_user_id' => $pharmacy?->id,
            'patient_name' => $data['patientName'],
            'phone' => $data['phone'],
            'address' => $data['address'],
            'governorate' => $user->governorate,
            'city' => $user->city,
            'area' => $user->area,
            'status' => 'طلب جديد - بانتظار مراجعة الصيدلية',
            'pharmacist_note' => $data['prescription'] ?? null,
        ]);

        foreach ($this->lines($data['medicines']) as $line) {
            $quantity = null;
            $name = $line;

            if (preg_match('/^(.*?)\s+(\d+)\s*$/u', $line, $matches)) {
                $name = trim($matches[1]);
                $quantity = $matches[2];
            }

            PharmacyOrderItem::create([
                'pharmacy_order_id' => $order->id,
                'medicine_name' => $name,
                'quantity' => $quantity,
            ]);
        }

        if ($pharmacy) {
            $this->notify($pharmacy->id, 'طلب دواء جديد', 'وصلك طلب دواء جديد رقم ' . $order->order_code . ' من ' . $user->full_name . '.', 'pharmacy', $order->order_code);
        }

        $this->notify($user->id, 'تم إرسال طلب الدواء', 'تم حفظ طلبك رقم ' . $order->order_code . ' وهو الآن بانتظار مراجعة الصيدلية.', 'pharmacy', $order->order_code);

        return back()->with('status', 'تم إرسال طلب الدواء. رقم الطلب: ' . $order->order_code);
    }

    private function code(string $prefix): string
    {
        return $prefix . '-' . now()->format('ymd') . '-' . strtoupper(substr(uniqid(), -5));
    }

    /** يحوّل نصًا متعدد الأسطر أو المفصول بفواصل إلى قائمة بنود. */
    private function lines(string $text): array
    {
        $parts = preg_split('/[\n،,]+/u', $text) ?: [];

        return array_values(array_filter(array_map(fn ($part) => trim($part), $parts), fn ($part) => $part !== ''));
    }

    private function notify(int $userId, string $title, string $body, string $type, string $code): void
    {
        Notification::create([
            'user_id' => $userId,
            'title' => $title,
            'body' => $body,
            'related_type' => $type,
            'related_code' => $code,
        ]);
    }

    private function labels(): array
    {
        return [
            'service_id' => 'الخدمة',
            'date' => 'التاريخ',
            'phone' => 'رقم الهاتف',
            'city' => 'المحافظة',
            'area' => 'المنطقة',
            'address' => 'العنوان',
            'labId' => 'المعمل',
            'patientName' => 'اسم المريض',
            'tests' => 'التحاليل المطلوبة',
            'serviceType' => 'نوع الخدمة',
            'medicines' => 'الأدوية المطلوبة',
            'prescription' => 'الوصفة',
        ];
    }
}
