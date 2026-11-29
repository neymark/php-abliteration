# HistoricalDeletion

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**id** | **string** |  | [optional]
**first_seen_month** | **string** | ISO YYYY-MM of the earliest snapshot the model appears in. | [optional]
**last_seen_month** | **string** | ISO YYYY-MM of the final snapshot before deletion. | [optional]
**total_months_alive** | **int** | Whole months between first and last observation. | [optional]
**peak_downloads** | **int** | Highest monthly downloads count observed (from the hub snapshots; for delisted catalog models not yet in them, the highest 30-day count we recorded). | [optional]
**created_at** | **string** | ISO-8601 timestamp the model was originally created on Hugging Face. | [optional]

[[Back to Model list]](../../README.md#models) [[Back to API list]](../../README.md#endpoints) [[Back to README]](../../README.md)
