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

namespace Gs2\Chat\Request;

use Gs2\Core\Control\Gs2BasicRequest;

/**
 * Request for addPostBanByUserId: Add a Post Ban by User ID
 *
 * @see https://docs.gs2.io/api_reference/chat/sdk/#addpostbanbyuserid
 */
class AddPostBanByUserIdRequest extends Gs2BasicRequest {
    /** @var string Namespace name */
    private $namespaceName;
    /** @var string User ID */
    private $userId;
    /** @var string Room name */
    private $roomName;
    /** @var string Reason */
    private $reason;
    /** @var int Release datetime */
    private $releaseAt;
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
     * @return AddPostBanByUserIdRequest
     */
	public function withNamespaceName(?string $namespaceName): AddPostBanByUserIdRequest {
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
     * @return AddPostBanByUserIdRequest
     */
	public function withUserId(?string $userId): AddPostBanByUserIdRequest {
		$this->userId = $userId;
		return $this;
	}
    /** @return string|null Room name */
	public function getRoomName(): ?string {
		return $this->roomName;
	}
    /** @param string|null $roomName Room name */
	public function setRoomName(?string $roomName) {
		$this->roomName = $roomName;
	}
    /**
     * @param string|null $roomName Room name
     * @return AddPostBanByUserIdRequest
     */
	public function withRoomName(?string $roomName): AddPostBanByUserIdRequest {
		$this->roomName = $roomName;
		return $this;
	}
    /** @return string|null Reason */
	public function getReason(): ?string {
		return $this->reason;
	}
    /** @param string|null $reason Reason */
	public function setReason(?string $reason) {
		$this->reason = $reason;
	}
    /**
     * @param string|null $reason Reason
     * @return AddPostBanByUserIdRequest
     */
	public function withReason(?string $reason): AddPostBanByUserIdRequest {
		$this->reason = $reason;
		return $this;
	}
    /** @return int|null Release datetime */
	public function getReleaseAt(): ?int {
		return $this->releaseAt;
	}
    /** @param int|null $releaseAt Release datetime */
	public function setReleaseAt(?int $releaseAt) {
		$this->releaseAt = $releaseAt;
	}
    /**
     * @param int|null $releaseAt Release datetime
     * @return AddPostBanByUserIdRequest
     */
	public function withReleaseAt(?int $releaseAt): AddPostBanByUserIdRequest {
		$this->releaseAt = $releaseAt;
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
     * @return AddPostBanByUserIdRequest
     */
	public function withTimeOffsetToken(?string $timeOffsetToken): AddPostBanByUserIdRequest {
		$this->timeOffsetToken = $timeOffsetToken;
		return $this;
	}

	public function getDuplicationAvoider(): ?string {
		return $this->duplicationAvoider;
	}

	public function setDuplicationAvoider(?string $duplicationAvoider) {
		$this->duplicationAvoider = $duplicationAvoider;
	}

	public function withDuplicationAvoider(?string $duplicationAvoider): AddPostBanByUserIdRequest {
		$this->duplicationAvoider = $duplicationAvoider;
		return $this;
	}

    public static function fromJson(?array $data): ?AddPostBanByUserIdRequest {
        if ($data === null) {
            return null;
        }
        return (new AddPostBanByUserIdRequest())
            ->withNamespaceName(array_key_exists('namespaceName', $data) && $data['namespaceName'] !== null ? $data['namespaceName'] : null)
            ->withUserId(array_key_exists('userId', $data) && $data['userId'] !== null ? $data['userId'] : null)
            ->withRoomName(array_key_exists('roomName', $data) && $data['roomName'] !== null ? $data['roomName'] : null)
            ->withReason(array_key_exists('reason', $data) && $data['reason'] !== null ? $data['reason'] : null)
            ->withReleaseAt(array_key_exists('releaseAt', $data) && $data['releaseAt'] !== null ? $data['releaseAt'] : null)
            ->withTimeOffsetToken(array_key_exists('timeOffsetToken', $data) && $data['timeOffsetToken'] !== null ? $data['timeOffsetToken'] : null);
    }

    public function toJson(): array {
        return array(
            "namespaceName" => $this->getNamespaceName(),
            "userId" => $this->getUserId(),
            "roomName" => $this->getRoomName(),
            "reason" => $this->getReason(),
            "releaseAt" => $this->getReleaseAt(),
            "timeOffsetToken" => $this->getTimeOffsetToken(),
        );
    }
}