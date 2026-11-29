# DeletionSummary

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**total_ever_seen** | **int** | Every catalog model (delisted ones included) plus snapshot deletions that never entered the catalog. | [optional]
**total_deleted** | **int** |  | [optional]
**deletion_rate_pct** | **float** | Percentage of ever-seen models that are now gone. | [optional]
**avg_months_alive** | **float** | Average lifespan of deleted models, in months. | [optional]
**timeline** | [**\Abliteration\Client\Model\DeletionSummaryTimelineInner[]**](DeletionSummaryTimelineInner.md) | Deletions grouped by last_seen_month, ascending. | [optional]
**top_by_downloads** | [**\Abliteration\Client\Model\DeletionSummaryTopByDownloadsInner[]**](DeletionSummaryTopByDownloadsInner.md) | Top-10 biggest casualties by peak downloads. | [optional]

[[Back to Model list]](../../README.md#models) [[Back to API list]](../../README.md#endpoints) [[Back to README]](../../README.md)
