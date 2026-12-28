## v0.15.2

No breaking changes. 1 new class, 32 new methods, 22 new optional fields, 21 new enums, 20 new enum
cases, 4 compatible type changes.

## v0.15.1

No breaking changes. 2 new methods.

## v0.15.0

Breaking release: 1 breaking change (All services). 1 new class, 1 new enum, 2173 compatible type
changes.

Arguments whose type includes `Omitted`: one you leave out is no longer sent; before, it went out as
`null` and cleared the field. An explicit `null` is sent and clears the field. To keep a field as it
is, leave the argument out or pass `Omitted::Value`.

### Breaking
**All services**
- `Enum names`: 195 enums renamed, their cases are the same (SDK change: an enum is named after the
  schema, App or method it belongs to). Migrate: use the new name from the list below; the cases are
  the same.

**Renamed enums**
- `AbWinnerRule` → `MailingPatchAbWinnerRule` (`mailingsUpdate`), `MailingWriteAbWinnerRule`
  (`mailingsCreate`)
- `Acting` → `HelpMyGetActing`
- `Action` → `ConsentManagerRecordsListAction` (`consentManagerRecordsList`),
  `ConsentRecordCreateRequestAction` (`consentManagerRecordsCreate`)
- `Adapter` → `SitesCreateAdapter` (`sitesCreate`), `SitesUpdateAdapter` (`sitesUpdate`)
- `Advance` → `HelpStepChangeAdvance` (`helpToursStepsUpdate`), `HelpStepWriteAdvance`
  (`helpToursStepsCreate`)
- `Allocation` → `PromotionBundlePatchAllocation` (`promotionsBundlesUpdate`),
  `PromotionBundleWriteAllocation` (`promotionsBundlesCreate`)
- `ApplyMode` → `CreateProfileApplyMode` (`createProfile`), `UpdateProfileApplyMode`
  (`updateProfile`)
- `ApplyState` → `ProductsTextMappingsListApplyState`
- `ApproverType` → `ApprovalRuleCreateRequestApproverType` (`procurementApprovalRulesCreate`),
  `ApprovalRuleUpdateRequestApproverType` (`procurementApprovalRulesUpdate`)
- `AppsGetDeploymentDownloadType` → `SitesGetDeploymentDownloadType` (`sitesGetDeploymentDownload`)
- `AssetApp` → `CampaignAttachRequestAssetApp` (`campaignsAttach`), `CampaignDetachRequestAssetApp`
  (`campaignsDetach`)
- `AssetStoreVisibility` → `AssetUpdateVisibility` (`assetUpdate`), `StoreAssetRequestVisibility`
  (`assetStore`)
- `AttributionModel` → `CampaignPatchAttributionModel` (`campaignsUpdate`),
  `CampaignWriteAttributionModel` (`campaignsCreate`)
- `AudiencesRulesCreateChannel` → `AudienceRulePatchChannel` (`audiencesRulesUpdate`),
  `AudienceRuleWriteChannel` (`audiencesRulesCreate`), `ConsentImportRequestChannel`
  (`marketingConsentsImportsCreate`), `EligibilityRequestChannel`
  (`marketingConsentsEligibilityCheck`), `MarketingConsentsChannel`
  (`marketingConsentsConsentEventsList`, `marketingConsentsImportsList`,
  `marketingConsentsSubscriptionsList`), `PreferenceLinksRequestChannel`
  (`marketingConsentsPreferencesLinks`), `SubscriptionRequestChannel`
  (`marketingConsentsSubscriptionsRequest`)
- `AudiencesRulesCreateKind` → `AudienceRulePatchKind` (`audiencesRulesUpdate`),
  `AudienceRuleWriteKind` (`audiencesRulesCreate`), `ConditionValidateRequestKind`
  (`promotionsConditionsValidate`), `PromotionConditionPatchKind` (`promotionsConditionsUpdate`),
  `PromotionConditionWriteKind` (`promotionsConditionsCreate`)
- `BlobDefinitionVersion` → `IntegrationsCreateWorkflowBlobDefinitionVersion`
  (`integrationsCreateWorkflow`), `IntegrationsUpdateWorkflowBlobDefinitionVersion`
  (`integrationsUpdateWorkflow`)
- `BudgetBasis` → `PurchaseRequestUpdateRequestBudgetBasis`
- `BudgetType` → `CostCenterCreateRequestBudgetType` (`costCentersCreate`),
  `CostCenterUpdateRequestBudgetType` (`costCentersUpdate`)
- `BuildRuntime` → `SitesCreateBuildRuntime` (`sitesCreate`), `SitesUpdateBuildRuntime`
  (`sitesUpdate`)
- `CampaignsCreateStatus` → `CampaignPatchStatus` (`campaignsUpdate`), `CampaignWriteStatus`
  (`campaignsCreate`)
- `CampaignsPerformanceModel` → `CampaignsModel`
- `Change` → `ClassificationsReleasesCompareChange`
- `Channel` → `AudienceReachRequestChannel`
- `Channels` → `SubscriptionTypeCreateRequestChannels`, `SubscriptionTypeUpdateRequestChannels`
- `CheckIn` → `RecordingPolicyUpdateCheckIn`
- `CheckState` → `ProductsProductClassificationsListCheckState`
- `ClassificationsHiddenListKind` → `ClassificationsHiddenCreateKind`
  (`classificationsHiddenCreate`), `ClassificationsLabelOverridesCreateKind`
  (`classificationsLabelOverridesCreate`), `ClassificationsLabelOverridesListKind`
  (`classificationsLabelOverridesList`), `ClassificationsMappingsCreateKind`
  (`classificationsMappingsCreate`), `ClassificationsMappingsListKind`
  (`classificationsMappingsList`)
- `ClassificationsSystemsOptionsKind` → `ClassificationsUsedValuesListKind`
  (`classificationsUsedValuesList`)
- `Code` → `AvatarsGetBrowserCode`
- `CodeAlphabet` → `LinksHostSettingsCodeAlphabet`
- `Condition` → `ApprovalRuleCreateRequestCondition` (`procurementApprovalRulesCreate`),
  `ApprovalRuleUpdateRequestCondition` (`procurementApprovalRulesUpdate`)
- `ConditionMatch` → `PromotionPatchConditionMatch` (`promotionsUpdate`),
  `PromotionWriteConditionMatch` (`promotionsCreate`)
- `Conditions` → `EvaluateRequestConditions`
- `ConsentManagerCookiesListKind` → `CookieCreateRequestKind` (`consentManagerCookiesCreate`),
  `CookieUpdateRequestKind` (`consentManagerCookiesUpdate`)
- `CostCentersRestrictionsCreateType` → `CostCenterRestrictionCreateRequestType`
  (`costCentersRestrictionsCreate`), `CostCenterRestrictionUpdateRequestType`
  (`costCentersRestrictionsUpdate`)
- `Country` → `CustomersAddressFormatGetCountry`
- `CreateProfileDirection` → `UpdateProfileDirection` (`updateProfile`)
- `CreateProfileFormat` → `UpdateProfileFormat` (`updateProfile`)
- `CreditLimitMode` → `OrganizationChangeCreditRequestCreditLimitMode`
  (`customersOrganizationsChangeCredit`)
- `CubesCreateVcsDeploymentType` → `IntegrationsCreatePackageVcsDeploymentType`
  (`integrationsCreatePackageVcsDeployment`), `SitesCreateTemplateDeploymentType`
  (`sitesCreateTemplateDeployment`), `SitesCreateVcsDeploymentType` (`sitesCreateVcsDeployment`)
- `CustomersContactsCreateRegistrationStatus` → `ContactCreateRequestRegistrationStatus`
- `CustomersOrganizationsBlockKind` → `OrganizationBlockRequestKind`
- `CustomersOrganizationsBlockReason` → `OrganizationBlockRequestReason`
- `CustomersOrganizationsChangeCreditReason` → `OrganizationChangeCreditRequestReason`
- `DataType` → `ClassificationsCustomFeaturesCreateDataType`
  (`classificationsCustomFeaturesCreate`), `ClassificationsCustomFeaturesListDataType`
  (`classificationsCustomFeaturesList`), `ClassificationsCustomFeaturesUpdateDataType`
  (`classificationsCustomFeaturesUpdate`)
- `Deleted` → `PagesDeleted`
- `DeliveryPointType` → `AddressCreateRequestDeliveryPointType` (`customersAddressesCreate`),
  `AddressUpdateRequestDeliveryPointType` (`customersAddressesUpdate`),
  `CustomersAddressesListDeliveryPointType` (`customersAddressesList`)
- `Destination` → `FeedRefPatchDestination` (`adsFeedsUpdate`), `FeedRefWriteDestination`
  (`adsFeedsCreate`)
- `Device` → `MailingPreviewRequestDevice`
- `Direction` → `IntegrationsDirection`
- `Discarded` → `CostCentersBudgetsListDiscarded`
- `DocumentsDocumentsListSource` → `ProductsAssetsListSource`
- `DoneWhen` → `HelpItemChangeDoneWhen` (`helpChecklistsItemsUpdate`), `HelpItemWriteDoneWhen`
  (`helpChecklistsItemsCreate`)
- `Effect` → `ApprovalRuleCreateRequestEffect` (`procurementApprovalRulesCreate`),
  `ApprovalRuleUpdateRequestEffect` (`procurementApprovalRulesUpdate`)
- `Entity` → `CompanyListRevisionsEntity`
- `EntityType` → `ProductsAttributeSchemaEntityType`
- `Event` → `ConversionRulePatchEvent` (`adsRulesUpdate`), `ConversionRuleWriteEvent`
  (`adsRulesCreate`)
- `ExecutionMode` → `IntegrationsCreateWorkflowExecutionMode` (`integrationsCreateWorkflow`),
  `IntegrationsUpdateWorkflowExecutionMode` (`integrationsUpdateWorkflow`)
- `Factor` → `AuthMfaChallengeRequestFactor`
- `Fields` → `IntegrationsListNodesFields`
- `Format` → `CreateExportFormat` (`createExport`), `CreateImportFormat` (`createImport`)
- `FormsSubmissionsPruneStatus` → `FormSubmissionPruneRequestStatus`
- `Framework` → `SitesCreateFramework` (`sitesCreate`), `SitesUpdateFramework` (`sitesUpdate`)
- `GoalMetric` → `CampaignPatchGoalMetric` (`campaignsUpdate`), `CampaignWriteGoalMetric`
  (`campaignsCreate`)
- `GoogleSignals` → `PurposeCreateRequestGoogleSignals`, `PurposeUpdateRequestGoogleSignals`
- `HelpAnchorsListSurface` → `AnchorReportSurface` (`helpAnchorsReport`), `HelpAnchorChangeSurface`
  (`helpAnchorsUpdate`), `HelpAnchorWriteSurface` (`helpAnchorsCreate`), `HelpArticleChangeSurface`
  (`helpArticlesUpdate`), `HelpArticleWriteSurface` (`helpArticlesCreate`),
  `HelpChecklistChangeSurface` (`helpChecklistsUpdate`), `HelpChecklistWriteSurface`
  (`helpChecklistsCreate`), `HelpProgressSurface` (`helpMyProgress`), `HelpSurface`
  (`helpAnchorsExpected`, `helpAnchorsList`, `helpArticlesList`, `helpChecklistsList`,
  `helpMyArticle`, `helpMyGet`, `helpMySearch`, `helpMyTour`, `helpToursList`),
  `HelpTourChangeSurface` (`helpToursUpdate`), `HelpTourWriteSurface` (`helpToursCreate`)
- `HelpArticlesListAudience` → `HelpArticleChangeAudience` (`helpArticlesUpdate`),
  `HelpArticleWriteAudience` (`helpArticlesCreate`), `HelpAudience` (`helpArticlesList`,
  `helpToursList`), `HelpTourChangeAudience` (`helpToursUpdate`), `HelpTourWriteAudience`
  (`helpToursCreate`)
- `HelpArticlesListStatus` → `HelpStatus`
- `HelpMyProgressKind` → `HelpProgressKind`
- `HelpMyProgressState` → `HelpProgressState`
- `Holder` → `LoyaltyProgramPatchHolder` (`loyaltyProgramsUpdate`), `LoyaltyProgramWriteHolder`
  (`loyaltyProgramsCreate`)
- `IncludeEnum` → `IntegrationsListTemplatesInclude`
- `IncludePayloads` → `IntegrationsListRunStepsIncludePayloads`
- `IntegrationsCreateTriggerType` → `IntegrationsUpdateTriggerType` (`integrationsUpdateTrigger`)
- `IntegrationsListTenantRunsStatus` → `IntegrationsStatus`
- `Kind` → `AudiencePatchKind` (`audiencesUpdate`), `AudienceWriteKind` (`audiencesCreate`)
- `Lang` → `PriceCheckRequestLang` (`pricesCheck`)
- `Layout` → `BannerDraftUpdateByIdRequestLayout` (`consentManagerBannerUpdateById`),
  `BannerDraftUpdateRequestLayout` (`consentManagerBannerUpdate`)
- `LegalBasis` → `ConsentManagerPurposesListLegalBasis` (`consentManagerPurposesList`),
  `PurposeCreateRequestLegalBasis` (`consentManagerPurposesCreate`),
  `PurposeUpdateRequestLegalBasis` (`consentManagerPurposesUpdate`)
- `LegalBasisOverride` → `ConsentManagerVendorsListLegalBasisOverride`
  (`consentManagerVendorsList`), `VendorCreateRequestLegalBasisOverride`
  (`consentManagerVendorsCreate`), `VendorUpdateRequestLegalBasisOverride`
  (`consentManagerVendorsUpdate`)
- `License` → `ProductsAssetsListLicense`
- `LinksLinkStoreKind` → `LinkInputKind`
- `LinksLinkStoreStatus` → `LinkInputStatus`
- `Load` → `TagManagerMarketingTagInputLoad`
- `Locale` → `MarketingConsentsConsentTextsSuggestionLocale`
- `Locales` → `SetupConsentTextsRequestLocales`
- `LoyaltyMembershipsCreateStatus` → `LoyaltyMembershipPatchStatus` (`loyaltyMembershipsUpdate`),
  `LoyaltyMembershipWriteStatus` (`loyaltyMembershipsCreate`)
- `LoyaltyProgramsCreateKind` → `LoyaltyProgramPatchKind` (`loyaltyProgramsUpdate`),
  `LoyaltyProgramWriteKind` (`loyaltyProgramsCreate`)
- `MarketingConsentsConsentEventsListLegalBasis` → `MarketingConsentsLegalBasis`
- `MarketingConsentsImportsListLegalBasis` → `ConsentImportRequestLegalBasis`
  (`marketingConsentsImportsCreate`)
- `MarketingConsentsSubscriptionsRequestSource` → `SubscriptionRequestSource`
- `MarketsLocalesCreateStatus` → `MarketLocaleCreateRequestStatus`
- `MatchEnum` → `LinkInputMatch`
- `MatchMode` → `AudienceRulePatchMatchMode` (`audiencesRulesUpdate`), `AudienceRuleWriteMatchMode`
  (`audiencesRulesCreate`), `ConditionValidateRequestMatchMode` (`promotionsConditionsValidate`),
  `PromotionConditionPatchMatchMode` (`promotionsConditionsUpdate`),
  `PromotionConditionWriteMatchMode` (`promotionsConditionsCreate`)
- `MemberType` → `CustomersSegmentsListMemberType`
- `MessageClass` → `TemplateStoreMessageClass` (`templateStore`), `TemplateUpdateMessageClass`
  (`templateUpdate`), `TemplateUpdatePatchMessageClass` (`templateUpdatePatch`)
- `Method` → `AppsCreateExecutionMethod`
- `Mode` → `CreateImportMode`
- `Model` → `AdsSpendRoasModel`
- `Name` → `CartsVocabulariesGetName`
- `OnSwitchOff` → `RecordingPolicyUpdateOnSwitchOff`
- `Order` → `LoyaltyProgramsNearNextTierOrder`
- `Origin` → `QuotesListOrigin`
- `Output` → `AvatarsGetScreenshotOutput`
- `PagesSeedMode` → `SeedRequestMode`
- `Parts` → `PriceListCopyRequestParts`
- `Period` → `LoyaltyProgramPatchPeriod` (`loyaltyProgramsUpdate`), `LoyaltyProgramWritePeriod`
  (`loyaltyProgramsCreate`)
- `Permissions` → `AvatarsGetScreenshotPermissions`
- `Placement` → `HelpStepChangePlacement` (`helpToursStepsUpdate`), `HelpStepWritePlacement`
  (`helpToursStepsCreate`)
- `Platform` → `AdAccountPatchPlatform` (`adsAccountsUpdate`), `AdAccountWritePlatform`
  (`adsAccountsCreate`)
- `PriceReason` → `AddItemRequestPriceReason` (`quotesPricingAddItem`),
  `PriceItemRequestPriceReason` (`quotesPricingItem`)
- `PricingType` → `ShippingMethodsListPricingType`
- `Priority` → `AnnouncementChangePriority` (`newsAnnouncementsUpdate`), `AnnouncementWritePriority`
  (`newsAnnouncementsCreate`), `MessageWritePriority` (`newsMessagesSend`)
- `ProcurementPurchaseRequestItemsCreateType` → `PurchaseRequestItemCreateRequestType`
  (`procurementPurchaseRequestItemsCreate`), `PurchaseRequestItemUpdateRequestType`
  (`procurementPurchaseRequestItemsUpdate`)
- `ProductsChannelsAssignMode` → `ProductChannelsAssignRequestMode`
- `ProductsCopyParts` → `ProductCopyRequestParts`
- `ProductsListKind` → `ProductsKind`
- `ProductsListTrashed` → `ProductsTrashed`
- `PromotionsBatchesCreateStatus` → `VoucherBatchPatchStatus` (`promotionsBatchesUpdate`),
  `VoucherBatchWriteStatus` (`promotionsBatchesCreate`), `VoucherPatchStatus`
  (`promotionsVouchersUpdate`), `VoucherWriteStatus` (`promotionsVouchersCreate`)
- `PromotionsCopyParts` → `PromotionCopyRequestParts`
- `PromotionsCreateStatus` → `PromotionPatchStatus` (`promotionsUpdate`), `PromotionWriteStatus`
  (`promotionsCreate`)
- `PromotionsEffectsCreateKind` → `PromotionEffectPatchKind` (`promotionsEffectsUpdate`),
  `PromotionEffectWriteKind` (`promotionsEffectsCreate`)
- `PromotionsGroupsCreateMode` → `StackingGroupPatchMode` (`promotionsGroupsUpdate`),
  `StackingGroupWriteMode` (`promotionsGroupsCreate`)
- `PromotionsRedemptionsReleaseReason` → `PromotionReleaseRequestReason`
- `Protocol` → `PunchoutFieldMappingImportRequestProtocol`
- `Purpose` → `AnnouncementChangePurpose` (`newsAnnouncementsUpdate`), `AnnouncementWritePurpose`
  (`newsAnnouncementsCreate`), `MessageWritePurpose` (`newsMessagesSend`),
  `NewsAnnouncementsListPurpose` (`newsAnnouncementsList`)
- `Queue` → `PipelineOpportunitiesListQueue`
- `QuotesCopyParts` → `CopyQuoteRequestParts`
- `QuotesTrailAttachDirection` → `AttachRequestDirection`
- `Range` → `AppsRange`
- `Reach` → `PromotionPatchReach` (`promotionsUpdate`), `PromotionWriteReach` (`promotionsCreate`)
- `ReachedBy` → `StageCreateReachedBy` (`pipelineStagesCreate`), `StageUpdateReachedBy`
  (`pipelineStagesUpdate`)
- `Reason` → `ContactRevokeAccessRequestReason`
- `RecurrenceKind` → `PromotionPatchRecurrenceKind` (`promotionsUpdate`),
  `PromotionWriteRecurrenceKind` (`promotionsCreate`)
- `RedirectStatus` → `LinkInputRedirectStatus`
- `Relation` → `ClassificationsMappingsCreateRelation` (`classificationsMappingsCreate`),
  `ClassificationsMappingsListRelation` (`classificationsMappingsList`),
  `ClassificationsMappingsUpdateRelation` (`classificationsMappingsUpdate`)
- `ReleaseMode` → `AppsCreateDeploymentReleaseMode` (`appsCreateDeployment`),
  `CubesCreateDeploymentReleaseMode` (`cubesCreateDeployment`),
  `IntegrationsCreatePackageDeploymentReleaseMode` (`integrationsCreatePackageDeployment`),
  `SitesCreateDeploymentReleaseMode` (`sitesCreateDeployment`)
- `ReportState` → `VisitsListReportState`
- `ResourceType` → `AuditIndexResourceType`
- `ReturnBehaviour` → `PromotionPatchReturnBehaviour` (`promotionsUpdate`),
  `PromotionWriteReturnBehaviour` (`promotionsCreate`)
- `ReviewsCreateSource` → `ReviewWriteSource`
- `ReviewsCreateState` → `ReviewWriteState`
- `RuleMatch` → `AudiencePatchRuleMatch` (`audiencesUpdate`), `AudiencePreviewRequestRuleMatch`
  (`audiencesPreview`), `AudienceWriteRuleMatch` (`audiencesCreate`),
  `SegmentRulePreviewRequestRuleMatch` (`customersSegmentsRulesPreview`)
- `Runtime` → `AppsCreateRuntime` (`appsCreate`), `AppsUpdateRuntime` (`appsUpdate`)
- `Runtimes` → `AppsListTemplatesRuntimes`
- `SalesRepsRolesListScope` → `SalesRoleCreateRequestScope` (`salesRepsRolesCreate`),
  `SalesRoleUpdateRequestScope` (`salesRepsRolesUpdate`)
- `Scope` → `CampaignsCalendarReadScope`
- `Scopes` → `AppsCreateScopes`, `AppsUpdateScopes`
- `SearchEventsType` → `EventRequestType`
- `ShopAccess` → `CustomersContactsListShopAccess`
- `Site` → `MenuUpdateRequestSite` (`pagesMenusUpdate`), `PageUpdateRequestSite` (`pagesUpdate`)
- `Slot` → `CompanySlot`
- `Sort` → `IntegrationsSort`
- `Source` → `CustomersSegmentMembersListSource`
- `Starter` → `MailingPatchStarter` (`mailingsUpdate`), `MailingWriteStarter` (`mailingsCreate`)
- `State` → `MarketingConsentsImportsListState`
- `Status` → `AccountStatusStatus`
- `SuppressionIndexReason` → `SuppressionStoreReason` (`suppressionStore`)
- `SuppressionIndexScope` → `SuppressionStoreScope` (`suppressionStore`)
- `Surface` → `ConsentManagerRecordsListSurface` (`consentManagerRecordsList`),
  `ConsentRecordCreateRequestSurface` (`consentManagerRecordsCreate`)
- `TagManagerTagsCreateKind` → `TagManagerMarketingTagInputKind`
- `TagManagerTriggersCreateKind` → `TagManagerTriggerInputKind`
- `TagManagerVariablesCreateKind` → `TagManagerVariableInputKind`
- `Target` → `SegmentRulePreviewRequestTarget`
- `TargetScope` → `PromotionEffectPatchTargetScope` (`promotionsEffectsUpdate`),
  `PromotionEffectWriteTargetScope` (`promotionsEffectsCreate`)
- `Theme` → `AvatarsGetScreenshotTheme`
- `ThresholdKind` → `LoyaltyTierPatchThresholdKind` (`loyaltyTiersUpdate`),
  `LoyaltyTierWriteThresholdKind` (`loyaltyTiersCreate`)
- `Timezone` → `AvatarsGetScreenshotTimezone`
- `TimezoneMode` → `MailingPatchTimezoneMode` (`mailingsUpdate`),
  `MailingScheduleRequestTimezoneMode` (`mailingsSchedule`), `MailingWriteTimezoneMode`
  (`mailingsCreate`)
- `Tone` → `AddressTypeRowCreateRequestTone` (`customersAddressTypesCreate`),
  `AddressTypeRowUpdateRequestTone` (`customersAddressTypesUpdate`),
  `AssignmentRoleCreateRequestTone` (`salesRepsAssignmentRolesCreate`),
  `AssignmentRoleUpdateRequestTone` (`salesRepsAssignmentRolesUpdate`),
  `ContactEventKindCreateRequestTone` (`customersContactEventKindsCreate`),
  `ContactEventKindUpdateRequestTone` (`customersContactEventKindsUpdate`),
  `ContactLifecycleStageCreateRequestTone` (`customersContactLifecycleStagesCreate`),
  `ContactLifecycleStageUpdateRequestTone` (`customersContactLifecycleStagesUpdate`),
  `ContactPointKindCreateRequestTone` (`customersContactPointKindsCreate`),
  `ContactPointKindUpdateRequestTone` (`customersContactPointKindsUpdate`),
  `CustomerGroupCreateRequestTone` (`customersCustomerGroupsCreate`),
  `CustomerGroupUpdateRequestTone` (`customersCustomerGroupsUpdate`), `LegalFormCreateRequestTone`
  (`customersLegalFormsCreate`), `LegalFormUpdateRequestTone` (`customersLegalFormsUpdate`),
  `LifecycleStageCreateRequestTone` (`customersLifecycleStagesCreate`),
  `LifecycleStageUpdateRequestTone` (`customersLifecycleStagesUpdate`),
  `PaymentTermCreateRequestTone` (`customersPaymentTermsCreate`), `PaymentTermUpdateRequestTone`
  (`customersPaymentTermsUpdate`), `RoleUpdateRequestTone` (`customersRolesUpdate`),
  `ShippingServiceLevelCreateRequestTone` (`shippingServiceLevelsCreate`),
  `ShippingServiceLevelUpdateRequestTone` (`shippingServiceLevelsUpdate`),
  `ShippingWeightUnitCreateRequestTone` (`shippingWeightUnitsCreate`),
  `ShippingWeightUnitUpdateRequestTone` (`shippingWeightUnitsUpdate`)
- `TriggerKind` → `JourneyPatchTriggerKind` (`journeysUpdate`), `JourneyWriteTriggerKind`
  (`journeysCreate`)
- `TriggerType` → `IntegrationsTriggerType`
- `TurnoverSource` → `BonusAgreementPatchTurnoverSource`
- `Type` → `AppsCreateTemplateDeploymentType`
- `UnitChoice` → `PromotionEffectPatchUnitChoice` (`promotionsEffectsUpdate`),
  `PromotionEffectWriteUnitChoice` (`promotionsEffectsCreate`)
- `UnknownPath` → `LinksHostSettingsUnknownPath`
- `Unmatched` → `PurchaseRequestImportRequestUnmatched`
- `UploadStoreVisibility` → `CreateUploadRequestVisibility`
- `UseCases` → `AppsListTemplatesUseCases`
- `ValidationStatus` → `AddressCreateRequestValidationStatus` (`customersAddressesCreate`),
  `AddressUpdateRequestValidationStatus` (`customersAddressesUpdate`),
  `CustomersAddressesListValidationStatus` (`customersAddressesList`)
- `ValueBasis` → `PipelineCreateValueBasis` (`pipelinePipelinesCreate`), `PipelineUpdateValueBasis`
  (`pipelinePipelinesUpdate`)
- `ValueSource` → `ConversionRulePatchValueSource` (`adsRulesUpdate`),
  `ConversionRuleWriteValueSource` (`adsRulesCreate`)
- `ValueType` → `PromotionEffectPatchValueType` (`promotionsEffectsUpdate`),
  `PromotionEffectWriteValueType` (`promotionsEffectsCreate`)
- `Variant` → `PaymentsLogosGetVariant`
- `VcsTriggerMode` → `AppsCreateVcsTriggerMode` (`appsCreate`), `AppsUpdateVcsTriggerMode`
  (`appsUpdate`), `CubesCreateVcsTriggerMode` (`cubesCreate`), `CubesUpdateVcsTriggerMode`
  (`cubesUpdate`), `IntegrationsCreatePackageVcsTriggerMode` (`integrationsCreatePackage`),
  `IntegrationsUpdatePackageVcsTriggerMode` (`integrationsUpdatePackage`),
  `SitesCreateVcsTriggerMode` (`sitesCreate`), `SitesUpdateVcsTriggerMode` (`sitesUpdate`)
- `Visibility` → `AttachRequestVisibility` (`quotesTrailAttach`), `DocumentsListVisibility`
  (`documentsList`), `NoteRequestVisibility` (`quotesTrailNote`)
- `VisitsActivitiesListKind` → `ActivityCreateKind` (`visitsActivitiesCreate`)
- `VisitsAppointmentsListKind` → `AppointmentCreateKind` (`visitsAppointmentsCreate`),
  `AppointmentUpdateKind` (`visitsAppointmentsUpdate`)
- `VisitsAppointmentsUpdateState` → `AppointmentUpdateState`
- `VisitsTasksCreateLinkKind` → `TaskCreateLinkKind` (`visitsTasksCreate`), `TaskUpdateLinkKind`
  (`visitsTasksUpdate`)
- `VisitsVocabularyValuesListVocabulary` → `VocabularyValueCreateVocabulary`
  (`visitsVocabularyValuesCreate`), `VocabularyValueUpdateVocabulary`
  (`visitsVocabularyValuesUpdate`)
- `Vocabulary` → `PipelineVocabularyValuesListVocabulary` (`pipelineVocabularyValuesList`),
  `ValueCreateVocabulary` (`pipelineVocabularyValuesCreate`)
- `WhatsappCategory` → `TemplateStoreWhatsappCategory` (`templateStore`),
  `TemplateUpdatePatchWhatsappCategory` (`templateUpdatePatch`), `TemplateUpdateWhatsappCategory`
  (`templateUpdate`)
- `When` → `PromotionEndRequestWhen`
- `WonRule` → `PipelineCreateWonRule` (`pipelinePipelinesCreate`), `PipelineUpdateWonRule`
  (`pipelinePipelinesUpdate`)

## v0.14.0

Breaking release: 121 breaking changes in 15 areas. 8 new classes, 219 new methods, 4 new optional
fields, 11 new enums, 180 new enum cases.

### Breaking
**AudiencesAudiences**
- `AudiencesAudiences`: class removed (SDK change: the name no longer repeats its App). Migrate: use
  `Audiences`.
**AudiencesMembers**
- `audiencesAudiencesImport`: method removed (SDK change: the name no longer repeats its App).
  Migrate: drop the repeated `Audiences`: `audiencesAudiencesCreate` is now `audiencesCreate`, and
  so on.
**CampaignsCampaigns**
- `CampaignsCampaigns`: class removed (SDK change: the name no longer repeats its App). Migrate: use
  `Campaigns`.
**CostCenters**
- `costCentersCostCentersArchive`, `costCentersCostCentersConsume`, `costCentersCostCentersCreate`,
  `costCentersCostCentersDelete`, `costCentersCostCentersGet`, `costCentersCostCentersList`,
  `costCentersCostCentersUpdate`: method removed (SDK change: the name no longer repeats its App).
  Migrate: drop the repeated `CostCenters`: `costCentersCostCentersCreate` is now
  `costCentersCreate`, and so on.
**DocumentsRegister**
- `documentsDocumentsCreate`, `documentsDocumentsDelete`, `documentsDocumentsEmptyTrash`,
  `documentsDocumentsGet`, `documentsDocumentsLink`, `documentsDocumentsList`,
  `documentsDocumentsPurge`, `documentsDocumentsRestore` and 1 more: method removed (SDK change: the
  name no longer repeats its App). Migrate: drop the repeated `Documents`:
  `documentsDocumentsCreate` is now `documentsCreate`, and so on.
**JourneysJourneys**
- `JourneysJourneys`: class removed (SDK change: the name no longer repeats its App). Migrate: use
  `Journeys`.
**MailingsMailings**
- `MailingsMailings`: class removed (SDK change: the name no longer repeats its App). Migrate: use
  `Mailings`.
**Pages**
- `pagesPagesBundles`, `pagesPagesCreate`, `pagesPagesDelete`, `pagesPagesDuplicate`,
  `pagesPagesGet`, `pagesPagesList`, `pagesPagesPublishSourceTranslations`, `pagesPagesPurge` and 4
  more: method removed (SDK change: the name no longer repeats its App). Migrate: drop the repeated
  `Pages`: `pagesPagesCreate` is now `pagesCreate`, and so on.
**PromotionsPromotions**
- `PromotionsPromotions`: class removed (SDK change: the name no longer repeats its App). Migrate:
  use `Promotions`.
**QuotesQuotes**
- `QuotesQuotes`: class removed (SDK change: the name no longer repeats its App). Migrate: use
  `Quotes`.
**ReviewsReviews**
- `ReviewsReviews`: class removed (SDK change: the name no longer repeats its App). Migrate: use
  `Reviews`.
**SalesRepsRoster**
- `salesRepsRepsCreate`, `salesRepsRepsDelete`, `salesRepsRepsGet`, `salesRepsRepsList`,
  `salesRepsRepsPhotoDelete`, `salesRepsRepsPhotoSet`, `salesRepsRepsRecount`,
  `salesRepsRepsUpdate`: method removed (SDK change: the name no longer repeats its App). Migrate:
  drop the repeated `Reps`: `salesRepsRepsCreate` is now `salesRepsCreate`, and so on.
**SalesRepsSignIn**
- `salesRepsRepsIdentity`, `salesRepsRepsInvite`: method removed (SDK change: the name no longer
  repeats its App). Migrate: drop the repeated `Reps`: `salesRepsRepsCreate` is now
  `salesRepsCreate`, and so on.
**VisitsVisits**
- `VisitsVisits`: class removed (SDK change: the name no longer repeats its App). Migrate: use
  `Visits`.
**Enums**
- `BUN10`, `BUN11`, `BUN12`, `BUN13`, `DART218`, `DART219`, `DART30`, `DART31` and 52 more: method
  removed (SDK change: versions keep their dot). Migrate: use the member with the dot as `_`:
  `DART3_10` for `DART310`, `NODE18_0` for `NODE180`, and so on.
- `BuildRuntime`, `Runtime`, `Runtimes`: removed cases `BUN10`, `BUN11`, `BUN12`, `BUN13`,
  `DART218`, `DART219`, `DART30`, `DART31`, `DART310`, `DART33`, `DART35`, `DART38`, `DART39`,
  `DENO146`, `DENO20`, `DENO25`, `DENO26`, `DOTNET80`, `FLUTTER324`, `FLUTTER327`, `FLUTTER329`,
  `FLUTTER332`, `FLUTTER335`, `FLUTTER338`, `GO123`, `GO124`, `GO125`, `GO126`, `JAVA110`,
  `JAVA170`, `JAVA210`, `JAVA80`, `KOTLIN18`, `KOTLIN19`, `KOTLIN20`, `KOTLIN23`, `NODE180`,
  `NODE200`, `PHP81`, `PHP82`, `PHP83`, `PHP84`, `PYTHON310`, `PYTHON311`, `PYTHON312`, `PYTHON313`,
  `PYTHON314`, `PYTHON39`, `PYTHONML311`, `PYTHONML312`, `PYTHONML313`, `RUBY31`, `RUBY32`,
  `RUBY33`, `RUBY34`, `RUBY40`, `SWIFT510`, `SWIFT58`, `SWIFT59`, `SWIFT62` (SDK change: versions
  keep their dot). Migrate: use the member with the dot as `_`: `DART3_10` for `DART310`, `NODE18_0`
  for `NODE180`, and so on.
- `CampaignsCampaignsCreateStatus`: enum removed (SDK change: the name no longer repeats its App).
  Migrate: use `CampaignsCreateStatus`.
- `CampaignsCampaignsPerformanceModel`: enum removed (SDK change: the name no longer repeats its
  App). Migrate: use `CampaignsPerformanceModel`.
- `PromotionsPromotionsCopyParts`: enum removed (SDK change: the name no longer repeats its App).
  Migrate: use `PromotionsCopyParts`.
- `PromotionsPromotionsCreateStatus`: enum removed (SDK change: the name no longer repeats its App).
  Migrate: use `PromotionsCreateStatus`.
- `QuotesQuotesCopyParts`: enum removed (SDK change: the name no longer repeats its App). Migrate:
  use `QuotesCopyParts`.
- `QuotesQuotesVocabularyName`: enum removed (SDK change: the name no longer repeats its App).
  Migrate: use `QuotesVocabularyName`.
- `ReviewsReviewsCreateSource`: enum removed (SDK change: the name no longer repeats its App).
  Migrate: use `ReviewsCreateSource`.
- `ReviewsReviewsCreateState`: enum removed (SDK change: the name no longer repeats its App).
  Migrate: use `ReviewsCreateState`.
- `VisitsVisitsCheckInKind`: enum removed (SDK change: the name no longer repeats its App). Migrate:
  use `VisitsCheckInKind`.
- `VisitsVisitsListOrder`: enum removed (SDK change: the name no longer repeats its App). Migrate:
  use `VisitsListOrder`.
- `VisitsVisitsListState`: enum removed (SDK change: the name no longer repeats its App). Migrate:
  use `VisitsListState`.

## v0.13.2

No breaking changes. 7 new classes, 50 new enums.

## v0.13.1

No breaking changes. 12 new methods, 7 new enums, 2 new enum cases, 1 compatible type change.

## v0.13.0

Adds 36 service classes for APIs that were already live when 0.12.0 shipped but missing from it
(classifications, documents, news, pipeline, signals, visits).

Breaking release: 1 breaking change (Search). 36 new classes, 11 new methods, 6 new optional fields,
142 new enums.

### Breaking
**Search**
- `Collection`: enum removed; used by `searchGetCollection`, `searchGetDocument`,
  `searchSearchDocuments`, `searchSearchDocumentsGet`. Migrate: pass the string value instead.

## v0.12.0
- Breaking: argument order changed on 21 methods (only calls that pass arguments by position break): Customers.customersAuthRegister, CustomersOrganizations.customersOrganizationsCreate, CustomersOrganizations.customersOrganizationsList, CustomersOrganizations.customersOrganizationsOnboard, CustomersOrganizations.customersOrganizationsUpdate, InventoriesLocations.inventoriesLocationsCreate, InventoriesLocations.inventoriesLocationsList, InventoriesLocations.inventoriesLocationsUpdate, Markets.marketsCreate, Markets.marketsList, Markets.marketsUpdate, Orders.ordersCancel and 9 more
- Breaking: parameter format type changed on Io.createProfile, Io.updateProfile
- Breaking: parameter type type changed on Io.listBulkJobs
- Breaking: parameter origin type changed on QuotesQuotes.quotesQuotesList
- Breaking: parameter collection type changed on Search.searchGetCollection, Search.searchGetDocument, Search.searchSearchDocuments, Search.searchSearchDocumentsGet
- Breaking: removed Collection, LinkKind.APP, LinkKind.FIXED, LinkKind.PRODUCT, LinkKind.REDIRECTRULE, LinkKind.SHORT, Origin.BUYER, Origin.SELLER
- Breaking: return type changed on LinkInputRedirectStatus.jsonSerialize, LinkRedirectStatus.jsonSerialize, RedirectStatus.jsonSerialize, Apps.appsAcceptRelease, Apps.appsAcceptThemeRelease, Apps.appsGetMarketplaceStatus, Apps.appsInstallFromMarketplace, Apps.appsListMarketplace, Apps.appsListReleases, Apps.appsListThemeReleases, Apps.appsPublish, Apps.appsPublishTheme and 6 more
- Breaking: parameter status type changed on Io.listBulkJobs
- New methods: Client.anonymous, Client.appendQuery, Client.formField, Client.getEndpoint, Client.getLastResponse, Client.isList, Client.part, Client.pathValue, Client.payloadSize, Client.scalar, Client.serverBase, Client.setClientId, Client.simpleValue, Auth.authEndSalesUserConnection, Auth.authListSalesUserConnections, Carts.cartsForOrganization, CustomersContacts.customersMyPreferencesGet, CustomersContacts.customersMyPreferencesReplace, CustomersValueLists.customersCustomerGroupsCreate, CustomersValueLists.customersCustomerGroupsDelete, CustomersValueLists.customersCustomerGroupsGet, CustomersValueLists.customersCustomerGroupsList, CustomersValueLists.customersCustomerGroupsUpdate, CustomersValueLists.customersLegalFormsCreate, CustomersValueLists.customersLegalFormsDelete, CustomersValueLists.customersLegalFormsGet, CustomersValueLists.customersLegalFormsList, CustomersValueLists.customersLegalFormsUpdate, InventoriesLocations.inventoriesStoresList, PromotionsPromotions.promotionsSalesCustomers, PromotionsPromotions.promotionsSalesList, SalesRepsPortal.salesRepsMyColleaguesList, SalesRepsPortal.salesRepsMyPhotoDelete, SalesRepsPortal.salesRepsMyPhotoSet, SalesRepsPortal.salesRepsMyProfileRead, SalesRepsRoster.salesRepsRepsPhotoDelete, SalesRepsRoster.salesRepsRepsPhotoSet, Settings.settingsListPortals
- New options onItem, query, wholeBody on Client.call
- New option idempotencyKey on AdsAccounts.adsAccountsCreate, AdsAccounts.adsAccountsDelete, AdsAccounts.adsAccountsEmptyTrash, AdsAccounts.adsAccountsPurge, AdsAccounts.adsAccountsRestore, AdsAccounts.adsAccountsStatus, AdsAccounts.adsAccountsUpdate, AdsConversions.adsConversionsResult, AdsConversions.adsConversionsRetry, AdsFeeds.adsFeedsCreate, AdsFeeds.adsFeedsDelete, AdsFeeds.adsFeedsUpdate and 832 more
- New options customerGroup, idempotencyKey, legalForm on Customers.customersAuthRegister, CustomersOrganizations.customersOrganizationsCreate, CustomersOrganizations.customersOrganizationsUpdate
- New options customerGroup, legalForm on CustomersOrganizations.customersOrganizationsList
- New options billingEmail, billingPhone, contactLeadSource, contactLifecycleStage, contactSalutation, customerGroup, idempotencyKey, legalForm, note, shippingCity, shippingCountry, shippingStreet, shippingZip on CustomersOrganizations.customersOrganizationsOnboard
- New option acceptLanguage on Forms.formsAfterSubmit, Forms.formsChecklist, Forms.formsFigures, Forms.formsShare
- New options email, idempotencyKey, openingHours, phone, xpublic on InventoriesLocations.inventoriesLocationsCreate, InventoriesLocations.inventoriesLocationsUpdate
- New options email, openingHours, phone, xpublic on InventoriesLocations.inventoriesLocationsList
- New options idempotencyKey, seller on Markets.marketsCreate, Markets.marketsUpdate
- New option seller on Markets.marketsList
- New options dryRun, idempotencyKey on Orders.ordersCancel, PagesEditor.pagesEditorPublish
- New options surchargeTaxAmount, surchargeTotal on Orders.ordersList
- New options idempotencyKey, surcharges on Orders.ordersPlace
- New option site on Pages.pagesMenusList, Pages.pagesPagesBundles, Pages.pagesPagesList, Pages.pagesSettingsSiteGet, Pages.pagesSettingsSiteList, PagesDelivery.pagesDeliveryMenus, PagesDelivery.pagesDeliveryPages, PagesDelivery.pagesDeliverySiteSettings
- New options idempotencyKey, site on Pages.pagesMenusUpdate, Pages.pagesMenusUpsert, Pages.pagesPagesCreate, Pages.pagesPagesUpdate, Pages.pagesSeed, Pages.pagesSettingsSiteDelete, Pages.pagesSettingsSitePut
- New options route, site on PagesDelivery.pagesDeliveryPage
- New option idempotencyKeyHeader on PaymentsLedger.paymentsCreate
- New options compareValue, compareValueTo, comparison, depth, idempotencyKey, kind, matchMode, rightSubject, subject on PromotionsPromotions.promotionsConditionsValidate
- New options photoAssetId, photoPath on SalesRepsRoster.salesRepsRepsList
- New option xRevenexxLocale on Search.searchEvents
- New options xRevenexxChannel, xRevenexxLocale on Search.searchQuery, Search.searchSuggest
- New types: ActivityCreateKind, ActivityKind, AdaptedClassLabelSource, AdaptedClassOrigin, AdaptedClassWithFeaturesLabelSource, AdaptedClassWithFeaturesOrigin, AnnouncementChangePriority, AnnouncementChangePurpose, AnnouncementKind, AnnouncementNotifyState, AnnouncementPriority, AnnouncementPurpose and 192 more
- New enum values: CustomersVocabulariesGetName.CUSTOMERGROUPS, CustomersVocabulariesGetName.LEGALFORMS, DocumentVocabularyName.MATERIALCATEGORIES, DocumentVocabularyPathName.MATERIALCATEGORIES, LinkKind.ACTIVITY, LinkKind.LEAD, LinkKind.OPPORTUNITY, LinkKind.ORDER, LinkKind.QUOTE, LinkKind.VISIT, Origin.OWN, Origin.STANDARD and 2 more
- Also changed: Client.call, Apps.appsGetDeploymentDownload, Avatars.avatarsGetBrowser, Avatars.avatarsGetCreditCard, Avatars.avatarsGetFlag, Avatars.avatarsGetImage, Avatars.avatarsGetInitials, Avatars.avatarsGetQR, Avatars.avatarsGetScreenshot, CartsIo.cartsImport, ConsentManagerRegistry.consentManagerCookiesCreate, ConsentManagerRegistry.consentManagerCookiesUpdate and 54 more

## v0.11.0
- Breaking: the request bodies of marketing-consents confirm and withdraw, quotes review and quotes number-range defaults now list only the fields those endpoints accept; quotesRangesDefaults() takes a required $data
- Breaking: the Collection, ReviewRequestState and QuotesPricingReviewState enums are removed
- Regenerated from the latest API specification

## v0.10.0
- Breaking: argument order changed on 1 method (only calls that pass arguments by position break): CustomersContacts.customersOrganizationsEventsCreate
- Breaking: parameter origin type changed on QuotesQuotes.quotesQuotesList
- Breaking: parameter collection type changed on Search.searchGetCollection, Search.searchGetDocument, Search.searchSearchDocuments, Search.searchSearchDocumentsGet
- New methods: Products.productsClassificationChange, Products.productsClassificationForm, Products.productsClassificationSuggestions, Products.productsClassificationSummary, Products.productsClassificationValuesWrite, Products.productsHighlightOptions, Products.productsTextMappingsApply, Products.productsTextMappingsCreate, Products.productsTextMappingsDelete, Products.productsTextMappingsGet, Products.productsTextMappingsList, Products.productsTextMappingsUpdate, ProductsDataModel.productsClassFamilyRulesCreate, ProductsDataModel.productsClassFamilyRulesDelete, ProductsDataModel.productsClassFamilyRulesGet, ProductsDataModel.productsClassFamilyRulesList, ProductsDataModel.productsClassFamilyRulesUpdate, ProductsDataModel.productsFamiliesGroupSuggestions, ProductsDataModel.productsFamiliesGroupSuggestionsApply, ProductsDataModel.productsFamiliesHighlightOptions, SalesRepsSignIn.salesRepsAuthApprovalsAnswer, SalesRepsSignIn.salesRepsAuthApprovalsRead, SalesRepsSignIn.salesRepsAuthEnrol, SalesRepsSignIn.salesRepsAuthMfaApprovalConfirm, SalesRepsSignIn.salesRepsAuthMfaApprovalRequest, SalesRepsSignIn.salesRepsAuthMfaAuthenticatorConfirm, SalesRepsSignIn.salesRepsAuthMfaAuthenticatorCreate, SalesRepsSignIn.salesRepsAuthMfaAuthenticatorDelete
- Breaking: removed Collection, Origin.BUYER, Origin.SELLER
- New types: AdaptedClassLabelSource, AdaptedClassOrigin, AdaptedClassWithFeaturesLabelSource, AdaptedClassWithFeaturesOrigin, ApplyState, Change, ClassificationFormClassState, ClassificationFormFieldDataType, ClassificationFormFieldOrigin, ClassificationsHiddenListKind, ClassificationsReleasesCompareKind, ClassificationsReleasesSwitchesStatus and 44 more
- New enum values: Origin.OWN, Origin.STANDARD
- Now accept null: CustomersContacts.customersOrganizationsEventsCreate.contactId

## v0.9.0
- Breaking: argument order changed on 15 methods (only calls that pass arguments by position break): Io.createImport, Io.runProfile, Products.productsCreate, Products.productsList, Products.productsUpdate, ProductsDataModel.productsFamiliesCreate, ProductsDataModel.productsFamiliesList, ProductsDataModel.productsFamiliesUpdate, ProductsDataModel.productsFamilyAttributesCreate, ProductsDataModel.productsFamilyAttributesList, ProductsDataModel.productsFamilyAttributesUpdate, Punchout.punchoutAccountsCreate and 3 more
- Breaking: SalesRepsRoster.salesRepsRepsCreate, SalesRepsRoster.salesRepsRepsList, SalesRepsRoster.salesRepsRepsUpdate no longer take mayActForBuyers
- New methods: Io.deleteImportSource, PagesDelivery.pagesDeliveryVersion, Products.productsClassificationValuesResolve, Products.productsClassificationValuesSettle, Products.productsProductClassificationsCreate, Products.productsProductClassificationsDelete, Products.productsProductClassificationsGet, Products.productsProductClassificationsList, Products.productsProductClassificationsUpdate, ProductsDataModel.productsAttributeTypesList
- New option dryRun on Io.createImport, Io.runProfile
- New option highlightAttributes on Products.productsCreate, Products.productsUpdate, ProductsDataModel.productsFamiliesCreate, ProductsDataModel.productsFamiliesList, ProductsDataModel.productsFamiliesUpdate
- New options classificationPending, highlightAttributes on Products.productsList
- New options classCode, release, system on ProductsDataModel.productsAttributeSchema
- New option groupId on ProductsDataModel.productsFamilyAttributesCreate, ProductsDataModel.productsFamilyAttributesList, ProductsDataModel.productsFamilyAttributesUpdate
- New option classificationTarget on Punchout.punchoutAccountsCreate, Punchout.punchoutAccountsUpdate
- New options roles, teamCode on SalesRepsRoster.salesRepsRepsCreate, SalesRepsRoster.salesRepsRepsUpdate
- New option teamCode on SalesRepsRoster.salesRepsRepsList
- New option factor on SalesRepsSignIn.salesRepsAuthMfaChallengeRequest
- Breaking: removed ContactPermissionsPermissions.ADDRESSESMANAGE, ContactPermissionsPermissions.CARTSMANAGE, ContactPermissionsPermissions.CATALOGREAD, ContactPermissionsPermissions.CONTACTSMANAGE, ContactPermissionsPermissions.CONTACTSREAD, ContactPermissionsPermissions.ORDERSAPPROVE, ContactPermissionsPermissions.ORDERSCREATE, ContactPermissionsPermissions.ORDERSREAD, ContactPermissionsPermissions.ORDERSREQUEST, ContactPermissionsPermissions.ORGANIZATIONMANAGE, PrincipalResolutionPermissions.ADDRESSESMANAGE, PrincipalResolutionPermissions.CARTSMANAGE, PrincipalResolutionPermissions.CATALOGREAD, PrincipalResolutionPermissions.CONTACTSMANAGE, PrincipalResolutionPermissions.CONTACTSREAD, PrincipalResolutionPermissions.ORDERSAPPROVE, PrincipalResolutionPermissions.ORDERSCREATE, PrincipalResolutionPermissions.ORDERSREAD, PrincipalResolutionPermissions.ORDERSREQUEST, PrincipalResolutionPermissions.ORGANIZATIONMANAGE
- New types: AcceptResultReleaseStatus, CheckState, ProductClassificationsSource, ProductsProductClassificationsListSource, QuoteDetailReleaseStatus, QuoteReleaseStatus, RepMfaFactor, RepSecondFactorMethod, RepSessionKind, RepWorklistScope, SalesUserRoleScope, SalesUserScopeDefault
- New enum values: ContactPermissionsPermissions.REVENEXXCARTSMANAGE, ContactPermissionsPermissions.REVENEXXCUSTOMERSADDRESSESMANAGE, ContactPermissionsPermissions.REVENEXXCUSTOMERSCONTACTSMANAGE, ContactPermissionsPermissions.REVENEXXCUSTOMERSCONTACTSREAD, ContactPermissionsPermissions.REVENEXXCUSTOMERSORGANIZATIONSMANAGE, ContactPermissionsPermissions.REVENEXXORDERLISTSMANAGE, ContactPermissionsPermissions.REVENEXXORDERSAPPROVE, ContactPermissionsPermissions.REVENEXXORDERSCREATE, ContactPermissionsPermissions.REVENEXXORDERSREAD, ContactPermissionsPermissions.REVENEXXORDERSREQUEST, ContactPermissionsPermissions.REVENEXXPRICESREAD, PrincipalResolutionPermissions.REVENEXXCARTSMANAGE and 11 more

## v0.8.0
- Node packages moved to /integrations/packages (listPackages, getPackage, …)
- New Integration Studio operations under /integrations: workflows, runs, triggers, schedules, templates, nodes, credentials, secrets, dead letters (PE-1670)

## v0.7.0
- Breaking: argument order changed on 114 methods (only calls that pass arguments by position break): AudiencesAudiences.audiencesAudiencesCreate, CampaignsAttribution.campaignsAttributionList, CampaignsCampaigns.campaignsCampaignsCreate, CampaignsCampaigns.campaignsCampaignsList, CampaignsCampaigns.campaignsCampaignsUpdate, CampaignsTasks.campaignsTasksCreate, CampaignsTasks.campaignsTasksUpdate, CampaignsTouches.campaignsTouchesList, ConsentManagerRegistry.consentManagerCookiesCreate, ConsentManagerRegistry.consentManagerCookiesUpdate, ConsentManagerRegistry.consentManagerPurposesCreate, ConsentManagerRegistry.consentManagerPurposesUpdate and 102 more
- Breaking: Customers.customersAuthMfaChallenge, Customers.customersAuthOtpConfirm no longer take userId
- Breaking: Products.productsCreate, Products.productsUpdate no longer take completeness
- Breaking: ProductsCategories.productsCategoriesCreate, ProductsCategories.productsCategoriesUpdate no longer take xpath
- Breaking: QuotesRanges.quotesRangesCreate no longer takes id, tenantId
- Breaking: QuotesRanges.quotesRangesUpdate no longer takes tenantId
- Breaking: ReviewsReviews.reviewsReviewsList no longer takes authorFirstName, authorLastName, body, merchantReply, moderatedBy, rejectionReason, repliedBy, title
- Breaking: Customers.customersAuthMfaChallenge now requires sessionSecret
- Breaking: Customers.customersAuthOtpConfirm now requires email
- Breaking: parameter channel type changed on AudiencesRules.audiencesRulesCreate, AudiencesRules.audiencesRulesUpdate, MarketingConsentsEvidence.marketingConsentsConsentEventsList, MarketingConsentsEvidence.marketingConsentsImportsCreate, MarketingConsentsEvidence.marketingConsentsImportsList, MarketingConsentsSubscriptions.marketingConsentsEligibilityCheck, MarketingConsentsSubscriptions.marketingConsentsPreferencesLinks, MarketingConsentsSubscriptions.marketingConsentsSubscriptionsList, MarketingConsentsSubscriptions.marketingConsentsSubscriptionsRequest
- Breaking: parameter model type changed on CampaignsCampaigns.campaignsCampaignsPerformance
- Breaking: parameter scope type changed on Messaging.suppressionIndex, Messaging.suppressionStore
- New methods: AdsSpend.adsSpendCampaign, AdsSpend.adsSpendCampaigns, AdsSpend.adsSpendSummary, AudiencesAudiences.audiencesAudiencesReach, AudiencesAudiences.audiencesAudiencesSummary, AudiencesAudiences.audiencesAudiencesUsage, AudiencesMembers.audiencesMembersReach, CampaignsCampaigns.campaignsCampaignsCollect, CampaignsCampaigns.campaignsCampaignsResults, CampaignsCampaigns.campaignsCampaignsSummary, CampaignsCampaigns.campaignsCampaignsWorkspace, CampaignsTasks.campaignsTasksAssignees, ConsentManagerPolicy.consentManagerBannerUpdateById, CustomersFollowUps.customersContactEventsUpdate, DocumentsRegister.documentsDocumentsEmptyTrash, DocumentsRegister.documentsDocumentsPurge, DocumentsRegister.documentsDocumentsRestore, Forms.formsAfterSubmit, Forms.formsBlocks, Forms.formsChecklist, Forms.formsFigures, Forms.formsPreviewGrant, Forms.formsPreviewGrantsList, Forms.formsPreviewGrantsRevoke, Forms.formsShare, Forms.formsSummary, InventoriesStock.inventoriesStockMigrateProducts, JourneysJourneys.journeysJourneysStory, JourneysJourneys.journeysJourneysSummary, JourneysTemplates.journeysTemplatesDefaults, JourneysTemplates.journeysTemplatesEnsure, LoyaltyPrograms.loyaltyProgramsChecklist, LoyaltyPrograms.loyaltyProgramsNearNextTier, LoyaltyPrograms.loyaltyProgramsPreview, LoyaltyPrograms.loyaltyProgramsStart, LoyaltyPrograms.loyaltyProgramsSummary, MailingsHealth.mailingsHealthSummary, MailingsMailings.mailingsMailingsAbSplit, MailingsMailings.mailingsMailingsAbTest, MailingsMailings.mailingsMailingsInbox, MailingsVariants.mailingsVariantsCreate, MailingsVariants.mailingsVariantsDelete, MailingsVariants.mailingsVariantsUpdate, MailingsVariants.mailingsVariantsWin, MarketingConsentsSubscriptions.marketingConsentsContactsLinkRun, MarketingConsentsSubscriptions.marketingConsentsSetupOverview, MarketingConsentsSubscriptions.marketingConsentsSetupSummary, MarketingConsentsSubscriptions.marketingConsentsSubscriptionsCreateContact, MarketingConsentsSubscriptions.marketingConsentsSubscriptionsLinkContact, MarketingConsentsTypes.marketingConsentsConsentTextsSuggestion, MarketingConsentsTypes.marketingConsentsSetupConsentTexts, Markets.marketsActivate, Orderlists.orderlistsBackfillOwnerNames, Orderlists.orderlistsItemCreate, Orderlists.orderlistsItemDelete, Orderlists.orderlistsItemUpdate, Orderlists.orderlistsPreferencesGet, Orderlists.orderlistsPreferencesUpdate, Orderlists.orderlistsPromotionDigestRun, Orders.ordersImport, Orders.ordersMigrationsLineCount, Orders.ordersMigrationsReturnPositions, Orders.ordersSavings, Pages.pagesPagesBundles, Pages.pagesPagesPublishSourceTranslations, Pages.pagesPagesPurge, Pages.pagesPagesTrashEmpty, Pages.pagesTemplatesPatch, PaymentsMethods.paymentsMethodsCleanup, Prices.pricesEntriesMigrateProducts, Prices.pricesEntryCreate, Prices.pricesEntryDelete, Prices.pricesEntryUpdate, Procurement.procurementPurchaseRequestsDelete, Procurement.procurementPurchaseRequestsImport, Products.productsReleaseMigration, Products.productsSetupMark, Products.productsSetupUnmark, Products.productsThumbnailsRefresh, ProductsAssets.productsAssetsUsage, ProductsCategories.productsCategoriesProducts, ProductsDataModel.productsFamiliesCompleteness, ProductsManufacturers.productsManufacturersMerge, ProductsManufacturers.productsManufacturersResolve, PromotionsEvaluation.promotionsEvaluationProducts, PromotionsPromotions.promotionsPromotionsSummary, PromotionsRedemptions.promotionsRedemptionsRevenue, QuotesPricing.quotesPricingSyncFollowUps, ReviewsModeration.reviewsModerationPublishPending, ReviewsModeration.reviewsModerationSummary, ReviewsReviews.reviewsReviewsBackfillProducts, Settings.settingsListStorefronts, Settings.settingsListTeam, TagManagerTags.tagManagerThemeEventsList, TagManagerTags.tagManagerVocabulariesGet
- New options isLastTouch, variantId on CampaignsAttribution.campaignsAttributionList
- New options campaignId, scope on CampaignsCalendar.campaignsCalendarRead
- New options attributionModel, audienceIds, compareCampaignId on CampaignsCampaigns.campaignsCampaignsCreate, CampaignsCampaigns.campaignsCampaignsUpdate
- New options attributionModel, audienceId, compareCampaignId, deletedBy, deletedById, firstAudienceId, purgeBlockedReason, startMissed, trashBatch on CampaignsCampaigns.campaignsCampaignsList
- New option assigneeUserId on CampaignsTasks.campaignsTasksCreate, CampaignsTasks.campaignsTasksList, CampaignsTasks.campaignsTasksUpdate
- New option variantId on CampaignsTouches.campaignsTouchesList, MailingsMailings.mailingsMailingsPreview, MailingsMailings.mailingsMailingsTest, MailingsRecipients.mailingsRecipientsList
- New options createdAt, id, updatedAt on ConsentManagerRegistry.consentManagerCookiesCreate, ConsentManagerRegistry.consentManagerPurposesCreate
- New options createdAt, idBody, updatedAt on ConsentManagerRegistry.consentManagerCookiesUpdate, ConsentManagerRegistry.consentManagerPurposesUpdate
- New options catalogKey, catalogVersion, createdAt, id, updatedAt on ConsentManagerRegistry.consentManagerVendorsCreate
- New options catalogKey, catalogVersion, createdAt, idBody, updatedAt on ConsentManagerRegistry.consentManagerVendorsUpdate
- New options actingRep, impersonationId on Customers.customersAuthHandoff
- New options billingAddress, customerNumber, jobTitle, phone, salutation on Customers.customersAuthRegister
- New option sessionId on Customers.customersPrincipalResolve
- New option salutation on CustomersContacts.customersContactsCreate, CustomersContacts.customersContactsList, CustomersContacts.customersContactsUpdate
- New options assignee, dueAt on CustomersContacts.customersContactsEventsCreate, CustomersContacts.customersOrganizationsEventsCreate
- New options allowedPaymentMethods, claimedCustomerNumber on CustomersOrganizations.customersOrganizationsCreate, CustomersOrganizations.customersOrganizationsUpdate
- New option claimedCustomerNumber on CustomersOrganizations.customersOrganizationsList
- New option url on CustomersOrganizations.customersOrganizationsOnboard
- New options deletedAt, deletedBy, deletedById, purgeAt, purgeBlockedReason, trashBatch, trashed on DocumentsRegister.documentsDocumentsList
- New options attribution, previewToken on Forms.formsSubmissionsCreate
- New option isPreview on Forms.formsSubmissionsList, Forms.formsSubmissionsPrune
- New option externalRef on InventoriesStock.inventoriesAdjust, InventoriesStock.inventoriesMovementsList, InventoriesStock.inventoriesReceive, InventoriesStock.inventoriesRestock
- New options audienceCode, audienceId, createdFrom, createdTo, runningFrom, runningTo on JourneysJourneys.journeysJourneysList
- New option campaignRef on JourneysTemplates.journeysTemplatesCopy
- New option availability on JourneysTemplates.journeysTemplatesList
- New option paidAmount on LoyaltyBonus.loyaltyBonusPay
- New options abTestShare, abWaitHours, abWinnerRule on MailingsMailings.mailingsMailingsCreate, MailingsMailings.mailingsMailingsUpdate
- New options abStatus, scheduledFrom, scheduledTo, sentFrom, sentTo on MailingsMailings.mailingsMailingsList
- New option attribution on MarketingConsentsSubscriptions.marketingConsentsSubscriptionsRequest
- New option cancelledByOther on Orders.ordersCancel, Orders.ordersItemsCancel
- New option checkOpen on Orders.ordersComplete
- Breaking: removed Channel.SMS, Channel.WHATSAPP, Scope.MARKETING, VocabularyDefaultTone, VocabularySource
- New options importedAt, lineCount, placedByRep, placedByRepExternalId, placedByRepName on Orders.ordersList
- New options discounts, placedByRep on Orders.ordersPlace
- New option contactIds on Orders.ordersReportsCustomerRollup
- New option actor on Pages.pagesLibraryUpdate, Pages.pagesMenusUpsert, Pages.pagesPagesDuplicate, Pages.pagesPopupsCreate, Pages.pagesPopupsUpdate, Pages.pagesSeed, Pages.pagesSettingsSitePut, Pages.pagesTemplateAssignmentsPut, PagesCollaboration.pagesEditorCommentsCreate, PagesCollaboration.pagesEditorCommentsToggleTask, PagesCollaboration.pagesEditorCommentsUpdate, PagesEditor.pagesEditorHistory and 9 more
- New options actor, createdAt, createdBy, deletedAt, idBody, menuKey, purgeAt, purgeBlockedReason, tenantId, updatedAt on Pages.pagesMenusUpdate
- New options actor, route on Pages.pagesPagesCreate
- New options actor, analyzeIgnored, createdAt, createdBy, deletedAt, hostOptions, idBody, publishedRevisionId, purgeAt, purgeBlockedReason, route, searchText, sourceLanguage, tenantId, updatedAt, updatedBy on Pages.pagesPagesUpdate
- New option isPageDefault on Pages.pagesTemplatesList
- New options actor, isPageDefault on Pages.pagesTemplatesUpdate
- New option updatedSince on PagesDelivery.pagesDeliveryPages
- New option returnParams on PaymentsLedger.paymentsConfirm
- New options customer, instrument, language, organizationId on PaymentsLedger.paymentsCreate
- New option receivedAt on PaymentsLedger.paymentsWebhooksIngest
- New options descriptions, segments on PaymentsMethods.paymentsMethodsCreate, PaymentsMethods.paymentsMethodsUpdate
- New option organizationId on PaymentsMethods.paymentsMethodsEligible
- New options checkoutMode, publicKey on PaymentsProviders.paymentsProvidersCreate, PaymentsProviders.paymentsProvidersUpdate
- New option referencePrice on Prices.pricesEntriesCreate, Prices.pricesEntriesList, Prices.pricesEntriesUpdate
- New option kind on Prices.pricesListsCreate, Prices.pricesListsList, Prices.pricesListsUpdate
- New options externalId, externalRefs, sourceData, sourceSyncedAt on Procurement.procurementPurchaseRequestItemsCreate, Procurement.procurementPurchaseRequestItemsUpdate
- New option externalId on Procurement.procurementPurchaseRequestItemsList, Procurement.procurementPurchaseRequestsList
- and 189 more changes

## v0.6.0
- Breaking: Apps.appsCreateDeployment, Cubes.cubesCreateDeployment, Sites.sitesCreateDeployment take a new releaseMode argument where onProgress was
- New methods: Apps.appsAcceptRelease, Apps.appsAcceptThemeRelease, Apps.appsListReleases, Apps.appsListThemeReleases, Apps.appsPublishTheme, Apps.appsRebuildRelease, Apps.appsUnpublishTheme, Cubes.cubesAcceptRelease, Cubes.cubesListReleases, Cubes.cubesRebuildRelease
- New options vcsPreviewsEnabled, vcsTriggerMode on Apps.appsCreate, Apps.appsUpdate, Sites.sitesCreate, Sites.sitesUpdate
- New types: ReleaseMode, Integrations
- New enum values: Scopes.CUBESREAD, Scopes.CUBESWRITE, Scopes.INTEGRATIONSREAD, Scopes.INTEGRATIONSWRITE

## v0.5.0
- New: DELETE /v1/cubes/{cubeId}, GET /v1/cubes, GET /v1/cubes/{cubeId}, GET /v1/cubes/{cubeId}/deployments and 5 more. Regenerated from the latest API specification.

## v0.4.2
- Regenerated from the latest API specification

## v0.4.1
- CI checks on every pull request, publish behind the checks, Dependabot security updates and a committed branch ruleset

## v0.4.0
- Breaking: costCentersCostCentersCreate now requires organizationId and its optional parameters moved position (pass them by name); Search and model signatures changed; the Collection enum was removed. Regenerated from the latest API specification.

## v0.3.0
- Regenerated from the latest API specification

## v0.2.0
- Service method signatures changed: 244 parameter types differ, and optional parameters moved position ($param2 to $param10 renamed in many methods). Pass optional arguments by name, not by position, and re-check any typed call sites. Also regenerated with code-safe description escaping 

## v0.1.4
- Regenerated from the latest API specification

## v0.1.3
- Regenerated from the latest API specification

## v0.1.2
- Regenerated from the latest API specification

## v0.1.1
- Regenerated from the latest API specification

## v0.1.0
- Regenerated from the latest API specification

## v0.0.5
- Regenerated from the latest API specification

## v0.0.4
- Regenerated from the latest API specification

## v0.0.3
- Regenerated from the latest API specification

## v0.0.2
- Regenerated from the latest API specification

## v0.0.1
- Initial release
