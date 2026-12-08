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

namespace Gs2\Chat\Model;

use Gs2\Core\Model\IModel;


/**
 * Post Ban
 *
 * @see https://docs.gs2.io/api_reference/chat/sdk/#postban
 */
class PostBan implements IModel {
	/**
     * @var string Post Ban GRN
	 */
	private $postBanId;
	/**
     * @var string Post Ban Name
	 */
	private $name;
	/**
     * @var string User ID
	 */
	private $userId;
	/**
     * @var string Room name
	 */
	private $roomName;
	/**
     * @var string Reason
	 */
	private $reason;
	/**
     * @var int Release datetime
	 */
	private $releaseAt;
	/**
     * @var int Creation Timestamp
	 */
	private $createdAt;
	/**
     * @var int Revision
	 */
	private $revision;
    /** @return string|null Post Ban GRN */
	public function getPostBanId(): ?string {
		return $this->postBanId;
	}
    /** @param string|null $postBanId Post Ban GRN */
	public function setPostBanId(?string $postBanId) {
		$this->postBanId = $postBanId;
	}
    /**
     * @param string|null $postBanId Post Ban GRN
     * @return PostBan
     */
	public function withPostBanId(?string $postBanId): PostBan {
		$this->postBanId = $postBanId;
		return $this;
	}
    /** @return string|null Post Ban Name */
	public function getName(): ?string {
		return $this->name;
	}
    /** @param string|null $name Post Ban Name */
	public function setName(?string $name) {
		$this->name = $name;
	}
    /**
     * @param string|null $name Post Ban Name
     * @return PostBan
     */
	public function withName(?string $name): PostBan {
		$this->name = $name;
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
     * @return PostBan
     */
	public function withUserId(?string $userId): PostBan {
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
     * @return PostBan
     */
	public function withRoomName(?string $roomName): PostBan {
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
     * @return PostBan
     */
	public function withReason(?string $reason): PostBan {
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
     * @return PostBan
     */
	public function withReleaseAt(?int $releaseAt): PostBan {
		$this->releaseAt = $releaseAt;
		return $this;
	}
    /** @return int|null Creation Timestamp */
	public function getCreatedAt(): ?int {
		return $this->createdAt;
	}
    /** @param int|null $createdAt Creation Timestamp */
	public function setCreatedAt(?int $createdAt) {
		$this->createdAt = $createdAt;
	}
    /**
     * @param int|null $createdAt Creation Timestamp
     * @return PostBan
     */
	public function withCreatedAt(?int $createdAt): PostBan {
		$this->createdAt = $createdAt;
		return $this;
	}
    /** @return int|null Revision */
	public function getRevision(): ?int {
		return $this->revision;
	}
    /** @param int|null $revision Revision */
	public function setRevision(?int $revision) {
		$this->revision = $revision;
	}
    /**
     * @param int|null $revision Revision
     * @return PostBan
     */
	public function withRevision(?int $revision): PostBan {
		$this->revision = $revision;
		return $this;
	}

    public static function fromJson(?array $data): ?PostBan {
        if ($data === null) {
            return null;
        }
        return (new PostBan())
            ->withPostBanId(array_key_exists('postBanId', $data) && $data['postBanId'] !== null ? $data['postBanId'] : null)
            ->withName(array_key_exists('name', $data) && $data['name'] !== null ? $data['name'] : null)
            ->withUserId(array_key_exists('userId', $data) && $data['userId'] !== null ? $data['userId'] : null)
            ->withRoomName(array_key_exists('roomName', $data) && $data['roomName'] !== null ? $data['roomName'] : null)
            ->withReason(array_key_exists('reason', $data) && $data['reason'] !== null ? $data['reason'] : null)
            ->withReleaseAt(array_key_exists('releaseAt', $data) && $data['releaseAt'] !== null ? $data['releaseAt'] : null)
            ->withCreatedAt(array_key_exists('createdAt', $data) && $data['createdAt'] !== null ? $data['createdAt'] : null)
            ->withRevision(array_key_exists('revision', $data) && $data['revision'] !== null ? $data['revision'] : null);
    }

    public function toJson(): array {
        return array(
            "postBanId" => $this->getPostBanId(),
            "name" => $this->getName(),
            "userId" => $this->getUserId(),
            "roomName" => $this->getRoomName(),
            "reason" => $this->getReason(),
            "releaseAt" => $this->getReleaseAt(),
            "createdAt" => $this->getCreatedAt(),
            "revision" => $this->getRevision(),
        );
    }
}