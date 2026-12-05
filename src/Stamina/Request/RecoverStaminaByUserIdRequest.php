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

namespace Gs2\Stamina\Request;

use Gs2\Core\Control\Gs2BasicRequest;

/**
 * Request for recoverStaminaByUserId: Recover Stamina by User ID
 *
 * @see https://docs.gs2.io/api_reference/stamina/sdk/#recoverstaminabyuserid
 */
class RecoverStaminaByUserIdRequest extends Gs2BasicRequest {
    /** @var string Namespace name */
    private $namespaceName;
    /** @var string Stamina Model Name */
    private $staminaName;
    /** @var string User ID */
    private $userId;
    /** @var int Amount of stamina recovery */
    private $recoverValue;
    /** @var bool Whether to ignore buffs. Used when reverting a consumption so that the amount is not changed by buffs */
    private $ignoreBuff;
    /** @var string Time offset token */
    private $timeOffsetToken;
    /** @var string */
    private $duplicationAvoider;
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
     * @return RecoverStaminaByUserIdRequest
     */
	public function withNamespaceName(?string $namespaceName): RecoverStaminaByUserIdRequest {
		$this->namespaceName = $namespaceName;
		return $this;
	}
    /** @return string|null Stamina Model Name */
	public function getStaminaName(): ?string {
		return $this->staminaName;
	}
    /** @param string|null $staminaName Stamina Model Name */
	public function setStaminaName(?string $staminaName) {
		$this->staminaName = $staminaName;
	}
    /**
     * @param string|null $staminaName Stamina Model Name
     * @return RecoverStaminaByUserIdRequest
     */
	public function withStaminaName(?string $staminaName): RecoverStaminaByUserIdRequest {
		$this->staminaName = $staminaName;
		return $this;
	}
    /** @return string|null User ID */
	public function getUserId(): ?string {
		return $this->userId;
	}
    /** @param string|null $userId User ID */
	public function setUserId(?string $userId) {
		$this->userId = $userId;
	}
    /**
     * @param string|null $userId User ID
     * @return RecoverStaminaByUserIdRequest
     */
	public function withUserId(?string $userId): RecoverStaminaByUserIdRequest {
		$this->userId = $userId;
		return $this;
	}
    /** @return int|null Amount of stamina recovery */
	public function getRecoverValue(): ?int {
		return $this->recoverValue;
	}
    /** @param int|null $recoverValue Amount of stamina recovery */
	public function setRecoverValue(?int $recoverValue) {
		$this->recoverValue = $recoverValue;
	}
    /**
     * @param int|null $recoverValue Amount of stamina recovery
     * @return RecoverStaminaByUserIdRequest
     */
	public function withRecoverValue(?int $recoverValue): RecoverStaminaByUserIdRequest {
		$this->recoverValue = $recoverValue;
		return $this;
	}
    /** @return bool|null Whether to ignore buffs. Used when reverting a consumption so that the amount is not changed by buffs */
	public function getIgnoreBuff(): ?bool {
		return $this->ignoreBuff;
	}
    /** @param bool|null $ignoreBuff Whether to ignore buffs. Used when reverting a consumption so that the amount is not changed by buffs */
	public function setIgnoreBuff(?bool $ignoreBuff) {
		$this->ignoreBuff = $ignoreBuff;
	}
    /**
     * @param bool|null $ignoreBuff Whether to ignore buffs. Used when reverting a consumption so that the amount is not changed by buffs
     * @return RecoverStaminaByUserIdRequest
     */
	public function withIgnoreBuff(?bool $ignoreBuff): RecoverStaminaByUserIdRequest {
		$this->ignoreBuff = $ignoreBuff;
		return $this;
	}
    /** @return string|null Time offset token */
	public function getTimeOffsetToken(): ?string {
		return $this->timeOffsetToken;
	}
    /** @param string|null $timeOffsetToken Time offset token */
	public function setTimeOffsetToken(?string $timeOffsetToken) {
		$this->timeOffsetToken = $timeOffsetToken;
	}
    /**
     * @param string|null $timeOffsetToken Time offset token
     * @return RecoverStaminaByUserIdRequest
     */
	public function withTimeOffsetToken(?string $timeOffsetToken): RecoverStaminaByUserIdRequest {
		$this->timeOffsetToken = $timeOffsetToken;
		return $this;
	}

	public function getDuplicationAvoider(): ?string {
		return $this->duplicationAvoider;
	}

	public function setDuplicationAvoider(?string $duplicationAvoider) {
		$this->duplicationAvoider = $duplicationAvoider;
	}

	public function withDuplicationAvoider(?string $duplicationAvoider): RecoverStaminaByUserIdRequest {
		$this->duplicationAvoider = $duplicationAvoider;
		return $this;
	}

    public static function fromJson(?array $data): ?RecoverStaminaByUserIdRequest {
        if ($data === null) {
            return null;
        }
        return (new RecoverStaminaByUserIdRequest())
            ->withNamespaceName(array_key_exists('namespaceName', $data) && $data['namespaceName'] !== null ? $data['namespaceName'] : null)
            ->withStaminaName(array_key_exists('staminaName', $data) && $data['staminaName'] !== null ? $data['staminaName'] : null)
            ->withUserId(array_key_exists('userId', $data) && $data['userId'] !== null ? $data['userId'] : null)
            ->withRecoverValue(array_key_exists('recoverValue', $data) && $data['recoverValue'] !== null ? $data['recoverValue'] : null)
            ->withIgnoreBuff(array_key_exists('ignoreBuff', $data) ? $data['ignoreBuff'] : null)
            ->withTimeOffsetToken(array_key_exists('timeOffsetToken', $data) && $data['timeOffsetToken'] !== null ? $data['timeOffsetToken'] : null);
    }

    public function toJson(): array {
        return array(
            "namespaceName" => $this->getNamespaceName(),
            "staminaName" => $this->getStaminaName(),
            "userId" => $this->getUserId(),
            "recoverValue" => $this->getRecoverValue(),
            "ignoreBuff" => $this->getIgnoreBuff(),
            "timeOffsetToken" => $this->getTimeOffsetToken(),
        );
    }
}