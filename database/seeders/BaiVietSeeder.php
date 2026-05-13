<?php

namespace Database\Seeders;

use App\Jobs\CreateContentbaiVietJob;
use App\Models\BaiViet;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class BaiVietSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('bai_viets')->delete();
        DB::table('bai_viets')->truncate();

        $titles = [
            'Khám phá vẻ đẹp hoang sơ của Bán đảo Sơn Trà',
            'Ẩm thực Đà Nẵng: Hành trình vị giác tuyệt vời',
            'Hội An - Nét cổ kính giữa lòng hiện đại',
            'Vẻ đẹp bình dị của làng chài Nam Ô',
            'Cầu Rồng – Biểu tượng của thành phố đáng sống',
            'Ngũ Hành Sơn – Kỳ quan giữa lòng thành phố',
            'Bảo tàng Chăm: Di sản văn hóa độc đáo',
            'Bãi biển Mỹ Khê – Một trong những bãi biển đẹp nhất thế giới',
            'Chợ Hàn – Thiên đường mua sắm miền Trung',
            'Trải nghiệm du thuyền sông Hàn về đêm',
            'Lễ hội pháo hoa quốc tế – Sắc màu rực rỡ của Đà Nẵng',
            'Thác Hòa Phú Thành – Điểm đến cho người ưa mạo hiểm',
            'Khu du lịch Bà Nà Hills – Tiểu châu Âu giữa lòng Trung Bộ',
            'Ẩn mình giữa thiên nhiên – Hồ Hòa Trung',
            'Đi săn mây trên đỉnh Bạch Mã',
            'Khám phá khu ẩm thực đêm Helio Center',
            'Ngắm Đà Nẵng từ trên cao tại Sun Wheel',
            'Cà phê ven sông Hàn – Trải nghiệm thư giãn cuối tuần',
            'Check-in Cầu Tình Yêu và Cá chép hóa rồng',
            'Đà Nẵng – Nơi hội tụ thiên nhiên, con người và văn hóa',
        ];

        $image = [
            'https://danangbest.com/upload_content/ban-dao-son-tra-da-nang-1.webp',
            'https://vpdt.vietrantour.com.vn/data/upload/2022/0425/mon-ngo-dn-1233.jpg',
            'https://explore.danangairportterminal.vn/vn/wp-content/uploads/2023/07/Untitled-12.jpg',
            'https://dulichvietnam.com.vn/kinh-nghiem/wp-content/uploads/2021/06/nhung-lang-chai-noi-tieng-o-viet-nam-5.jpg',
            'https://sakos.vn/wp-content/uploads/2024/03/cau-rong-da-nang-phat-sang.jpeg',
            'https://static.vinwonders.com/2022/03/ngu-hanh-son-01.jpg',
            'https://reviewvilla.vn/wp-content/uploads/2022/05/Bao_tang_Cham_Da_Nang-3.jpg',
            'https://52hz.vn/wp-content/uploads/2022/07/52hz-bai-bien-my-khe.jpg',
            'https://t2.ex-cdn.com/crystalbay.com/resize/1860x570/files/content/2024/12/18/cho-han-da-nang-1-1531.jpg',
            'https://www.dulichsonghan.net/upload/hinhthem/xemrongphunluaphunnuoctrenduthuyensonghan-6320.jpg',
            'https://file3.qdnd.vn/data/images/0/2024/06/29/upload_2328/0.jpg?dpi=150&quality=100&w=870',
            'https://dulichvn.net/wp-content/uploads/2021/09/truot-thac-tai-hoa-phu-thanh-da-nang.jpeg',
            'https://ezcloud.vn/wp-content/uploads/2024/09/sun-world-ba-na-hills.webp',
            'https://hellodanang.vn/wp-content/uploads/2024/11/ho-hoa-trung-1732120821.jpg',
            'https://khamphahue.com.vn/Portals/0/Medias/Nam2020/T7/Khamphahue_San-may-tren-dinh-bach-ma-1.jpg',
            'https://helio.vn/media/uploads/2023/05/18/to-hop-am-thuc-dem-lon-nhat-dn-13.jpg',
            'https://tophomestay.vn/upload/img/9fba44d71932a89fa06a21703c0bfbed/2021/10/21/vong_quay_mat_troi_sun_wheel_thanh_pho_da_nang_tophomestay_4_1634804601.jpg',
            'https://vcdn1-vnexpress.vnecdn.net/2024/08/24/6-1724504313.jpg?w=460&h=0&q=100&dpr=1&fit=crop&s=ZM2JpOqthBWYL2kV0wVhfw',
            'https://52hz.vn/wp-content/uploads/2022/07/52hz-tuong-ca-chep-hoa-rong.jpg',
            'https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcR9VclUSIg9O3mKGSpOHktxj6abQmH3iHghWQ&s',
        ];
$contents = [

"Khám phá vẻ đẹp hoang sơ của Bán đảo Sơn Trà
Bán đảo Sơn Trà được ví như “lá phổi xanh” của Đà Nẵng với hệ sinh thái đa dạng và cảnh quan thiên nhiên hùng vĩ. Nơi đây nổi bật với những cung đường uốn lượn ôm sát bờ biển, tạo nên khung cảnh vừa thơ mộng vừa kỳ vĩ.
Du khách đến Sơn Trà có thể ghé thăm chùa Linh Ứng với tượng Phật Bà Quan Âm cao nhất Việt Nam, hay khám phá những bãi biển hoang sơ như Bãi Bụt, Bãi Rạng.
Đây cũng là nơi sinh sống của voọc chà vá chân nâu quý hiếm. Sơn Trà chắc chắn là điểm đến lý tưởng cho những ai yêu thiên nhiên và thích khám phá.",       

"Ẩm thực Đà Nẵng: Hành trình vị giác tuyệt vời
Ẩm thực Đà Nẵng là sự hòa quyện tinh tế giữa hương vị miền Trung đậm đà và phong cách chế biến đa dạng. Những món ăn như mì Quảng, bún chả cá, bánh tráng cuốn thịt heo đều mang nét đặc trưng riêng.
Không chỉ ngon, ẩm thực nơi đây còn có giá cả rất hợp lý, phù hợp với mọi du khách. Các khu chợ và quán ăn ven đường luôn tấp nập người dân và khách du lịch.
Đến Đà Nẵng mà chưa thưởng thức ẩm thực thì xem như chưa trọn vẹn chuyến đi.",

"Hội An - Nét cổ kính giữa lòng hiện đại
Hội An nổi bật với những con phố nhỏ, mái nhà cổ kính và ánh đèn lồng lung linh mỗi khi đêm xuống. Đây là di sản văn hóa thế giới được UNESCO công nhận.
Dạo bước trên những con đường cổ, bạn sẽ cảm nhận được sự yên bình và chậm rãi hiếm có giữa cuộc sống hiện đại.
Hội An không chỉ đẹp mà còn mang đậm giá trị lịch sử và văn hóa truyền thống.",

"Vẻ đẹp bình dị của làng chài Nam Ô
Làng chài Nam Ô mang vẻ đẹp mộc mạc, giản dị với cuộc sống ngư dân ven biển. Những chiếc thuyền thúng, bãi đá rêu xanh tạo nên khung cảnh độc đáo.
Đây là nơi lý tưởng để trải nghiệm cuộc sống bình dị và thưởng thức hải sản tươi ngon.
Nam Ô mang đến cảm giác yên bình, tránh xa sự ồn ào của thành phố.",

"Cầu Rồng – Biểu tượng của thành phố đáng sống
Cầu Rồng là biểu tượng nổi bật của Đà Nẵng với thiết kế độc đáo hình con rồng vươn ra biển lớn. Vào cuối tuần, cầu còn có màn phun lửa và nước đặc sắc.
Đây là địa điểm check-in không thể bỏ qua của du khách khi đến Đà Nẵng.
Vẻ đẹp lung linh về đêm khiến cây cầu càng trở nên hấp dẫn hơn bao giờ hết.",

"Ngũ Hành Sơn – Kỳ quan giữa lòng thành phố
Ngũ Hành Sơn là quần thể núi đá vôi gồm 5 ngọn núi mang tên Kim, Mộc, Thủy, Hỏa, Thổ. Nơi đây có nhiều hang động, chùa chiền linh thiêng.
Du khách có thể leo núi, khám phá hang động và chiêm ngưỡng toàn cảnh thành phố từ trên cao.
Đây là điểm đến kết hợp giữa du lịch tâm linh và khám phá thiên nhiên.",

"Bảo tàng Chăm: Di sản văn hóa độc đáo
Bảo tàng Chăm lưu giữ nhiều hiện vật quý giá của nền văn hóa Chăm Pa cổ. Đây là nơi giúp du khách hiểu rõ hơn về lịch sử và nghệ thuật điêu khắc.
Các tác phẩm điêu khắc đá mang giá trị nghệ thuật cao và được bảo tồn tốt.
Đây là điểm đến lý tưởng cho những ai yêu thích lịch sử và văn hóa.",

"Bãi biển Mỹ Khê – Một trong những bãi biển đẹp nhất thế giới
Bãi biển Mỹ Khê nổi tiếng với bờ cát trắng mịn, nước biển trong xanh và sóng nhẹ. Đây là nơi lý tưởng để tắm biển và thư giãn.
Bãi biển còn có nhiều hoạt động như lướt sóng, dù bay và các trò chơi biển hấp dẫn.
Mỹ Khê luôn nằm trong top những bãi biển đẹp nhất hành tinh.",

"Chợ Hàn – Thiên đường mua sắm miền Trung
Chợ Hàn là nơi tập trung nhiều mặt hàng đặc sản, quần áo và đồ lưu niệm. Đây là điểm đến quen thuộc của du khách khi muốn mua quà.
Không khí nhộn nhịp và đa dạng hàng hóa tạo nên trải nghiệm thú vị.
Bạn có thể dễ dàng tìm thấy những món quà đặc trưng của miền Trung tại đây.",

"Trải nghiệm du thuyền sông Hàn về đêm
Du thuyền sông Hàn mang đến trải nghiệm lãng mạn khi ngắm nhìn thành phố về đêm. Ánh đèn phản chiếu trên mặt nước tạo nên khung cảnh lung linh.
Đây là hoạt động được nhiều du khách yêu thích khi đến Đà Nẵng.
Không gian yên tĩnh và mát mẻ giúp bạn thư giãn sau một ngày dài.",

"Lễ hội pháo hoa quốc tế – Sắc màu rực rỡ của Đà Nẵng
Lễ hội pháo hoa quốc tế là sự kiện lớn thu hút hàng ngàn du khách mỗi năm. Các đội thi đến từ nhiều quốc gia trình diễn những màn pháo hoa đặc sắc.
Bầu trời Đà Nẵng trở nên rực rỡ và đầy màu sắc trong dịp này.
Đây là sự kiện không thể bỏ lỡ nếu bạn đến Đà Nẵng vào mùa hè.",

"Thác Hòa Phú Thành – Điểm đến cho người ưa mạo hiểm
Thác Hòa Phú Thành nổi tiếng với hoạt động trượt thác đầy thú vị. Đây là điểm đến lý tưởng cho những ai yêu thích cảm giác mạnh.
Không chỉ vậy, nơi đây còn có không gian thiên nhiên xanh mát.
Một trải nghiệm đáng nhớ dành cho giới trẻ năng động.",

"Khu du lịch Bà Nà Hills – Tiểu châu Âu giữa lòng Trung Bộ
Bà Nà Hills gây ấn tượng với kiến trúc châu Âu cổ điển và khí hậu mát mẻ quanh năm. Cầu Vàng là điểm check-in nổi tiếng toàn cầu.
Du khách có thể trải nghiệm cáp treo dài nhất thế giới và nhiều trò chơi giải trí hấp dẫn.
Đây là điểm đến không thể thiếu khi du lịch Đà Nẵng.",

"Ẩn mình giữa thiên nhiên – Hồ Hòa Trung
Hồ Hòa Trung mang vẻ đẹp yên bình với mặt nước phẳng lặng và đồng cỏ xanh mướt. Đây là địa điểm lý tưởng để picnic và cắm trại.
Không gian thoáng đãng giúp bạn thư giãn và hòa mình vào thiên nhiên.
Một nơi tuyệt vời để “trốn” khỏi sự ồn ào của thành phố.",

"Đi săn mây trên đỉnh Bạch Mã
Bạch Mã là điểm săn mây lý tưởng cho những ai yêu thích khám phá. Từ trên cao, bạn có thể nhìn thấy biển mây bồng bềnh tuyệt đẹp.
Khí hậu mát mẻ và không gian thiên nhiên hoang sơ tạo nên trải nghiệm độc đáo.
Đây là điểm đến dành cho những người đam mê trekking.",

"Khám phá khu ẩm thực đêm Helio Center
Helio Center là thiên đường ẩm thực đêm với hàng trăm món ăn hấp dẫn. Từ món Việt đến món quốc tế đều có mặt tại đây.
Không gian sôi động với âm nhạc và ánh đèn rực rỡ.
Đây là nơi lý tưởng để tụ tập bạn bè vào buổi tối.",

"Ngắm Đà Nẵng từ trên cao tại Sun Wheel
Sun Wheel là vòng quay lớn giúp bạn ngắm toàn cảnh thành phố từ trên cao. Vào ban đêm, cảnh quan càng trở nên lung linh.
Đây là trải nghiệm thú vị dành cho mọi lứa tuổi.
Một góc nhìn khác biệt về Đà Nẵng hiện đại.",

"Cà phê ven sông Hàn – Trải nghiệm thư giãn cuối tuần
Các quán cà phê ven sông Hàn mang đến không gian thư giãn, thoáng mát. Bạn có thể vừa thưởng thức đồ uống vừa ngắm cảnh.
Đây là hoạt động quen thuộc của người dân địa phương.
Một trải nghiệm nhẹ nhàng nhưng đầy thú vị.",

"Check-in Cầu Tình Yêu và Cá chép hóa rồng
Cầu Tình Yêu là nơi lý tưởng cho các cặp đôi với không gian lãng mạn. Tượng cá chép hóa rồng mang ý nghĩa may mắn.
Đây là địa điểm check-in nổi tiếng tại Đà Nẵng.
Không gian đẹp và ý nghĩa khiến nơi đây luôn thu hút du khách.",

"Đà Nẵng – Nơi hội tụ thiên nhiên, con người và văn hóa
Đà Nẵng là thành phố đáng sống với sự kết hợp hài hòa giữa thiên nhiên và hiện đại. Con người thân thiện, môi trường sạch đẹp.
Thành phố có nhiều điểm du lịch nổi tiếng và ẩm thực phong phú.
Đây là điểm đến lý tưởng cho mọi du khách trong và ngoài nước.",

];
        foreach ($titles as $key => $title) {
            DB::table('bai_viets')->insert([
                'ten_bai_viet' => $title,
                'slug' => Str::slug($title),
                'hinh_anh' => $image[$key],
                'noi_dung' => $contents[$key],
                'tinh_trang' => 1,
                'luot_xem' => rand(20, 1200),
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }

        $list_bai_viet = BaiViet::get();
        foreach ($list_bai_viet as $bai_viet) {
            CreateContentbaiVietJob::dispatch($bai_viet->ten_bai_viet, $bai_viet->id);
        }
    }
}
