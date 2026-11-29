# ListMethods200Response

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**data** | [**\Abliteration\Client\Model\ListMethods200ResponseAllOfDataInner[]**](ListMethods200ResponseAllOfDataInner.md) |  |
**cost** | **int** | Credits this call costs. |
**credits_remaining** | **int** | Wallet balance after the call. Unchanged while metering is preview. |
**rate_limit_limit** | **int** | Ceiling for the current window. Also returned as X-RateLimit-Limit. |
**rate_limit_remaining** | **int** | Calls left in the current window for this key. Also returned as X-RateLimit-Remaining. |
**rate_limit_reset** | **int** | Unix seconds at which the window resets to full ceiling. Also returned as X-RateLimit-Reset. |
**metering** | **string** | Whether cost was actually deducted. |
**request_id** | **string** | Also returned in the x-request-id header. |

[[Back to Model list]](../../README.md#models) [[Back to API list]](../../README.md#endpoints) [[Back to README]](../../README.md)
