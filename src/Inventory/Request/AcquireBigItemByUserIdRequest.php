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

namespace Gs2\Inventory\Request;

use Gs2\Core\Control\Gs2BasicRequest;

/**
 * Request for acquireBigItemByUserId: Acquire Big Item by User ID
 *
 * @see https://docs.gs2.io/api_reference/inventory/sdk/#acquirebigitembyuserid
 */
class AcquireBigItemByUserIdRequest extends Gs2BasicRequest {
    /** @var string Namespace name */
    private $namespaceName;
    /** @var string Big Inventory Model name */
    private $inventoryName;
    /** @var string User ID */
    private $userId;
    /** @var string Big Item Model name */
    private $itemName;
    /** @var string Acquisition quantity for a Big Item */
    private $acquireCount;
    /** @var bool Whether to ignore buffs. Used when reverting a consumption so that the quantity is not changed by buffs */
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
     * @return AcquireBigItemByUserIdRequest
     */
	public function withNamespaceName(?string $namespaceName): AcquireBigItemByUserIdRequest {
		$this->namespaceName = $namespaceName;
		return $this;
	}
    /** @return string|null Big Inventory Model name */
	public function getInventoryName(): ?string {
		return $this->inventoryName;
	}
    /** @param string|null $inventoryName Big Inventory Model name */
	public function setInventoryName(?string $inventoryName) {
		$this->inventoryName = $inventoryName;
	}
    /**
     * @param string|null $inventoryName Big Inventory Model name
     * @return AcquireBigItemByUserIdRequest
     */
	public function withInventoryName(?string $inventoryName): AcquireBigItemByUserIdRequest {
		$this->inventoryName = $inventoryName;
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
     * @return AcquireBigItemByUserIdRequest
     */
	public function withUserId(?string $userId): AcquireBigItemByUserIdRequest {
		$this->userId = $userId;
		return $this;
	}
    /** @return string|null Big Item Model name */
	public function getItemName(): ?string {
		return $this->itemName;
	}
    /** @param string|null $itemName Big Item Model name */
	public function setItemName(?string $itemName) {
		$this->itemName = $itemName;
	}
    /**
     * @param string|null $itemName Big Item Model name
     * @return AcquireBigItemByUserIdRequest
     */
	public function withItemName(?string $itemName): AcquireBigItemByUserIdRequest {
		$this->itemName = $itemName;
		return $this;
	}
    /** @return string|null Acquisition quantity for a Big Item */
	public function getAcquireCount(): ?string {
		return $this->acquireCount;
	}
    /** @param string|null $acquireCount Acquisition quantity for a Big Item */
	public function setAcquireCount(?string $acquireCount) {
		$this->acquireCount = $acquireCount;
	}
    /**
     * @param string|null $acquireCount Acquisition quantity for a Big Item
     * @return AcquireBigItemByUserIdRequest
     */
	public function withAcquireCount(?string $acquireCount): AcquireBigItemByUserIdRequest {
		$this->acquireCount = $acquireCount;
		return $this;
	}
    /** @return bool|null Whether to ignore buffs. Used when reverting a consumption so that the quantity is not changed by buffs */
	public function getIgnoreBuff(): ?bool {
		return $this->ignoreBuff;
	}
    /** @param bool|null $ignoreBuff Whether to ignore buffs. Used when reverting a consumption so that the quantity is not changed by buffs */
	public function setIgnoreBuff(?bool $ignoreBuff) {
		$this->ignoreBuff = $ignoreBuff;
	}
    /**
     * @param bool|null $ignoreBuff Whether to ignore buffs. Used when reverting a consumption so that the quantity is not changed by buffs
     * @return AcquireBigItemByUserIdRequest
     */
	public function withIgnoreBuff(?bool $ignoreBuff): AcquireBigItemByUserIdRequest {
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
     * @return AcquireBigItemByUserIdRequest
     */
	public function withTimeOffsetToken(?string $timeOffsetToken): AcquireBigItemByUserIdRequest {
		$this->timeOffsetToken = $timeOffsetToken;
		return $this;
	}

	public function getDuplicationAvoider(): ?string {
		return $this->duplicationAvoider;
	}

	public function setDuplicationAvoider(?string $duplicationAvoider) {
		$this->duplicationAvoider = $duplicationAvoider;
	}

	public function withDuplicationAvoider(?string $duplicationAvoider): AcquireBigItemByUserIdRequest {
		$this->duplicationAvoider = $duplicationAvoider;
		return $this;
	}

    public static function fromJson(?array $data): ?AcquireBigItemByUserIdRequest {
        if ($data === null) {
            return null;
        }
        return (new AcquireBigItemByUserIdRequest())
            ->withNamespaceName(array_key_exists('namespaceName', $data) && $data['namespaceName'] !== null ? $data['namespaceName'] : null)
            ->withInventoryName(array_key_exists('inventoryName', $data) && $data['inventoryName'] !== null ? $data['inventoryName'] : null)
            ->withUserId(array_key_exists('userId', $data) && $data['userId'] !== null ? $data['userId'] : null)
            ->withItemName(array_key_exists('itemName', $data) && $data['itemName'] !== null ? $data['itemName'] : null)
            ->withAcquireCount(array_key_exists('acquireCount', $data) && $data['acquireCount'] !== null ? $data['acquireCount'] : null)
            ->withIgnoreBuff(array_key_exists('ignoreBuff', $data) ? $data['ignoreBuff'] : null)
            ->withTimeOffsetToken(array_key_exists('timeOffsetToken', $data) && $data['timeOffsetToken'] !== null ? $data['timeOffsetToken'] : null);
    }

    public function toJson(): array {
        return array(
            "namespaceName" => $this->getNamespaceName(),
            "inventoryName" => $this->getInventoryName(),
            "userId" => $this->getUserId(),
            "itemName" => $this->getItemName(),
            "acquireCount" => $this->getAcquireCount(),
            "ignoreBuff" => $this->getIgnoreBuff(),
            "timeOffsetToken" => $this->getTimeOffsetToken(),
        );
    }
}