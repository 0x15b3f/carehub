<?php

namespace Database\Seeders;

use App\Models\Complaint;
use App\Models\CustomerFavorite;
use App\Models\EmergencyRequest;
use App\Models\LabBooking;
use App\Models\LabBookingTest;
use App\Models\LabProfile;
use App\Models\LabResult;
use App\Models\Notification;
use App\Models\PharmacyOrder;
use App\Models\PharmacyOrderItem;
use App\Models\PharmacyProfile;
use App\Models\ProviderAvailability;
use App\Models\ProviderProfile;
use App\Models\Review;
use App\Models\ServiceBooking;
use App\Models\ServiceCatalog;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    private string $password;

    public function run(): void
    {
        $this->password = Hash::make('CareHub@2026');

        DB::transaction(function () {
            $this->user('CH-ADMIN-001', 'إدارة CareHub', 'admin@carehub.local', '01000000001', 'admin', 'active');

            $customer = $this->user('CHU-00000001', 'سارة أحمد محمود', 'sara@carehub.local', '01012345678', 'customer', 'active', [
                'gender' => 'female', 'area' => 'المنصورة', 'address' => 'شارع الجمهورية - المنصورة',
            ]);
            $customer2 = $this->user('CHU-00000002', 'محمد إبراهيم علي', 'mohamed@carehub.local', '01112345678', 'customer', 'active', [
                'gender' => 'male', 'area' => 'طلخا', 'address' => 'شارع البحر - طلخا',
            ]);

            $providers = [
                $this->provider('CHU-00000011', 'أمل حسن إبراهيم', 'amal@carehub.local', '01212345678', 'female',
                    'رعاية كبار السن', 'بكالوريوس تمريض', 'جامعة المنصورة', 6, 350, 'للساعة', 'المنصورة', 4.6, 12),
                $this->provider('CHU-00000012', 'محمود عبد الله سعيد', 'mahmoud@carehub.local', '01512345678', 'male',
                    'مرافق منزلي', 'دبلوم تمريض', 'معهد فني صحي', 4, 300, 'للزيارة', 'طلخا', 4.2, 7),
                $this->provider('CHU-00000013', 'هدى سمير فؤاد', 'hoda@carehub.local', '01098765432', 'female',
                    'رعاية كبار السن', 'مؤهل متوسط', 'التعليم الفني', 3, 280, 'لليوم', 'القاهرة', 4.8, 3),
            ];
            $this->provider('CHU-00000014', 'كريم مصطفى كامل', 'karim@carehub.local', '01198765432', 'male',
                'مرافق منزلي', 'بكالوريوس تمريض', 'جامعة طنطا', 2, 250, 'للزيارة', 'المنصورة', 0, 0, 'pending');

            $labs = [
                $this->lab('CHU-00000021', 'معمل النور الطبي', 'alnour-lab@carehub.local', '01234567890',
                    'شارع الجيش - المنصورة', 'المنصورة', 150, 'سحب عينات منزلية، صورة دم كاملة، سكر صائم، وظائف كبد وكلى'),
                $this->lab('CHU-00000022', 'معمل السلام للتحاليل', 'alsalam-lab@carehub.local', '01534567890',
                    'شارع قناة السويس - طلخا', 'طلخا', 130, 'تحاليل منزلية، هرمونات، فيتامين د'),
            ];
            $this->lab('CHU-00000023', 'معمل الشفاء', 'alshifa-lab@carehub.local', '01034567890',
                'ميدان المحطة - المنصورة', 'المنصورة', 140, 'تحاليل منزلية', 'pending');

            $pharmacies = [
                $this->pharmacy('CHU-00000031', 'صيدلية العزبي', 'ezaby@carehub.local', '01277777777',
                    'شارع الجمهورية - المنصورة', 'المنصورة'),
                $this->pharmacy('CHU-00000032', 'صيدلية مصر', 'misr-ph@carehub.local', '01577777777',
                    'شارع الترعة - طلخا', 'طلخا'),
            ];
            $this->pharmacy('CHU-00000033', 'صيدلية الرحمة', 'rahma-ph@carehub.local', '01077777777',
                'شارع المديرية - المنصورة', 'المنصورة', 'pending');

            $catalog = [];

            foreach ([
                ['رعاية كبار السن', 'الرعاية المنزلية', 'رعاية ومرافقة يومية داخل المنزل وفق احتياجات الأسرة', 350],
                ['مرافق ورعاية منزلية', 'الرعاية المنزلية', 'مساعدة في الأنشطة اليومية داخل المنزل', 300],
                ['سحب عينات وتحاليل منزلية', 'الخدمات الطبية', 'حجز سحب العينات من المنزل مع معمل طبي', 150],
                ['طلب الأدوية والتوصيل', 'الخدمات الصيدلية', 'إرسال طلب الدواء والوصفة ومتابعة التجهيز والتوصيل', 45],
            ] as [$name, $category, $desc, $price]) {
                $service = ServiceCatalog::firstOrCreate(['service_name' => $name], [
                    'category' => $category, 'description' => $desc, 'default_price' => $price, 'is_active' => true,
                ]);
                $catalog[$name] = $service->id;
            }

            foreach ([[1, 9], [1, 11], [2, 10]] as [$providerIndex, $hour]) {
                ProviderAvailability::firstOrCreate([
                    'provider_user_id' => $providers[$providerIndex - 1]->id,
                    'available_date' => now()->addDays(1)->toDateString(),
                    'start_time' => sprintf('%02d:00:00', $hour),
                ], ['end_time' => sprintf('%02d:00:00', $hour + 2), 'slot_status' => 'available']);
            }

            $b1 = ServiceBooking::create([
                'booking_code' => 'CH-1001', 'customer_id' => $customer->id, 'provider_user_id' => $providers[0]->id,
                'service_id' => $catalog['رعاية كبار السن'], 'service_name_snapshot' => 'رعاية كبار السن', 'customer_name' => $customer->full_name,
                'phone' => $customer->phone, 'governorate' => 'الدقهلية', 'city' => 'المنصورة', 'area' => 'المنصورة',
                'address' => 'شارع الجمهورية - المنصورة', 'booking_date' => now()->addDays(2)->toDateString(),
                'booking_time' => '10:00:00', 'price' => 350, 'price_unit' => 'للساعة',
                'status' => 'قيد التنفيذ', 'accepted_at' => now()->subDay(),
            ]);
            $b2 = ServiceBooking::create([
                'booking_code' => 'CH-1002', 'customer_id' => $customer->id, 'provider_user_id' => $providers[0]->id,
                'service_id' => $catalog['رعاية كبار السن'], 'service_name_snapshot' => 'رعاية كبار السن', 'customer_name' => $customer->full_name,
                'phone' => $customer->phone, 'governorate' => 'الدقهلية', 'city' => 'المنصورة', 'area' => 'المنصورة',
                'address' => 'شارع الجمهورية - المنصورة', 'booking_date' => now()->subDays(6)->toDateString(),
                'booking_time' => '09:00:00', 'price' => 350, 'price_unit' => 'للساعة',
                'status' => 'مكتمل', 'accepted_at' => now()->subDays(7), 'completed_at' => now()->subDays(6),
            ]);
            ServiceBooking::create([
                'booking_code' => 'CH-1003', 'customer_id' => $customer2->id, 'provider_user_id' => $providers[1]->id,
                'service_id' => $catalog['مرافق ورعاية منزلية'], 'service_name_snapshot' => 'مرافق ورعاية منزلية', 'customer_name' => $customer2->full_name,
                'phone' => $customer2->phone, 'governorate' => 'الدقهلية', 'city' => 'طلخا', 'area' => 'طلخا',
                'address' => 'شارع البحر - طلخا', 'booking_date' => now()->addDays(3)->toDateString(),
                'booking_time' => '16:00:00', 'price' => 300, 'price_unit' => 'للزيارة',
                'status' => 'بانتظار موافقة مقدم الخدمة', 'is_urgent' => true,
            ]);

            $labBooking = LabBooking::create([
                'booking_code' => 'LAB-2001', 'customer_id' => $customer->id, 'lab_user_id' => $labs[0]->id,
                'patient_name' => 'سارة أحمد محمود', 'phone' => $customer->phone, 'service_type' => 'سحب عينة من المنزل',
                'address' => 'شارع الجمهورية - المنصورة', 'governorate' => 'الدقهلية', 'city' => 'المنصورة',
                'area' => 'المنصورة', 'appointment_date' => now()->addDay()->toDateString(),
                'appointment_time' => '08:30:00', 'status' => 'تم سحب العينة', 'price' => 260,
            ]);
            LabBookingTest::create(['lab_booking_id' => $labBooking->id, 'test_name' => 'صورة دم كاملة']);
            LabBookingTest::create(['lab_booking_id' => $labBooking->id, 'test_name' => 'سكر صائم']);

            LabBooking::create([
                'booking_code' => 'LAB-2002', 'customer_id' => $customer2->id, 'lab_user_id' => $labs[1]->id,
                'patient_name' => 'محمد إبراهيم علي', 'phone' => $customer2->phone, 'service_type' => 'زيارة المعمل',
                'address' => 'شارع البحر - طلخا', 'governorate' => 'الدقهلية', 'city' => 'طلخا', 'area' => 'طلخا',
                'appointment_date' => now()->addDays(2)->toDateString(), 'appointment_time' => '11:00:00',
                'status' => 'بانتظار تأكيد المعمل', 'price' => 130,
            ]);

            LabResult::create([
                'result_code' => 'RES-3001', 'lab_booking_id' => $labBooking->id, 'lab_user_id' => $labs[0]->id,
                'customer_id' => $customer->id, 'test_name' => 'صورة دم كاملة',
                'result_text' => 'الهيموجلوبين 12.8 جم/دل - كرات الدم البيضاء 7200 - الصفائح 250000. النتيجة داخل المعدل الطبيعي.',
                'result_date' => now()->toDateString(), 'entered_by' => $labs[0]->id,
            ]);

            $order = PharmacyOrder::create([
                'order_code' => 'PHR-4001', 'customer_id' => $customer->id, 'pharmacy_user_id' => $pharmacies[0]->id,
                'patient_name' => 'سارة أحمد محمود', 'phone' => $customer->phone,
                'address' => 'شارع الجمهورية - المنصورة', 'governorate' => 'الدقهلية', 'city' => 'المنصورة',
                'area' => 'المنصورة', 'status' => 'قيد التجهيز', 'total_amount' => 185, 'delivery_fee' => 15,
            ]);
            PharmacyOrderItem::create(['pharmacy_order_id' => $order->id, 'medicine_name' => 'باراسيتامول', 'strength' => '500 مجم', 'quantity' => '2 علبة', 'unit_price' => 45]);
            PharmacyOrderItem::create(['pharmacy_order_id' => $order->id, 'medicine_name' => 'فيتامين د', 'strength' => '50000 وحدة', 'quantity' => '1 علبة', 'unit_price' => 125]);

            PharmacyOrder::create([
                'order_code' => 'PHR-4002', 'customer_id' => $customer2->id, 'pharmacy_user_id' => $pharmacies[1]->id,
                'patient_name' => 'محمد إبراهيم علي', 'phone' => $customer2->phone, 'address' => 'شارع البحر - طلخا',
                'governorate' => 'الدقهلية', 'city' => 'طلخا', 'area' => 'طلخا',
                'status' => 'طلب جديد - بانتظار مراجعة الصيدلية', 'total_amount' => 90, 'is_urgent' => true,
            ]);

            EmergencyRequest::create([
                'request_code' => 'EM-5001', 'customer_id' => $customer->id, 'service_type' => 'تمريض منزلي عاجل',
                'route_type' => 'provider', 'assigned_user_id' => $providers[0]->id, 'linked_service_booking_id' => $b1->id,
                'full_name' => $customer->full_name, 'phone' => $customer->phone, 'governorate' => 'الدقهلية',
                'city' => 'المنصورة', 'area' => 'المنصورة', 'address' => 'شارع الجمهورية - المنصورة',
                'request_details' => 'مطلوب تمريض منزلي عاجل لحالة ارتفاع ضغط.', 'status' => 'قيد التنفيذ',
            ]);
            EmergencyRequest::create([
                'request_code' => 'EM-5002', 'customer_id' => $customer2->id, 'service_type' => 'طلب دواء عاجل',
                'route_type' => 'pharmacy', 'assigned_user_id' => $pharmacies[1]->id,
                'full_name' => $customer2->full_name, 'phone' => $customer2->phone, 'governorate' => 'الدقهلية',
                'city' => 'طلخا', 'area' => 'طلخا', 'address' => 'شارع البحر - طلخا',
                'request_details' => 'دواء ضغط عاجل.', 'status' => 'بانتظار مراجعة الجهة المختصة',
            ]);

            Review::create([
                'customer_id' => $customer->id, 'provider_user_id' => $providers[0]->id,
                'service_booking_id' => $b2->id, 'rating' => 5, 'comment' => 'متعاونة ومحترمة ومحترفة في التعامل.',
            ]);

            Complaint::create([
                'complaint_code' => 'CMP-6001', 'customer_id' => $customer->id, 'related_service_booking_id' => $b1->id,
                'complaint_type' => 'عدم الالتزام بالموعد', 'details' => 'تأخرت بداية الخدمة عن الموعد المتفق عليه.',
                'status' => 'under_review',
            ]);

            Notification::create(['user_id' => $customer->id, 'title' => 'تم قبول طلبك', 'body' => 'تم قبول الطلب CH-1001 من مقدم الخدمة أمل حسن إبراهيم.', 'related_type' => 'service', 'related_code' => 'CH-1001']);
            Notification::create(['user_id' => $customer->id, 'title' => 'نتيجة تحليل جديدة', 'body' => 'تم إصدار نتيجة تحليل صورة دم كاملة للحجز LAB-2001.', 'related_type' => 'lab', 'related_code' => 'LAB-2001']);
            Notification::create(['user_id' => $customer->id, 'title' => 'طلب الدواء قيد التجهيز', 'body' => 'طلبك PHR-4001 قيد التجهيز في صيدلية العزبي.', 'related_type' => 'pharmacy', 'related_code' => 'PHR-4001', 'is_read' => true]);

            CustomerFavorite::create(['customer_id' => $customer->id, 'provider_user_id' => $providers[0]->id]);
            CustomerFavorite::create(['customer_id' => $customer->id, 'provider_user_id' => $providers[2]->id]);
        });
    }

    private function user(string $publicId, string $name, string $email, string $phone, string $role, string $status, array $extra = []): User
    {
        return User::updateOrCreate(['email' => $email], array_merge([
            'public_id' => $publicId, 'full_name' => $name, 'phone' => $phone,
            'password_hash' => $this->password, 'role' => $role, 'status' => $status,
            'governorate' => 'الدقهلية', 'city' => 'المنصورة',
        ], $extra));
    }

    private function provider(string $publicId, string $name, string $email, string $phone, string $gender,
        string $service, string $qualification, string $university, int $years, float $price, string $unit,
        string $area, float $rating, int $reviews, string $status = 'approved'): User
    {
        $user = $this->user($publicId, $name, $email, $phone, 'provider', $status, [
            'gender' => $gender, 'area' => $area,
        ]);

        ProviderProfile::updateOrCreate(['user_id' => $user->id], [
            'service_name' => $service,
            'service_category' => 'الرعاية المنزلية',
            'qualification' => $qualification,
            'university' => $university,
            'experience_years' => $years,
            'price' => $price,
            'price_unit' => $unit,
            'bio' => 'خبرة في رعاية كبار السن والمرافقة المنزلية ومتابعة الحالات داخل المنزل.',
            'certificates' => 'دورة إسعافات أولية - دورة رعاية مسنين',
            'verified' => $status === 'approved',
            'is_available' => true,
            'average_rating' => $rating,
            'review_count' => $reviews,
        ]);

        return $user;
    }

    private function lab(string $publicId, string $name, string $email, string $phone, string $address,
        string $area, float $price, string $services, string $status = 'approved'): User
    {
        $user = $this->user($publicId, $name, $email, $phone, 'lab', $status, ['area' => $area, 'address' => $address]);

        LabProfile::updateOrCreate(['user_id' => $user->id], [
            'organization_name' => $name,
            'license_number' => 'LAB-' . substr($publicId, -4),
            'lab_address' => $address,
            'city' => $area,
            'area' => $area,
            'contact_phone' => $phone,
            'contact_email' => $email,
            'service_description' => $services,
            'home_visit_available' => true,
            'starting_price' => $price,
            'is_verified' => $status === 'approved',
        ]);

        return $user;
    }

    private function pharmacy(string $publicId, string $name, string $email, string $phone, string $address,
        string $area, string $status = 'approved'): User
    {
        $user = $this->user($publicId, $name, $email, $phone, 'pharmacy', $status, ['area' => $area, 'address' => $address]);

        PharmacyProfile::updateOrCreate(['user_id' => $user->id], [
            'organization_name' => $name,
            'license_number' => 'PH-' . substr($publicId, -4),
            'pharmacy_address' => $address,
            'city' => $area,
            'area' => $area,
            'contact_phone' => $phone,
            'contact_email' => $email,
            'delivery_available' => true,
            'is_verified' => $status === 'approved',
        ]);

        return $user;
    }
}
