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

namespace Gs2\Experience\Request;

use Gs2\Core\Control\Gs2BasicRequest;

/**
 * Request for setLevelSyncByUserId: Set the slots of Level Sync by User ID
 *
 * @see https://docs.gs2.io/api_reference/experience/sdk/#setlevelsyncbyuserid
 */
class SetLevelSyncByUserIdRequest extends Gs2BasicRequest {
    /** @var string Namespace name */
    private $namespaceName;
    /** @var string User ID */
    private $userId;
    /** @var string Experience Model name */
    private $experienceName;
    /** @var array Property IDs in the slots */
    private $propertyIds;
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
     * @return SetLevelSyncByUserIdRequest
     */
	public function withNamespaceName(?string $namespaceName): SetLevelSyncByUserIdRequest {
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
     * @return SetLevelSyncByUserIdRequest
     */
	public function withUserId(?string $userId): SetLevelSyncByUserIdRequest {
		$this->userId = $userId;
		return $this;
	}
    /** @return string|null Experience Model name */
	public function getExperienceName(): ?string {
		return $this->experienceName;
	}
    /** @param string|null $experienceName Experience Model name */
	public function setExperienceName(?string $experienceName) {
		$this->experienceName = $experienceName;
	}
    /**
     * @param string|null $experienceName Experience Model name
     * @return SetLevelSyncByUserIdRequest
     */
	public function withExperienceName(?string $experienceName): SetLevelSyncByUserIdRequest {
		$this->experienceName = $experienceName;
		return $this;
	}
    /** @return array|null Property IDs in the slots */
	public function getPropertyIds(): ?array {
		return $this->propertyIds;
	}
    /** @param array|null $propertyIds Property IDs in the slots */
	public function setPropertyIds(?array $propertyIds) {
		$this->propertyIds = $propertyIds;
	}
    /**
     * @param array|null $propertyIds Property IDs in the slots
     * @return SetLevelSyncByUserIdRequest
     */
	public function withPropertyIds(?array $propertyIds): SetLevelSyncByUserIdRequest {
		$this->propertyIds = $propertyIds;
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
     * @return SetLevelSyncByUserIdRequest
     */
	public function withTimeOffsetToken(?string $timeOffsetToken): SetLevelSyncByUserIdRequest {
		$this->timeOffsetToken = $timeOffsetToken;
		return $this;
	}

	public function getDuplicationAvoider(): ?string {
		return $this->duplicationAvoider;
	}

	public function setDuplicationAvoider(?string $duplicationAvoider) {
		$this->duplicationAvoider = $duplicationAvoider;
	}

	public function withDuplicationAvoider(?string $duplicationAvoider): SetLevelSyncByUserIdRequest {
		$this->duplicationAvoider = $duplicationAvoider;
		return $this;
	}

    public static function fromJson(?array $data): ?SetLevelSyncByUserIdRequest {
        if ($data === null) {
            return null;
        }
        return (new SetLevelSyncByUserIdRequest())
            ->withNamespaceName(array_key_exists('namespaceName', $data) && $data['namespaceName'] !== null ? $data['namespaceName'] : null)
            ->withUserId(array_key_exists('userId', $data) && $data['userId'] !== null ? $data['userId'] : null)
            ->withExperienceName(array_key_exists('experienceName', $data) && $data['experienceName'] !== null ? $data['experienceName'] : null)
            ->withPropertyIds(!array_key_exists('propertyIds', $data) || $data['propertyIds'] === null ? null : array_map(
                function ($item) {
                    return $item;
                },
                $data['propertyIds']
            ))
            ->withTimeOffsetToken(array_key_exists('timeOffsetToken', $data) && $data['timeOffsetToken'] !== null ? $data['timeOffsetToken'] : null);
    }

    public function toJson(): array {
        return array(
            "namespaceName" => $this->getNamespaceName(),
            "userId" => $this->getUserId(),
            "experienceName" => $this->getExperienceName(),
            "propertyIds" => $this->getPropertyIds() === null ? null : array_map(
                function ($item) {
                    return $item;
                },
                $this->getPropertyIds()
            ),
            "timeOffsetToken" => $this->getTimeOffsetToken(),
        );
    }
}