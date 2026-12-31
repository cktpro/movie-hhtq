<?php

namespace Movie\ThemeHhtq\Controllers;

use Backpack\Settings\app\Models\Setting;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Movie\Core\Models\Actor;
use Movie\Core\Models\Catalog;
use Movie\Core\Models\Category;
use Movie\Core\Models\Director;
use Movie\Core\Models\Episode;
use Movie\Core\Models\Movie;
use Movie\Core\Models\Region;
use Movie\Core\Models\Tag;

use Illuminate\Support\Facades\Cache;

class ThemeHhtqController
{
    public function index(Request $request)
    {
        if ($request['search'] || $request['filter']) {
            $data = Movie::when(!empty($request['filter']['category']), function ($movie) {
                $movie->whereHas('categories', function ($categories) {
                    $categories->where('id', request('filter')['category']);
                });
            })->when(!empty($request['filter']['region']), function ($movie) {
                $movie->whereHas('regions', function ($regions) {
                    $regions->where('id', request('filter')['region']);
                });
            })->when(!empty($request['filter']['year']), function ($movie) {
                $movie->where('publish_year', request('filter')['year']);
            })->when(!empty($request['filter']['type']), function ($movie) {
                $movie->where('type', request('filter')['type']);
            })->when(!empty($request['search']), function ($query) {
                $query->where(function ($query) {
                    $query->where('name', 'like', '%' . request('search') . '%')
                        ->orWhere('origin_name', 'like', '%' . request('search')  . '%');
                })->orderBy('name', 'desc');
            })->when(!empty($request['filter']['sort']), function ($movie) {
                if (request('filter')['sort'] == 'create') {
                    return $movie->orderBy('created_at', 'desc');
                }
                if (request('filter')['sort'] == 'update') {
                    return $movie->orderBy('updated_at', 'desc');
                }
                if (request('filter')['sort'] == 'year') {
                    return $movie->orderBy('publish_year', 'desc');
                }
                if (request('filter')['sort'] == 'view') {
                    return $movie->orderBy('view_total', 'desc');
                }
            })->paginate(get_theme_option('per_page_limit'));

            return view('themes::themehhtq.catalog', [
                'data' => $data,
                'search' => $request['search'],
                'section_name' => "Tìm kiếm phim: $request->search"
            ]);
        }
        // khung "Phim mới cập nhật" có phân trang, dùng chung số phim mỗi trang với trang lọc và thể loại
        $perPage = (int) get_theme_option('per_page_limit') ?: 10;
        $page = LengthAwarePaginator::resolveCurrentPage();
        // chỉ cache phim và tổng số, không cache paginator để link không dính tên miền của lần tạo cache
        [$movies, $total] = Cache::remember("site.movies.updated.$perPage.$page", Setting::get('site_cache_ttl', 5 * 60), function () use ($page, $perPage) {
            return [Movie::orderBy('updated_at', 'desc')->forPage($page, $perPage)->get(), Movie::count()];
        });

        if ($page > 1 && $movies->isEmpty()) abort(404);

        return view('themes::themehhtq.index', [
            'title' => Setting::get('site_homepage_title'),
            'latestMovies' => new LengthAwarePaginator($movies, $total, $perPage, $page, ['path' => url('/')]),
        ]);
    }

    public function getMovieOverview(Request $request)
    {
        /** @var Movie */
        $movie = static::cachedFind(Movie::class, $request->movie ?: $request->id);

        if (is_null($movie)) abort(404);

        $movie->generateSeoTags();

        $movie->increment('view_total', 1);
        $movie->increment('view_day', 1);
        $movie->increment('view_week', 1);
        $movie->increment('view_month', 1);

        $tops_cache_key = 'site.movies.tops.' . $movie->type;
        $tops = Cache::get($tops_cache_key);
        if(is_null($tops)) {
            $tops = Movie::where('type', $movie->type)
            ->orderBy('view_week', 'desc')
            ->limit(8)
            ->get();
            Cache::put($tops_cache_key, $tops, setting('site_cache_ttl', 5 * 60));
        }

        $movie_related_cache_key = 'movie_related:' . $movie->id;
        $movie_related = Cache::get($movie_related_cache_key);
        if(is_null($movie_related)) {
            $movie_related = $movie->categories[0]->movies()->inRandomOrder()->limit(get_theme_option('movie_related_limit', 10))->get();
            Cache::put($movie_related_cache_key, $movie_related, setting('site_cache_ttl', 5 * 60));
        }

        return view('themes::themehhtq.single', [
            'currentMovie' => $movie,
            'title' => $movie->getTitle(),
            'movie_related' => $movie_related,
            'tops' => $tops
        ]);
    }

    public function getEpisode(Request $request)
    {
        $movie = static::cachedFind(Movie::class, $request->movie ?: $request->movie_id);

        if (is_null($movie)) abort(404);

        $movie->load('episodes');

        /** @var Episode */
        $episode_id = $request->id;
        $episode = $movie->episodes->when($episode_id, function ($collection, $episode_id) {
            return $collection->where('id', $episode_id);
        })->firstWhere('slug', $request->episode);

        if (is_null($episode)) abort(404);

        $episode->generateSeoTags();

        $tops_cache_key = 'site.movies.tops.' . $movie->type;
        $tops = Cache::get($tops_cache_key);
        if(is_null($tops)) {
            $tops = Movie::where('type', $movie->type)
            ->orderBy('view_week', 'desc')
            ->limit(8)
            ->get();
            Cache::put($tops_cache_key, $tops, setting('site_cache_ttl', 5 * 60));
        }

        $movie->increment('view_total', 1);
        $movie->increment('view_day', 1);
        $movie->increment('view_week', 1);
        $movie->increment('view_month', 1);

        $movie_related_cache_key = 'movie_related:' . $movie->id;
        $movie_related = Cache::get($movie_related_cache_key);
        if(is_null($movie_related)) {
            $movie_related = $movie->categories[0]->movies()->inRandomOrder()->limit(get_theme_option('movie_related_limit', 10))->get();
            Cache::put($movie_related_cache_key, $movie_related, setting('site_cache_ttl', 5 * 60));
        }

        return view('themes::themehhtq.episode', [
            'currentMovie' => $movie,
            'movie_related' => $movie_related,
            'episode' => $episode,
            'title' => $episode->getTitle(),
            'tops' => $tops
        ]);
    }

    public function getMovieOfCategory(Request $request)
    {
        /** @var Category */
        $category = static::cachedFind(Category::class, $request->category ?: $request->id);

        if (is_null($category)) abort(404);

        $category->generateSeoTags();

        $movies = $category->movies()->orderBy('created_at', 'desc')->paginate(get_theme_option('per_page_limit'));

        return view('themes::themehhtq.catalog', [
            'data' => $movies,
            'category' => $category,
            'title' => $category->seo_title ?: $category->getTitle(),
            'section_name' => "Phim thể loại $category->name"
        ]);
    }

    public function getMovieOfRegion(Request $request)
    {
        /** @var Region */
        $region = static::cachedFind(Region::class, $request->region ?: $request->id);

        if (is_null($region)) abort(404);

        $region->generateSeoTags();

        $movies = $region->movies()->orderBy('created_at', 'desc')->paginate(get_theme_option('per_page_limit'));

        return view('themes::themehhtq.catalog', [
            'data' => $movies,
            'region' => $region,
            'title' => $region->seo_title ?: $region->getTitle(),
            'section_name' => "Phim quốc gia $region->name"
        ]);
    }

    public function getMovieOfActor(Request $request)
    {
        /** @var Actor */
        $actor = static::cachedFind(Actor::class, $request->actor ?: $request->id);

        if (is_null($actor)) abort(404);

        $actor->generateSeoTags();

        $movies = $actor->movies()->orderBy('created_at', 'desc')->paginate(get_theme_option('per_page_limit'));

        return view('themes::themehhtq.catalog', [
            'data' => $movies,
            'person' => $actor,
            'title' => $actor->getTitle(),
            'section_name' => "Diễn viên $actor->name"
        ]);
    }

    public function getMovieOfDirector(Request $request)
    {
        /** @var Director */
        $director = static::cachedFind(Director::class, $request->director ?: $request->id);

        if (is_null($director)) abort(404);

        $director->generateSeoTags();

        $movies = $director->movies()->orderBy('created_at', 'desc')->paginate(get_theme_option('per_page_limit'));

        return view('themes::themehhtq.catalog', [
            'data' => $movies,
            'person' => $director,
            'title' => $director->getTitle(),
            'section_name' => "Đạo diễn $director->name"
        ]);
    }

    public function getMovieOfTag(Request $request)
    {
        /** @var Tag */
        $tag = static::cachedFind(Tag::class, $request->tag ?: $request->id);

        if (is_null($tag)) abort(404);

        $tag->generateSeoTags();

        $movies = $tag->movies()->orderBy('created_at', 'desc')->paginate(get_theme_option('per_page_limit'));
        return view('themes::themehhtq.catalog', [
            'data' => $movies,
            'tag' => $tag,
            'title' => $tag->getTitle(),
            'section_name' => "Tags: $tag->name"
        ]);
    }

    public function getMovieOfType(Request $request)
    {
        /** @var Catalog */
        $catalog = static::cachedFind(Catalog::class, $request->type ?: $request->id);

        if (is_null($catalog)) abort(404);

        $catalog->generateSeoTags();

        $cache_key = 'catalog:' . $catalog->id . ':page:' . ($request['page'] ?: 1);
        $movies = Cache::get($cache_key);
        if(is_null($movies)) {
            $value = explode('|', trim($catalog->value));
            [$relation_config, $field, $val, $sortKey, $alg] = array_merge($value, ['', 'is_copyright', 0, 'created_at', 'desc']);
            $relation_config = explode(',', $relation_config);

            [$relation_table, $relation_field, $relation_val] = array_merge($relation_config, ['', '', '']);
            try {
                $movies = \Movie\Core\Models\Movie::when($relation_table, function ($query) use ($relation_table, $relation_field, $relation_val, $field, $val) {
                    $query->whereHas($relation_table, function ($rel) use ($relation_field, $relation_val, $field, $val) {
                        $rel->where($relation_field, $relation_val)->where(array_combine(explode(",", $field), explode(",", $val)));
                    });
                })->when(!$relation_table, function ($query) use ($field, $val) {
                    $query->where(array_combine(explode(",", $field), explode(",", $val)));
                })
                ->orderBy($sortKey, $alg)
                ->paginate($catalog->paginate);

                Cache::put($cache_key, $movies, setting('site_cache_ttl', 5 * 60));
            } catch (\Exception $e) {}
        }

        return view('themes::themehhtq.catalog', [
            'data' => $movies,
            'section_name' => "Danh sách $catalog->name"
        ]);
    }

    public function reportEpisode(Request $request, $movie, $slug, $id)
    {
        $movie = static::cachedFind(Movie::class, $movie);

        if (is_null($movie)) abort(404);

        $episode = $movie->load('episodes')->episodes->when($id, function ($collection, $id) {
            return $collection->where('id', $id);
        })->firstWhere('slug', $slug);

        if (is_null($episode)) abort(404);

        $episode->update([
            'report_message' => request('message', ''),
            'has_report' => true
        ]);

        return response([], 204);
    }

    public function rateMovie(Request $request, $movie)
    {

        $movie = static::cachedFind(Movie::class, $movie);

        if (is_null($movie)) abort(404);

        $movie->refresh()->increment('rating_count', 1, [
            'rating_star' => $movie->rating_star +  ((int) request('rating') - $movie->rating_star) / ($movie->rating_count + 1)
        ]);

        return response([], 204);
    }

    /**
     * Thay cho Model::fromCache()->find($id) của package hacoidev/laravel-caching-model
     * (đã gỡ bỏ khi nâng lên Laravel 12).
     */
    protected static function cachedFind(string $modelClass, $id)
    {
        if (empty($id)) {
            return null;
        }

        // Các route (movie, category, region, actor, director, tag, catalog) truyền
        // vào đây giá trị SLUG lấy từ URL, không phải khóa chính `id`. Model::find($id)
        // tra theo khóa chính sẽ sai (MySQL ép kiểu chuỗi "1st-kiss" thành số 1) — phải
        // tra theo cột do chính model khai báo qua primaryCacheKey(), đúng như cách
        // hacoidev/laravel-caching-model đã làm trước khi bị gỡ bỏ.
        $key = method_exists($modelClass, 'primaryCacheKey') ? $modelClass::primaryCacheKey() : 'id';

        return Cache::remember(
            'hhtq_find:' . $modelClass . ':' . $key . ':' . $id,
            setting('site_cache_ttl', 5 * 60),
            fn () => $modelClass::where($key, $id)->first()
        );
    }
}
