<?php

namespace Movie\ThemeHhtq\Support;

/**
 * Bản tiếng Anh cho những chữ lấy từ database (menu, thể loại, quốc gia, số tập...).
 * Giao diện in sẵn cả hai thứ tiếng trong thuộc tính data-en, trình duyệt tự đổi,
 * nên cache trang của nginx vẫn dùng được cho mọi khách.
 */
class En
{
    private const TERMS = [
        // menu, danh mục, khung trang chủ
        'trang chủ' => 'Home', 'thể loại' => 'Genres', 'quốc gia' => 'Countries',
        'phim lẻ' => 'Movies', 'phim bộ' => 'TV Series', 'phim mới' => 'New releases',
        'phim thịnh hành' => 'Trending', 'phim đề cử' => 'Recommended', 'phim hot' => 'Hot',
        // thể loại
        'hoạt hình' => 'Animation', 'hài' => 'Comedy', 'hài hước' => 'Comedy', 'phim hài' => 'Comedy',
        'viễn tưởng' => 'Sci-Fi', 'khoa học viễn tưởng' => 'Science Fiction', 'giả tưởng' => 'Fantasy',
        'võ thuật' => 'Martial Arts', 'hành động' => 'Action', 'phiêu lưu' => 'Adventure', 'khoa học' => 'Science',
        'chính kịch' => 'Drama', 'gia đình' => 'Family', 'hình sự' => 'Crime', 'tình cảm' => 'Romance',
        'lãng mạn' => 'Romance', 'chiến tranh' => 'War', 'tài liệu' => 'Documentary', 'cổ trang' => 'Historical',
        'lịch sử' => 'History', 'bí ẩn' => 'Mystery', 'kinh dị' => 'Horror', 'tâm lý' => 'Psychological',
        'tv shows' => 'TV Shows', 'thể thao' => 'Sports', 'học đường' => 'School', 'âm nhạc' => 'Music',
        'phim 18+' => '18+', 'kinh điển' => 'Classic', 'thần thoại' => 'Mythology', 'gây cấn' => 'Thriller',
        // quốc gia
        'trung quốc' => 'China', 'nhật bản' => 'Japan', 'hàn quốc' => 'South Korea', 'âu mỹ' => 'US & Europe',
        'mỹ' => 'United States', 'anh' => 'United Kingdom', 'pháp' => 'France', 'đức' => 'Germany',
        'đài loan' => 'Taiwan', 'hồng kông' => 'Hong Kong', 'thái lan' => 'Thailand', 'việt nam' => 'Vietnam',
        'ấn độ' => 'India', 'nga' => 'Russia', 'úc' => 'Australia', 'tây ban nha' => 'Spain', 'ý' => 'Italy',
        'hà lan' => 'Netherlands', 'bỉ' => 'Belgium', 'ba lan' => 'Poland', 'thụy điển' => 'Sweden',
        'thụy sĩ' => 'Switzerland', 'đan mạch' => 'Denmark', 'na uy' => 'Norway', 'phần lan' => 'Finland',
        'bồ đào nha' => 'Portugal', 'hy lạp' => 'Greece', 'thổ nhĩ kỳ' => 'Turkey', 'ả rập xê út' => 'Saudi Arabia',
        'nam phi' => 'South Africa', 'châu phi' => 'Africa', 'ca-na-đa' => 'Canada', 'séc' => 'Czechia',
        'síp' => 'Cyprus', 'quốc gia khác' => 'Other countries',
    ];

    public static function term(?string $vi): string
    {
        return self::TERMS[mb_strtolower(trim((string) $vi))] ?? (string) $vi;
    }

    /** Tên phim ở bản tiếng Anh: dùng tên gốc nếu có. */
    public static function title($movie): string
    {
        return (string) ($movie->origin_name ?: $movie->name);
    }

    /** "Tập 19", "Hoàn tất (13/13)", "25 phút/tập"... */
    public static function status(?string $vi): string
    {
        return preg_replace(
            ['/^\s*tập\s+/iu', '/hoàn tất/iu', '/đang cập nhật/iu', '/phút\s*\/\s*tập/iu', '/phút/iu', '/\btập\b/iu'],
            ['Ep ', 'Completed', 'Updating', 'min/ep', 'min', 'eps'],
            (string) $vi
        );
    }

    /** Phụ đề / lồng tiếng, cũng dùng cho tên máy chủ phát. */
    public static function language(?string $vi): string
    {
        return preg_replace(
            ['/lồng tiếng/iu', '/thuyết minh/iu'],
            ['Dubbed', 'Voice-over'],
            (string) $vi
        );
    }

    /** Tiêu đề trang danh sách do controller ghép. */
    public static function section(?string $vi): string
    {
        $patterns = [
            '/^Phim thể loại (.+)$/u' => fn ($m) => self::term($m[1]) . ' movies',
            '/^Phim quốc gia (.+)$/u' => fn ($m) => 'Movies from ' . self::term($m[1]),
            '/^Danh sách (.+)$/u' => fn ($m) => self::term($m[1]),
            '/^Diễn viên (.+)$/u' => fn ($m) => 'Actor: ' . $m[1],
            '/^Đạo diễn (.+)$/u' => fn ($m) => 'Director: ' . $m[1],
            '/^Tìm kiếm phim: (.*)$/u' => fn ($m) => 'Search results: ' . $m[1],
        ];

        return preg_replace_callback_array($patterns, (string) $vi);
    }
}
