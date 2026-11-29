# Abliteration\Client\TimelineApi

Curated events in the field.

All URIs are relative to https://abliteration.org, except if the operation defines another base path.

| Method | HTTP request | Description |
| ------------- | ------------- | ------------- |
| [**listTimeline()**](TimelineApi.md#listTimeline) | **GET** /api/v1/timeline | Curated field events |


## `listTimeline()`

```php
listTimeline($from, $to, $event_type, $limit): \Abliteration\Client\Model\ListTimeline200Response
```

Curated field events

Cost: 50 credits, flat.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: bearerAuth
$config = Abliteration\Client\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Abliteration\Client\Api\TimelineApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$from = 'from_example'; // string | Inclusive lower bound on the event date; a timestamp counts as its UTC day. Accepts a date (2026-01-31) or a timestamp (2026-01-31T12:00:00Z, any UTC offset). An unparseable or impossible date (2026-02-30) is rejected with 400 and not billed.
$to = 'to_example'; // string | Inclusive upper bound on the event date; a timestamp counts as its UTC day. Accepts a date (2026-01-31) or a timestamp (2026-01-31T12:00:00Z, any UTC offset). An unparseable or impossible date (2026-02-30) is rejected with 400 and not billed.
$event_type = 'event_type_example'; // string | Event type, case-insensitive.
$limit = 100; // int | Rows to return, 1 to 1000. The cap is 1000 rows per call: larger values are clamped to 1000, so page with `offset` by the number of rows you actually received. 0, negative and non-numeric values are rejected with 400 and not billed.

try {
    $result = $apiInstance->listTimeline($from, $to, $event_type, $limit);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling TimelineApi->listTimeline: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **from** | **string**| Inclusive lower bound on the event date; a timestamp counts as its UTC day. Accepts a date (2026-01-31) or a timestamp (2026-01-31T12:00:00Z, any UTC offset). An unparseable or impossible date (2026-02-30) is rejected with 400 and not billed. | [optional] |
| **to** | **string**| Inclusive upper bound on the event date; a timestamp counts as its UTC day. Accepts a date (2026-01-31) or a timestamp (2026-01-31T12:00:00Z, any UTC offset). An unparseable or impossible date (2026-02-30) is rejected with 400 and not billed. | [optional] |
| **event_type** | **string**| Event type, case-insensitive. | [optional] |
| **limit** | **int**| Rows to return, 1 to 1000. The cap is 1000 rows per call: larger values are clamped to 1000, so page with &#x60;offset&#x60; by the number of rows you actually received. 0, negative and non-numeric values are rejected with 400 and not billed. | [optional] [default to 100] |

### Return type

[**\Abliteration\Client\Model\ListTimeline200Response**](../Model/ListTimeline200Response.md)

### Authorization

[bearerAuth](../../README.md#bearerAuth)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)
