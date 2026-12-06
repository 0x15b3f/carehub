<?php

namespace App\Http\Controllers;

use App\Models\ProviderProfile;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PageController extends Controller
{
    public function landing()
    {
        return $this->render('landing');
    }

    public function show(Request $request, string $page)
    {
        if (str_ends_with($page, '.html')) {
            return redirect('/pages/' . substr($page, 0, -5), 301);
        }

        return $this->render($page);
    }

    private function render(string $page)
    {
        $config = config('carehub.pages.' . $page);
        abort_unless($config, 404);

        if (! empty($config['guard'])) {
            $blocked = $this->guardResponse($config['guard']);
            if ($blocked) {
                return $blocked;
            }
        }

        return view($config['view'], array_merge([
            'nav' => config('carehub.navs.' . $config['nav'], []),
            'active' => $config['active'] ?? null,
            'accountLabel' => $config['account'] ?? null,
        ], $this->dataFor($page)));
    }

    /** حماية صفحات اللوحات: تسجيل دخول + الدور + حالة الحساب. */
    private function guardResponse(string $role): ?\Illuminate\Http\RedirectResponse
    {
        $user = auth()->user();

        if (! $user) {
            return redirect('/login')->with('error', 'سجّل الدخول أولاً للوصول إلى هذه الصفحة.');
        }

        if (! $user->canLogin()) {
            \Illuminate\Support\Facades\Auth::logout();
            request()->session()->invalidate();
            request()->session()->regenerateToken();

            return redirect('/login')->with('error', 'حسابك غير معتمد أو غير نشط.');
        }

        if ($user->role !== $role) {
            abort(403, 'هذه الصفحة غير متاحة لنوع حسابك.');
        }

        return null;
    }

    private function dataFor(string $page): array
    {
        $user = auth()->user();

        return match ($page) {
            'providers' => [
                'providers' => $this->providerCards(),
                'carousel' => $this->providerCards()->take(6),
            ],
            'service-details' => ['service' => $this->serviceFromQuery()],
            'compare' => ['providers' => $this->compareProviders()],
            'provider-details' => ['provider' => $this->singleProvider(request('id'))],
            'customer-dashboard' => ['stats' => $this->customerStats($user)],
            'customer-orders' => [
                'bookings' => DB::table('service_bookings as b')
                    ->leftJoin('users as p', 'p.id', '=', 'b.provider_user_id')
                    ->where('b.customer_id', $user->id)
                    ->orderByDesc('b.created_at')
                    ->select('b.*', 'p.full_name as provider_name')
                    ->get(),
                'emergencies' => DB::table('emergency_requests')->where('customer_id', $user->id)->orderByDesc('created_at')->get(),
                'completed' => DB::table('service_bookings')->where('customer_id', $user->id)->where('status', 'مكتمل')->get(),
                'reviews' => DB::table('reviews as r')
                    ->leftJoin('service_bookings as b', 'b.id', '=', 'r.service_booking_id')
                    ->where('r.customer_id', $user->id)
                    ->select('r.*', 'b.booking_code')
                    ->orderByDesc('r.created_at')
                    ->get(),
            ],
            'customer-profile' => ['user' => $user],
            'customer-pharmacy-orders' => [
                'orders' => DB::table('pharmacy_orders as o')
                    ->leftJoin('pharmacy_profiles as pp', 'pp.user_id', '=', 'o.pharmacy_user_id')
                    ->where('o.customer_id', $user->id)
                    ->orderByDesc('o.created_at')
                    ->select('o.*', 'pp.organization_name as pharmacy_name')
                    ->get(),
            ],
            'favorites' => ['providers' => $this->favoriteProviders($user)],
            'notifications' => [
                'notifications' => DB::table('notifications')->where('user_id', $user->id)->orderByDesc('created_at')->get(),
            ],
            'complaints' => [
                'complaints' => DB::table('complaints')->where('customer_id', $user->id)->orderByDesc('created_at')->get(),
            ],
            'patient-reports' => [
                'results' => DB::table('lab_results as r')
                    ->leftJoin('lab_bookings as b', 'b.id', '=', 'r.lab_booking_id')
                    ->leftJoin('lab_profiles as lp', 'lp.user_id', '=', 'r.lab_user_id')
                    ->where('r.customer_id', $user->id)
                    ->orderByDesc('r.result_date')
                    ->select('r.*', 'b.booking_code', 'lp.organization_name as lab_name')
                    ->get(),
            ],
            'lab-booking' => [
                'labs' => $this->labCards(),
                'bookings' => DB::table('lab_bookings as b')
                    ->leftJoin('lab_profiles as lp', 'lp.user_id', '=', 'b.lab_user_id')
                    ->where('b.customer_id', $user->id)
                    ->orderByDesc('b.created_at')
                    ->select('b.*', 'lp.organization_name as lab_name')
                    ->get(),
            ],
            'provider-dashboard' => ['stats' => $this->providerStats($user)],
            'provider-requests' => [
                'bookings' => DB::table('service_bookings')->where('provider_user_id', $user->id)->orderByDesc('created_at')->get(),
            ],
            'provider-profile' => [
                'user' => $user,
                'profile' => ProviderProfile::where('user_id', $user->id)->first(),
            ],
            'lab-dashboard' => [
                'stats' => $this->labStats($user),
                'recent' => DB::table('lab_bookings')->where('lab_user_id', $user->id)->orderByDesc('created_at')->limit(5)->get(),
            ],
            'lab-bookings' => [
                'bookings' => DB::table('lab_bookings')->where('lab_user_id', $user->id)->orderByDesc('created_at')->get(),
            ],
            'lab-results' => [
                'bookings' => DB::table('lab_bookings')->where('lab_user_id', $user->id)->where('status', 'تم سحب العينة')->get(),
                'results' => DB::table('lab_results as r')
                    ->leftJoin('lab_bookings as b', 'b.id', '=', 'r.lab_booking_id')
                    ->where('r.lab_user_id', $user->id)
                    ->orderByDesc('r.result_date')
                    ->select('r.*', 'b.patient_name')
                    ->get(),
            ],
            'pharmacy-dashboard' => [
                'stats' => $this->pharmacyStats($user),
                'recent' => DB::table('pharmacy_orders')->where('pharmacy_user_id', $user->id)->orderByDesc('created_at')->limit(5)->get(),
            ],
            'pharmacy-orders' => [
                'orders' => DB::table('pharmacy_orders')->where('pharmacy_user_id', $user->id)->orderByDesc('created_at')->get(),
            ],
            'admin-dashboard' => ['stats' => $this->adminStats()],
            'admin-users' => ['users' => User::orderBy('role')->orderBy('full_name')->get()],
            'admin-services' => ['services' => DB::table('service_catalog')->orderBy('category')->orderBy('service_name')->get()],
            'admin-orders' => [
                'bookings' => DB::table('service_bookings as b')
                    ->leftJoin('users as p', 'p.id', '=', 'b.provider_user_id')
                    ->orderByDesc('b.created_at')
                    ->select('b.*', 'p.full_name as provider_name')
                    ->get(),
            ],
            'admin-complaints' => [
                'complaints' => DB::table('complaints')->orderByDesc('created_at')->get(),
                'emergencies' => DB::table('emergency_requests')->orderByDesc('created_at')->get(),
            ],
            'admin-reports' => [
                'stats' => $this->adminStats(),
                'summary' => $this->qualitySummary(),
                'reviews' => DB::table('reviews as r')
                    ->leftJoin('users as p', 'p.id', '=', 'r.provider_user_id')
                    ->orderByDesc('r.created_at')
                    ->select('r.*', 'p.full_name as provider_name')
                    ->get(),
            ],
            default => [],
        };
    }

    private function providerCards()
    {
        return User::query()
            ->where('role', 'provider')
            ->whereIn('status', ['approved', 'active'])
            ->with('providerProfile')
            ->orderByDesc('id')
            ->get()
            ->map(fn (User $u) => $this->providerArray($u))
            ->values();
    }

    private function providerArray(User $u): array
    {
        $p = $u->providerProfile;

        return [
            'id' => $u->public_id,
            'name' => $u->full_name,
            'gender' => $u->genderLabel(),
            'gender_key' => $u->gender === 'female' ? 'أنثى' : 'ذكر',
            'qualification' => $p->qualification ?? 'غير محدد',
            'area' => $u->area ?: $u->city,
            'experience' => $p->experience_years ?? 0,
            'rating' => $p->average_rating ? number_format((float) $p->average_rating, 1) : null,
            'reviews' => $p->review_count ?? 0,
            'price' => $p->price ? number_format((float) $p->price, 0) : null,
            'unit' => $p->price_unit,
            'available' => (bool) ($p->is_available ?? false),
            'photo_url' => $u->photo_path ? url('/provider-photo/' . $u->public_id) : null,
            'search' => implode(' ', [$u->full_name, $p->qualification ?? '', $p->service_name ?? '', $u->area ?? '', $u->city ?? '']),
            'service_name' => $p->service_name ?? 'خدمة منزلية',
            'service_category' => $p->service_category ?? 'الرعاية المنزلية',
            'university' => $p->university,
            'certificates' => $p->certificates,
            'bio' => $p->bio,
            'phone' => $u->phone,
            'email' => $u->email,
            'governorate' => $u->governorate,
        ];
    }

    private function singleProvider(?string $publicId): ?array
    {
        if (! $publicId) {
            return $this->providerCards()->first();
        }

        $u = User::where('public_id', $publicId)->where('role', 'provider')->with('providerProfile')->first();

        return $u ? $this->providerArray($u) : null;
    }

    private function compareProviders()
    {
        $ids = array_filter(explode(',', (string) request('ids')));
        if (! $ids) {
            return collect();
        }

        return User::query()
            ->where('role', 'provider')
            ->whereIn('public_id', $ids)
            ->with('providerProfile')
            ->get()
            ->map(fn (User $u) => $this->providerArray($u))
            ->values();
    }

    private function favoriteProviders(User $user)
    {
        $ids = DB::table('customer_favorites')->where('customer_id', $user->id)->pluck('provider_user_id');

        return User::query()
            ->whereIn('id', $ids)
            ->with('providerProfile')
            ->get()
            ->map(fn (User $u) => $this->providerArray($u))
            ->values();
    }

    private function labCards()
    {
        return User::query()
            ->where('role', 'lab')
            ->whereIn('status', ['approved', 'active'])
            ->with('labProfile')
            ->get()
            ->map(function (User $u) {
                $l = $u->labProfile;

                return [
                    'id' => $u->public_id,
                    'name' => $l->organization_name ?? $u->full_name,
                    'area' => $l->area ?? $u->area,
                    'city' => $l->city ?? $u->city,
                    'description' => $l->service_description,
                    'price' => $l->starting_price ? number_format((float) $l->starting_price, 0) : null,
                    'phone' => $l->contact_phone ?? $u->phone,
                    'email' => $l->contact_email ?? $u->email,
                    'search' => implode(' ', [$l->organization_name ?? '', $l->area ?? '', $l->city ?? '']),
                ];
            })
            ->values();
    }

    private function serviceFromQuery(): array
    {
        $services = DB::table('service_catalog')->orderBy('id')->get();
        $index = (int) request('service', 0);
        $row = $services[$index] ?? $services->first();

        if (! $row) {
            return ['name' => 'خدمة منزلية', 'description' => 'اختر مقدم الخدمة بعد تحديد تفاصيل احتياجك.'];
        }

        return [
            'name' => $row->service_name,
            'description' => ($row->description ?: 'خدمة منزلية موثوقة') . ' — السعر النهائي يظهر في ملف مقدم الخدمة قبل إرسال الطلب.',
        ];
    }

    private function customerStats(?User $user): array
    {
        return [
            ['value' => DB::table('service_bookings')->where('customer_id', $user->id)->count(), 'label' => 'إجمالي الطلبات'],
            ['value' => DB::table('service_bookings')->where('customer_id', $user->id)->where('status', 'مكتمل')->count(), 'label' => 'طلبات مكتملة'],
            ['value' => DB::table('customer_favorites')->where('customer_id', $user->id)->count(), 'label' => 'مقدمو خدمة في المفضلة'],
            ['value' => DB::table('notifications')->where('user_id', $user->id)->where('is_read', false)->count(), 'label' => 'إشعارات غير مقروءة'],
        ];
    }

    private function providerStats(?User $user): array
    {
        $base = DB::table('service_bookings')->where('provider_user_id', $user->id);

        return [
            ['value' => (clone $base)->count(), 'label' => 'إجمالي الطلبات'],
            ['value' => (clone $base)->where('status', 'بانتظار موافقة مقدم الخدمة')->count(), 'label' => 'بانتظار الموافقة'],
            ['value' => (clone $base)->where('status', 'قيد التنفيذ')->count(), 'label' => 'قيد التنفيذ'],
            ['value' => (clone $base)->where('status', 'مكتمل')->count(), 'label' => 'مكتملة'],
        ];
    }

    private function labStats(?User $user): array
    {
        $base = DB::table('lab_bookings')->where('lab_user_id', $user->id);

        return [
            ['value' => (clone $base)->count(), 'label' => 'إجمالي الحجوزات'],
            ['value' => (clone $base)->where('status', 'بانتظار تأكيد المعمل')->count(), 'label' => 'بانتظار التأكيد'],
            ['value' => (clone $base)->where('status', 'تم سحب العينة')->count(), 'label' => 'تم سحب العينة'],
            ['value' => DB::table('lab_results')->where('lab_user_id', $user->id)->count(), 'label' => 'نتائج صادرة'],
        ];
    }

    private function pharmacyStats(?User $user): array
    {
        $base = DB::table('pharmacy_orders')->where('pharmacy_user_id', $user->id);

        return [
            ['value' => (clone $base)->count(), 'label' => 'إجمالي الطلبات'],
            ['value' => (clone $base)->where('status', 'طلب جديد - بانتظار مراجعة الصيدلية')->count(), 'label' => 'بانتظار المراجعة'],
            ['value' => (clone $base)->where('status', 'قيد التجهيز')->count(), 'label' => 'قيد التجهيز'],
            ['value' => (clone $base)->where('status', 'تم التسليم')->count(), 'label' => 'تم التسليم'],
        ];
    }

    private function adminStats(): array
    {
        return [
            ['value' => User::whereIn('role', ['provider', 'lab', 'pharmacy'])->where('status', 'pending')->count(), 'label' => 'حسابات بانتظار الاعتماد'],
            ['value' => User::where('role', 'customer')->count(), 'label' => 'عملاء'],
            ['value' => DB::table('service_bookings')->count(), 'label' => 'طلبات الخدمات'],
            ['value' => DB::table('emergency_requests')->count(), 'label' => 'طلبات طارئة'],
        ];
    }

    private function qualitySummary(): array
    {
        return [
            ['label' => 'حجوزات التحاليل', 'value' => DB::table('lab_bookings')->count()],
            ['label' => 'نتائج التحاليل الصادرة', 'value' => DB::table('lab_results')->count()],
            ['label' => 'طلبات الأدوية', 'value' => DB::table('pharmacy_orders')->count()],
            ['label' => 'الشكاوى', 'value' => DB::table('complaints')->count()],
            ['label' => 'متوسط التقييم', 'value' => number_format((float) DB::table('reviews')->avg('rating'), 2)],
        ];
    }
}
