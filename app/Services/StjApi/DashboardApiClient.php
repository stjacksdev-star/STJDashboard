<?php

namespace App\Services\StjApi;

use Illuminate\Http\Client\RequestException;
use Illuminate\Http\Client\Response;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Http;

class DashboardApiClient
{
    public function productPerformanceReport(array $filters): array
    {
        $response = Http::baseUrl(rtrim((string) config('stj.api.base_url'), '/'))
            ->timeout((int) config('stj.api.timeout'))->withToken((string) config('stj.api.dashboard_token'))
            ->acceptJson()->get('/dashboard/reports/product-performance', array_filter($filters, fn ($value) => $value !== null && $value !== ''));
        $response->throw();

        return $response->json('data') ?? [];
    }

    public function exportProductPerformanceReport(array $filters): Response
    {
        $response = Http::baseUrl(rtrim((string) config('stj.api.base_url'), '/'))
            ->timeout(120)->withToken((string) config('stj.api.dashboard_token'))
            ->accept('application/vnd.ms-excel')
            ->get('/dashboard/reports/product-performance/export', array_filter($filters, fn ($value) => $value !== null && $value !== ''));
        $response->throw();

        return $response;
    }

    public function coupons(?string $country = null, ?string $status = null, ?string $search = null, int $page = 1, int $perPage = 20): array
    {
        $response = Http::baseUrl(rtrim((string) config('stj.api.base_url'), '/'))->timeout((int) config('stj.api.timeout'))
            ->withToken((string) config('stj.api.dashboard_token'))->acceptJson()->get('/dashboard/coupons', array_filter(['country' => $country, 'status' => $status, 'search' => $search, 'page' => $page, 'perPage' => $perPage], fn ($value) => $value !== null && $value !== ''));
        $response->throw();

        return $response->json('data') ?? [];
    }

    public function saveCoupon(array $data, ?int $coupon = null): array
    {
        $request = Http::baseUrl(rtrim((string) config('stj.api.base_url'), '/'))->timeout((int) config('stj.api.timeout'))
            ->withToken((string) config('stj.api.dashboard_token'))->acceptJson()->asJson();
        $response = $coupon ? $request->put('/dashboard/coupons/'.$coupon, $data) : $request->post('/dashboard/coupons', $data);
        $response->throw();

        return $response->json('data') ?? [];
    }

    public function changeCouponStatus(int $coupon, string $status, string $country): array
    {
        $response = Http::baseUrl(rtrim((string) config('stj.api.base_url'), '/'))
            ->timeout((int) config('stj.api.timeout'))
            ->withToken((string) config('stj.api.dashboard_token'))
            ->acceptJson()
            ->patch('/dashboard/coupons/'.$coupon.'/status', ['status' => $status, 'country' => $country]);
        $response->throw();

        return $response->json('data') ?? [];
    }

    public function couponCatalogs(string $country): array
    {
        $response = Http::baseUrl(rtrim((string) config('stj.api.base_url'), '/'))->timeout((int) config('stj.api.timeout'))->withToken((string) config('stj.api.dashboard_token'))->acceptJson()->get('/dashboard/coupons/catalogs', ['country' => $country]);
        $response->throw();

        return $response->json('data') ?? [];
    }

    public function couponUsageReport(array $filters): array
    {
        $response = Http::baseUrl(rtrim((string) config('stj.api.base_url'), '/'))
            ->timeout((int) config('stj.api.timeout'))
            ->withToken((string) config('stj.api.dashboard_token'))
            ->acceptJson()
            ->get('/dashboard/coupons/usage-report', array_filter($filters, fn ($value) => $value !== null && $value !== ''));
        $response->throw();

        return $response->json('data') ?? [];
    }

    public function saveCouponMultipart(array $data, ?int $coupon, ?UploadedFile $products, ?UploadedFile $customers): array
    {
        $request = Http::baseUrl(rtrim((string) config('stj.api.base_url'), '/'))->timeout(120)->withToken((string) config('stj.api.dashboard_token'))->acceptJson();
        if ($products) {
            $request = $request->attach('productsFile', fopen($products->getRealPath(), 'rb'), $products->getClientOriginalName());
        }
        if ($customers) {
            $request = $request->attach('customersFile', fopen($customers->getRealPath(), 'rb'), $customers->getClientOriginalName());
        }
        $response = $request->post('/dashboard/coupons'.($coupon ? '/'.$coupon : ''), collect($data)->map(fn ($v) => $v === null ? '' : (string) $v)->all());
        $response->throw();

        return $response->json('data') ?? [];
    }

    /**
     * @return array<string, mixed>
     *
     * @throws RequestException
     */
    public function collections(?string $country = null): array
    {
        $response = Http::baseUrl(rtrim((string) config('stj.api.base_url'), '/'))
            ->timeout((int) config('stj.api.timeout'))
            ->withToken((string) config('stj.api.dashboard_token'))
            ->acceptJson()
            ->get('/dashboard/collections', array_filter([
                'country' => $country,
                'limit' => 300,
            ], fn ($value) => filled($value)));

        $response->throw();

        return $response->json('data') ?? [];
    }

    /**
     * @return array<string, mixed>
     *
     * @throws RequestException
     */
    public function promotions(?string $country = null, ?string $status = null): array
    {
        $response = Http::baseUrl(rtrim((string) config('stj.api.base_url'), '/'))
            ->timeout((int) config('stj.api.timeout'))
            ->withToken((string) config('stj.api.dashboard_token'))
            ->acceptJson()
            ->get('/dashboard/promotions', array_filter([
                'country' => $country,
                'status' => $status,
                'limit' => 300,
            ], fn ($value) => filled($value)));

        $response->throw();

        return $response->json('data') ?? [];
    }

    /**
     * @return array<string, mixed>
     *
     * @throws RequestException
     */
    public function salesKpi(?string $country = null, ?string $startDate = null, ?string $endDate = null): array
    {
        $response = Http::baseUrl(rtrim((string) config('stj.api.base_url'), '/'))
            ->timeout((int) config('stj.api.timeout'))
            ->withToken((string) config('stj.api.dashboard_token'))
            ->acceptJson()
            ->get('/dashboard/sales/kpi', array_filter([
                'country' => $country,
                'startDate' => $startDate,
                'endDate' => $endDate,
            ], fn ($value) => filled($value)));

        $response->throw();

        return $response->json('data') ?? [];
    }

    /**
     * @return array<string, mixed>
     *
     * @throws RequestException
     */
    public function salesCatalog(?string $country = null): array
    {
        $response = Http::baseUrl(rtrim((string) config('stj.api.base_url'), '/'))
            ->timeout((int) config('stj.api.timeout'))
            ->withToken((string) config('stj.api.dashboard_token'))
            ->acceptJson()
            ->get('/dashboard/sales/catalog', array_filter([
                'country' => $country,
            ], fn ($value) => $value !== null && $value !== ''));

        $response->throw();

        return $response->json('data') ?? [];
    }

    /**
     * @return array<string, mixed>
     *
     * @throws RequestException
     */
    public function regionalSalesChart(?string $startDate = null, ?string $endDate = null): array
    {
        $response = Http::baseUrl(rtrim((string) config('stj.api.base_url'), '/'))
            ->timeout((int) config('stj.api.timeout'))
            ->withToken((string) config('stj.api.dashboard_token'))
            ->acceptJson()
            ->get('/dashboard/sales/regional-chart', array_filter([
                'startDate' => $startDate,
                'endDate' => $endDate,
            ], fn ($value) => filled($value)));

        $response->throw();

        return $response->json('data') ?? [];
    }

    /**
     * @return array<string, mixed>
     *
     * @throws RequestException
     */
    public function conversionChart(?string $startDate = null, ?string $endDate = null, ?string $country = null): array
    {
        $response = Http::baseUrl(rtrim((string) config('stj.api.base_url'), '/'))
            ->timeout((int) config('stj.api.timeout'))
            ->withToken((string) config('stj.api.dashboard_token'))
            ->acceptJson()
            ->get('/dashboard/sales/conversion', array_filter([
                'startDate' => $startDate,
                'endDate' => $endDate,
                'country' => $country,
            ], fn ($value) => filled($value)));

        $response->throw();

        return $response->json('data') ?? [];
    }

    /**
     * @return array<string, mixed>
     *
     * @throws RequestException
     */
    public function visitsChart(array $filters): array
    {
        $response = Http::baseUrl(rtrim((string) config('stj.api.base_url'), '/'))
            ->timeout(max(60, (int) config('stj.api.timeout')))
            ->withToken((string) config('stj.api.dashboard_token'))
            ->acceptJson()
            ->get('/dashboard/sales/visits', array_filter([
                'startDate' => $filters['startDate'] ?? null,
                'endDate' => $filters['endDate'] ?? null,
                'country' => $filters['country'] ?? null,
                'previousStartDate' => $filters['previousStartDate'] ?? null,
                'previousEndDate' => $filters['previousEndDate'] ?? null,
            ], fn ($value) => filled($value)));

        $response->throw();

        return $response->json('data') ?? [];
    }

    /**
     * @return array<string, mixed>
     *
     * @throws RequestException
     */
    public function satisfaction(): array
    {
        $response = Http::baseUrl(rtrim((string) config('stj.api.base_url'), '/'))
            ->timeout((int) config('stj.api.timeout'))
            ->withToken((string) config('stj.api.dashboard_token'))
            ->acceptJson()
            ->get('/dashboard/sales/satisfaction');

        $response->throw();

        return $response->json('data') ?? [];
    }

    /**
     * @return array<string, mixed>
     *
     * @throws RequestException
     */
    public function categorySales(?string $startDate = null, ?string $endDate = null): array
    {
        $response = Http::baseUrl(rtrim((string) config('stj.api.base_url'), '/'))
            ->timeout((int) config('stj.api.timeout'))
            ->withToken((string) config('stj.api.dashboard_token'))
            ->acceptJson()
            ->get('/dashboard/sales/categories', array_filter([
                'startDate' => $startDate,
                'endDate' => $endDate,
            ], fn ($value) => filled($value)));

        $response->throw();

        return $response->json('data') ?? [];
    }

    /**
     * @return array<string, mixed>
     *
     * @throws RequestException
     */
    public function segments(): array
    {
        $response = Http::baseUrl(rtrim((string) config('stj.api.base_url'), '/'))
            ->timeout((int) config('stj.api.timeout'))
            ->withToken((string) config('stj.api.dashboard_token'))
            ->acceptJson()
            ->get('/dashboard/sales/segments');

        $response->throw();

        return $response->json('data') ?? [];
    }

    /**
     * @return array<string, mixed>
     *
     * @throws RequestException
     */
    public function paymentForms(): array
    {
        $response = Http::baseUrl(rtrim((string) config('stj.api.base_url'), '/'))
            ->timeout((int) config('stj.api.timeout'))
            ->withToken((string) config('stj.api.dashboard_token'))
            ->acceptJson()
            ->get('/dashboard/sales/payment-forms');

        $response->throw();

        return $response->json('data') ?? [];
    }

    /**
     * @return array<string, mixed>
     *
     * @throws RequestException
     */
    public function geographicSales(): array
    {
        $response = Http::baseUrl(rtrim((string) config('stj.api.base_url'), '/'))
            ->timeout((int) config('stj.api.timeout'))
            ->withToken((string) config('stj.api.dashboard_token'))
            ->acceptJson()
            ->get('/dashboard/sales/geographic');

        $response->throw();

        return $response->json('data') ?? [];
    }

    /**
     * @return array<string, mixed>
     *
     * @throws RequestException
     */
    public function appInstallations(?int $year = null, ?int $countryId = null, ?string $startDate = null, ?string $endDate = null): array
    {
        $response = Http::baseUrl(rtrim((string) config('stj.api.base_url'), '/'))
            ->timeout((int) config('stj.api.timeout'))
            ->withToken((string) config('stj.api.dashboard_token'))
            ->acceptJson()
            ->get('/dashboard/sales/app', array_filter([
                'year' => $year,
                'country' => $countryId,
                'startDate' => $startDate,
                'endDate' => $endDate,
            ], fn ($value) => filled($value)));

        $response->throw();

        return $response->json('data') ?? [];
    }

    public function exportAppInstallations(array $filters): Response
    {
        $response = Http::baseUrl(rtrim((string) config('stj.api.base_url'), '/'))
            ->timeout(120)
            ->withToken((string) config('stj.api.dashboard_token'))
            ->accept('application/vnd.openxmlformats-officedocument.spreadsheetml.sheet')
            ->get('/dashboard/sales/app/export', $filters);
        $response->throw();

        return $response;
    }

    /**
     * @param  array<string, mixed>  $filters
     * @return array<string, mixed>
     *
     * @throws RequestException
     */
    public function salesOrders(array $filters): array
    {
        $response = Http::baseUrl(rtrim((string) config('stj.api.base_url'), '/'))
            ->timeout((int) config('stj.api.timeout'))
            ->withToken((string) config('stj.api.dashboard_token'))
            ->acceptJson()
            ->get('/dashboard/sales/orders', array_filter([
                'country' => $filters['country'] ?? null,
                'startDate' => $filters['startDate'] ?? null,
                'endDate' => $filters['endDate'] ?? null,
                'origin' => $filters['origin'] ?? null,
                'checkout' => $filters['checkout'] ?? null,
                'pending' => $filters['pending'] ?? null,
                'statuses' => $filters['statuses'] ?? null,
                'store' => $filters['store'] ?? null,
            ], fn ($value) => filled($value)));

        $response->throw();

        return $response->json('data') ?? [];
    }

    /**
     * @return array<string, mixed>
     *
     * @throws RequestException
     */
    public function orderByReference(string $country, string $reference): array
    {
        $response = Http::baseUrl(rtrim((string) config('stj.api.base_url'), '/'))
            ->timeout((int) config('stj.api.timeout'))
            ->withToken((string) config('stj.api.dashboard_token'))
            ->acceptJson()
            ->get('/dashboard/orders/reference', [
                'country' => $country,
                'reference' => $reference,
            ]);

        $response->throw();

        return $response->json('data') ?? [];
    }

    /**
     * @param  array<string, mixed>  $filters
     * @param  array<string, mixed>  $actor
     * @return array<string, mixed>
     *
     * @throws RequestException
     */
    public function searchOrders(array $filters, array $actor = []): array
    {
        $response = Http::baseUrl(rtrim((string) config('stj.api.base_url'), '/'))
            ->timeout((int) config('stj.api.timeout'))
            ->withToken((string) config('stj.api.dashboard_token'))
            ->acceptJson()
            ->get('/dashboard/orders/search', array_filter([
                'country' => $filters['country'] ?? null,
                'query' => $filters['query'] ?? null,
                'store' => $filters['store'] ?? null,
                'limit' => $filters['limit'] ?? null,
            ], fn ($value) => filled($value)));

        $response->throw();

        return $response->json('data') ?? [];
    }

    /**
     * @param  array<string, mixed>  $filters
     * @return array<string, mixed>
     *
     * @throws RequestException
     */
    public function orderPaymentAttempts(array $filters): array
    {
        $response = Http::baseUrl(rtrim((string) config('stj.api.base_url'), '/'))
            ->timeout((int) config('stj.api.timeout'))
            ->withToken((string) config('stj.api.dashboard_token'))
            ->acceptJson()
            ->get('/dashboard/orders/payment-attempts', array_filter([
                'country' => $filters['country'] ?? null,
                'order' => $filters['order'] ?? null,
                'store' => $filters['store'] ?? null,
            ], fn ($value) => filled($value)));

        $response->throw();

        return $response->json('data') ?? [];
    }

    public function abandonedOrders(array $filters): array
    {
        $response = Http::baseUrl(rtrim((string) config('stj.api.base_url'), '/'))
            ->timeout((int) config('stj.api.timeout'))
            ->withToken((string) config('stj.api.dashboard_token'))
            ->acceptJson()
            ->get('/dashboard/orders/abandoned', array_filter($filters, fn ($value) => filled($value)));
        $response->throw();

        return $response->json('data') ?? [];
    }

    /**
     * @param  array<string, mixed>  $filters
     * @return array<string, mixed>
     *
     * @throws RequestException
     */
    public function orderRefunds(array $filters): array
    {
        $response = Http::baseUrl(rtrim((string) config('stj.api.base_url'), '/'))
            ->timeout((int) config('stj.api.timeout'))
            ->withToken((string) config('stj.api.dashboard_token'))
            ->acceptJson()
            ->get('/dashboard/orders/refunds', array_filter([
                'country' => $filters['country'] ?? null,
                'store' => $filters['store'] ?? null,
                'status' => $filters['status'] ?? null,
                'startDate' => $filters['startDate'] ?? null,
                'endDate' => $filters['endDate'] ?? null,
            ], fn ($value) => filled($value)));

        $response->throw();

        return $response->json('data') ?? [];
    }

    /**
     * @return array<string, mixed>
     *
     * @throws RequestException
     */
    public function storeReportCatalog(?string $country = null): array
    {
        $response = Http::baseUrl(rtrim((string) config('stj.api.base_url'), '/'))
            ->timeout((int) config('stj.api.timeout'))
            ->withToken((string) config('stj.api.dashboard_token'))
            ->acceptJson()
            ->get('/dashboard/reports/store/catalog', array_filter([
                'country' => $country,
            ], fn ($value) => filled($value)));

        $response->throw();

        return $response->json('data') ?? [];
    }

    /**
     * @param  array<string, mixed>  $filters
     * @return array<string, mixed>
     *
     * @throws RequestException
     */
    public function storeVirtualCut(array $filters): array
    {
        $response = Http::baseUrl(rtrim((string) config('stj.api.base_url'), '/'))
            ->timeout((int) config('stj.api.timeout'))
            ->withToken((string) config('stj.api.dashboard_token'))
            ->acceptJson()
            ->get('/dashboard/reports/store/virtual-cut', array_filter([
                'country' => $filters['country'] ?? null,
                'store' => $filters['store'] ?? null,
                'date' => $filters['date'] ?? null,
            ], fn ($value) => filled($value)));

        $response->throw();

        return $response->json('data') ?? [];
    }

    /**
     * @param  array<string, mixed>  $filters
     * @return array<string, mixed>
     *
     * @throws RequestException
     */
    public function storePendingItems(array $filters): array
    {
        $response = Http::baseUrl(rtrim((string) config('stj.api.base_url'), '/'))
            ->timeout((int) config('stj.api.timeout'))
            ->withToken((string) config('stj.api.dashboard_token'))
            ->acceptJson()
            ->get('/dashboard/reports/store/pending-items', array_filter([
                'country' => $filters['country'] ?? null,
                'store' => $filters['store'] ?? null,
                'type' => $filters['type'] ?? null,
                'startDate' => $filters['startDate'] ?? null,
                'endDate' => $filters['endDate'] ?? null,
            ], fn ($value) => filled($value)));

        $response->throw();

        return $response->json('data') ?? [];
    }

    /**
     * @param  array<string, mixed>  $filters
     * @return array<string, mixed>
     *
     * @throws RequestException
     */
    public function storePendingItemsByOrder(array $filters): array
    {
        $response = Http::baseUrl(rtrim((string) config('stj.api.base_url'), '/'))
            ->timeout((int) config('stj.api.timeout'))
            ->withToken((string) config('stj.api.dashboard_token'))
            ->acceptJson()
            ->get('/dashboard/reports/store/pending-items-by-order', array_filter([
                'country' => $filters['country'] ?? null,
                'store' => $filters['store'] ?? null,
                'startDate' => $filters['startDate'] ?? null,
                'endDate' => $filters['endDate'] ?? null,
            ], fn ($value) => filled($value)));

        $response->throw();

        return $response->json('data') ?? [];
    }

    /**
     * @param  array<string, mixed>  $filters
     * @return array<string, mixed>
     *
     * @throws RequestException
     */
    public function storeHomeDelivery(array $filters): array
    {
        $response = Http::baseUrl(rtrim((string) config('stj.api.base_url'), '/'))
            ->timeout((int) config('stj.api.timeout'))
            ->withToken((string) config('stj.api.dashboard_token'))
            ->acceptJson()
            ->get('/dashboard/reports/store/home-delivery', array_filter([
                'country' => $filters['country'] ?? null,
                'startDate' => $filters['startDate'] ?? null,
                'endDate' => $filters['endDate'] ?? null,
            ], fn ($value) => filled($value)));

        $response->throw();

        return $response->json('data') ?? [];
    }

    /**
     * @param  array<string, mixed>  $filters
     *
     * @throws RequestException
     */
    public function exportStoreHomeDelivery(array $filters): Response
    {
        $response = Http::baseUrl(rtrim((string) config('stj.api.base_url'), '/'))
            ->timeout(max(300, (int) config('stj.api.timeout')))
            ->withToken((string) config('stj.api.dashboard_token'))
            ->accept('application/vnd.openxmlformats-officedocument.spreadsheetml.sheet')
            ->get('/dashboard/reports/store/home-delivery/export', array_filter([
                'country' => $filters['country'] ?? null,
                'startDate' => $filters['startDate'] ?? null,
                'endDate' => $filters['endDate'] ?? null,
            ], fn ($value) => filled($value)));

        $response->throw();

        return $response;
    }

    /**
     * @param  array<string, mixed>  $filters
     * @return array<string, mixed>
     *
     * @throws RequestException
     */
    public function accounting3Count(array $filters): array
    {
        $response = Http::baseUrl(rtrim((string) config('stj.api.base_url'), '/'))
            ->timeout((int) config('stj.api.timeout'))
            ->withToken((string) config('stj.api.dashboard_token'))
            ->acceptJson()
            ->get('/dashboard/reports/accounting/3/count', array_filter([
                'country' => $filters['country'] ?? null,
                'store' => $filters['store'] ?? null,
                'paymentType' => $filters['paymentType'] ?? null,
                'status' => $filters['status'] ?? null,
                'startDate' => $filters['startDate'] ?? null,
                'endDate' => $filters['endDate'] ?? null,
            ], fn ($value) => filled($value)));

        $response->throw();

        return $response->json('data') ?? [];
    }

    /**
     * @param  array<string, mixed>  $filters
     *
     * @throws RequestException
     */
    public function accounting3Export(array $filters): Response
    {
        $response = Http::baseUrl(rtrim((string) config('stj.api.base_url'), '/'))
            ->timeout(max(300, (int) config('stj.api.timeout')))
            ->withToken((string) config('stj.api.dashboard_token'))
            ->get('/dashboard/reports/accounting/3/export', array_filter([
                'country' => $filters['country'] ?? null,
                'store' => $filters['store'] ?? null,
                'paymentType' => $filters['paymentType'] ?? null,
                'status' => $filters['status'] ?? null,
                'startDate' => $filters['startDate'] ?? null,
                'endDate' => $filters['endDate'] ?? null,
            ], fn ($value) => filled($value)));

        $response->throw();

        return $response;
    }

    /**
     * @param  array<string, mixed>  $filters
     * @return array<string, mixed>
     *
     * @throws RequestException
     */
    public function accountingSalesByStore(array $filters): array
    {
        $response = Http::baseUrl(rtrim((string) config('stj.api.base_url'), '/'))
            ->timeout((int) config('stj.api.timeout'))
            ->withToken((string) config('stj.api.dashboard_token'))
            ->acceptJson()
            ->get('/dashboard/reports/accounting/sales-by-store', array_filter([
                'country' => $filters['country'] ?? null,
                'store' => $filters['store'] ?? null,
                'startDate' => $filters['startDate'] ?? null,
                'endDate' => $filters['endDate'] ?? null,
            ], fn ($value) => filled($value)));

        $response->throw();

        return $response->json('data') ?? [];
    }

    /**
     * @return array<string, mixed>
     *
     * @throws RequestException
     */
    public function appointmentCatalog(?string $country = null): array
    {
        $response = Http::baseUrl(rtrim((string) config('stj.api.base_url'), '/'))
            ->timeout((int) config('stj.api.timeout'))
            ->withToken((string) config('stj.api.dashboard_token'))
            ->acceptJson()
            ->get('/dashboard/appointments/catalog', array_filter([
                'country' => $country,
            ], fn ($value) => filled($value)));

        $response->throw();

        return $response->json('data') ?? [];
    }

    /**
     * @param  array<string, mixed>  $filters
     * @return array<string, mixed>
     *
     * @throws RequestException
     */
    public function appointments(array $filters): array
    {
        $response = Http::baseUrl(rtrim((string) config('stj.api.base_url'), '/'))
            ->timeout((int) config('stj.api.timeout'))
            ->withToken((string) config('stj.api.dashboard_token'))
            ->acceptJson()
            ->get('/dashboard/appointments', array_filter([
                'country' => $filters['country'] ?? null,
                'store' => $filters['store'] ?? null,
            ], fn ($value) => filled($value)));

        $response->throw();

        return $response->json('data') ?? [];
    }

    /**
     * @param  array<string, mixed>  $filters
     *
     * @throws RequestException
     */
    public function exportAppointments(array $filters): Response
    {
        return Http::baseUrl(rtrim((string) config('stj.api.base_url'), '/'))
            ->timeout(max(30, (int) config('stj.api.timeout')))
            ->withToken((string) config('stj.api.dashboard_token'))
            ->accept('application/vnd.openxmlformats-officedocument.spreadsheetml.sheet')
            ->get('/dashboard/appointments/export', array_filter([
                'country' => $filters['country'] ?? null,
                'store' => $filters['store'] ?? null,
            ], fn ($value) => filled($value)))
            ->throw();
    }

    /**
     * @return array<string, mixed>
     *
     * @throws RequestException
     */
    public function subscribers(?string $country = null): array
    {
        $response = Http::baseUrl(rtrim((string) config('stj.api.base_url'), '/'))
            ->timeout((int) config('stj.api.timeout'))
            ->withToken((string) config('stj.api.dashboard_token'))
            ->acceptJson()
            ->get('/dashboard/subscribers', array_filter([
                'country' => $country,
                'limit' => 5000,
            ], fn ($value) => filled($value)));

        $response->throw();

        return $response->json('data') ?? [];
    }

    /**
     * @param  array<string, mixed>  $data
     * @param  array<string, mixed>  $actor
     * @return array<string, mixed>
     *
     * @throws RequestException
     */
    public function createSubscriber(array $data, array $actor = []): array
    {
        $response = Http::baseUrl(rtrim((string) config('stj.api.base_url'), '/'))
            ->timeout((int) config('stj.api.timeout'))
            ->withToken((string) config('stj.api.dashboard_token'))
            ->acceptJson()
            ->post('/dashboard/subscribers', [
                ...$data,
                'actor' => $actor,
            ]);

        $response->throw();

        return $response->json('data') ?? [];
    }

    /**
     * @param  array<string, mixed>  $data
     * @param  array<string, mixed>  $actor
     * @return array<string, mixed>
     *
     * @throws RequestException
     */
    public function updateSubscriber(int $subscriber, array $data, array $actor = []): array
    {
        $response = Http::baseUrl(rtrim((string) config('stj.api.base_url'), '/'))
            ->timeout((int) config('stj.api.timeout'))
            ->withToken((string) config('stj.api.dashboard_token'))
            ->acceptJson()
            ->post("/dashboard/subscribers/{$subscriber}", [
                ...$data,
                'actor' => $actor,
            ]);

        $response->throw();

        return $response->json('data') ?? [];
    }

    /**
     * @throws RequestException
     */
    public function deleteSubscriber(int $subscriber): void
    {
        $response = Http::baseUrl(rtrim((string) config('stj.api.base_url'), '/'))
            ->timeout((int) config('stj.api.timeout'))
            ->withToken((string) config('stj.api.dashboard_token'))
            ->acceptJson()
            ->delete("/dashboard/subscribers/{$subscriber}");

        $response->throw();
    }

    /**
     * @param  array<string, mixed>  $actor
     * @return array<string, mixed>
     *
     * @throws RequestException
     */
    public function userCountryAccess(array $actor = []): array
    {
        $response = Http::baseUrl(rtrim((string) config('stj.api.base_url'), '/'))
            ->timeout((int) config('stj.api.timeout'))
            ->withToken((string) config('stj.api.dashboard_token'))
            ->acceptJson()
            ->get('/dashboard/user-country-access', [
                'actor' => $actor,
            ]);

        $response->throw();

        return $response->json('data') ?? [];
    }

    /**
     * @param  array<string, mixed>  $actor
     * @return array<string, mixed>
     *
     * @throws RequestException
     */
    public function currentUserCountryAccess(array $actor = []): array
    {
        $response = Http::baseUrl(rtrim((string) config('stj.api.base_url'), '/'))
            ->timeout((int) config('stj.api.timeout'))
            ->withToken((string) config('stj.api.dashboard_token'))
            ->acceptJson()
            ->get('/dashboard/user-country-access/current', [
                'actor' => $actor,
            ]);

        $response->throw();

        return $response->json('data') ?? [];
    }

    /**
     * @return array<string, mixed>
     *
     * @throws RequestException
     */
    public function userCountryAccessUsers(?string $search = null): array
    {
        $response = Http::baseUrl(rtrim((string) config('stj.api.base_url'), '/'))
            ->timeout(max(20, (int) config('stj.api.timeout')))
            ->withToken((string) config('stj.api.dashboard_token'))
            ->acceptJson()
            ->get('/dashboard/user-country-access/users', array_filter([
                'search' => $search,
                'limit' => 50,
            ], fn ($value) => filled($value)));

        $response->throw();

        return $response->json('data') ?? [];
    }

    /**
     * @param  array<string, mixed>  $data
     * @param  array<string, mixed>  $actor
     * @return array<string, mixed>
     *
     * @throws RequestException
     */
    public function saveUserCountryAccess(array $data, array $actor = []): array
    {
        $response = Http::baseUrl(rtrim((string) config('stj.api.base_url'), '/'))
            ->timeout((int) config('stj.api.timeout'))
            ->withToken((string) config('stj.api.dashboard_token'))
            ->acceptJson()
            ->post('/dashboard/user-country-access', [
                ...$data,
                'actor' => $actor,
            ]);

        $response->throw();

        return $response->json('data') ?? [];
    }

    /**
     * @throws RequestException
     */
    public function deleteUserCountryAccess(int $assignment): void
    {
        $response = Http::baseUrl(rtrim((string) config('stj.api.base_url'), '/'))
            ->timeout((int) config('stj.api.timeout'))
            ->withToken((string) config('stj.api.dashboard_token'))
            ->acceptJson()
            ->delete("/dashboard/user-country-access/{$assignment}");

        $response->throw();
    }

    /**
     * @return array<string, mixed>
     *
     * @throws RequestException
     */
    public function validateOrderProduct(string $country, string $sku, ?string $size = null): array
    {
        $response = Http::baseUrl(rtrim((string) config('stj.api.base_url'), '/'))
            ->timeout((int) config('stj.api.timeout'))
            ->withToken((string) config('stj.api.dashboard_token'))
            ->acceptJson()
            ->get('/dashboard/orders/product', [
                'country' => $country,
                'sku' => $sku,
                'size' => $size,
            ]);

        $response->throw();

        return $response->json('data') ?? [];
    }

    /**
     * @param  array<string, mixed>  $data
     * @param  array<string, mixed>  $actor
     * @return array<string, mixed>
     *
     * @throws RequestException
     */
    public function updateOrderLine(int $line, array $data, array $actor = []): array
    {
        $response = Http::baseUrl(rtrim((string) config('stj.api.base_url'), '/'))
            ->timeout((int) config('stj.api.timeout'))
            ->withToken((string) config('stj.api.dashboard_token'))
            ->acceptJson()
            ->post("/dashboard/orders/lines/{$line}", [
                'sku' => $data['sku'],
                'size' => $data['size'],
                'quantity' => $data['quantity'],
                'discount' => $data['discount'] ?? 0,
                'actor' => $actor,
            ]);

        $response->throw();

        return $response->json('data') ?? [];
    }

    public function shippingManagement(string $reference, array $actor = []): array
    {
        $response = Http::baseUrl(rtrim((string) config('stj.api.base_url'), '/'))
            ->timeout((int) config('stj.api.timeout'))
            ->withToken((string) config('stj.api.dashboard_token'))
            ->acceptJson()
            ->post('/dashboard/orders/shipping-management/lookup', [
                'reference' => $reference,
                'actor' => $actor,
            ]);

        $response->throw();

        return $response->json('data') ?? [];
    }

    public function updateShippingManagement(array $data, array $actor = []): array
    {
        $response = Http::baseUrl(rtrim((string) config('stj.api.base_url'), '/'))
            ->timeout((int) config('stj.api.timeout'))
            ->withToken((string) config('stj.api.dashboard_token'))
            ->acceptJson()
            ->post('/dashboard/orders/shipping-management', [
                ...$data,
                'actor' => $actor,
            ]);

        $response->throw();

        return $response->json('data') ?? [];
    }

    public function statusManagement(string $search, array $actor = []): array
    {
        $response = Http::baseUrl(rtrim((string) config('stj.api.base_url'), '/'))->timeout((int) config('stj.api.timeout'))
            ->withToken((string) config('stj.api.dashboard_token'))->acceptJson()
            ->post('/dashboard/orders/status-management/lookup', ['search' => $search, 'actor' => $actor]);
        $response->throw();

        return $response->json('data') ?? [];
    }

    public function updateStatusManagement(array $data, array $actor = []): array
    {
        $response = Http::baseUrl(rtrim((string) config('stj.api.base_url'), '/'))->timeout((int) config('stj.api.timeout'))
            ->withToken((string) config('stj.api.dashboard_token'))->acceptJson()
            ->post('/dashboard/orders/status-management', [...$data, 'actor' => $actor]);
        $response->throw();

        return $response->json('data') ?? [];
    }

    public function addProductManagement(array $data, array $actor = []): array
    {
        $response = Http::baseUrl(rtrim((string) config('stj.api.base_url'), '/'))->timeout((int) config('stj.api.timeout'))
            ->withToken((string) config('stj.api.dashboard_token'))->acceptJson()
            ->post('/dashboard/orders/product-management', [...$data, 'actor' => $actor]);
        $response->throw();

        return $response->json('data') ?? [];
    }

    /**
     * @param  array<string, mixed>  $data
     * @param  array<string, mixed>  $actor
     * @return array<string, mixed>
     *
     * @throws RequestException
     */
    public function updateOrderData(array $data, array $actor = []): array
    {
        $response = Http::baseUrl(rtrim((string) config('stj.api.base_url'), '/'))
            ->timeout((int) config('stj.api.timeout'))
            ->withToken((string) config('stj.api.dashboard_token'))
            ->acceptJson()
            ->post('/dashboard/orders/data', [
                'country' => $data['country'],
                'reference' => $data['reference'],
                'email' => $data['email'],
                'phone' => $data['phone'],
                'whatsapp' => $data['whatsapp'],
                'billingAddress' => $data['billingAddress'],
                'shippingAddress' => $data['shippingAddress'] ?? null,
                'shippingReference' => $data['shippingReference'] ?? null,
                'actor' => $actor,
            ]);

        $response->throw();

        return $response->json('data') ?? [];
    }

    /**
     * @param  array<string, mixed>  $actor
     * @return array<string, mixed>
     *
     * @throws RequestException
     */
    public function processOrder(string $country, string $reference, string $ticket, ?string $refundObservation = null, array $actor = []): array
    {
        $response = Http::baseUrl(rtrim((string) config('stj.api.base_url'), '/'))
            ->timeout((int) config('stj.api.timeout'))
            ->withToken((string) config('stj.api.dashboard_token'))
            ->acceptJson()
            ->post('/dashboard/orders/process', [
                'country' => $country,
                'reference' => $reference,
                'ticket' => $ticket,
                'refundObservation' => $refundObservation,
                'actor' => $actor,
            ]);

        $response->throw();

        return $response->json('data') ?? [];
    }

    /**
     * @param  array<string, mixed>  $actor
     * @return array<string, mixed>
     *
     * @throws RequestException
     */
    public function deliverOrder(string $country, string $reference, array $actor = []): array
    {
        $response = Http::baseUrl(rtrim((string) config('stj.api.base_url'), '/'))
            ->timeout((int) config('stj.api.timeout'))
            ->withToken((string) config('stj.api.dashboard_token'))
            ->acceptJson()
            ->post('/dashboard/orders/deliver', [
                'country' => $country,
                'reference' => $reference,
                'actor' => $actor,
            ]);

        $response->throw();

        return $response->json('data') ?? [];
    }

    /**
     * @param  array<string, mixed>  $actor
     * @return array<string, mixed>
     *
     * @throws RequestException
     */
    public function markOrderPackedForPickup(string $country, string $reference, array $actor = []): array
    {
        $response = Http::baseUrl(rtrim((string) config('stj.api.base_url'), '/'))
            ->timeout((int) config('stj.api.timeout'))
            ->withToken((string) config('stj.api.dashboard_token'))
            ->acceptJson()
            ->post('/dashboard/orders/packed-pickup', [
                'country' => $country,
                'reference' => $reference,
                'actor' => $actor,
            ]);

        $response->throw();

        return $response->json('data') ?? [];
    }

    /**
     * @param  array<string, mixed>  $actor
     * @return array<string, mixed>
     *
     * @throws RequestException
     */
    public function markOrderInRoute(string $country, string $reference, array $actor = []): array
    {
        $response = Http::baseUrl(rtrim((string) config('stj.api.base_url'), '/'))
            ->timeout((int) config('stj.api.timeout'))
            ->withToken((string) config('stj.api.dashboard_token'))
            ->acceptJson()
            ->post('/dashboard/orders/route', [
                'country' => $country,
                'reference' => $reference,
                'actor' => $actor,
            ]);

        $response->throw();

        return $response->json('data') ?? [];
    }

    /**
     * @param  array<string, mixed>  $data
     * @return array<string, mixed>
     *
     * @throws RequestException
     */
    public function createPromotion(array $data, ?UploadedFile $products = null, array $actor = []): array
    {
        $request = Http::baseUrl(rtrim((string) config('stj.api.base_url'), '/'))
            ->timeout((int) config('stj.api.timeout'))
            ->withToken((string) config('stj.api.dashboard_token'))
            ->acceptJson();

        if ($products) {
            $request = $request->attach('products', fopen($products->getRealPath(), 'rb'), $products->getClientOriginalName());
        }

        $actorPayload = $products
            ? $this->multipartActor($actor)
            : ['actor' => $actor];

        $response = $request->post('/dashboard/promotions', [
            'country' => $data['country'],
            'name' => $data['name'],
            'commercialName' => $data['commercialName'] ?? null,
            'origin' => $data['origin'],
            'checkoutType' => $data['checkoutType'] ?? 'TODO',
            'storeScope' => $data['storeScope'] ?? null,
            'stores' => $data['stores'] ?? [],
            'type' => $data['type'],
            'promotionType' => $data['promotionType'],
            'restriction' => $data['restriction'] ?? null,
            'price' => $data['price'] ?? null,
            'percentage' => $data['percentage'] ?? null,
            'startAt' => $data['startAt'],
            'endAt' => $data['endAt'],
            ...$actorPayload,
        ]);

        $response->throw();

        return $response->json('data') ?? [];
    }

    /**
     * @return array<int, array{id: int, code: string, name: string}>
     *
     * @throws RequestException
     */
    public function promotionStores(string $country): array
    {
        $response = Http::baseUrl(rtrim((string) config('stj.api.base_url'), '/'))
            ->timeout((int) config('stj.api.timeout'))
            ->withToken((string) config('stj.api.dashboard_token'))
            ->acceptJson()
            ->get('/dashboard/promotions/stores', ['country' => $country]);

        $response->throw();

        return $response->json('data') ?? [];
    }

    /**
     * @param  array<int, int>  $stores
     * @return array<string, mixed>
     *
     * @throws RequestException
     */
    public function updatePromotionStores(
        int $promotion,
        ?string $storeScope,
        array $stores,
        array $actor = [],
    ): array {
        $response = Http::baseUrl(rtrim((string) config('stj.api.base_url'), '/'))
            ->timeout((int) config('stj.api.timeout'))
            ->withToken((string) config('stj.api.dashboard_token'))
            ->acceptJson()
            ->post("/dashboard/promotions/{$promotion}/stores", [
                'storeScope' => $storeScope,
                'stores' => $stores,
                'actor' => $actor,
            ]);

        $response->throw();

        return $response->json('data') ?? [];
    }

    /**
     * @return array<string, mixed>
     *
     * @throws RequestException
     */
    public function promotionAssets(int $promotion): array
    {
        $response = Http::baseUrl(rtrim((string) config('stj.api.base_url'), '/'))
            ->timeout((int) config('stj.api.timeout'))
            ->withToken((string) config('stj.api.dashboard_token'))
            ->acceptJson()
            ->get("/dashboard/promotions/{$promotion}/assets");

        $response->throw();

        return $response->json('data') ?? [];
    }

    /**
     * @param  array<string, mixed>  $actor
     * @return array<string, mixed>
     *
     * @throws RequestException
     */
    public function replacePromotionProducts(int $promotion, UploadedFile $products, array $actor = []): array
    {
        $response = Http::baseUrl(rtrim((string) config('stj.api.base_url'), '/'))
            ->timeout((int) config('stj.api.timeout'))
            ->withToken((string) config('stj.api.dashboard_token'))
            ->acceptJson()
            ->attach('products', fopen($products->getRealPath(), 'rb'), $products->getClientOriginalName())
            ->post("/dashboard/promotions/{$promotion}/products", $this->multipartActor($actor));

        $response->throw();

        return $response->json('data') ?? [];
    }

    /**
     * @param  array<string, mixed>  $data
     * @return array<string, mixed>
     *
     * @throws RequestException
     */
    public function createPromotionAsset(int $promotion, array $data, UploadedFile $image, ?UploadedFile $mobileImage = null, array $actor = []): array
    {
        $request = Http::baseUrl(rtrim((string) config('stj.api.base_url'), '/'))
            ->timeout((int) config('stj.api.timeout'))
            ->withToken((string) config('stj.api.dashboard_token'))
            ->acceptJson()
            ->attach('image', fopen($image->getRealPath(), 'rb'), $image->getClientOriginalName());

        if ($mobileImage) {
            $request = $request->attach('mobileImage', fopen($mobileImage->getRealPath(), 'rb'), $mobileImage->getClientOriginalName());
        }

        $response = $request->post("/dashboard/promotions/{$promotion}/assets", [
            'type' => $data['type'],
            'platform' => $data['platform'] ?? 'WEB',
            'position' => $data['position'] ?? null,
            'order' => $data['order'] ?? 1,
            'status' => $data['status'] ?? 'PENDIENTE',
            'startAt' => $data['startAt'],
            'endAt' => $data['endAt'],
            'title' => $data['title'] ?? null,
            ...$this->multipartActor($actor),
        ]);

        $response->throw();

        return $response->json('data') ?? [];
    }

    /**
     * @param  array<string, mixed>  $data
     * @return array<string, mixed>
     *
     * @throws RequestException
     */
    public function updatePromotionAsset(int $asset, array $data, ?UploadedFile $image = null, ?UploadedFile $mobileImage = null, array $actor = []): array
    {
        $request = Http::baseUrl(rtrim((string) config('stj.api.base_url'), '/'))
            ->timeout((int) config('stj.api.timeout'))
            ->withToken((string) config('stj.api.dashboard_token'))
            ->acceptJson();

        if ($image) {
            $request = $request->attach('image', fopen($image->getRealPath(), 'rb'), $image->getClientOriginalName());
        }

        if ($mobileImage) {
            $request = $request->attach('mobileImage', fopen($mobileImage->getRealPath(), 'rb'), $mobileImage->getClientOriginalName());
        }

        $actorPayload = ($image || $mobileImage)
            ? $this->multipartActor($actor)
            : ['actor' => $actor];

        $response = $request->post("/dashboard/promotions/assets/{$asset}", [
            'type' => $data['type'],
            'platform' => $data['platform'] ?? 'WEB',
            'position' => $data['position'] ?? null,
            'order' => $data['order'] ?? 1,
            'status' => $data['status'] ?? 'PENDIENTE',
            'startAt' => $data['startAt'],
            'endAt' => $data['endAt'],
            'title' => $data['title'] ?? null,
            ...$actorPayload,
        ]);

        $response->throw();

        return $response->json('data') ?? [];
    }

    /**
     * @throws RequestException
     */
    public function deletePromotionAsset(int $asset, array $actor = []): void
    {
        $response = Http::baseUrl(rtrim((string) config('stj.api.base_url'), '/'))
            ->timeout((int) config('stj.api.timeout'))
            ->withToken((string) config('stj.api.dashboard_token'))
            ->acceptJson()
            ->delete("/dashboard/promotions/assets/{$asset}", ['actor' => $actor]);

        $response->throw();
    }

    /**
     * @return array<string, mixed>
     *
     * @throws RequestException
     */
    public function updatePromotionHeader(int $promotion, UploadedFile $header, array $actor = []): array
    {
        $response = Http::baseUrl(rtrim((string) config('stj.api.base_url'), '/'))
            ->timeout((int) config('stj.api.timeout'))
            ->withToken((string) config('stj.api.dashboard_token'))
            ->acceptJson()
            ->attach('header', fopen($header->getRealPath(), 'rb'), $header->getClientOriginalName())
            ->post("/dashboard/promotions/{$promotion}/header", $this->multipartActor($actor));

        $response->throw();

        return $response->json('data') ?? [];
    }

    /**
     * @param  array<string, mixed>  $data
     * @return array<string, mixed>
     *
     * @throws RequestException
     */
    public function updatePromotionSchedule(int $id, array $data, array $actor = []): array
    {
        $payload = [
            'commercialName' => $data['commercialName'] ?? null,
            'actor' => $actor,
        ];

        if (array_key_exists('startAt', $data)) {
            $payload['startAt'] = $data['startAt'];
        }

        if (array_key_exists('endAt', $data)) {
            $payload['endAt'] = $data['endAt'];
        }

        $response = Http::baseUrl(rtrim((string) config('stj.api.base_url'), '/'))
            ->timeout((int) config('stj.api.timeout'))
            ->withToken((string) config('stj.api.dashboard_token'))
            ->acceptJson()
            ->post("/dashboard/promotions/{$id}/schedule", $payload);

        $response->throw();

        return $response->json('data') ?? [];
    }

    public function cancelPromotion(int $id, array $actor = []): array
    {
        $response = Http::baseUrl(rtrim((string) config('stj.api.base_url'), '/'))
            ->timeout((int) config('stj.api.timeout'))
            ->withToken((string) config('stj.api.dashboard_token'))
            ->acceptJson()
            ->post("/dashboard/promotions/{$id}/cancel", ['actor' => $actor]);

        $response->throw();

        return $response->json('data') ?? [];
    }

    public function reactivatePromotion(int $id, array $data, array $actor = []): array
    {
        $response = Http::baseUrl(rtrim((string) config('stj.api.base_url'), '/'))
            ->timeout((int) config('stj.api.timeout'))
            ->withToken((string) config('stj.api.dashboard_token'))
            ->acceptJson()
            ->post("/dashboard/promotions/{$id}/reactivate", [
                'startAt' => $data['startAt'],
                'endAt' => $data['endAt'],
                'actor' => $actor,
            ]);

        $response->throw();

        return $response->json('data') ?? [];
    }

    public function activatePromotion(int $id, array $actor = []): array
    {
        $response = Http::baseUrl(rtrim((string) config('stj.api.base_url'), '/'))
            ->timeout((int) config('stj.api.timeout'))
            ->withToken((string) config('stj.api.dashboard_token'))
            ->acceptJson()
            ->post("/dashboard/promotions/{$id}/activate", ['actor' => $actor]);

        $response->throw();

        return $response->json('data') ?? [];
    }

    /**
     * @return array<string, mixed>
     *
     * @throws RequestException
     */
    public function productCategories(): array
    {
        $response = Http::baseUrl(rtrim((string) config('stj.api.base_url'), '/'))
            ->timeout((int) config('stj.api.timeout'))
            ->withToken((string) config('stj.api.dashboard_token'))
            ->acceptJson()
            ->get('/dashboard/product-categories', [
                'limit' => 500,
            ]);

        $response->throw();

        return $response->json('data') ?? [];
    }

    /**
     * @param  array<string, mixed>  $data
     * @param  array<string, mixed>  $actor
     * @return array<string, mixed>
     *
     * @throws RequestException
     */
    public function createProductCategory(array $data, array $actor = []): array
    {
        $response = Http::baseUrl(rtrim((string) config('stj.api.base_url'), '/'))
            ->timeout((int) config('stj.api.timeout'))
            ->withToken((string) config('stj.api.dashboard_token'))
            ->acceptJson()
            ->post('/dashboard/product-categories', [
                ...$data,
                'actor' => $actor,
            ]);

        $response->throw();

        return $response->json('data') ?? [];
    }

    /**
     * @param  array<string, mixed>  $data
     * @param  array<string, mixed>  $actor
     * @return array<string, mixed>
     *
     * @throws RequestException
     */
    public function updateProductCategory(int $category, array $data, array $actor = []): array
    {
        $response = Http::baseUrl(rtrim((string) config('stj.api.base_url'), '/'))
            ->timeout((int) config('stj.api.timeout'))
            ->withToken((string) config('stj.api.dashboard_token'))
            ->acceptJson()
            ->post("/dashboard/product-categories/{$category}", [
                ...$data,
                'actor' => $actor,
            ]);

        $response->throw();

        return $response->json('data') ?? [];
    }

    /**
     * @throws RequestException
     */
    public function deleteProductCategory(int $category): void
    {
        $response = Http::baseUrl(rtrim((string) config('stj.api.base_url'), '/'))
            ->timeout((int) config('stj.api.timeout'))
            ->withToken((string) config('stj.api.dashboard_token'))
            ->acceptJson()
            ->delete("/dashboard/product-categories/{$category}");

        $response->throw();
    }

    /**
     * @return array<string, mixed>
     *
     * @throws RequestException
     */
    public function productMaster(?string $search = null): array
    {
        $response = Http::baseUrl(rtrim((string) config('stj.api.base_url'), '/'))
            ->timeout((int) config('stj.api.timeout'))
            ->withToken((string) config('stj.api.dashboard_token'))
            ->acceptJson()
            ->get('/dashboard/products/master', array_filter([
                'search' => $search,
                'limit' => 300,
            ], fn ($value) => filled($value)));

        $response->throw();

        return $response->json('data') ?? [];
    }

    /**
     * @return array<string, mixed>
     *
     * @throws RequestException
     */
    public function importProductMaster(UploadedFile $file, array $user): array
    {
        $response = Http::baseUrl(rtrim((string) config('stj.api.base_url'), '/'))
            ->timeout(max(120, (int) config('stj.api.timeout')))
            ->withToken((string) config('stj.api.dashboard_token'))
            ->acceptJson()
            ->attach('file', fopen($file->getRealPath(), 'rb'), $file->getClientOriginalName())
            ->post('/dashboard/products/master/import', $this->productImportActor($user));

        $response->throw();

        return $response->json('data') ?? [];
    }

    /**
     * @return array<string, mixed>
     *
     * @throws RequestException
     */
    public function importProductPhotos(UploadedFile $file, array $user): array
    {
        $response = Http::baseUrl(rtrim((string) config('stj.api.base_url'), '/'))
            ->timeout(max(900, (int) config('stj.api.photo_import_timeout')))
            ->withToken((string) config('stj.api.dashboard_token'))
            ->acceptJson()
            ->attach('file', fopen($file->getRealPath(), 'rb'), $file->getClientOriginalName())
            ->post('/dashboard/products/master/photos/import', $this->productImportActor($user));

        $response->throw();

        return $response->json('data') ?? [];
    }

    /**
     * @return array<string, mixed>
     *
     * @throws RequestException
     */
    public function productMasterDetail(int $product): array
    {
        $response = Http::baseUrl(rtrim((string) config('stj.api.base_url'), '/'))
            ->timeout((int) config('stj.api.timeout'))
            ->withToken((string) config('stj.api.dashboard_token'))
            ->acceptJson()
            ->get("/dashboard/products/master/{$product}");

        $response->throw();

        return $response->json('data') ?? [];
    }

    /**
     * @return array<string, mixed>
     *
     * @throws RequestException
     */
    public function productMasterPhotos(int $product): array
    {
        $response = Http::baseUrl(rtrim((string) config('stj.api.base_url'), '/'))
            ->timeout((int) config('stj.api.timeout'))
            ->withToken((string) config('stj.api.dashboard_token'))
            ->acceptJson()
            ->get("/dashboard/products/master/{$product}/photos");

        $response->throw();

        return $response->json('data') ?? [];
    }

    /**
     * @return array<string, mixed>
     *
     * @throws RequestException
     */
    public function productMasterCountries(int $product): array
    {
        $response = Http::baseUrl(rtrim((string) config('stj.api.base_url'), '/'))
            ->timeout((int) config('stj.api.timeout'))
            ->withToken((string) config('stj.api.dashboard_token'))
            ->acceptJson()
            ->get("/dashboard/products/master/{$product}/countries");

        $response->throw();

        return $response->json('data') ?? [];
    }

    /**
     * @return array<string, mixed>
     *
     * @throws RequestException
     */
    public function productCountryCountries(): array
    {
        $response = Http::baseUrl(rtrim((string) config('stj.api.base_url'), '/'))
            ->timeout((int) config('stj.api.timeout'))
            ->withToken((string) config('stj.api.dashboard_token'))
            ->acceptJson()
            ->get('/dashboard/products/country/countries');

        $response->throw();

        return $response->json('data') ?? [];
    }

    /**
     * @return array<string, mixed>
     *
     * @throws RequestException
     */
    public function importProductCountry(int $country, UploadedFile $file, array $user): array
    {
        $response = Http::baseUrl(rtrim((string) config('stj.api.base_url'), '/'))
            ->timeout(max(180, (int) config('stj.api.timeout')))
            ->withToken((string) config('stj.api.dashboard_token'))
            ->acceptJson()
            ->attach('file', fopen($file->getRealPath(), 'rb'), $file->getClientOriginalName())
            ->post('/dashboard/products/country/import', [
                'country' => $country,
                ...$this->productImportActor($user),
            ]);

        $response->throw();

        return $response->json('data') ?? [];
    }

    /**
     * @return array<string, mixed>
     *
     * @throws RequestException
     */
    public function deactivateProductCountry(int $country, string $reason, UploadedFile $file, array $user): array
    {
        $response = Http::baseUrl(rtrim((string) config('stj.api.base_url'), '/'))
            ->timeout(max(180, (int) config('stj.api.timeout')))
            ->withToken((string) config('stj.api.dashboard_token'))
            ->acceptJson()
            ->attach('file', fopen($file->getRealPath(), 'rb'), $file->getClientOriginalName())
            ->post('/dashboard/products/country/deactivate', [
                'country' => $country,
                ...$this->productImportActor($user),
                'reason' => $reason,
            ]);

        $response->throw();

        return $response->json('data') ?? [];
    }

    /**
     * @param  array<string, mixed>  $data
     * @return array<string, mixed>
     *
     * @throws RequestException
     */
    public function createCollection(array $data, UploadedFile $banner, UploadedFile $products): array
    {
        $response = Http::baseUrl(rtrim((string) config('stj.api.base_url'), '/'))
            ->timeout((int) config('stj.api.timeout'))
            ->withToken((string) config('stj.api.dashboard_token'))
            ->acceptJson()
            ->attach('banner', fopen($banner->getRealPath(), 'rb'), $banner->getClientOriginalName())
            ->attach('products', fopen($products->getRealPath(), 'rb'), $products->getClientOriginalName())
            ->post('/dashboard/collections', [
                'country' => $data['country'],
                'name' => $data['name'],
                'title' => $data['title'],
                'mobilePosition' => $data['mobilePosition'] ?? 'right',
            ]);

        $response->throw();

        return $response->json('data') ?? [];
    }

    /**
     * @param  array<string, mixed>  $data
     * @return array<string, mixed>
     *
     * @throws RequestException
     */
    public function updateCollection(int $id, array $data, ?UploadedFile $banner = null, ?UploadedFile $products = null): array
    {
        $request = Http::baseUrl(rtrim((string) config('stj.api.base_url'), '/'))
            ->timeout((int) config('stj.api.timeout'))
            ->withToken((string) config('stj.api.dashboard_token'))
            ->acceptJson();

        if ($banner) {
            $request = $request->attach('banner', fopen($banner->getRealPath(), 'rb'), $banner->getClientOriginalName());
        }

        if ($products) {
            $request = $request->attach('products', fopen($products->getRealPath(), 'rb'), $products->getClientOriginalName());
        }

        $response = $request->post("/dashboard/collections/{$id}", [
            'country' => $data['country'],
            'name' => $data['name'],
            'title' => $data['title'],
            'mobilePosition' => $data['mobilePosition'] ?? 'right',
        ]);

        $response->throw();

        return $response->json('data') ?? [];
    }

    /**
     * @return array<string, mixed>
     *
     * @throws RequestException
     */
    public function collectionAssets(int $collection): array
    {
        $response = Http::baseUrl(rtrim((string) config('stj.api.base_url'), '/'))
            ->timeout((int) config('stj.api.timeout'))
            ->withToken((string) config('stj.api.dashboard_token'))
            ->acceptJson()
            ->get("/dashboard/collections/{$collection}/assets");

        $response->throw();

        return $response->json('data') ?? [];
    }

    /**
     * @param  array<string, mixed>  $data
     * @return array<string, mixed>
     *
     * @throws RequestException
     */
    public function createCollectionAsset(int $collection, array $data, ?UploadedFile $image = null, ?UploadedFile $mobileImage = null): array
    {
        $request = Http::baseUrl(rtrim((string) config('stj.api.base_url'), '/'))
            ->timeout((int) config('stj.api.timeout'))
            ->withToken((string) config('stj.api.dashboard_token'))
            ->acceptJson();

        if ($image) {
            $request = $request->attach('image', fopen($image->getRealPath(), 'rb'), $image->getClientOriginalName());
        }

        if ($mobileImage) {
            $request = $request->attach('mobileImage', fopen($mobileImage->getRealPath(), 'rb'), $mobileImage->getClientOriginalName());
        }

        $response = $request->post("/dashboard/collections/{$collection}/assets", [
            'type' => $data['type'],
            'platform' => $data['platform'] ?? 'WEB',
            'position' => $data['position'] ?? null,
            'order' => $data['order'] ?? 1,
            'status' => $data['status'] ?? 'PENDIENTE',
            'startAt' => $data['startAt'],
            'endAt' => $data['endAt'],
            'title' => $data['title'] ?? null,
        ]);

        $response->throw();

        return $response->json('data') ?? [];
    }

    /**
     * @param  array<string, mixed>  $filters
     * @return array<string, mixed>
     *
     * @throws RequestException
     */
    public function claims(array $filters = []): array
    {
        $response = Http::baseUrl(rtrim((string) config('stj.api.base_url'), '/'))
            ->timeout((int) config('stj.api.timeout'))
            ->withToken((string) config('stj.api.dashboard_token'))
            ->acceptJson()
            ->get('/dashboard/claims', array_filter([
                'country' => $filters['country'] ?? null,
                'search' => $filters['search'] ?? null,
                'status' => $filters['status'] ?? null,
                'type' => $filters['type'] ?? null,
                'startDate' => $filters['startDate'] ?? null,
                'endDate' => $filters['endDate'] ?? null,
                'limit' => 500,
            ], fn ($value) => filled($value)));

        $response->throw();

        return $response->json('data') ?? [];
    }

    /**
     * @param  array<string, mixed>  $filters
     *
     * @throws RequestException
     */
    public function exportClaims(array $filters): Response
    {
        $response = Http::baseUrl(rtrim((string) config('stj.api.base_url'), '/'))
            ->timeout((int) config('stj.api.timeout'))
            ->withToken((string) config('stj.api.dashboard_token'))
            ->accept('application/vnd.openxmlformats-officedocument.spreadsheetml.sheet')
            ->get('/dashboard/claims/export', array_filter([
                'country' => $filters['country'] ?? null,
                'search' => $filters['search'] ?? null,
                'status' => $filters['status'] ?? null,
                'type' => $filters['type'] ?? null,
                'startDate' => $filters['startDate'] ?? null,
                'endDate' => $filters['endDate'] ?? null,
            ], fn ($value) => filled($value)));

        $response->throw();

        return $response;
    }

    /**
     * @param  array<string, mixed>  $data
     * @param  array<string, mixed>  $actor
     * @return array<string, mixed>
     *
     * @throws RequestException
     */
    public function createClaim(array $data, array $actor = [], array $photos = []): array
    {
        $request = Http::baseUrl(rtrim((string) config('stj.api.base_url'), '/'))
            ->timeout((int) config('stj.api.timeout'))
            ->withToken((string) config('stj.api.dashboard_token'))
            ->acceptJson();

        foreach ($photos as $photo) {
            if ($photo instanceof UploadedFile) {
                $request = $request->attach('photos[]', fopen($photo->getRealPath(), 'rb'), $photo->getClientOriginalName());
            }
        }

        $response = $request->post('/dashboard/claims', [
            ...$data,
            'actor' => $actor,
        ]);

        $response->throw();

        return $response->json('data') ?? [];
    }

    /**
     * @param  array<string, mixed>  $data
     * @param  array<string, mixed>  $actor
     * @return array<string, mixed>
     *
     * @throws RequestException
     */
    public function updateClaim(int $claim, array $data, array $actor = [], array $photos = []): array
    {
        $request = Http::baseUrl(rtrim((string) config('stj.api.base_url'), '/'))
            ->timeout((int) config('stj.api.timeout'))
            ->withToken((string) config('stj.api.dashboard_token'))
            ->acceptJson();

        foreach ($photos as $photo) {
            if ($photo instanceof UploadedFile) {
                $request = $request->attach('photos[]', fopen($photo->getRealPath(), 'rb'), $photo->getClientOriginalName());
            }
        }

        $response = $request->post("/dashboard/claims/{$claim}", [
            ...$data,
            'actor' => $actor,
        ]);

        $response->throw();

        return $response->json('data') ?? [];
    }

    /**
     * @throws RequestException
     */
    public function deleteClaim(int $claim): void
    {
        $response = Http::baseUrl(rtrim((string) config('stj.api.base_url'), '/'))
            ->timeout((int) config('stj.api.timeout'))
            ->withToken((string) config('stj.api.dashboard_token'))
            ->acceptJson()
            ->delete("/dashboard/claims/{$claim}");

        $response->throw();
    }

    /**
     * @param  array<string, mixed>  $filters
     * @param  array<string, mixed>  $actor
     * @return array<string, mixed>
     *
     * @throws RequestException
     */
    public function pushNotifications(array $filters = [], array $actor = []): array
    {
        $response = Http::baseUrl(rtrim((string) config('stj.api.base_url'), '/'))
            ->timeout((int) config('stj.api.timeout'))
            ->withToken((string) config('stj.api.dashboard_token'))
            ->acceptJson()
            ->get('/dashboard/push-notifications', array_filter([
                'startDate' => $filters['startDate'] ?? null,
                'endDate' => $filters['endDate'] ?? null,
                'status' => $filters['status'] ?? null,
                'search' => $filters['search'] ?? null,
                'limit' => 2000,
                'actor' => $actor,
            ], fn ($value) => filled($value)));

        $response->throw();

        return $response->json('data') ?? [];
    }

    /**
     * @param  array<string, mixed>  $data
     * @param  array<string, mixed>  $actor
     * @return array<string, mixed>
     *
     * @throws RequestException
     */
    public function createPushNotification(array $data, array $actor = [], ?UploadedFile $image = null): array
    {
        $request = Http::baseUrl(rtrim((string) config('stj.api.base_url'), '/'))
            ->timeout((int) config('stj.api.timeout'))
            ->withToken((string) config('stj.api.dashboard_token'))
            ->acceptJson();

        if ($image) {
            $request = $request->attach('image', fopen($image->getRealPath(), 'rb'), $image->getClientOriginalName());
        }

        $response = $request->post('/dashboard/push-notifications', [
            ...$data,
            'actor' => $actor,
        ]);

        $response->throw();

        return $response->json('data') ?? [];
    }

    /**
     * @param  array<string, mixed>  $actor
     * @return array<string, mixed>
     *
     * @throws RequestException
     */
    public function cancelPushNotification(int $notification, array $actor = []): array
    {
        $response = Http::baseUrl(rtrim((string) config('stj.api.base_url'), '/'))
            ->timeout((int) config('stj.api.timeout'))
            ->withToken((string) config('stj.api.dashboard_token'))
            ->acceptJson()
            ->delete("/dashboard/push-notifications/{$notification}", [
                'actor' => $actor,
            ]);

        $response->throw();

        return $response->json('data') ?? [];
    }

    /**
     * Encode nested actor data using PHP multipart field notation.
     *
     * @param  array<string, mixed>  $actor
     * @return array<string, string>
     */
    private function productImportActor(array $user): array
    {
        return $this->multipartActor([
            'id' => $user['idUser'] ?? $user['id'] ?? null,
            'name' => $user['nombre'] ?? $user['name'] ?? null,
        ]);
    }

    private function multipartActor(array $actor): array
    {
        return collect($actor)
            ->filter(fn ($value) => is_scalar($value) && filled($value))
            ->mapWithKeys(fn ($value, string $key) => ["actor[{$key}]" => (string) $value])
            ->all();
    }

    public function standaloneAssets(): array
    {
        $response = Http::baseUrl(rtrim((string) config('stj.api.base_url'), '/'))->timeout((int) config('stj.api.timeout'))
            ->withToken((string) config('stj.api.dashboard_token'))->acceptJson()->get('/dashboard/standalone-assets');
        $response->throw();

        return $response->json('data') ?? [];
    }

    public function managementDailySales(array $filters): array
    {
        $response = Http::baseUrl(rtrim((string) config('stj.api.base_url'), '/'))
            ->timeout((int) config('stj.api.timeout'))
            ->withToken((string) config('stj.api.dashboard_token'))
            ->acceptJson()
            ->get('/dashboard/reports/management/daily-sales', $filters);
        $response->throw();

        return $response->json('data') ?? [];
    }

    public function managementDailySalesExport(array $filters): Response
    {
        $response = Http::baseUrl(rtrim((string) config('stj.api.base_url'), '/'))
            ->timeout((int) config('stj.api.timeout'))
            ->withToken((string) config('stj.api.dashboard_token'))
            ->accept('application/vnd.openxmlformats-officedocument.spreadsheetml.sheet')
            ->get('/dashboard/reports/management/daily-sales/export', $filters);
        $response->throw();

        return $response;
    }

    public function managementMonthlySales(array $filters): array
    {
        $response = Http::baseUrl(rtrim((string) config('stj.api.base_url'), '/'))
            ->timeout((int) config('stj.api.timeout'))
            ->withToken((string) config('stj.api.dashboard_token'))
            ->acceptJson()
            ->get('/dashboard/reports/management/monthly-sales', $filters);
        $response->throw();

        return $response->json('data') ?? [];
    }

    public function managementMonthlySalesExport(array $filters): Response
    {
        $response = Http::baseUrl(rtrim((string) config('stj.api.base_url'), '/'))
            ->timeout((int) config('stj.api.timeout'))
            ->withToken((string) config('stj.api.dashboard_token'))
            ->accept('application/vnd.openxmlformats-officedocument.spreadsheetml.sheet')
            ->get('/dashboard/reports/management/monthly-sales/export', $filters);
        $response->throw();

        return $response;
    }

    public function managementCyberMonday(array $filters): array
    {
        $response = Http::baseUrl(rtrim((string) config('stj.api.base_url'), '/'))
            ->timeout((int) config('stj.api.timeout'))
            ->withToken((string) config('stj.api.dashboard_token'))
            ->acceptJson()
            ->get('/dashboard/reports/management/cyber-monday', $filters);
        $response->throw();

        return $response->json('data') ?? [];
    }

    public function managementCyberMondayExport(array $filters): Response
    {
        $response = Http::baseUrl(rtrim((string) config('stj.api.base_url'), '/'))
            ->timeout((int) config('stj.api.timeout'))
            ->withToken((string) config('stj.api.dashboard_token'))
            ->accept('application/vnd.ms-excel')
            ->get('/dashboard/reports/management/cyber-monday/export', $filters);
        $response->throw();

        return $response;
    }

    public function managementPlatformSales(array $filters): array
    {
        $response = Http::baseUrl(rtrim((string) config('stj.api.base_url'), '/'))->timeout((int) config('stj.api.timeout'))
            ->withToken((string) config('stj.api.dashboard_token'))->acceptJson()
            ->get('/dashboard/reports/management/platform-sales', $filters);
        $response->throw();

        return $response->json('data') ?? [];
    }

    public function managementPlatformSalesOrders(array $filters): array
    {
        $response = Http::baseUrl(rtrim((string) config('stj.api.base_url'), '/'))->timeout((int) config('stj.api.timeout'))
            ->withToken((string) config('stj.api.dashboard_token'))->acceptJson()
            ->get('/dashboard/reports/management/platform-sales/orders', $filters);
        $response->throw();

        return $response->json('data') ?? [];
    }

    public function managementVisitDetails(array $filters): array
    {
        $response = Http::baseUrl(rtrim((string) config('stj.api.base_url'), '/'))->timeout((int) config('stj.api.timeout'))
            ->withToken((string) config('stj.api.dashboard_token'))->acceptJson()
            ->get('/dashboard/reports/management/visit-details', $filters);
        $response->throw();

        return $response->json('data') ?? [];
    }

    public function managementVisitDetailsExport(array $filters): Response
    {
        $response = Http::baseUrl(rtrim((string) config('stj.api.base_url'), '/'))->timeout((int) config('stj.api.timeout'))
            ->withToken((string) config('stj.api.dashboard_token'))
            ->accept('application/vnd.openxmlformats-officedocument.spreadsheetml.sheet')
            ->get('/dashboard/reports/management/visit-details/export', $filters);
        $response->throw();

        return $response;
    }

    public function saveStandaloneAsset(array $data, ?int $asset, ?UploadedFile $image, ?UploadedFile $mobileImage): array
    {
        $request = Http::baseUrl(rtrim((string) config('stj.api.base_url'), '/'))->timeout(120)
            ->withToken((string) config('stj.api.dashboard_token'))->acceptJson();
        if ($image) {
            $request = $request->attach('image', fopen($image->getRealPath(), 'rb'), $image->getClientOriginalName());
        }
        if ($mobileImage) {
            $request = $request->attach('mobileImage', fopen($mobileImage->getRealPath(), 'rb'), $mobileImage->getClientOriginalName());
        }
        $response = $request->post('/dashboard/standalone-assets'.($asset ? '/'.$asset : ''), collect($data)->map(fn ($value) => $value === null ? '' : (string) $value)->all());
        $response->throw();

        return $response->json('data') ?? [];
    }
}
