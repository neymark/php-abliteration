# DownloadAnomaly

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**model_id** | **string** |  | [optional]
**current_at** | **string** | ISO-8601 timestamp of the current snapshot. | [optional]
**current_downloads** | **int** |  | [optional]
**baseline_at** | **string** | ISO-8601 timestamp of the baseline snapshot the delta is computed against. | [optional]
**baseline_downloads** | **int** |  | [optional]
**ratio** | **float** | current_downloads / baseline_downloads. | [optional]
**delta** | **int** | current_downloads - baseline_downloads (signed). | [optional]
**kind** | **string** | &#x60;spike&#x60; when ratio &gt;&#x3D; 2, &#x60;drop&#x60; when ratio &lt;&#x3D; 0.5. | [optional]

[[Back to Model list]](../../README.md#models) [[Back to API list]](../../README.md#endpoints) [[Back to README]](../../README.md)
