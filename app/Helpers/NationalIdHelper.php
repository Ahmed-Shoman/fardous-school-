<?php

namespace App\Helpers;

class NationalIdHelper
{
    // خريطة المحافظات (ممكن تضيف/تعدل أكواد حسب الحاجة)
    protected static array $governorates = [
        1  => 'القاهرة',
        2  => 'الإسكندرية',
        3  => 'بورسعيد',
        4  => 'السويس',
        11 => 'دمياط',
        12 => 'الدقهلية',
        13 => 'الشرقية',
        14 => 'القليوبية',
        15 => 'كفر الشيخ',
        16 => 'الغربية',
        17 => 'المنوفية',
        18 => 'البحيرة',
        19 => 'الإسماعيلية',
        21 => 'الجيزة',
        22 => 'بني سويف',
        23 => 'الفيوم',
        24 => 'المنيا',
        25 => 'أسيوط',
        26 => 'سوهاج',
        27 => 'قنا',
        28 => 'أسوان',
        29 => 'الأقصر',
        // أضف باقي الأكواد لو محتاج
    ];

    /**
     * يحلل الرقم القومي (14 رقم) ويرجع مصفوفة أو null لو الرقم غير صالح
     *
     * @param string $nationalId
     * @return array|null ['birthdate' => 'YYYY-MM-DD', 'governorate' => '', 'gender' => 'ذكر|أنثى']
     */
    public static function parse(string $nationalId): ?array
    {
        $nationalId = preg_replace('/\D/', '', $nationalId); // نشيل أي أحرف

        if (strlen($nationalId) !== 14) {
            return null;
        }

        // رقم القرن (المكان 0)
        $centuryDigit = (int) $nationalId[0];
        $yy = substr($nationalId, 1, 2);
        $mm = substr($nationalId, 3, 2);
        $dd = substr($nationalId, 5, 2);

        $year = ($centuryDigit === 2) ? ('19' . $yy) : ('20' . $yy);

        // تحقق من صلاحية التاريخ
        if (!checkdate((int)$mm, (int)$dd, (int)$year)) {
            return null;
        }

        $birthdate = sprintf('%04d-%02d-%02d', (int)$year, (int)$mm, (int)$dd);

        // كود المحافظة: موضع 7-8 (indexes 7 and 8)
        $govCode = (int) substr($nationalId, 7, 2);
        $governorate = self::$governorates[$govCode] ?? 'غير معروف';

        // خانة النوع: نستخدم الرقم في الموقع 12 (index 12) — إذا فردي => ذكر، زوجي => أنثى
        $genderDigit = (int) $nationalId[12];
        $gender = ($genderDigit % 2 === 1) ? 'ذكر' : 'أنثى';

        return [
            'birthdate'    => $birthdate,
            'governorate'  => $governorate,
            'gender'       => $gender,
        ];
    }
}