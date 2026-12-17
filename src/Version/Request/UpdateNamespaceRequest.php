<?php
/*
 * Copyright 2016 Game Server Services, Inc. or its affiliates. All Rights
 * Reserved.
 *
 * Licensed under the Apache License, Version 2.0 (the "License").
 * You may not use this file except in compliance with the License.
 * A copy of the License is located at
 *
 *  http://www.apache.org/licenses/LICENSE-2.0
 *
 * or in the "license" file accompanying this file. This file is distributed
 * on an "AS IS" BASIS, WITHOUT WARRANTIES OR CONDITIONS OF ANY KIND, either
 * express or implied. See the License for the specific language governing
 * permissions and limitations under the License.
 */

namespace Gs2\Version\Request;

use Gs2\Core\Control\Gs2BasicRequest;
use Gs2\Version\Model\TransactionSetting;
use Gs2\Version\Model\TransactionSettingV2;
use Gs2\Version\Model\ScriptSetting;
use Gs2\Version\Model\LogSetting;

/**
 * Request for updateNamespace: Update Namespace
 *
 * @see https://docs.gs2.io/api_reference/version/sdk/#updatenamespace
 */
class UpdateNamespaceRequest extends Gs2BasicRequest {
    /** @var string Namespace name */
    private $namespaceName;
    /** @var string Description */
    private $description;
    /** @var TransactionSetting Transaction Setting */
    private $transactionSetting;
    /** @var TransactionSettingV2 Transaction Setting (V2) */
    private $transactionSettingV2;
    /** @var string GS2-Identifier user GRN to be promoted if the version check is passed */
    private $assumeUserId;
    /** @var bool Enforce the version check on all APIs */
    private $enforceOnAllRequests;
    /** @var string Security policy of the APIs not rejected by the enforcement on all APIs and by maintenances */
    private $enforcementExemptSecurityPolicyId;
    /** @var ScriptSetting Script setting to be executed when a version is accepted/approved */
    private $acceptVersionScript;
    /** @var string GS2-Script script GRN to perform version checking process */
    private $checkVersionTriggerScriptId;
    /** @var LogSetting Log Output Setting */
    private $logSetting;
    /** @return string|null Namespace name */
	public function getNamespaceName(): ?string {
		return $this->namespaceName;
	}
    /** @param string|null $namespaceName Namespace name */
	public function setNamespaceName(?string $namespaceName) {
		$this->namespaceName = $namespaceName;
	}
    /**
     * @param string|null $namespaceName Namespace name
     * @return UpdateNamespaceRequest
     */
	public function withNamespaceName(?string $namespaceName): UpdateNamespaceRequest {
		$this->namespaceName = $namespaceName;
		return $this;
	}
    /** @return string|null Description */
	public function getDescription(): ?string {
		return $this->description;
	}
    /** @param string|null $description Description */
	public function setDescription(?string $description) {
		$this->description = $description;
	}
    /**
     * @param string|null $description Description
     * @return UpdateNamespaceRequest
     */
	public function withDescription(?string $description): UpdateNamespaceRequest {
		$this->description = $description;
		return $this;
	}
    /**
     * @return TransactionSetting|null Transaction Setting
     * @deprecated
     */
	public function getTransactionSetting(): ?TransactionSetting {
		return $this->transactionSetting;
	}
    /**
     * @param TransactionSetting|null $transactionSetting Transaction Setting
     * @deprecated
     */
	public function setTransactionSetting(?TransactionSetting $transactionSetting) {
		$this->transactionSetting = $transactionSetting;
	}
    /**
     * @param TransactionSetting|null $transactionSetting Transaction Setting
     * @return UpdateNamespaceRequest
     * @deprecated
     */
	public function withTransactionSetting(?TransactionSetting $transactionSetting): UpdateNamespaceRequest {
		$this->transactionSetting = $transactionSetting;
		return $this;
	}
    /** @return TransactionSettingV2|null Transaction Setting (V2) */
	public function getTransactionSettingV2(): ?TransactionSettingV2 {
		return $this->transactionSettingV2;
	}
    /** @param TransactionSettingV2|null $transactionSettingV2 Transaction Setting (V2) */
	public function setTransactionSettingV2(?TransactionSettingV2 $transactionSettingV2) {
		$this->transactionSettingV2 = $transactionSettingV2;
	}
    /**
     * @param TransactionSettingV2|null $transactionSettingV2 Transaction Setting (V2)
     * @return UpdateNamespaceRequest
     */
	public function withTransactionSettingV2(?TransactionSettingV2 $transactionSettingV2): UpdateNamespaceRequest {
		$this->transactionSettingV2 = $transactionSettingV2;
		return $this;
	}
    /** @return string|null GS2-Identifier user GRN to be promoted if the version check is passed */
	public function getAssumeUserId(): ?string {
		return $this->assumeUserId;
	}
    /** @param string|null $assumeUserId GS2-Identifier user GRN to be promoted if the version check is passed */
	public function setAssumeUserId(?string $assumeUserId) {
		$this->assumeUserId = $assumeUserId;
	}
    /**
     * @param string|null $assumeUserId GS2-Identifier user GRN to be promoted if the version check is passed
     * @return UpdateNamespaceRequest
     */
	public function withAssumeUserId(?string $assumeUserId): UpdateNamespaceRequest {
		$this->assumeUserId = $assumeUserId;
		return $this;
	}
    /** @return bool|null Enforce the version check on all APIs */
	public function getEnforceOnAllRequests(): ?bool {
		return $this->enforceOnAllRequests;
	}
    /** @param bool|null $enforceOnAllRequests Enforce the version check on all APIs */
	public function setEnforceOnAllRequests(?bool $enforceOnAllRequests) {
		$this->enforceOnAllRequests = $enforceOnAllRequests;
	}
    /**
     * @param bool|null $enforceOnAllRequests Enforce the version check on all APIs
     * @return UpdateNamespaceRequest
     */
	public function withEnforceOnAllRequests(?bool $enforceOnAllRequests): UpdateNamespaceRequest {
		$this->enforceOnAllRequests = $enforceOnAllRequests;
		return $this;
	}
    /** @return string|null Security policy of the APIs not rejected by the enforcement on all APIs and by maintenances */
	public function getEnforcementExemptSecurityPolicyId(): ?string {
		return $this->enforcementExemptSecurityPolicyId;
	}
    /** @param string|null $enforcementExemptSecurityPolicyId Security policy of the APIs not rejected by the enforcement on all APIs and by maintenances */
	public function setEnforcementExemptSecurityPolicyId(?string $enforcementExemptSecurityPolicyId) {
		$this->enforcementExemptSecurityPolicyId = $enforcementExemptSecurityPolicyId;
	}
    /**
     * @param string|null $enforcementExemptSecurityPolicyId Security policy of the APIs not rejected by the enforcement on all APIs and by maintenances
     * @return UpdateNamespaceRequest
     */
	public function withEnforcementExemptSecurityPolicyId(?string $enforcementExemptSecurityPolicyId): UpdateNamespaceRequest {
		$this->enforcementExemptSecurityPolicyId = $enforcementExemptSecurityPolicyId;
		return $this;
	}
    /** @return ScriptSetting|null Script setting to be executed when a version is accepted/approved */
	public function getAcceptVersionScript(): ?ScriptSetting {
		return $this->acceptVersionScript;
	}
    /** @param ScriptSetting|null $acceptVersionScript Script setting to be executed when a version is accepted/approved */
	public function setAcceptVersionScript(?ScriptSetting $acceptVersionScript) {
		$this->acceptVersionScript = $acceptVersionScript;
	}
    /**
     * @param ScriptSetting|null $acceptVersionScript Script setting to be executed when a version is accepted/approved
     * @return UpdateNamespaceRequest
     */
	public function withAcceptVersionScript(?ScriptSetting $acceptVersionScript): UpdateNamespaceRequest {
		$this->acceptVersionScript = $acceptVersionScript;
		return $this;
	}
    /** @return string|null GS2-Script script GRN to perform version checking process */
	public function getCheckVersionTriggerScriptId(): ?string {
		return $this->checkVersionTriggerScriptId;
	}
    /** @param string|null $checkVersionTriggerScriptId GS2-Script script GRN to perform version checking process */
	public function setCheckVersionTriggerScriptId(?string $checkVersionTriggerScriptId) {
		$this->checkVersionTriggerScriptId = $checkVersionTriggerScriptId;
	}
    /**
     * @param string|null $checkVersionTriggerScriptId GS2-Script script GRN to perform version checking process
     * @return UpdateNamespaceRequest
     */
	public function withCheckVersionTriggerScriptId(?string $checkVersionTriggerScriptId): UpdateNamespaceRequest {
		$this->checkVersionTriggerScriptId = $checkVersionTriggerScriptId;
		return $this;
	}
    /** @return LogSetting|null Log Output Setting */
	public function getLogSetting(): ?LogSetting {
		return $this->logSetting;
	}
    /** @param LogSetting|null $logSetting Log Output Setting */
	public function setLogSetting(?LogSetting $logSetting) {
		$this->logSetting = $logSetting;
	}
    /**
     * @param LogSetting|null $logSetting Log Output Setting
     * @return UpdateNamespaceRequest
     */
	public function withLogSetting(?LogSetting $logSetting): UpdateNamespaceRequest {
		$this->logSetting = $logSetting;
		return $this;
	}

    public static function fromJson(?array $data): ?UpdateNamespaceRequest {
        if ($data === null) {
            return null;
        }
        return (new UpdateNamespaceRequest())
            ->withNamespaceName(array_key_exists('namespaceName', $data) && $data['namespaceName'] !== null ? $data['namespaceName'] : null)
            ->withDescription(array_key_exists('description', $data) && $data['description'] !== null ? $data['description'] : null)
            ->withTransactionSetting(array_key_exists('transactionSetting', $data) && $data['transactionSetting'] !== null ? TransactionSetting::fromJson($data['transactionSetting']) : null)
            ->withTransactionSettingV2(array_key_exists('transactionSettingV2', $data) && $data['transactionSettingV2'] !== null ? TransactionSettingV2::fromJson($data['transactionSettingV2']) : null)
            ->withAssumeUserId(array_key_exists('assumeUserId', $data) && $data['assumeUserId'] !== null ? $data['assumeUserId'] : null)
            ->withEnforceOnAllRequests(array_key_exists('enforceOnAllRequests', $data) ? $data['enforceOnAllRequests'] : null)
            ->withEnforcementExemptSecurityPolicyId(array_key_exists('enforcementExemptSecurityPolicyId', $data) && $data['enforcementExemptSecurityPolicyId'] !== null ? $data['enforcementExemptSecurityPolicyId'] : null)
            ->withAcceptVersionScript(array_key_exists('acceptVersionScript', $data) && $data['acceptVersionScript'] !== null ? ScriptSetting::fromJson($data['acceptVersionScript']) : null)
            ->withCheckVersionTriggerScriptId(array_key_exists('checkVersionTriggerScriptId', $data) && $data['checkVersionTriggerScriptId'] !== null ? $data['checkVersionTriggerScriptId'] : null)
            ->withLogSetting(array_key_exists('logSetting', $data) && $data['logSetting'] !== null ? LogSetting::fromJson($data['logSetting']) : null);
    }

    public function toJson(): array {
        return array(
            "namespaceName" => $this->getNamespaceName(),
            "description" => $this->getDescription(),
            "transactionSetting" => $this->getTransactionSetting() !== null ? $this->getTransactionSetting()->toJson() : null,
            "transactionSettingV2" => $this->getTransactionSettingV2() !== null ? $this->getTransactionSettingV2()->toJson() : null,
            "assumeUserId" => $this->getAssumeUserId(),
            "enforceOnAllRequests" => $this->getEnforceOnAllRequests(),
            "enforcementExemptSecurityPolicyId" => $this->getEnforcementExemptSecurityPolicyId(),
            "acceptVersionScript" => $this->getAcceptVersionScript() !== null ? $this->getAcceptVersionScript()->toJson() : null,
            "checkVersionTriggerScriptId" => $this->getCheckVersionTriggerScriptId(),
            "logSetting" => $this->getLogSetting() !== null ? $this->getLogSetting()->toJson() : null,
        );
    }
}