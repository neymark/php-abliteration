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
$from = 'from_example'; // string | Inclusive lower bound on the event date, ISO-8601.
$to = 'to_example'; // string | Inclusive upper bound on the event date, ISO-8601.
$event_type = 'event_type_example'; // string | Event type, case-insensitive.
$limit = 100; // int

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
| **from** | **string**| Inclusive lower bound on the event date, ISO-8601. | [optional] |
| **to** | **string**| Inclusive upper bound on the event date, ISO-8601. | [optional] |
| **event_type** | **string**| Event type, case-insensitive. | [optional] |
| **limit** | **int**|  | [optional] [default to 100] |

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
