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

        if ($moi !== $duong) {
            return new RedirectResponse($moi.$truyVan, 301);
        }

        return $next($request);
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
