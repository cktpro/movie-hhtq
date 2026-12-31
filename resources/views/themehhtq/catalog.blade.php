@extends('themes::themehhtq.layout')

@php
    $years = Cache::remember('all_years', \Backpack\Settings\app\Models\Setting::get('site_cache_ttl', 5 * 60), function () {
        return \Movie\Core\Models\Movie::select('publish_year')
            ->distinct()
            ->pluck('publish_year')
            ->sortDesc();
    });
@endphp

@section('content')
    @php
        $filter = (array) request('filter');
        $cacheTtl = \Backpack\Settings\app\Models\Setting::get('site_cache_ttl', 5 * 60);
        $categories = Cache::remember('all_categories', $cacheTtl, fn() => \Movie\Core\Models\Category::all());
        $regions = Cache::remember('all_regions', $cacheTtl, fn() => \Movie\Core\Models\Region::all());
        $selected = [
            'category' => $filter['category'] ?? (isset($category) ? $category->id : ''),
            'region' => $filter['region'] ?? (isset($region) ? $region->id : ''),
            'year' => $filter['year'] ?? '',
            'sort' => $filter['sort'] ?? '',
            'type' => $filter['type'] ?? '',
        ];
        $filterEn = [
            'Tất cả thể loại' => 'All genres', 'Tất cả quốc gia' => 'All countries', 'Tất cả năm' => 'All years',
            'Mọi định dạng' => 'All formats', 'Sắp xếp' => 'Sort by', 'Thời gian cập nhật' => 'Recently updated',
            'Thời gian đăng' => 'Recently added', 'Năm sản xuất' => 'Release year', 'Lượt xem' => 'Most viewed',
        ];
        $en = fn ($label) => $filterEn[$label] ?? \Movie\ThemeHhtq\Support\En::term((string) $label);
        $selects = [
            'category' => ['Tất cả thể loại', $categories->pluck('name', 'id')],
            'region' => ['Tất cả quốc gia', $regions->pluck('name', 'id')],
            'year' => ['Tất cả năm', $years->filter()->mapWithKeys(fn($year) => [$year => $year])],
            'type' => ['Mọi định dạng', ['series' => 'Phim bộ', 'single' => 'Phim lẻ']],
            'sort' => ['Sắp xếp', ['update' => 'Thời gian cập nhật', 'create' => 'Thời gian đăng', 'year' => 'Năm sản xuất', 'view' => 'Lượt xem']],
        ];
    @endphp

    <div class="nf-wrap nf-catalog">
        @php $filtered = request('filter') && !request('search'); @endphp
        <h1 class="nf-catalog__title" data-en="{{ $filtered ? 'Filtered results' : \Movie\ThemeHhtq\Support\En::section($section_name) }}">{{ $filtered ? 'Kết quả lọc phim' : $section_name }}</h1>

        <form id="form-search" class="nf-filter" method="GET" action="/">
            @foreach ($selects as $key => [$placeholder, $options])
                <select class="nf-filter__select {{ $selected[$key] != '' ? 'is-active' : '' }}" name="filter[{{ $key }}]" aria-label="{{ $placeholder }}">
                    <option value="" data-en="{{ $en($placeholder) }}">{{ $placeholder }}</option>
                    @foreach ($options as $value => $label)
                        <option value="{{ $value }}" @if ($selected[$key] == $value) selected @endif data-en="{{ $en($label) }}">{{ $label }}</option>
                    @endforeach
                </select>
            @endforeach
            <button class="nf-filter__submit" type="submit"><i class="fa fa-filter"></i> <span data-en="Filter">Lọc phim</span></button>
        </form>

        @if (count($data))
            <ul class="myui-vodlist nf-grid">
                @foreach ($data as $movie)
                    <li>
                        @include('themes::themehhtq.inc.movie_card')
                    </li>
                @endforeach
            </ul>
        @else
            <p class="nf-catalog__empty" data-en="No movies found here">Không tìm thấy phim trong mục này</p>
        @endif

        {{ $data->appends(request()->all())->links('themes::themehhtq.inc.pagination') }}
    </div>
@endsection
