<?php

namespace Database\Seeders;

use App\Models\Brand;
use App\Models\Category;
use App\Models\Customer;
use App\Models\Motorcycle;
use App\Models\MotorcycleSpec;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Promotion;
use App\Models\User;
use App\Models\Warranty;
use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run()
    {
        // 1. Users (Admin & Staff)
        $admin = User::create([
            'name' => 'Nguyễn Quản Trị',
            'email' => 'admin@motozone.vn',
            'phone' => '0901234567',
            'role' => 'admin',
            'password' => Hash::make('123456'),
        ]);

        $staff = User::create([
            'name' => 'Trần Nhân Viên',
            'email' => 'staff@motozone.vn',
            'phone' => '0907654321',
            'role' => 'staff',
            'password' => Hash::make('123456'),
        ]);

        // 2. Brands (1-n with Motorcycles)
        $honda = Brand::create([
            'name' => 'Honda',
            'slug' => 'honda',
            'country' => 'Nhật Bản',
            'website' => 'https://www.honda.com.vn',
            'description' => 'Thương hiệu xe máy hàng đầu tại Việt Nam, nổi bật về độ bền và tiết kiệm nhiên liệu.',
        ]);

        $yamaha = Brand::create([
            'name' => 'Yamaha',
            'slug' => 'yamaha',
            'country' => 'Nhật Bản',
            'website' => 'https://yamaha-motor.com.vn',
            'description' => 'Thiết kế thể thao trẻ trung, động cơ bốc và công nghệ hiện đại.',
        ]);

        $suzuki = Brand::create([
            'name' => 'Suzuki',
            'slug' => 'suzuki',
            'country' => 'Nhật Bản',
            'website' => 'https://suzuki.com.vn',
            'description' => 'Nổi tiếng với dòng xe côn tay mạnh mẽ và mô tô thể thao bền bỉ.',
        ]);

        $kawasaki = Brand::create([
            'name' => 'Kawasaki',
            'slug' => 'kawasaki',
            'country' => 'Nhật Bản',
            'website' => 'https://kawasaki-motors.vn',
            'description' => 'Chuyên gia phân khối lớn với dòng Ninja và Z-series danh tiếng.',
        ]);

        $piaggio = Brand::create([
            'name' => 'Piaggio Vespa',
            'slug' => 'piaggio-vespa',
            'country' => 'Ý',
            'website' => 'https://www.vespa.com/vn_VI',
            'description' => 'Biểu tượng phong cách châu Âu thanh lịch và đẳng cấp.',
        ]);

        // 3. Categories (1-n with Motorcycles)
        $catXeSo = Category::create([
            'name' => 'Xe số phổ thông',
            'slug' => 'xe-so-pho-thong',
            'icon' => 'bi-bicycle',
            'description' => 'Bền bỉ, tiết kiệm xăng, phù hợp di chuyển hằng ngày.',
        ]);

        $catTayGa = Category::create([
            'name' => 'Xe tay ga cao cấp',
            'slug' => 'xe-tay-ga-cao-cap',
            'icon' => 'bi-speedometer2',
            'description' => 'Vận hành êm ái, cốp rộng, tích hợp khóa thông minh Smartkey.',
        ]);

        $catConTay = Category::create([
            'name' => 'Xe côn tay thể thao',
            'slug' => 'xe-con-tay-the-thao',
            'icon' => 'bi-lightning-charge',
            'description' => 'Cảm giác lái phấn khích, hộp số 6 cấp mạnh mẽ.',
        ]);

        $catPKL = Category::create([
            'name' => 'Mô tô phân khối lớn',
            'slug' => 'mo-to-phan-khoi-lon',
            'icon' => 'bi-fire',
            'description' => 'Hiệu năng cao, phanh ABS 2 kênh, phong cách Sport & Naked.',
        ]);

        $catDien = Category::create([
            'name' => 'Xe máy điện thông minh',
            'slug' => 'xe-may-dien',
            'icon' => 'bi-ev-front',
            'description' => 'Thân thiện môi trường, chi phí vận hành cực thấp.',
        ]);

        // 4. Motorcycles + 1-1 Specs
        $motorcyclesData = [
            [
                'brand_id' => $honda->id,
                'category_id' => $catTayGa->id,
                'name' => 'Honda SH 160i ABS Thể Thao',
                'slug' => 'honda-sh-160i-abs',
                'model_code' => 'HD-SH160-2026',
                'engine_cc' => 157,
                'color' => 'Xám Đen',
                'year' => 2026,
                'price' => 102500000,
                'stock' => 8,
                'image_url' => '/images/motorcycles/honda-sh-160i.jpg',
                'description' => 'Mẫu xe tay ga hạng sang trang bị động cơ eSP+ 4 van, phanh ABS 2 kênh và kết nối Bluetooth My Honda+.',
                'is_featured' => true,
                'spec' => [
                    'engine_type' => 'eSP+ 4 van, làm mát bằng dung dịch',
                    'horsepower' => '16.6 HP @ 8.500 rpm',
                    'torque' => '14.8 Nm @ 6.500 rpm',
                    'transmission' => 'Vô cấp CVT',
                    'fuel_capacity' => '7.8 lít',
                    'weight_kg' => 133,
                    'brake_system' => 'Đĩa thủy lực trước/sau, ABS 2 kênh',
                    'seat_height_mm' => 799,
                ],
            ],
            [
                'brand_id' => $honda->id,
                'category_id' => $catTayGa->id,
                'name' => 'Honda Air Blade 160 Đặc Biệt',
                'slug' => 'honda-air-blade-160',
                'model_code' => 'HD-AB160-2026',
                'engine_cc' => 157,
                'color' => 'Xanh Xám Đen',
                'year' => 2026,
                'price' => 57890000,
                'stock' => 14,
                'image_url' => '/images/motorcycles/honda-air-blade-160.jpg',
                'description' => 'Thiết kế góc cạnh nam tính, động cơ 160cc bứt tốc mạnh mẽ cùng hộc đồ 23.2 lít.',
                'is_featured' => true,
                'spec' => [
                    'engine_type' => 'Xăng 4 kỳ, 1 xi-lanh, làm mát dung dịch',
                    'horsepower' => '15.0 HP @ 8.000 rpm',
                    'torque' => '14.6 Nm @ 6.500 rpm',
                    'transmission' => 'Vô cấp tự động',
                    'fuel_capacity' => '4.4 lít',
                    'weight_kg' => 114,
                    'brake_system' => 'Đĩa trước ABS / Tang trống sau',
                    'seat_height_mm' => 775,
                ],
            ],
            [
                'brand_id' => $honda->id,
                'category_id' => $catConTay->id,
                'name' => 'Honda Winner X V4 ABS',
                'slug' => 'honda-winner-x-v4',
                'model_code' => 'HD-WNX-2026',
                'engine_cc' => 149,
                'color' => 'Đỏ Đen Trắng',
                'year' => 2026,
                'price' => 50560000,
                'stock' => 12,
                'image_url' => '/images/motorcycles/honda-winner-x.jpg',
                'description' => 'Trang bị bộ ly hợp chống trượt hai chiều Assist & Slipper Clutch cùng phanh ABS bánh trước.',
                'is_featured' => false,
                'spec' => [
                    'engine_type' => 'PGM-FI, DOHC 4 kỳ, 1 xi-lanh',
                    'horsepower' => '15.4 HP @ 9.000 rpm',
                    'torque' => '13.5 Nm @ 7.000 rpm',
                    'transmission' => 'Côn tay 6 cấp',
                    'fuel_capacity' => '4.5 lít',
                    'weight_kg' => 122,
                    'brake_system' => 'Đĩa trước ABS / Đĩa sau',
                    'seat_height_mm' => 795,
                ],
            ],
            [
                'brand_id' => $yamaha->id,
                'category_id' => $catConTay->id,
                'name' => 'Yamaha Exciter 155 VVA GP',
                'slug' => 'yamaha-exciter-155-vva-gp',
                'model_code' => 'YM-EX155-2026',
                'engine_cc' => 155,
                'color' => 'Xanh GP Racing',
                'year' => 2026,
                'price' => 54000000,
                'stock' => 10,
                'image_url' => '/images/motorcycles/yamaha-exciter-155.jpg',
                'description' => 'Công nghệ van biến thiên VVA lấy cảm hứng từ R1, phanh ABS 2 piston mạnh mẽ.',
                'is_featured' => true,
                'spec' => [
                    'engine_type' => 'SOHC 4 van, VVA, làm mát dung dịch',
                    'horsepower' => '17.9 HP @ 9.500 rpm',
                    'torque' => '14.4 Nm @ 8.000 rpm',
                    'transmission' => 'Côn tay 6 cấp',
                    'fuel_capacity' => '5.4 lít',
                    'weight_kg' => 123,
                    'brake_system' => 'Đĩa trước ABS 267mm / Đĩa sau',
                    'seat_height_mm' => 795,
                ],
            ],
            [
                'brand_id' => $yamaha->id,
                'category_id' => $catPKL->id,
                'name' => 'Yamaha YZF-R3 ABS',
                'slug' => 'yamaha-yzf-r3-abs',
                'model_code' => 'YM-R3-2026',
                'engine_cc' => 321,
                'color' => 'Xanh Đen',
                'year' => 2026,
                'price' => 132000000,
                'stock' => 5,
                'image_url' => '/images/motorcycles/yamaha-r3.jpg',
                'description' => 'Sportbike 2 xi-lanh thẳng hàng cân bằng giữa tốc độ đường trường và sự linh hoạt trong phố.',
                'is_featured' => true,
                'spec' => [
                    'engine_type' => 'DOHC 2 xi-lanh thẳng hàng, 8 van',
                    'horsepower' => '42.0 HP @ 10.750 rpm',
                    'torque' => '29.6 Nm @ 9.000 rpm',
                    'transmission' => 'Côn tay 6 cấp',
                    'fuel_capacity' => '14.0 lít',
                    'weight_kg' => 169,
                    'brake_system' => 'Đĩa thủy lực trước/sau ABS 2 kênh',
                    'seat_height_mm' => 780,
                ],
            ],
            [
                'brand_id' => $kawasaki->id,
                'category_id' => $catPKL->id,
                'name' => 'Kawasaki Ninja 400 ABS KRT',
                'slug' => 'kawasaki-ninja-400-abs',
                'model_code' => 'KW-NJ400-2026',
                'engine_cc' => 399,
                'color' => 'Xanh Lá KRT',
                'year' => 2026,
                'price' => 159000000,
                'stock' => 4,
                'image_url' => '/images/motorcycles/kawasaki-ninja-400.jpg',
                'description' => 'Phiên bản đội đua KRT với khung sườn Trellis siêu nhẹ và sức mạnh 45 mã lực.',
                'is_featured' => true,
                'spec' => [
                    'engine_type' => '4 kỳ, 2 xi-lanh song song, DOHC',
                    'horsepower' => '45.0 HP @ 10.000 rpm',
                    'torque' => '37.0 Nm @ 8.000 rpm',
                    'transmission' => 'Côn tay 6 cấp, Slipper Clutch',
                    'fuel_capacity' => '14.0 lít',
                    'weight_kg' => 168,
                    'brake_system' => 'Đĩa bán nổi 310mm ABS 2 kênh',
                    'seat_height_mm' => 785,
                ],
            ],
            [
                'brand_id' => $suzuki->id,
                'category_id' => $catConTay->id,
                'name' => 'Suzuki Raider R150 Fi',
                'slug' => 'suzuki-raider-r150-fi',
                'model_code' => 'SZ-RD150-2026',
                'engine_cc' => 147,
                'color' => 'Xanh GP Bạc',
                'year' => 2026,
                'price' => 51190000,
                'stock' => 9,
                'image_url' => '/images/motorcycles/suzuki-raider-150.jpg',
                'description' => 'Ông vua phân khúc Hyper Underbone với động cơ DOHC mạnh nhất tầm 150cc.',
                'is_featured' => false,
                'spec' => [
                    'engine_type' => 'DOHC 4 van, làm mát dung dịch',
                    'horsepower' => '18.5 HP @ 10.000 rpm',
                    'torque' => '13.8 Nm @ 8.500 rpm',
                    'transmission' => 'Côn tay 6 cấp',
                    'fuel_capacity' => '4.0 lít',
                    'weight_kg' => 109,
                    'brake_system' => 'Đĩa thủy lực trước/sau',
                    'seat_height_mm' => 765,
                ],
            ],
            [
                'brand_id' => $piaggio->id,
                'category_id' => $catDien->id,
                'name' => 'Vespa Elettrica Smart 70',
                'slug' => 'vespa-elettrica-smart-70',
                'model_code' => 'PG-VE70-2026',
                'engine_cc' => 50,
                'color' => 'Bạc Ánh Xanh',
                'year' => 2026,
                'price' => 98000000,
                'stock' => 6,
                'image_url' => '/images/motorcycles/vespa-elettrica.jpg',
                'description' => 'Xe tay ga điện cao cấp thiết kế Ý, quãng đường 100km/lần sạc và màn hình TFT màu.',
                'is_featured' => false,
                'spec' => [
                    'engine_type' => 'Động cơ điện không chổi than 4 kW',
                    'horsepower' => '5.4 HP (Peak)',
                    'torque' => '200 Nm (tại bánh sau)',
                    'transmission' => 'Truyền động trực tiếp, có số lùi',
                    'fuel_capacity' => 'Pin Lithium 4.2 kWh',
                    'weight_kg' => 130,
                    'brake_system' => 'Đĩa trước 200mm / Tang trống sau',
                    'seat_height_mm' => 790,
                ],
            ],
        ];

        $motorcycles = [];
        foreach ($motorcyclesData as $data) {
            $specData = $data['spec'];
            unset($data['spec']);

            $moto = Motorcycle::create($data);
            MotorcycleSpec::create(array_merge($specData, ['motorcycle_id' => $moto->id]));
            $motorcycles[] = $moto;
        }

        // Extra affordable commuter bike
        $wave = Motorcycle::create([
            'brand_id' => $honda->id,
            'category_id' => $catXeSo->id,
            'name' => 'Honda Wave Alpha 110 Cổ Điển',
            'slug' => 'honda-wave-alpha-110',
            'model_code' => 'HD-WA110-2026',
            'engine_cc' => 109,
            'color' => 'Xám Trắng',
            'year' => 2026,
            'price' => 18990000,
            'stock' => 25,
            'image_url' => '/images/motorcycles/honda-wave-alpha.jpg',
            'description' => 'Mẫu xe số quốc dân tiết kiệm nhiên liệu 1.72L/100km, vận hành ổn định trên mọi cung đường.',
            'is_featured' => false,
            'status' => 'available',
        ]);
        MotorcycleSpec::create([
            'motorcycle_id' => $wave->id,
            'engine_type' => 'Xăng 4 kỳ, 1 xi-lanh, làm mát không khí',
            'horsepower' => '8.2 HP @ 7.500 rpm',
            'torque' => '8.4 Nm @ 5.500 rpm',
            'transmission' => 'Cơ khí 4 số tròn',
            'fuel_capacity' => '3.7 lít',
            'weight_kg' => 97,
            'brake_system' => 'Phanh cơ tang trống trước/sau',
            'seat_height_mm' => 769,
        ]);
        $motorcycles[] = $wave;

        // 5. Promotions (n-n with Motorcycles)
        $promoTet = Promotion::create([
            'name' => 'Ưu Đãi Chào Xuân - Giảm Giá Xe Ga & Côn Tay',
            'code' => 'XUAN2026',
            'discount_percent' => 5,
            'start_date' => Carbon::today()->subDays(10),
            'end_date' => Carbon::today()->addDays(60),
            'description' => 'Giảm trực tiếp 5% giá xe cho các dòng xe tay ga và côn tay hot nhất.',
            'is_active' => true,
        ]);

        $promoPKL = Promotion::create([
            'name' => 'Lễ Hội Tốc Độ - Trợ Giá Mô Tô PKL',
            'code' => 'SPEED10',
            'discount_percent' => 8,
            'start_date' => Carbon::today()->subDays(5),
            'end_date' => Carbon::today()->addDays(45),
            'description' => 'Ưu đãi 8% kèm gói bảo dưỡng định kỳ cho phân khúc mô tô trên 300cc.',
            'is_active' => true,
        ]);

        $promoGreen = Promotion::create([
            'name' => 'Sống Xanh Di Chuyển Điện',
            'code' => 'GREENEV',
            'discount_percent' => 10,
            'start_date' => Carbon::today()->subDays(3),
            'end_date' => Carbon::today()->addDays(90),
            'description' => 'Hỗ trợ 10% cho khách hàng chuyển đổi sang xe máy điện thông minh.',
            'is_active' => true,
        ]);

        // Attach n-n relationships
        $promoTet->motorcycles()->attach([
            $motorcycles[0]->id => ['note' => 'Tặng thêm mũ bảo hiểm 3/4'],
            $motorcycles[1]->id => ['note' => 'Hỗ trợ đăng ký biển số'],
            $motorcycles[2]->id => ['note' => 'Tặng nhớt tổng hợp'],
            $motorcycles[3]->id => ['note' => 'Tặng gói thay nhớt 3 lần'],
        ]);

        $promoPKL->motorcycles()->attach([
            $motorcycles[3]->id => ['note' => 'Áp dụng cho bản GP'],
            $motorcycles[4]->id => ['note' => 'Tặng khóa đĩa chống trộm'],
            $motorcycles[5]->id => ['note' => 'Tặng bảo hiểm vật chất 1 năm'],
        ]);

        $promoGreen->motorcycles()->attach([
            $motorcycles[7]->id => ['note' => 'Miễn phí bộ sạc nhanh'],
        ]);

        // 6. Customers (1-n with Orders)
        $cust1 = Customer::create([
            'full_name' => 'Lê Minh Khang',
            'phone' => '0912345001',
            'email' => 'khang.le@gmail.com',
            'id_card' => '079098001234',
            'address' => '124 Nguyễn Văn Linh, Quận 7, TP.HCM',
            'notes' => 'Khách hàng thân thiết',
        ]);

        $cust2 = Customer::create([
            'full_name' => 'Phạm Thảo Vy',
            'phone' => '0912345002',
            'email' => 'vy.pham@gmail.com',
            'id_card' => '001199005678',
            'address' => '45 Cầu Giấy, Hà Nội',
            'notes' => 'Ưu tiên giao xe cuối tuần',
        ]);

        $cust3 = Customer::create([
            'full_name' => 'Hoàng Đức Anh',
            'phone' => '0912345003',
            'email' => 'ducanh.hoang@gmail.com',
            'id_card' => '048095009911',
            'address' => '88 Lê Duẩn, Hải Châu, Đà Nẵng',
            'notes' => null,
        ]);

        // 7. Orders + OrderItems + 1-1 Warranties
        $order1 = Order::create([
            'order_code' => 'DH-2026001',
            'customer_id' => $cust1->id,
            'user_id' => $admin->id,
            'order_date' => Carbon::now()->subDays(12),
            'total_amount' => 102500000,
            'discount_amount' => 5125000,
            'final_amount' => 97375000,
            'payment_method' => 'bank_transfer',
            'status' => 'completed',
            'notes' => 'Đã xuất hóa đơn VAT và giao xe tận nhà.',
        ]);
        OrderItem::create([
            'order_id' => $order1->id,
            'motorcycle_id' => $motorcycles[0]->id,
            'quantity' => 1,
            'unit_price' => 102500000,
            'discount_percent' => 5,
            'subtotal' => 97375000,
            'frame_number' => 'RLHKF420XNY001234',
            'engine_number' => 'KF42E-0098123',
        ]);
        Warranty::create([
            'order_id' => $order1->id,
            'warranty_code' => 'BH-2026001',
            'duration_months' => 36,
            'start_date' => Carbon::today()->subDays(12),
            'end_date' => Carbon::today()->subDays(12)->addMonths(36),
            'policy_notes' => 'Bảo hành 36 tháng hoặc 30.000 km tại toàn bộ hệ thống MotoZone.',
            'status' => 'active',
        ]);

        $order2 = Order::create([
            'order_code' => 'DH-2026002',
            'customer_id' => $cust2->id,
            'user_id' => $staff->id,
            'order_date' => Carbon::now()->subDays(4),
            'total_amount' => 54000000,
            'discount_amount' => 4320000,
            'final_amount' => 49680000,
            'payment_method' => 'installment',
            'status' => 'confirmed',
            'notes' => 'Trả trước 30%, góp 12 tháng.',
        ]);
        OrderItem::create([
            'order_id' => $order2->id,
            'motorcycle_id' => $motorcycles[3]->id,
            'quantity' => 1,
            'unit_price' => 54000000,
            'discount_percent' => 8,
            'subtotal' => 49680000,
            'frame_number' => 'RLCUG1010PY004421',
            'engine_number' => 'G3P2E-014421',
        ]);
        Warranty::create([
            'order_id' => $order2->id,
            'warranty_code' => 'BH-2026002',
            'duration_months' => 24,
            'start_date' => Carbon::today()->subDays(4),
            'end_date' => Carbon::today()->subDays(4)->addMonths(24),
            'policy_notes' => 'Bảo hành chính hãng 24 tháng, miễn phí kiểm tra định kỳ 6 lần.',
            'status' => 'active',
        ]);

        $order3 = Order::create([
            'order_code' => 'DH-2026003',
            'customer_id' => $cust3->id,
            'user_id' => $staff->id,
            'order_date' => Carbon::now()->subDays(1),
            'total_amount' => 159000000,
            'discount_amount' => 12720000,
            'final_amount' => 146280000,
            'payment_method' => 'cash',
            'status' => 'pending',
            'notes' => 'Khách hẹn nhận xe thứ 7 tuần này.',
        ]);
        OrderItem::create([
            'order_id' => $order3->id,
            'motorcycle_id' => $motorcycles[5]->id,
            'quantity' => 1,
            'unit_price' => 159000000,
            'discount_percent' => 8,
            'subtotal' => 146280000,
            'frame_number' => 'JKAEXKG14PA008812',
            'engine_number' => 'EX400GE-08812',
        ]);
        Warranty::create([
            'order_id' => $order3->id,
            'warranty_code' => 'BH-2026003',
            'duration_months' => 24,
            'start_date' => Carbon::today()->subDays(1),
            'end_date' => Carbon::today()->subDays(1)->addMonths(24),
            'policy_notes' => 'Bảo hành 24 tháng không giới hạn km cho động cơ và khung sườn.',
            'status' => 'active',
        ]);
    }
}
