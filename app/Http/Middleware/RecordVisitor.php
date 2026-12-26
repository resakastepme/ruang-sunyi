<?php

namespace App\Http\Middleware;

use App\Models\Visitor;
use App\Services\IpLocationService;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Catat setiap kunjungan ke halaman depan: IP, halaman, perkiraan lokasi, dan waktunya.
 */
class RecordVisitor
{
    /** Bot, pratinjau link, dan skrip bukan pengunjung. */
    private const BOTS = '~bot|crawl|spider|slurp|facebookexternalhit|whatsapp|headless|curl|wget|python~i';

    public function __construct(private readonly IpLocationService $locations)
    {
    }

    public function handle(Request $request, Closure $next): Response
    {
        $agent = (string) $request->userAgent();

        if ($agent !== '' && ! preg_match(self::BOTS, $agent)) {
            $ip   = $request->ip();
            $page = '/' . ltrim($request->path(), '/');

            // Dijalankan setelah halaman terkirim: pengunjung tidak ikut menunggu pencarian
            // lokasi, dan kegagalan mencatat tidak membuat halamannya error.
            defer(fn () => Visitor::create([
                'ip'       => $ip,
                'page'     => $page,
                'location' => $this->locations->locate($ip),
            ]));
        }

        return $next($request);
    }
}
