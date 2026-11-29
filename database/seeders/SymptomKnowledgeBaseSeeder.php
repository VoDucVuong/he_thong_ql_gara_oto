<?php

namespace Database\Seeders;

use App\Models\Service;
use App\Models\SymptomKnowledgeBase;
use Illuminate\Database\Seeder;

class SymptomKnowledgeBaseSeeder extends Seeder
{
    /**
     * Seed tri thức AI (symptom_knowledge_base) và liên kết dịch vụ (symptom_services).
     */
    public function run(): void
    {
        $servicesByName = Service::query()->pluck('id', 'name');

        foreach ($this->knowledgeEntries() as $entry) {
            $serviceNames = $entry['services'];
            unset($entry['services']);

            $knowledge = SymptomKnowledgeBase::query()->firstOrCreate(
                ['symptom' => $entry['symptom']],
                $entry
            );

            $serviceIds = collect($serviceNames)
                ->map(fn (string $name): ?int => $servicesByName->get($name))
                ->filter()
                ->values()
                ->all();

            if ($serviceIds !== []) {
                $knowledge->services()->syncWithoutDetaching($serviceIds);
            }
        }
    }

    /**
     * Danh sách tri thức triệu chứng gắn với các dịch vụ hiện có của gara.
     *
     * @return array<int, array<string, mixed>>
     */
    private function knowledgeEntries(): array
    {
        return [
            [
                'symptom' => 'Xe phát ra tiếng rít két két khi phanh ở bánh trước',
                'possible_cause' => 'Má phanh đã mòn hết lớp ma sát chạm cảnh báo kim loại, đĩa phanh dơ hoặc xước',
                'recommended_service' => 'Bảo dưỡng hệ thống phanh 4 bánh, thay thế má phanh nếu dưới độ dày 3mm',
                'category' => 'brake',
                'severity' => 'high',
                'keywords' => 'tiếng rít, đạp phanh, mòn má phanh, kẹt phanh',
                'notes' => 'Cần xử lý sớm tránh làm xước hỏng đĩa phanh',
                'status' => 'active',
                'services' => ['Bảo dưỡng hệ thống phanh 4 bánh'],
            ],
            [
                'symptom' => 'Điều hòa chỉ có gió thổi nhưng không mát, có mùi ẩm mốc khi khởi động',
                'possible_cause' => 'Lọc gió điều hòa bị nghẹt bụi bẩn, hệ thống bị hao hụt gas lạnh hoặc giàn lạnh đóng cặn',
                'recommended_service' => 'Thay lọc gió điều hòa than hoạt tính, vệ sinh giàn lạnh và nạp bổ sung gas lạnh',
                'category' => 'air_conditioning',
                'severity' => 'medium',
                'keywords' => 'điều hòa không mát, gió nóng, lọc gió hôi, thiếu gas',
                'notes' => 'Khuyến nghị bảo dưỡng mỗi 10.000km hoặc 1 năm',
                'status' => 'active',
                'services' => ['Bảo dưỡng & nạp gas điều hòa ô tô'],
            ],
            [
                'symptom' => 'Động cơ nổ rung giật khi dừng xe, xe tăng tốc yếu và hao xăng bất thường',
                'possible_cause' => 'Dầu máy quá hạn biến chất, lọc dầu tắc, hoặc hệ thống đánh lửa/kim phun gặp sự cố',
                'recommended_service' => 'Thay dầu nhớt động cơ và lọc dầu mới, chẩn đoán quét lỗi hệ thống điện tử',
                'category' => 'engine',
                'severity' => 'high',
                'keywords' => 'rung giật, hao xăng, yếu ga, dầu đen, check engine',
                'notes' => 'Cần thay dầu động cơ đúng phẩm cấp khuyến cáo',
                'status' => 'active',
                'services' => ['Thay dầu động cơ & lọc dầu', 'Chẩn đoán toàn diện hệ thống điện'],
            ],
            [
                'symptom' => 'Dầu máy đen đặc, có cặn bùn ở nắp đổ dầu và động cơ nóng hơn bình thường',
                'possible_cause' => 'Dầu nhớt sử dụng quá hạn bị oxy hóa tạo cặn bùn bám trong các đường dẫn dầu bôi trơn',
                'recommended_service' => 'Súc rửa cặn buồng dầu động cơ (Engine Flush) trước khi thay dầu nhớt và lọc dầu mới',
                'category' => 'engine',
                'severity' => 'medium',
                'keywords' => 'dầu đen, cặn bùn, đóng cặn, nóng máy, quá hạn thay dầu, engine flush',
                'notes' => 'Nên thực hiện định kỳ sau mỗi 20.000 - 30.000 km hoặc khi xe quên thay nhớt lâu ngày',
                'status' => 'active',
                'services' => ['Súc rửa cặn buồng dầu động cơ (Engine Flush)', 'Thay dầu động cơ & lọc dầu'],
            ],
            [
                'symptom' => 'Xe đề khó nổ vào buổi sáng, hụt ga khi tăng tốc và tốn nhiên liệu',
                'possible_cause' => 'Kim phun nhiên liệu bị nghẹt cặn carbon khiến tia phun không tơi, buồng đốt đóng muội than',
                'recommended_service' => 'Vệ sinh kim phun điện tử và tẩy cặn buồng đốt bằng máy siêu âm chuyên dụng',
                'category' => 'engine',
                'severity' => 'medium',
                'keywords' => 'khó nổ, hụt ga, nghẹt kim phun, muội than, tốn xăng, đề dài',
                'notes' => 'Giúp động cơ nổ êm, phục hồi công suất và tiết kiệm nhiên liệu',
                'status' => 'active',
                'services' => ['Vệ sinh kim phun điện tử & buồng đốt bằng máy siêu âm'],
            ],
            [
                'symptom' => 'Vòng tua máy không ổn định lúc cao lúc thấp hoặc bị chết máy khi dừng đèn đỏ',
                'possible_cause' => 'Bướm ga điện tử và họng hút bám nhiều muội than, cảm biến lưu lượng gió MAF bị bẩn',
                'recommended_service' => 'Vệ sinh họng hút, bướm ga, cảm biến gió MAF và reset thông số bướm ga',
                'category' => 'engine',
                'severity' => 'medium',
                'keywords' => 'vòng tua không đều, òa ga, chết máy, dừng đèn đỏ, bướm ga, họng hút, cảm biến gió',
                'notes' => 'Cần reset bướm ga bằng máy chẩn đoán sau khi vệ sinh',
                'status' => 'active',
                'services' => ['Vệ sinh họng hút, bướm ga & cảm biến gió MAF'],
            ],
            [
                'symptom' => 'Kim đồng hồ nhiệt độ nước làm mát tăng cao, có hơi nước bốc lên từ nắp capo',
                'possible_cause' => 'Thiếu nước làm mát, két nước bị đóng cặn tắc nghẽn hoặc rò rỉ đường ống làm mát',
                'recommended_service' => 'Súc rửa két nước, kiểm tra rò rỉ và thay nước làm mát tuần hoàn',
                'category' => 'engine',
                'severity' => 'high',
                'keywords' => 'quá nhiệt, sôi nước, kim nhiệt tăng cao, két nước, nước làm mát, nóng máy',
                'notes' => 'Dừng xe an toàn ngay lập tức để tránh thổi gioăng quy-lát hoặc bó máy',
                'status' => 'active',
                'services' => ['Súc rửa két nước & thay nước làm mát tuần hoàn'],
            ],
            [
                'symptom' => 'Khoang máy có tiếng rít chói tai khi khởi động hoặc bật điều hòa, dây curoa có vết nứt',
                'possible_cause' => 'Dây curoa tổng bị chùng, chai cứng, nứt vỡ hoặc bi tì tăng đai bị khô mỡ, rơ hỏng',
                'recommended_service' => 'Kiểm tra và thay thế dây curoa tổng cùng cụm tăng bi tì tự động',
                'category' => 'engine',
                'severity' => 'high',
                'keywords' => 'tiếng rít khoang máy, dây curoa, bi tì, trượt dây đai, kêu két két khi nổ máy',
                'notes' => 'Đứt dây curoa tổng sẽ làm mất trợ lực lái, mất sạc ắc quy và quá nhiệt động cơ',
                'status' => 'active',
                'services' => ['Thay thế dây curoa tổng & cụm tăng bi tì tự động'],
            ],
            [
                'symptom' => 'Xe đến kỳ bảo dưỡng định kỳ 5.000 - 10.000 km, máy nổ ồn và ì hơn trước',
                'possible_cause' => 'Dầu nhớt động cơ giảm độ nhớt, mất khả năng bôi trơn và làm mát chi tiết máy',
                'recommended_service' => 'Thay dầu động cơ và lọc dầu đúng cấp độ nhớt khuyến cáo của nhà sản xuất',
                'category' => 'engine',
                'severity' => 'low',
                'keywords' => 'bảo dưỡng định kỳ, thay nhớt, 5000km, 10000km, máy kêu to, lọc dầu',
                'notes' => 'Thay lọc dầu sau mỗi 1-2 lần thay dầu động cơ để đảm bảo độ sạch tối ưu',
                'status' => 'active',
                'services' => ['Thay dầu động cơ & lọc dầu'],
            ],
            [
                'symptom' => 'Vô lăng và bàn đạp phanh bị rung giật mạnh khi đạp phanh ở tốc độ cao',
                'possible_cause' => 'Bề mặt đĩa phanh bị cong vênh, gợn sóng hoặc mòn không đều do quá nhiệt',
                'recommended_service' => 'Láng đĩa phanh 2 bánh trước bằng máy tự động và kiểm tra bề mặt má phanh',
                'category' => 'brake',
                'severity' => 'high',
                'keywords' => 'rung vô lăng khi phanh, giật bàn đạp phanh, cong đĩa phanh, gợn sóng đĩa phanh',
                'notes' => 'Kiểm tra độ dày tối thiểu của đĩa phanh trước khi tiến hành láng phẳng',
                'status' => 'active',
                'services' => ['Láng đĩa phanh 2 bánh trước bằng máy tự động', 'Bảo dưỡng hệ thống phanh 4 bánh'],
            ],
            [
                'symptom' => 'Má phanh mòn sát cốt, có tiếng kim loại cọ xát lớn khi rà phanh',
                'possible_cause' => 'Má phanh đã mòn hết lớp vật liệu ma sát, đế thép cọ trực tiếp vào đĩa phanh',
                'recommended_service' => 'Thay má phanh đĩa mới, vệ sinh và căn chỉnh cùm phanh ngay lập tức',
                'category' => 'brake',
                'severity' => 'high',
                'keywords' => 'mòn má phanh, thay má phanh, tiếng kim loại cọ, phanh không ăn, trượt phanh',
                'notes' => 'Không nên tiếp tục chạy xe vì có thể làm hỏng hoàn toàn đĩa phanh và mất an toàn',
                'status' => 'active',
                'services' => ['Thay má phanh đĩa & căn chỉnh cùm phanh', 'Bảo dưỡng hệ thống phanh 4 bánh'],
            ],
            [
                'symptom' => 'Đạp phanh thấy chân phanh bị hẫng, mềm xốp và quãng đường phanh dài hơn bình thường',
                'possible_cause' => 'Dầu phanh bị lẫn bọt khí, nhiễm ẩm hoặc quá hạn sử dụng làm giảm áp suất thủy lực',
                'recommended_service' => 'Xả gió và thay dầu phanh tuần hoàn bằng máy hút chân không chuyên dụng',
                'category' => 'brake',
                'severity' => 'high',
                'keywords' => 'chân phanh mềm, đạp phanh sâu, mất phanh, bọt khí, dầu phanh, phanh không ăn',
                'notes' => 'Khuyến nghị thay dầu phanh định kỳ mỗi 2 năm hoặc 40.000 km',
                'status' => 'active',
                'services' => ['Thay dầu phanh tuần hoàn bằng máy hút chân không'],
            ],
            [
                'symptom' => 'Xe bị bó phanh nhẹ, cảm giác ì máy và bánh xe nóng bất thường sau khi di chuyển',
                'possible_cause' => 'Ắc phanh bị khô mỡ, kẹt piston cùm phanh do rỉ sét hoặc bụi bẩn bám lâu ngày',
                'recommended_service' => 'Bảo dưỡng hệ thống phanh 4 bánh, vệ sinh piston và tra mỡ chịu nhiệt ắc phanh',
                'category' => 'brake',
                'severity' => 'high',
                'keywords' => 'bó phanh, kẹt phanh, bánh xe nóng, nặng xe, ắc phanh',
                'notes' => 'Bó phanh kéo dài gây cháy má phanh, cong đĩa phanh và tốn nhiên liệu',
                'status' => 'active',
                'services' => ['Bảo dưỡng hệ thống phanh 4 bánh'],
            ],
            [
                'symptom' => 'Xe bị nhao lái sang một bên khi đi đường thẳng, lốp xe mòn vẹt không đều',
                'possible_cause' => 'Sai lệch góc đặt bánh xe (độ chụm, góc camber) do sập ổ gà hoặc va chạm gầm',
                'recommended_service' => 'Cân chỉnh góc đặt bánh xe bằng máy quang học chuyên dụng',
                'category' => 'suspension',
                'severity' => 'medium',
                'keywords' => 'nhao lái, lệch vô lăng, ăn lốp, mòn lốp không đều, độ chụm, sập ổ gà',
                'notes' => 'Nên cân chỉnh thước lái sau mỗi 10.000 km hoặc ngay khi thay lốp mới',
                'status' => 'active',
                'services' => ['Cân chỉnh góc đặt bánh xe'],
            ],
            [
                'symptom' => 'Vô lăng bị rung lắc liên tục khi xe chạy ở dải tốc độ 80 - 120 km/h',
                'possible_cause' => 'Bánh xe bị mất cân bằng động, rớt chì cân bằng hoặc lốp mòn không đều giữa các vị trí',
                'recommended_service' => 'Cân bằng động 4 bánh xe và đảo lốp định kỳ',
                'category' => 'suspension',
                'severity' => 'medium',
                'keywords' => 'rung vô lăng tốc độ cao, chạy 80km bị rung, cân bằng động, đảo lốp, rung tay lái',
                'notes' => 'Đảo lốp và cân bằng động mỗi 10.000 km giúp lốp mòn đều và êm ái hơn',
                'status' => 'active',
                'services' => ['Cân bằng động 4 bánh & đảo lốp định kỳ'],
            ],
            [
                'symptom' => 'Gầm xe kêu lục cục khi đi qua gờ giảm tốc hoặc khoang lái rung mạnh khi nổ máy',
                'possible_cause' => 'Cao su càng A, rô-tuyn hoặc cao su chân máy bị lão hóa, nứt vỡ gây va đập kim loại',
                'recommended_service' => 'Kiểm tra hệ thống gầm và ép thay thế cao su càng A, cao su chân máy',
                'category' => 'suspension',
                'severity' => 'medium',
                'keywords' => 'kêu lục cục dưới gầm, qua gờ giảm tốc kêu, rung khoang lái, cao su càng A, cao su chân máy',
                'notes' => 'Kiểm tra thêm độ rơ rô-tuyn trụ đứng và rô-tuyn cân bằng khi nâng cầu',
                'status' => 'active',
                'services' => ['Ép thay thế cao su càng A & cao su chân máy'],
            ],
            [
                'symptom' => 'Xe bồng bềnh, xóc nảy mạnh khi qua đường xấu, thấy dầu rỉ ướt ở ty giảm xóc',
                'possible_cause' => 'Phuộc nhún giảm xóc bị chảy dầu, mất áp suất thủy lực hoặc vỡ đệm cao su bát bèo',
                'recommended_service' => 'Thay thế cụm giảm xóc phuộc nhún trước/sau và kiểm tra bát bèo',
                'category' => 'suspension',
                'severity' => 'medium',
                'keywords' => 'xe bồng bềnh, giảm xóc chảy dầu, xóc nảy, phuộc nhún hỏng, tiếng kêu bát bèo',
                'notes' => 'Nên thay giảm xóc theo cặp (trái/phải) để đảm bảo độ cân bằng thân xe',
                'status' => 'active',
                'services' => ['Thay thế cụm giảm xóc phuộc nhún trước/sau'],
            ],
            [
                'symptom' => 'Đánh lái thấy vô lăng nặng, có tiếng cộc cộc ở trụ lái hoặc trả lái chậm',
                'possible_cause' => 'Thước lái điện bị rơ bạc thanh răng, khô mỡ bôi trơn hoặc lỗi motor trợ lực lái',
                'recommended_service' => 'Bảo dưỡng, khử rơ bạc và phục hồi thước lái điện kết hợp cân chỉnh góc đặt bánh xe',
                'category' => 'suspension',
                'severity' => 'high',
                'keywords' => 'thước lái kêu cộc cộc, vô lăng nặng, trả lái chậm, rơ tay lái, trợ lực lái',
                'notes' => 'Sau khi tháo lắp thước lái bắt buộc phải cân chỉnh lại góc đặt bánh xe',
                'status' => 'active',
                'services' => ['Bảo dưỡng & phục hồi thước lái điện', 'Cân chỉnh góc đặt bánh xe'],
            ],
            [
                'symptom' => 'Điều hòa thổi ra mùi hôi chua, mùi ẩm mốc khó chịu ngay khi mới bật quạt gió',
                'possible_cause' => 'Giàn lạnh điều hòa bị đóng bụi bẩn, nấm mốc và vi khuẩn tích tụ lâu ngày',
                'recommended_service' => 'Vệ sinh nội soi giàn lạnh bằng bọt sinh học và thay lọc gió điều hòa',
                'category' => 'air_conditioning',
                'severity' => 'low',
                'keywords' => 'điều hòa có mùi hôi, mùi ẩm mốc, mùi chua, giàn lạnh bẩn, nấm mốc',
                'notes' => 'Phương pháp nội soi không cần tháo taplo, bảo vệ hệ thống điện nguyên bản',
                'status' => 'active',
                'services' => ['Vệ sinh nội soi giàn lạnh bằng bọt sinh học', 'Thay lọc gió điều hòa kháng khuẩn PM2.5'],
            ],
            [
                'symptom' => 'Quạt gió điều hòa bật số lớn nhưng luồng gió thổi ra cửa gió rất yếu',
                'possible_cause' => 'Tấm lọc gió điều hòa bị bít kín bởi bụi bẩn, lá cây hoặc họng quạt gió bị nghẹt',
                'recommended_service' => 'Thay lọc gió điều hòa kháng khuẩn PM2.5 và vệ sinh hộp quạt gió',
                'category' => 'air_conditioning',
                'severity' => 'low',
                'keywords' => 'gió điều hòa yếu, quạt gió kêu to nhưng ít gió, nghẹt lọc gió, bụi cửa gió',
                'notes' => 'Nên kiểm tra và thay lọc gió điều hòa định kỳ mỗi 10.000 km',
                'status' => 'active',
                'services' => ['Thay lọc gió điều hòa kháng khuẩn PM2.5'],
            ],
            [
                'symptom' => 'Điều hòa lúc mát lúc không, lốc lạnh đóng ngắt liên tục khi chạy xe trời nắng nóng',
                'possible_cause' => 'Thiếu hụt gas lạnh R134a, dầu lốc lạnh biến chất hoặc hệ thống giải nhiệt giàn nóng kém',
                'recommended_service' => 'Kiểm tra rò rỉ, hút chân không, nạp gas điều hòa và thay dầu lốc lạnh',
                'category' => 'air_conditioning',
                'severity' => 'medium',
                'keywords' => 'điều hòa lúc mát lúc không, ngắt lốc lạnh, thiếu gas, điều hòa yếu khi trời nóng',
                'notes' => 'Cần kiểm tra kín hệ thống đường ống trước khi nạp gas mới',
                'status' => 'active',
                'services' => ['Bảo dưỡng & nạp gas điều hòa ô tô'],
            ],
            [
                'symptom' => 'Đèn báo lỗi Check Engine, ABS hoặc túi khí sáng vàng/đỏ trên bảng đồng hồ taplo',
                'possible_cause' => 'Một hoặc nhiều cảm biến động cơ, hệ thống phanh ABS hoặc hộp điều khiển ECU đang ghi nhận mã lỗi',
                'recommended_service' => 'Chẩn đoán toàn diện hệ thống điện bằng máy quét OBD-II chuyên sâu',
                'category' => 'electrical',
                'severity' => 'high',
                'keywords' => 'đèn check engine, nổi đèn cá vàng, đèn ABS sáng, đèn túi khí, báo lỗi taplo, quét lỗi',
                'notes' => 'Đọc mã lỗi chính xác giúp xác định đúng linh kiện hỏng, tránh thay thế lan man',
                'status' => 'active',
                'services' => ['Chẩn đoán toàn diện hệ thống điện'],
            ],
            [
                'symptom' => 'Xe đề yếu, tiếng đề kéo dài hoặc không khởi động được, đèn taplo nhấp nháy mờ',
                'possible_cause' => 'Bình ắc quy bị yếu điện, sụt dòng khởi động CCA hoặc đầu cọc bình bị oxy hóa tiếp xúc kém',
                'recommended_service' => 'Kiểm tra đo nội trở bình ắc quy và thay thế ắc quy mới nếu không đạt chuẩn',
                'category' => 'electrical',
                'severity' => 'high',
                'keywords' => 'không đề được, đề yếu, hết bình, ắc quy yếu, đèn taplo mờ, sụt điện',
                'notes' => 'Tuổi thọ trung bình của ắc quy ô tô khoảng 2 - 3 năm tùy điều kiện vận hành',
                'status' => 'active',
                'services' => ['Kiểm tra đo nội trở bình & thay thế ắc quy'],
            ],
            [
                'symptom' => 'Đèn báo hình bình ắc quy sáng khi xe đang chạy, các thiết bị điện chập chờn',
                'possible_cause' => 'Máy phát điện không sạc đủ dòng do mòn chổi than, hỏng tiết chế hoặc đứt dây curoa',
                'recommended_service' => 'Bảo dưỡng máy phát điện, thay chổi than và kiểm tra lại bình ắc quy',
                'category' => 'electrical',
                'severity' => 'high',
                'keywords' => 'đèn báo ắc quy sáng, máy phát không sạc, sụt áp khi đang chạy, chổi than máy phát, củ đề',
                'notes' => 'Nếu máy phát không sạc, xe sẽ tắt máy hoàn toàn khi bình ắc quy cạn điện',
                'status' => 'active',
                'services' => ['Bảo dưỡng & thay chổi than máy phát / củ đề', 'Kiểm tra đo nội trở bình & thay thế ắc quy'],
            ],
            [
                'symptom' => 'Xe chuyển số bị giật cục, trễ số hoặc có tiếng ù khi tăng tốc',
                'possible_cause' => 'Dầu hộp số quá bẩn/thiếu hoặc hệ thống điều khiển van điện từ hộp số có lỗi cảm biến',
                'recommended_service' => 'Chẩn đoán lỗi hộp số bằng máy quét chuyên dụng và kiểm tra tình trạng dầu truyền động',
                'category' => 'transmission',
                'severity' => 'high',
                'keywords' => 'giật số, trễ số, hộp số tự động, chuyển số không mượt, lỗi hộp số',
                'notes' => 'Nên kiểm tra sớm để tránh mài mòn lá côn và hư hỏng bộ van thủy lực hộp số',
                'status' => 'active',
                'services' => ['Chẩn đoán toàn diện hệ thống điện'],
            ],
            [
                'symptom' => 'Xe rung mạnh khi về số D hoặc R lúc đạp phanh dừng tại chỗ',
                'possible_cause' => 'Cao su chân máy và chân hộp số bị xẹp, rách không còn khả năng triệt tiêu dao động truyền động',
                'recommended_service' => 'Kiểm tra hệ thống treo máy và ép thay thế cao su chân máy, chân hộp số',
                'category' => 'transmission',
                'severity' => 'medium',
                'keywords' => 'rung khi vào số D, rung khi vào số R, cao su chân số, cao su chân máy',
                'notes' => 'Thay cao su chân máy chính hãng giúp khoang lái êm ái như mới',
                'status' => 'active',
                'services' => ['Ép thay thế cao su càng A & cao su chân máy'],
            ],
            [
                'symptom' => 'Khoang máy bám nhiều dầu mỡ, bụi đất dày đặc và có dấu hiệu chuột bọ làm tổ',
                'possible_cause' => 'Khoang động cơ lâu ngày không vệ sinh dễ gây oxi hóa giắc điện, hư hại dây dẫn do chuột cắn',
                'recommended_service' => 'Vệ sinh khoang máy chuyên sâu bằng hơi nước nóng an toàn cho hệ thống điện',
                'category' => 'engine',
                'severity' => 'low',
                'keywords' => 'khoang máy bẩn, chuột vào khoang máy, rỉ dầu bụi bẩn, rửa khoang máy, hơi nước nóng',
                'notes' => 'Không nên dùng vòi nước áp lực cao xịt trực tiếp vào hộp ECU và giắc điện',
                'status' => 'active',
                'services' => ['Vệ sinh khoang máy chuyên sâu bằng hơi nước nóng'],
            ],
            [
                'symptom' => 'Nội thất xe có mùi khói thuốc, mùi thức ăn, mùi thú cưng hoặc ẩm mốc khó khử',
                'possible_cause' => 'Vi khuẩn và phân tử gây mùi bám sâu vào ghế da, nỉ, trần xe và hệ thống lưu thông khí',
                'recommended_service' => 'Khử mùi & diệt khuẩn ozone nội thất ô tô kết hợp kiểm tra lọc gió điều hòa',
                'category' => 'air_conditioning',
                'severity' => 'low',
                'keywords' => 'khử mùi nội thất, mùi thuốc lá, mùi đồ ăn, diệt khuẩn ozone, xe bị hôi',
                'notes' => 'Khí ozone giúp diệt khuẩn và khử mùi tận gốc trong các khe kẽ nội thất',
                'status' => 'active',
                'services' => ['Khử mùi & diệt khuẩn ozone nội thất ô tô', 'Thay lọc gió điều hòa kháng khuẩn PM2.5'],
            ],
            [
                'symptom' => 'Bề mặt sơn xe bị xước xoáy mạng nhện, ố nước mưa và xỉn màu mất độ bóng',
                'possible_cause' => 'Tác động của tia UV, bụi bẩn, rửa xe sai cách làm trầy xước lớp sơn bóng bên ngoài',
                'recommended_service' => 'Đánh bóng hiệu chỉnh sơn 3 bước & Phủ Ceramic bảo vệ bề mặt sơn',
                'category' => 'suspension',
                'severity' => 'low',
                'keywords' => 'xước dăm, xước xoáy, sơn xỉn màu, ố nước, đánh bóng xe, phủ ceramic',
                'notes' => 'Phủ Ceramic giúp tạo hiệu ứng lá sen chống bám nước và giữ độ bóng sâu lâu dài',
                'status' => 'active',
                'services' => ['Đánh bóng hiệu chỉnh sơn 3 bước & Phủ Ceramic'],
            ],
        ];
    }
}
