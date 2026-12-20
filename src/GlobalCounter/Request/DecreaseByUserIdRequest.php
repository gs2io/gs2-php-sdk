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

namespace Gs2\GlobalCounter\Request;

use Gs2\Core\Control\Gs2BasicRequest;

/**
 * Request for decreaseByUserId: Subtract from a Global Counter by User ID
 *
 * @see https://docs.gs2.io/api_reference/global_counter/sdk/#decreasebyuserid
 */
class DecreaseByUserIdRequest extends Gs2BasicRequest {
    /** @var string Namespace name */
    private $namespaceName;
    /** @var string User ID */
    private $userId;
    /** @var string Global Counter Model Name */
    private $counterName;
    /** @var string Target ID */
    private $targetId;
    /** @var int Value to be subtracted */
    private $value;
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
     * @return DecreaseByUserIdRequest
     */
	public function withNamespaceName(?string $namespaceName): DecreaseByUserIdRequest {
		$this->namespaceName = $namespaceName;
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
     * @return DecreaseByUserIdRequest
     */
	public function withUserId(?string $userId): DecreaseByUserIdRequest {
		$this->userId = $userId;
		return $this;
	}
    /** @return string|null Global Counter Model Name */
	public function getCounterName(): ?string {
		return $this->counterName;
	}
    /** @param string|null $counterName Global Counter Model Name */
	public function setCounterName(?string $counterName) {
		$this->counterName = $counterName;
	}
    /**
     * @param string|null $counterName Global Counter Model Name
     * @return DecreaseByUserIdRequest
     */
	public function withCounterName(?string $counterName): DecreaseByUserIdRequest {
		$this->counterName = $counterName;
		return $this;
	}
    /** @return string|null Target ID */
	public function getTargetId(): ?string {
		return $this->targetId;
	}
    /** @param string|null $targetId Target ID */
	public function setTargetId(?string $targetId) {
		$this->targetId = $targetId;
	}
    /**
     * @param string|null $targetId Target ID
     * @return DecreaseByUserIdRequest
     */
	public function withTargetId(?string $targetId): DecreaseByUserIdRequest {
		$this->targetId = $targetId;
		return $this;
	}
    /** @return int|null Value to be subtracted */
	public function getValue(): ?int {
		return $this->value;
	}
    /** @param int|null $value Value to be subtracted */
	public function setValue(?int $value) {
		$this->value = $value;
	}
    /**
     * @param int|null $value Value to be subtracted
     * @return DecreaseByUserIdRequest
     */
	public function withValue(?int $value): DecreaseByUserIdRequest {
		$this->value = $value;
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
     * @return DecreaseByUserIdRequest
     */
	public function withTimeOffsetToken(?string $timeOffsetToken): DecreaseByUserIdRequest {
		$this->timeOffsetToken = $timeOffsetToken;
		return $this;
	}

	public function getDuplicationAvoider(): ?string {
		return $this->duplicationAvoider;
	}

	public function setDuplicationAvoider(?string $duplicationAvoider) {
		$this->duplicationAvoider = $duplicationAvoider;
	}

	public function withDuplicationAvoider(?string $duplicationAvoider): DecreaseByUserIdRequest {
		$this->duplicationAvoider = $duplicationAvoider;
		return $this;
	}

    public static function fromJson(?array $data): ?DecreaseByUserIdRequest {
        if ($data === null) {
            return null;
        }
        return (new DecreaseByUserIdRequest())
            ->withNamespaceName(array_key_exists('namespaceName', $data) && $data['namespaceName'] !== null ? $data['namespaceName'] : null)
            ->withUserId(array_key_exists('userId', $data) && $data['userId'] !== null ? $data['userId'] : null)
            ->withCounterName(array_key_exists('counterName', $data) && $data['counterName'] !== null ? $data['counterName'] : null)
            ->withTargetId(array_key_exists('targetId', $data) && $data['targetId'] !== null ? $data['targetId'] : null)
            ->withValue(array_key_exists('value', $data) && $data['value'] !== null ? $data['value'] : null)
            ->withTimeOffsetToken(array_key_exists('timeOffsetToken', $data) && $data['timeOffsetToken'] !== null ? $data['timeOffsetToken'] : null);
    }

    public function toJson(): array {
        return array(
            "namespaceName" => $this->getNamespaceName(),
            "userId" => $this->getUserId(),
            "counterName" => $this->getCounterName(),
            "targetId" => $this->getTargetId(),
            "value" => $this->getValue(),
            "timeOffsetToken" => $this->getTimeOffsetToken(),
        );
    }
}