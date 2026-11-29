# ModelSummary

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**id** | **string** |  | [optional]
**author** | **string** |  | [optional]
**name** | **string** |  | [optional]
**method** | **string** | M-codes 1.0, deprecated: kept unchanged until 2027-03-31, then removed. Use method_v2 (taxonomy_version \&quot;2.0\&quot;). | [optional]
**confidence** | **string** | M-codes 1.0, deprecated: kept unchanged until 2027-03-31, then removed. Use method_v2 (taxonomy_version \&quot;2.0\&quot;). | [optional]
**taxonomy_version** | **string** | Version of the method labels: \&quot;2.0\&quot;. | [optional]
**method_v2** | [**\Abliteration\Client\Model\MethodV2**](MethodV2.md) | The M-codes 2.0 label; null when the model is not labelled yet or is outside the taxonomy (image models, detectors). | [optional]
**family** | **string** |  | [optional]
**params_b** | **float** |  | [optional]
**license** | **string** |  | [optional]
**downloads** | **int** |  | [optional]
**likes** | **int** |  | [optional]
**is_gguf** | **int** |  | [optional]
**created_at** | **string** |  | [optional]
**first_seen_at** | **string** |  | [optional]
**is_delisted** | **int** | 0/1 flag, present in every response row. &#x60;1&#x60; means the model is no longer on the Hub. | [optional]
**last_seen_at** | **string** | ISO-8601 timestamp of the last successful Hub observation. Non-null on delisted rows. | [optional]

[[Back to Model list]](../../README.md#models) [[Back to API list]](../../README.md#endpoints) [[Back to README]](../../README.md)
