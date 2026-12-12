<?php

namespace App\Http\Controllers;

use App\Services\BookingService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

/**
 * Minimal, stateless, READ-ONLY MCP server (Streamable HTTP, JSON responses).
 * It exposes public business information only. It cannot create, change or
 * cancel bookings and never returns customer data.
 */
class McpController extends Controller
{
    private const PROTOCOL = '2025-06-18';

    public function __construct(private BookingService $bookings) {}

    public static function serverName(): string
    {
        $host = parse_url((string) config('app.url'), PHP_URL_HOST) ?: 'localhost';

        return implode('.', array_reverse(explode('.', preg_replace('/^www\./', '', $host)))) . '/handyman';
    }

    public function card(): JsonResponse
    {
        return response()->json([
            'name' => self::serverName(),
            'version' => config('seo.mcp_version', '1.0.0'),
            'serverInfo' => [
                'name' => self::serverName(),
                'title' => config('business.name'),
                'version' => config('seo.mcp_version', '1.0.0'),
            ],
            'description' => 'Read-only information about ' . config('business.name') . ': services, service area and open arrival windows. Booking is completed by a person on the website.',
            'protocolVersion' => self::PROTOCOL,
            'endpoint' => route('mcp'),
            'transport' => ['type' => 'streamable-http', 'endpoint' => route('mcp')],
            'capabilities' => ['tools' => ['listChanged' => false]],
            'authentication' => ['required' => false],
            'documentationUrl' => url('/llms.txt'),
            'tools' => array_map(fn ($t) => ['name' => $t['name'], 'description' => $t['description']], $this->tools()),
        ], 200, ['Access-Control-Allow-Origin' => '*', 'Cache-Control' => 'public, max-age=3600']);
    }

    public function handle(Request $request)
    {
        $msg = json_decode($request->getContent(), true);
        if (! is_array($msg) || ($msg['jsonrpc'] ?? null) !== '2.0' || isset($msg[0])) {
            return $this->error(null, -32600, 'Invalid request');
        }

        $id = $msg['id'] ?? null;
        $method = (string) ($msg['method'] ?? '');

        // Notifications carry no id and get no body.
        if (! array_key_exists('id', $msg)) {
            return new Response('', 202);
        }

        return match ($method) {
            'initialize' => $this->result($id, [
                'protocolVersion' => self::PROTOCOL,
                'capabilities' => ['tools' => ['listChanged' => false]],
                'serverInfo' => ['name' => self::serverName(), 'title' => config('business.name'), 'version' => config('seo.mcp_version', '1.0.0')],
            ]),
            'ping' => $this->result($id, new \stdClass()),
            'tools/list' => $this->result($id, ['tools' => array_map(
                fn ($t) => array_diff_key($t, ['run' => 1]), $this->tools()
            )]),
            'tools/call' => $this->call($id, (array) ($msg['params'] ?? [])),
            default => $this->error($id, -32601, 'Method not found'),
        };
    }

    private function call($id, array $params): JsonResponse
    {
        foreach ($this->tools() as $tool) {
            if ($tool['name'] === ($params['name'] ?? null)) {
                try {
                    $out = $tool['run']((array) ($params['arguments'] ?? []));
                } catch (\InvalidArgumentException $e) {
                    return $this->result($id, ['isError' => true, 'content' => [['type' => 'text', 'text' => $e->getMessage()]]]);
                }

                return $this->result($id, ['content' => [['type' => 'text', 'text' => json_encode($out, JSON_UNESCAPED_SLASHES)]]]);
            }
        }

        return $this->error($id, -32602, 'Unknown tool');
    }

    private function tools(): array
    {
        $empty = ['type' => 'object', 'properties' => new \stdClass()];
        $ro = ['readOnlyHint' => true, 'destructiveHint' => false, 'openWorldHint' => false];

        return [
            [
                'name' => 'get_business_info',
                'description' => 'Name, phone, email, location and booking link of this handyman business.',
                'inputSchema' => $empty,
                'annotations' => $ro,
                'run' => fn () => [
                    'name' => config('business.name'),
                    'phone' => config('business.phone'),
                    'email' => config('business.email'),
                    'city' => config('business.city'),
                    'region' => config('business.region'),
                    'booking_url' => route('booking.index'),
                ],
            ],
            [
                'name' => 'list_services',
                'description' => 'Services offered, with a link to the page for each.',
                'inputSchema' => $empty,
                'annotations' => $ro,
                'run' => fn () => collect(config('services_catalog'))->map(fn ($s, $k) => [
                    'id' => $k, 'name' => $s['name'], 'summary' => $s['description'], 'url' => route('seo.service', $k),
                ])->values()->all(),
            ],
            [
                'name' => 'check_availability',
                'description' => 'Open arrival windows for a date (YYYY-MM-DD, business time). Does not create a booking: send the person to the booking page to book.',
                'inputSchema' => [
                    'type' => 'object',
                    'properties' => ['date' => ['type' => 'string', 'description' => 'Date as YYYY-MM-DD']],
                    'required' => ['date'],
                ],
                'annotations' => $ro,
                'run' => function (array $a) {
                    $d = (string) ($a['date'] ?? '');
                    if (! preg_match('/^\d{4}-\d{2}-\d{2}$/', $d) || ! checkdate((int) substr($d, 5, 2), (int) substr($d, 8, 2), (int) substr($d, 0, 4))) {
                        throw new \InvalidArgumentException('date must be a valid YYYY-MM-DD date');
                    }
                    $date = $this->bookings->parseDate($d);

                    return ['date' => $d, 'available_slots' => $this->bookings->getAvailableTimeSlots($date), 'booking_url' => route('booking.index')];
                },
            ],
        ];
    }

    private function result($id, $result): JsonResponse
    {
        return response()->json(['jsonrpc' => '2.0', 'id' => $id, 'result' => $result]);
    }

    private function error($id, int $code, string $message): JsonResponse
    {
        return response()->json(['jsonrpc' => '2.0', 'id' => $id, 'error' => ['code' => $code, 'message' => $message]]);
    }
}
