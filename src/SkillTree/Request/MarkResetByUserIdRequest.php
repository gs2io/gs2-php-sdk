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

namespace Gs2\SkillTree\Request;

use Gs2\Core\Control\Gs2BasicRequest;

/**
 * Request for markResetByUserId: Mark all nodes as unreleased by User ID
 *
 * @see https://docs.gs2.io/api_reference/skill_tree/sdk/#markresetbyuserid
 */
class MarkResetByUserIdRequest extends Gs2BasicRequest {
    /** @var string Namespace name */
    private $namespaceName;
    /** @var string User ID */
    private $userId;
    /** @var string Property ID */
    private $propertyId;
    /** @var int Expected revision of the status to reset */
    private $expectedRevision;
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
     * @return MarkResetByUserIdRequest
     */
	public function withNamespaceName(?string $namespaceName): MarkResetByUserIdRequest {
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
     * @return MarkResetByUserIdRequest
     */
	public function withUserId(?string $userId): MarkResetByUserIdRequest {
		$this->userId = $userId;
		return $this;
	}
    /** @return string|null Property ID */
	public function getPropertyId(): ?string {
		return $this->propertyId;
	}
    /** @param string|null $propertyId Property ID */
	public function setPropertyId(?string $propertyId) {
		$this->propertyId = $propertyId;
	}
    /**
     * @param string|null $propertyId Property ID
     * @return MarkResetByUserIdRequest
     */
	public function withPropertyId(?string $propertyId): MarkResetByUserIdRequest {
		$this->propertyId = $propertyId;
		return $this;
	}
    /** @return int|null Expected revision of the status to reset */
	public function getExpectedRevision(): ?int {
		return $this->expectedRevision;
	}
    /** @param int|null $expectedRevision Expected revision of the status to reset */
	public function setExpectedRevision(?int $expectedRevision) {
		$this->expectedRevision = $expectedRevision;
	}
    /**
     * @param int|null $expectedRevision Expected revision of the status to reset
     * @return MarkResetByUserIdRequest
     */
	public function withExpectedRevision(?int $expectedRevision): MarkResetByUserIdRequest {
		$this->expectedRevision = $expectedRevision;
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
     * @return MarkResetByUserIdRequest
     */
	public function withTimeOffsetToken(?string $timeOffsetToken): MarkResetByUserIdRequest {
		$this->timeOffsetToken = $timeOffsetToken;
		return $this;
	}

	public function getDuplicationAvoider(): ?string {
		return $this->duplicationAvoider;
	}

	public function setDuplicationAvoider(?string $duplicationAvoider) {
		$this->duplicationAvoider = $duplicationAvoider;
	}

	public function withDuplicationAvoider(?string $duplicationAvoider): MarkResetByUserIdRequest {
		$this->duplicationAvoider = $duplicationAvoider;
		return $this;
	}

    public static function fromJson(?array $data): ?MarkResetByUserIdRequest {
        if ($data === null) {
            return null;
        }
        return (new MarkResetByUserIdRequest())
            ->withNamespaceName(array_key_exists('namespaceName', $data) && $data['namespaceName'] !== null ? $data['namespaceName'] : null)
            ->withUserId(array_key_exists('userId', $data) && $data['userId'] !== null ? $data['userId'] : null)
            ->withPropertyId(array_key_exists('propertyId', $data) && $data['propertyId'] !== null ? $data['propertyId'] : null)
            ->withExpectedRevision(array_key_exists('expectedRevision', $data) && $data['expectedRevision'] !== null ? $data['expectedRevision'] : null)
            ->withTimeOffsetToken(array_key_exists('timeOffsetToken', $data) && $data['timeOffsetToken'] !== null ? $data['timeOffsetToken'] : null);
    }

    public function toJson(): array {
        return array(
            "namespaceName" => $this->getNamespaceName(),
            "userId" => $this->getUserId(),
            "propertyId" => $this->getPropertyId(),
            "expectedRevision" => $this->getExpectedRevision(),
            "timeOffsetToken" => $this->getTimeOffsetToken(),
        );
    }
}