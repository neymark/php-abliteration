# Error

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**error** | **string** | Stable machine-readable slug. |
**message** | **string** | Human-readable detail. May be reworded at any time. | [optional]
**param** | **string** | Present on 400: the first offending query parameter. | [optional]
**errors** | [**\Abliteration\Client\Model\ErrorErrorsInner[]**](ErrorErrorsInner.md) | Present on 400: every offending query parameter. | [optional]
**retry_after** | **int** | Seconds to wait. Present on 429. | [optional]
**credits_remaining** | **int** | Present on 402. | [optional]
**request_id** | **string** |  |

[[Back to Model list]](../../README.md#models) [[Back to API list]](../../README.md#endpoints) [[Back to README]](../../README.md)
