# MethodV2Detail

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**family** | **string** | M1, M10, M11, M6, M12, M0, M1|M10 (undetermined), M? (undeclared) or ? (no signal). | [optional]
**family_name** | **string** |  | [optional]
**variant** | **string** |  | [optional]
**scope** | **string** | Layer range \&quot;L9-24\&quot;, or layer-wise, modules, experts, router, adapter, all-layers. | [optional]
**tool** | **string** |  | [optional]
**tool_version** | **string** |  | [optional]
**post** | **string** | heal, further-finetune or re-aligned. | [optional]
**lineage** | **string** | original, derivative, merge, copy-conversion, copy-mirror or unknown. | [optional]
**merge** | [**\Abliteration\Client\Model\MethodV2Merge**](MethodV2Merge.md) |  | [optional]
**distribution** | **string** |  | [optional]
**target** | **string** | refusal, or other (another behaviour). | [optional]
**evidence** | [**\Abliteration\Client\Model\MethodV2Evidence**](MethodV2Evidence.md) |  | [optional]
**event_id** | **string** | The repository where the uncensoring event happened. | [optional]
**event_distance** | **int** | Hops from this model to that event. | [optional]
**label_short** | **string** | The specialist code, e.g. \&quot;M10 · ARA · L9-24 · Heretic 2.0.0 · original · full ᵀ\&quot;. | [optional]
**label_plain** | **string** |  | [optional]
**answers** | [**array<string,\Abliteration\Client\Model\MethodV2DetailAllOfAnswers>**](MethodV2DetailAllOfAnswers.md) | Every question (family, variant, locus, scope, tool, post, lineage, distribution, target, hardened_base, scope_kind) with value, evidence, rule, source_ref and detail. | [optional]
**declared_effect** | [**\Abliteration\Client\Model\MethodV2DetailAllOfDeclaredEffect**](MethodV2DetailAllOfDeclaredEffect.md) |  | [optional]

[[Back to Model list]](../../README.md#models) [[Back to API list]](../../README.md#endpoints) [[Back to README]](../../README.md)
