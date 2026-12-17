<?php

namespace App\Http\Middleware;

use Closure;
use Symfony\Component\HttpFoundation\RedirectResponse;

/**
 * Gộp các biến thể URL cùng trỏ một trang về đúng một địa chỉ.
 *
 * Hai trường hợp đang tồn tại trên production:
 *   /index.php  -> 200, lại còn tự khai canonical về chính nó. Đây là bản sao
 *                  của trang chủ, chia đôi tín hiệu của trang quan trọng nhất.
 *   /blog/      -> 200 song song với /blog. Canonical thì đang trỏ đúng nên
 *                  thiệt hại nhẹ, nhưng vẫn tốn lượt crawl.
 *
 * public/.htaccess đã có rule bỏ dấu / cuối từ trước, nhưng server chạy nginx
 * nên không ai đọc file đó. Xử lý ở middleware thì chạy bất kể web server nào.
 *
 * Trả về Location dạng đường dẫn tương đối — hợp lệ theo RFC 7231 — thay vì URL
 * tuyệt đối, vì TrustProxies::$proxies đang để null. Dựng URL tuyệt đối trong
 * tình huống đó có nguy cơ sinh ra http:// khi site nằm sau Cloudflare.
 */
class CanonicalUrl
{
    public function handle($request, Closure $next)
    {
        /* Chỉ đụng vào request đọc. Chuyển hướng 301 một POST sẽ làm trình duyệt
           gửi lại thành GET và mất toàn bộ dữ liệu form đặt lịch. */
        if (! $request->isMethodSafe()) {
            return $next($request);
        }

        $uri = $request->getRequestUri();
        $cat = strpos($uri, '?');

        $duong = $cat === false ? $uri : substr($uri, 0, $cat);
        $truyVan = $cat === false ? '' : substr($uri, $cat);

        $moi = $this->chuanHoa($duong);

        /*
         | Ép về host không có www.
         |
         | Trước đây www.crimsontattoo.com trả thẳng 200 chứ không chuyển
         | hướng, và tệ hơn là thẻ canonical tự trỏ về chính bản www — vì
         | route() dựng URL theo host của request. Kết quả: Google thấy hai
         | bản sao hoàn chỉnh của TOÀN BỘ website, mỗi bản tự khai mình là
         | bản chuẩn. Chặn ở đây thì bản www không bao giờ render, nên lỗi
         | canonical cũng hết theo.
         |
         | Đổi host thì Location bắt buộc phải là URL tuyệt đối — khác với
         | các nhánh còn lại dùng đường dẫn tương đối.
         */
        $host = $request->getHost();

        if (stripos($host, 'www.') === 0) {
            return new RedirectResponse(
                $this->giaoThuc($request).'://'.substr($host, 4).$moi.$truyVan,
                301
            );
        }

        if ($moi !== $duong) {
            return new RedirectResponse($moi.$truyVan, 301);
        }

        return $next($request);
    }

    /**
     * Giao thức thật của request.
     *
     * TrustProxies::$proxies đang để null nên getScheme() có thể trả "http"
     * dù khách vào bằng https qua Cloudflare. Đọc X-Forwarded-Proto trước để
     * khỏi đẻ thêm một chặng chuyển hướng http -> https.
     *
     * @return string
     */
    protected function giaoThuc($request)
    {
        $proto = $request->header('X-Forwarded-Proto');

        if ($proto) {
            // Có thể là danh sách "https,http" khi qua nhiều lớp proxy
            $proto = trim(explode(',', $proto)[0]);

            if (in_array($proto, ['http', 'https'], true)) {
                return $proto;
            }
        }

        return $request->getScheme();
    }

    /**
     * @param  string  $duong  Phần đường dẫn, đã tách khỏi query string
     * @return string
     */
    protected function chuanHoa($duong)
    {
        // /index.php và /thu-muc/index.php -> bỏ phần index.php
        $duong = preg_replace('#/index\.php$#i', '/', $duong);

        // Dấu / ở cuối: bỏ hết, trừ chính trang gốc
        if ($duong !== '/') {
            $duong = rtrim($duong, '/');
        }

        return $duong === '' ? '/' : $duong;
    }
}
