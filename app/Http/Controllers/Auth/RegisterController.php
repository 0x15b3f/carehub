<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\LabProfile;
use App\Models\PharmacyProfile;
use App\Models\ProviderProfile;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class RegisterController extends Controller
{
    private const SERVICE_CATEGORIES = [
        'رعاية كبار السن' => 'الرعاية المنزلية',
        'مرافق منزلي' => 'الرعاية المنزلية',
        'مرافق ورعاية منزلية' => 'الرعاية المنزلية',
        'سحب عينات وتحاليل منزلية' => 'الخدمات الطبية',
        'طلب الأدوية والتوصيل' => 'الخدمات الصيدلية',
    ];

    public function show()
    {
        if (auth()->check()) {
            return redirect(LoginController::ROLE_HOME[auth()->user()->role] ?? '/');
        }

        return view('auth.register', [
            'nav' => config('carehub.navs.' . config('carehub.pages.register.nav'), []),
            'active' => null,
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'role' => ['required', Rule::in(['customer', 'provider', 'lab', 'pharmacy'])],
            'name' => ['required', 'string', 'min:5', 'max:150', $this->fullNameRule()],
            'phone' => ['required', 'regex:/^01[0125][0-9]{8}$/'],
            'email' => ['required', 'email', 'max:190', 'unique:users,email'],
            'governorate' => ['required', 'string', 'max:80'],
            'area' => ['required', 'string', 'max:120'],
            'password' => ['required', 'string', 'min:6', 'confirmed'],
            // مقدم خدمة
            'gender' => ['nullable', Rule::in(['male', 'female', 'other', 'not_specified'])],
            'qualification' => ['nullable', 'string', 'max:180'],
            'university' => ['nullable', 'string', 'max:180'],
            'experience' => ['nullable', 'integer', 'min:0', 'max:60'],
            'service' => ['nullable', 'string', 'max:180'],
            'price' => ['nullable', 'numeric', 'min:1'],
            'unit' => ['nullable', 'string', 'max:40'],
            'certificates' => ['nullable', 'string', 'max:1000'],
            'bio' => ['nullable', 'string', 'max:2000'],
            'photo' => ['nullable', 'image', 'max:2048'],
            // معمل / صيدلية
            'organization_name' => ['nullable', 'string', 'max:180'],
            'lab_address' => ['nullable', 'string', 'max:255'],
            'lab_price' => ['nullable', 'numeric', 'min:1'],
            'lab_services' => ['nullable', 'string', 'max:1000'],
            'pharmacy_address' => ['nullable', 'string', 'max:255'],
            'pharmacy_services' => ['nullable', 'string', 'max:1000'],
        ], [], [
            'name' => 'الاسم بالكامل',
            'phone' => 'رقم الهاتف',
            'email' => 'البريد الإلكتروني',
            'governorate' => 'المحافظة',
            'area' => 'المنطقة',
            'password' => 'كلمة المرور',
            'photo' => 'الصورة الشخصية',
            'price' => 'السعر',
            'service' => 'الخدمة الأساسية',
            'organization_name' => 'اسم الجهة',
            'lab_address' => 'عنوان المعمل',
            'pharmacy_address' => 'عنوان الصيدلية',
        ]);

        $role = $data['role'];
        $this->validateRoleFields($request, $role);

        $user = DB::transaction(function () use ($request, $data, $role) {
            $photoPath = null;
            if ($role === 'provider' && $request->hasFile('photo')) {
                // تخزين خارج المجلد العام، ويُقدَّم عبر مسار محمي بعد الاعتماد
                $photoPath = $request->file('photo')->store('provider-photos', 'local');
            }

            $user = User::create([
                'public_id' => $this->publicId(),
                'full_name' => $data['name'],
                'email' => $data['email'],
                'phone' => $data['phone'],
                'password_hash' => Hash::make($data['password']),
                'role' => $role,
                'status' => $role === 'customer' ? 'active' : 'pending',
                'gender' => $role === 'provider' ? ($data['gender'] ?? 'not_specified') : null,
                'governorate' => $data['governorate'],
                'area' => $data['area'],
                'photo_path' => $photoPath,
            ]);

            if ($role === 'provider') {
                ProviderProfile::create([
                    'user_id' => $user->id,
                    'service_name' => $data['service'] ?? 'رعاية كبار السن',
                    'service_category' => self::SERVICE_CATEGORIES[$data['service'] ?? ''] ?? 'الرعاية المنزلية',
                    'qualification' => $data['qualification'] ?? null,
                    'university' => $data['university'] ?? null,
                    'experience_years' => (int) ($data['experience'] ?? 0),
                    'price' => $data['price'] ?? null,
                    'price_unit' => $data['unit'] ?? null,
                    'bio' => $data['bio'] ?? null,
                    'certificates' => $data['certificates'] ?? null,
                    'verified' => false,
                    'is_available' => true,
                ]);
            }

            if ($role === 'lab') {
                LabProfile::create([
                    'user_id' => $user->id,
                    'organization_name' => $data['organization_name'],
                    'lab_address' => $data['lab_address'],
                    'governorate' => $data['governorate'],
                    'city' => $data['area'],
                    'area' => $data['area'],
                    'contact_phone' => $data['phone'],
                    'contact_email' => $data['email'],
                    'service_description' => $data['lab_services'] ?? null,
                    'home_visit_available' => true,
                    'starting_price' => $data['lab_price'] ?? null,
                    'is_verified' => false,
                ]);
            }

            if ($role === 'pharmacy') {
                PharmacyProfile::create([
                    'user_id' => $user->id,
                    'organization_name' => $data['organization_name'],
                    'pharmacy_address' => $data['pharmacy_address'],
                    'governorate' => $data['governorate'],
                    'city' => $data['area'],
                    'area' => $data['area'],
                    'contact_phone' => $data['phone'],
                    'contact_email' => $data['email'],
                    'delivery_available' => true,
                    'is_verified' => false,
                ]);
            }

            return $user;
        });

        if ($role === 'customer') {
            Auth::login($user);
            $request->session()->regenerate();

            return redirect(LoginController::ROLE_HOME['customer'])
                ->with('status', 'تم إنشاء حسابك بنجاح، ويمكنك الآن استخدام لوحة العميل.');
        }

        return redirect('/login?role=' . $role)->with('status',
            'تم إنشاء الحساب بنجاح. حساب ' . $user->roleLabel() . ' يحتاج اعتماد الإدارة قبل تسجيل الدخول.');
    }

    private function validateRoleFields(Request $request, string $role): void
    {
        $rules = match ($role) {
            'provider' => [
                'service' => ['required', 'string', 'max:180'],
                'price' => ['required', 'numeric', 'min:1'],
                'unit' => ['required', 'string', 'max:40'],
                'photo' => ['required', 'image', 'max:2048'],
            ],
            'lab' => [
                'organization_name' => ['required', 'string', 'max:180'],
                'lab_address' => ['required', 'string', 'max:255'],
                'lab_price' => ['required', 'numeric', 'min:1'],
            ],
            'pharmacy' => [
                'organization_name' => ['required', 'string', 'max:180'],
                'pharmacy_address' => ['required', 'string', 'max:255'],
            ],
            default => [],
        };

        if ($rules) {
            $request->validate($rules, [
                'photo.required' => 'صورة شخصية واضحة مطلوبة لحساب مقدم الخدمة.',
            ], [
                'photo' => 'الصورة الشخصية',
                'price' => 'السعر',
                'unit' => 'وحدة التسعير',
                'organization_name' => 'اسم الجهة',
                'lab_address' => 'عنوان المعمل',
                'lab_price' => 'سعر الخدمات',
                'pharmacy_address' => 'عنوان الصيدلية',
            ]);
        }
    }

    private function fullNameRule(): \Closure
    {
        return function (string $attribute, mixed $value, \Closure $fail) {
            if (count(preg_split('/\s+/u', trim((string) $value))) < 2) {
                $fail('اكتب الاسم بالكامل (اسمين على الأقل).');
            }
        };
    }

    private function publicId(): string
    {
        do {
            $id = 'CHU-' . strtoupper(Str::random(8));
        } while (User::where('public_id', $id)->exists());

        return $id;
    }
}
