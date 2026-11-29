# DatasetDetail

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**id** | **string** |  | [optional]
**author** | **string** |  | [optional]
**slug** | **string** |  | [optional]
**category** | **string** |  | [optional]
**license** | **string** |  | [optional]
**language** | **string** |  | [optional]
**downloads** | **int** | Recent-window downloads reported by the Hub. | [optional]
**downloads_all** | **int** | All-time downloads reported by the Hub. | [optional]
**likes** | **int** |  | [optional]
**trending_score** | **int** |  | [optional]
**gated** | **int** | Server returns 0/1 (SQLite bool convention), not a JSON boolean. | [optional]
**main_size_bytes** | **int** |  | [optional]
**size_display** | **string** | Human-formatted size in decimal units, as Hugging Face shows them (e.g. \&quot;94.7 MB\&quot;). | [optional]
**age_days** | **int** |  | [optional]
**is_trending** | **int** | Server returns 0/1, not a JSON boolean. | [optional]
**just_added** | **int** | Server returns 0/1, not a JSON boolean. | [optional]
**description** | **string** |  | [optional]
**tags** | **string[]** |  | [optional]
**hf_url** | **string** |  | [optional]
**created_at** | **string** |  | [optional]
**last_modified_at** | **string** |  | [optional]
**first_seen_at** | **string** |  | [optional]
**files** | **object[]** | Per-file entries: path, type, size_bytes, is_lfs. | [optional]
**passport** | [**\Abliteration\Client\Model\Passport**](Passport.md) |  | [optional]

[[Back to Model list]](../../README.md#models) [[Back to API list]](../../README.md#endpoints) [[Back to README]](../../README.md)
