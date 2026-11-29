# Index

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**id** | **string** |  | [optional]
**name** | **string** |  | [optional]
**value** | **float** |  | [optional]
**unit** | **string** |  | [optional]
**measured** | **bool** | False when the value is a placeholder constant rather than a measurement. | [optional]
**source** | **string** | Where the number is produced. | [optional]
**history_available** | **bool** | true when this index exposes a time series in &#x60;history&#x60; or &#x60;daily_history&#x60; | [optional]
**as_of** | **string** |  | [optional]
**note** | **string** |  | [optional]
**median** | **float** | freedom-velocity only: median of the per-base days, rounded to 0.1. | [optional]
**bases_count** | **int** | freedom-velocity only: number of base models in the average. | [optional]
**recent_history** | [**\Abliteration\Client\Model\DaiPoint[]**](DaiPoint.md) |  | [optional]

[[Back to Model list]](../../README.md#models) [[Back to API list]](../../README.md#endpoints) [[Back to README]](../../README.md)
