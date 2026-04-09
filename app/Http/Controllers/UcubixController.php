<?php

namespace App\Http\Controllers;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Ucubix\LaravelClient\Facades\Ucubix;
use Ucubix\PhpClient\Exceptions\ApiException;
use Ucubix\PhpClient\Exceptions\AuthenticationException;
use Ucubix\PhpClient\Exceptions\RateLimitException;
use Ucubix\PhpClient\Exceptions\ValidationException;

class UcubixController extends Controller
{
    public function index()
    {
        return view('ucubix.index');
    }

    private function call(string $endpoint, callable $fn): JsonResponse
    {
        try {
            $result = $fn();

            $data = match (true) {
                is_bool($result) => $result,
                is_array($result) => array_map(
                    fn($item) => is_object($item) && method_exists($item, 'toArray') ? $item->toArray() : $item,
                    $result,
                ),
                is_object($result) && method_exists($result, 'toArray') => $result->toArray(),
                default => $result,
            };

            return response()->json([
                'success' => true,
                'endpoint' => $endpoint,
                'type' => is_object($result) ? get_class($result) : gettype($result),
                'data' => $data,
                'rate_limit' => [
                    'remaining' => Ucubix::getRateLimitRemaining(),
                    'limit' => Ucubix::getRateLimitLimit(),
                ],
            ]);
        } catch (AuthenticationException $e) {
            return response()->json([
                'success' => false,
                'endpoint' => $endpoint,
                'error_type' => 'Authentication Error (401/403)',
                'error_message' => $e->getMessage(),
            ], 401);
        } catch (ValidationException $e) {
            return response()->json([
                'success' => false,
                'endpoint' => $endpoint,
                'error_type' => 'Validation Error (422)',
                'error_message' => $e->getMessage(),
            ], 422);
        } catch (RateLimitException $e) {
            return response()->json([
                'success' => false,
                'endpoint' => $endpoint,
                'error_type' => 'Rate Limit Exceeded (429)',
                'error_message' => $e->getMessage(),
            ], 429);
        } catch (\InvalidArgumentException $e) {
            return response()->json([
                'success' => false,
                'endpoint' => $endpoint,
                'error_type' => 'Invalid Arguments',
                'error_message' => $e->getMessage(),
            ], 400);
        } catch (ApiException $e) {
            return response()->json([
                'success' => false,
                'endpoint' => $endpoint,
                'error_type' => 'API Error (' . $e->getCode() . ')',
                'error_message' => $e->getMessage(),
                'error_detail' => $e->errorDetail,
            ], $e->getCode() ?: 500);
        }
    }

    public function organisation()
    {
        return $this->call('getOrganisation()', fn() => Ucubix::getOrganisation());
    }

    public function products(Request $request)
    {
        return $this->call('getProducts()', fn() => Ucubix::getProducts(
            filters: array_filter([
                'search' => $request->input('filter_search'),
                'category' => $request->input('filter_category'),
                'publisher' => $request->input('filter_publisher'),
                'developer' => $request->input('filter_developer'),
                'franchise' => $request->input('filter_franchise'),
                'platform' => $request->input('filter_platform'),
            ]),
            page: (int) $request->input('page', 1),
            perPage: (int) $request->input('per_page', 15),
            sort: $request->input('sort') ?: null,
        ));
    }

    public function product(Request $request)
    {
        $id = $request->input('id');
        return $this->call("getProduct('{$id}')", fn() => Ucubix::getProduct($id));
    }

    public function productPhotos(Request $request)
    {
        $id = $request->input('id');
        return $this->call("getProductPhotos('{$id}')", fn() => Ucubix::getProductPhotos(
            $id, (int) $request->input('page', 1), (int) $request->input('per_page', 15),
        ));
    }

    public function productScreenshots(Request $request)
    {
        $id = $request->input('id');
        return $this->call("getProductScreenshots('{$id}')", fn() => Ucubix::getProductScreenshots(
            $id, (int) $request->input('page', 1), (int) $request->input('per_page', 15),
        ));
    }

    public function productCategories(Request $request)
    {
        $id = $request->input('id');
        return $this->call("getProductCategories('{$id}')", fn() => Ucubix::getProductCategories(
            $id, (int) $request->input('page', 1), (int) $request->input('per_page', 15),
        ));
    }

    public function productPublishers(Request $request)
    {
        $id = $request->input('id');
        return $this->call("getProductPublishers('{$id}')", fn() => Ucubix::getProductPublishers(
            $id, (int) $request->input('page', 1), (int) $request->input('per_page', 15),
        ));
    }

    public function productPlatforms(Request $request)
    {
        $id = $request->input('id');
        return $this->call("getProductPlatforms('{$id}')", fn() => Ucubix::getProductPlatforms(
            $id, (int) $request->input('page', 1), (int) $request->input('per_page', 15),
        ));
    }

    public function productFranchises(Request $request)
    {
        $id = $request->input('id');
        return $this->call("getProductFranchises('{$id}')", fn() => Ucubix::getProductFranchises(
            $id, (int) $request->input('page', 1), (int) $request->input('per_page', 15),
        ));
    }

    public function productDevelopers(Request $request)
    {
        $id = $request->input('id');
        return $this->call("getProductDevelopers('{$id}')", fn() => Ucubix::getProductDevelopers(
            $id, (int) $request->input('page', 1), (int) $request->input('per_page', 15),
        ));
    }

    public function orders(Request $request)
    {
        return $this->call('getOrders()', fn() => Ucubix::getOrders(
            filters: array_filter([
                'code' => $request->input('filter_code'),
                'external_reference' => $request->input('filter_external_reference'),
            ]),
            page: (int) $request->input('page', 1),
            perPage: (int) $request->input('per_page', 15),
            sort: $request->input('sort', '-order_date'),
        ));
    }

    public function order(Request $request)
    {
        $id = $request->input('id');
        return $this->call("getOrder('{$id}')", fn() => Ucubix::getOrder($id));
    }

    public function orderItems(Request $request)
    {
        $id = $request->input('order_id');
        return $this->call("getOrderItems('{$id}')", fn() => Ucubix::getOrderItems(
            $id, (int) $request->input('page', 1), (int) $request->input('per_page', 15),
        ));
    }

    public function createOrder(Request $request)
    {
        return $this->call('createOrder()', fn() => Ucubix::createOrder(
            $request->input('product_uuid'),
            (int) $request->input('quantity', 1),
            $request->input('region_code'),
            $request->input('country_code') ?: null,
        ));
    }

    public function updateOrder(Request $request)
    {
        $id = $request->input('id');
        return $this->call("updateOrder('{$id}')", fn() => Ucubix::updateOrder(
            $id, (int) $request->input('quantity'),
        ));
    }

    public function cancelOrder(Request $request)
    {
        $id = $request->input('id');
        return $this->call("cancelOrder('{$id}')", fn() => Ucubix::cancelOrder($id));
    }

    public function licenseKey(Request $request)
    {
        $id = $request->input('id');
        return $this->call("getLicenseKey('{$id}')", fn() => Ucubix::getLicenseKey($id));
    }

    public function bulkLicenseKeys(Request $request)
    {
        $ids = array_filter(array_map('trim', explode("\n", $request->input('ids', ''))));
        return $this->call('getBulkLicenseKeys([' . count($ids) . ' ids])', fn() => Ucubix::getBulkLicenseKeys($ids));
    }

    public function categories(Request $request)
    {
        return $this->call('getCategories()', fn() => Ucubix::getCategories(
            (int) $request->input('page', 1), (int) $request->input('per_page', 15), $request->input('sort') ?: null,
        ));
    }

    public function publishers(Request $request)
    {
        return $this->call('getPublishers()', fn() => Ucubix::getPublishers(
            (int) $request->input('page', 1), (int) $request->input('per_page', 15), $request->input('sort') ?: null,
        ));
    }

    public function platforms(Request $request)
    {
        return $this->call('getPlatforms()', fn() => Ucubix::getPlatforms(
            (int) $request->input('page', 1), (int) $request->input('per_page', 15), $request->input('sort') ?: null,
        ));
    }

    public function developers(Request $request)
    {
        return $this->call('getDevelopers()', fn() => Ucubix::getDevelopers(
            (int) $request->input('page', 1), (int) $request->input('per_page', 15), $request->input('sort') ?: null,
        ));
    }

    public function franchises(Request $request)
    {
        return $this->call('getFranchises()', fn() => Ucubix::getFranchises(
            (int) $request->input('page', 1), (int) $request->input('per_page', 15), $request->input('sort') ?: null,
        ));
    }

    // ── Rate Limit Testing ───────────────────────────────────────────

    public function burstTest(Request $request): JsonResponse
    {
        $count = min((int) $request->input('count', 5), 200);
        $rpm = $request->input('rpm') !== null ? (int) $request->input('rpm') : null;
        $maxRetry = $request->input('max_retry') !== null ? (int) $request->input('max_retry') : null;

        $client = Ucubix::getFacadeRoot();
        $limiter = $client->getRateLimiter();

        // Apply settings for this test run
        if ($rpm !== null) {
            $client->setRequestsPerMinute($rpm);
        }
        if ($maxRetry !== null) {
            $client->setMaxRetryOnRateLimit($maxRetry);
        }

        $config = [
            'requests_per_minute' => $client->getRequestsPerMinute(),
            'sliding_window_max' => $limiter->getMaxRequests(),
            'window_seconds' => $limiter->getWindowSeconds(),
            'max_retry_on_429' => $client->getMaxRetryOnRateLimit(),
        ];

        $results = [];
        $got429 = false;
        $retryCount = 0;
        $totalStart = microtime(true);

        for ($i = 1; $i <= $count; $i++) {
            $windowRemaining = $limiter->remaining();
            $serverRemainingBefore = $client->getRateLimitRemaining();
            $start = microtime(true);

            try {
                $client->getCategories(1, 1);
                $elapsed = round((microtime(true) - $start) * 1000);
                $serverRemainingAfter = $client->getRateLimitRemaining();

                // Detect hidden 429 retry: server_remaining jumped UP or request took abnormally long
                $likelyRetried = ($serverRemainingBefore !== null && $serverRemainingAfter !== null
                    && $serverRemainingAfter > $serverRemainingBefore);

                if ($likelyRetried) {
                    $got429 = true;
                    $retryCount++;
                }

                $results[] = [
                    'request' => $i,
                    'status' => 'ok',
                    'elapsed_ms' => $elapsed,
                    'client_throttled' => $elapsed > 500,
                    'likely_429_retry' => $likelyRetried,
                    'server_remaining' => $serverRemainingAfter,
                    'window_remaining_before' => $windowRemaining,
                    'window_remaining_after' => $limiter->remaining(),
                ];
            } catch (RateLimitException $e) {
                $elapsed = round((microtime(true) - $start) * 1000);
                $got429 = true;
                $retryCount++;
                $results[] = [
                    'request' => $i,
                    'status' => '429_exhausted',
                    'error' => $e->getMessage(),
                    'elapsed_ms' => $elapsed,
                ];
                break;
            } catch (\Throwable $e) {
                $elapsed = round((microtime(true) - $start) * 1000);
                $results[] = [
                    'request' => $i,
                    'status' => 'error',
                    'error' => get_class($e) . ': ' . $e->getMessage(),
                    'elapsed_ms' => $elapsed,
                ];
                break;
            }
        }

        $totalElapsed = round((microtime(true) - $totalStart) * 1000);

        return response()->json([
            'success' => true,
            'endpoint' => "burstTest(count={$count}" . ($rpm !== null ? ", rpm={$rpm}" : '') . ")",
            'type' => 'Burst Test Results',
            'data' => [
                'config' => $config,
                'summary' => [
                    'total_elapsed_ms' => $totalElapsed,
                    'requests_sent' => count($results),
                    'requests_ok' => count(array_filter($results, fn($r) => $r['status'] === 'ok')),
                    'requests_client_throttled' => count(array_filter($results, fn($r) => ($r['client_throttled'] ?? false))),
                    'got_429' => $got429,
                    'likely_429_retries' => $retryCount,
                    'rate_limit_exhausted' => count(array_filter($results, fn($r) => $r['status'] === '429_exhausted')) > 0,
                ],
                'results' => $results,
                'final_state' => [
                    'server_remaining' => $client->getRateLimitRemaining(),
                    'server_limit' => $client->getRateLimitLimit(),
                    'window_remaining' => $limiter->remaining(),
                    'window_max' => $limiter->getMaxRequests(),
                ],
            ],
            'rate_limit' => [
                'remaining' => $client->getRateLimitRemaining(),
                'limit' => $client->getRateLimitLimit(),
            ],
        ]);
    }

}
