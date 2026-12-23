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

namespace Gs2\Ranking2\Request;

use Gs2\Core\Control\Gs2BasicRequest;
use Gs2\Ranking2\Model\TransactionSetting;
use Gs2\Ranking2\Model\TransactionSettingV2;
use Gs2\Ranking2\Model\ScriptSetting;
use Gs2\Ranking2\Model\LogSetting;

/**
 * Request for createNamespace: Create Namespace
 *
 * @see https://docs.gs2.io/api_reference/ranking2/sdk/#createnamespace
 */
class CreateNamespaceRequest extends Gs2BasicRequest {
    /** @var string Namespace name */
    private $name;
    /** @var string Description */
    private $description;
    /** @var TransactionSetting Transaction Setting */
    private $transactionSetting;
    /** @var TransactionSettingV2 Transaction Setting (V2) */
    private $transactionSettingV2;
    /** @var ScriptSetting Script setting to be executed when a global ranking score is registered */
    private $putGlobalRankingScoreScript;
    /** @var ScriptSetting Script setting to be executed when a cluster ranking score is registered */
    private $putClusterRankingScoreScript;
    /** @var ScriptSetting Script setting to be executed when a subscribe ranking score is registered */
    private $putSubscribeRankingScoreScript;
    /** @var LogSetting Log Output Setting */
    private $logSetting;
    /** @return string|null Namespace name */
	public function getName(): ?string {
		return $this->name;
	}
    /** @param string|null $name Namespace name */
	public function setName(?string $name) {
		$this->name = $name;
	}
    /**
     * @param string|null $name Namespace name
     * @return CreateNamespaceRequest
     */
	public function withName(?string $name): CreateNamespaceRequest {
		$this->name = $name;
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
     * @return CreateNamespaceRequest
     */
	public function withDescription(?string $description): CreateNamespaceRequest {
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
     * @return CreateNamespaceRequest
     * @deprecated
     */
	public function withTransactionSetting(?TransactionSetting $transactionSetting): CreateNamespaceRequest {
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
     * @return CreateNamespaceRequest
     */
	public function withTransactionSettingV2(?TransactionSettingV2 $transactionSettingV2): CreateNamespaceRequest {
		$this->transactionSettingV2 = $transactionSettingV2;
		return $this;
	}
    /** @return ScriptSetting|null Script setting to be executed when a global ranking score is registered */
	public function getPutGlobalRankingScoreScript(): ?ScriptSetting {
		return $this->putGlobalRankingScoreScript;
	}
    /** @param ScriptSetting|null $putGlobalRankingScoreScript Script setting to be executed when a global ranking score is registered */
	public function setPutGlobalRankingScoreScript(?ScriptSetting $putGlobalRankingScoreScript) {
		$this->putGlobalRankingScoreScript = $putGlobalRankingScoreScript;
	}
    /**
     * @param ScriptSetting|null $putGlobalRankingScoreScript Script setting to be executed when a global ranking score is registered
     * @return CreateNamespaceRequest
     */
	public function withPutGlobalRankingScoreScript(?ScriptSetting $putGlobalRankingScoreScript): CreateNamespaceRequest {
		$this->putGlobalRankingScoreScript = $putGlobalRankingScoreScript;
		return $this;
	}
    /** @return ScriptSetting|null Script setting to be executed when a cluster ranking score is registered */
	public function getPutClusterRankingScoreScript(): ?ScriptSetting {
		return $this->putClusterRankingScoreScript;
	}
    /** @param ScriptSetting|null $putClusterRankingScoreScript Script setting to be executed when a cluster ranking score is registered */
	public function setPutClusterRankingScoreScript(?ScriptSetting $putClusterRankingScoreScript) {
		$this->putClusterRankingScoreScript = $putClusterRankingScoreScript;
	}
    /**
     * @param ScriptSetting|null $putClusterRankingScoreScript Script setting to be executed when a cluster ranking score is registered
     * @return CreateNamespaceRequest
     */
	public function withPutClusterRankingScoreScript(?ScriptSetting $putClusterRankingScoreScript): CreateNamespaceRequest {
		$this->putClusterRankingScoreScript = $putClusterRankingScoreScript;
		return $this;
	}
    /** @return ScriptSetting|null Script setting to be executed when a subscribe ranking score is registered */
	public function getPutSubscribeRankingScoreScript(): ?ScriptSetting {
		return $this->putSubscribeRankingScoreScript;
	}
    /** @param ScriptSetting|null $putSubscribeRankingScoreScript Script setting to be executed when a subscribe ranking score is registered */
	public function setPutSubscribeRankingScoreScript(?ScriptSetting $putSubscribeRankingScoreScript) {
		$this->putSubscribeRankingScoreScript = $putSubscribeRankingScoreScript;
	}
    /**
     * @param ScriptSetting|null $putSubscribeRankingScoreScript Script setting to be executed when a subscribe ranking score is registered
     * @return CreateNamespaceRequest
     */
	public function withPutSubscribeRankingScoreScript(?ScriptSetting $putSubscribeRankingScoreScript): CreateNamespaceRequest {
		$this->putSubscribeRankingScoreScript = $putSubscribeRankingScoreScript;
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
     * @return CreateNamespaceRequest
     */
	public function withLogSetting(?LogSetting $logSetting): CreateNamespaceRequest {
		$this->logSetting = $logSetting;
		return $this;
	}

    public static function fromJson(?array $data): ?CreateNamespaceRequest {
        if ($data === null) {
            return null;
        }
        return (new CreateNamespaceRequest())
            ->withName(array_key_exists('name', $data) && $data['name'] !== null ? $data['name'] : null)
            ->withDescription(array_key_exists('description', $data) && $data['description'] !== null ? $data['description'] : null)
            ->withTransactionSetting(array_key_exists('transactionSetting', $data) && $data['transactionSetting'] !== null ? TransactionSetting::fromJson($data['transactionSetting']) : null)
            ->withTransactionSettingV2(array_key_exists('transactionSettingV2', $data) && $data['transactionSettingV2'] !== null ? TransactionSettingV2::fromJson($data['transactionSettingV2']) : null)
            ->withPutGlobalRankingScoreScript(array_key_exists('putGlobalRankingScoreScript', $data) && $data['putGlobalRankingScoreScript'] !== null ? ScriptSetting::fromJson($data['putGlobalRankingScoreScript']) : null)
            ->withPutClusterRankingScoreScript(array_key_exists('putClusterRankingScoreScript', $data) && $data['putClusterRankingScoreScript'] !== null ? ScriptSetting::fromJson($data['putClusterRankingScoreScript']) : null)
            ->withPutSubscribeRankingScoreScript(array_key_exists('putSubscribeRankingScoreScript', $data) && $data['putSubscribeRankingScoreScript'] !== null ? ScriptSetting::fromJson($data['putSubscribeRankingScoreScript']) : null)
            ->withLogSetting(array_key_exists('logSetting', $data) && $data['logSetting'] !== null ? LogSetting::fromJson($data['logSetting']) : null);
    }

    public function toJson(): array {
        return array(
            "name" => $this->getName(),
            "description" => $this->getDescription(),
            "transactionSetting" => $this->getTransactionSetting() !== null ? $this->getTransactionSetting()->toJson() : null,
            "transactionSettingV2" => $this->getTransactionSettingV2() !== null ? $this->getTransactionSettingV2()->toJson() : null,
            "putGlobalRankingScoreScript" => $this->getPutGlobalRankingScoreScript() !== null ? $this->getPutGlobalRankingScoreScript()->toJson() : null,
            "putClusterRankingScoreScript" => $this->getPutClusterRankingScoreScript() !== null ? $this->getPutClusterRankingScoreScript()->toJson() : null,
            "putSubscribeRankingScoreScript" => $this->getPutSubscribeRankingScoreScript() !== null ? $this->getPutSubscribeRankingScoreScript()->toJson() : null,
            "logSetting" => $this->getLogSetting() !== null ? $this->getLogSetting()->toJson() : null,
        );
    }
}