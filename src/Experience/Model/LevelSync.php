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

namespace Gs2\Experience\Model;

use Gs2\Core\Model\IModel;


/**
 * Level Sync
 *
 * @see https://docs.gs2.io/api_reference/experience/sdk/#levelsync
 */
class LevelSync implements IModel {
	/**
     * @var string Level Sync GRN
	 */
	private $levelSyncId;
	/**
     * @var string Experience Model name
	 */
	private $experienceName;
	/**
     * @var string User ID
	 */
	private $userId;
	/**
     * @var array Property IDs in the slots
	 */
	private $propertyIds;
	/**
     * @var int Capacity
	 */
	private $capacity;
	/**
     * @var int Sync Rank
	 */
	private $syncRankValue;
	/**
     * @var int Creation Timestamp
	 */
	private $createdAt;
	/**
     * @var int Last Updated Timestamp
	 */
	private $updatedAt;
	/**
     * @var int Revision
	 */
	private $revision;
    /** @return string|null Level Sync GRN */
	public function getLevelSyncId(): ?string {
		return $this->levelSyncId;
	}
    /** @param string|null $levelSyncId Level Sync GRN */
	public function setLevelSyncId(?string $levelSyncId) {
		$this->levelSyncId = $levelSyncId;
	}
    /**
     * @param string|null $levelSyncId Level Sync GRN
     * @return LevelSync
     */
	public function withLevelSyncId(?string $levelSyncId): LevelSync {
		$this->levelSyncId = $levelSyncId;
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
     * @return LevelSync
     */
	public function withExperienceName(?string $experienceName): LevelSync {
		$this->experienceName = $experienceName;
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
     * @return LevelSync
     */
	public function withUserId(?string $userId): LevelSync {
		$this->userId = $userId;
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
     * @return LevelSync
     */
	public function withPropertyIds(?array $propertyIds): LevelSync {
		$this->propertyIds = $propertyIds;
		return $this;
	}
    /** @return int|null Capacity */
	public function getCapacity(): ?int {
		return $this->capacity;
	}
    /** @param int|null $capacity Capacity */
	public function setCapacity(?int $capacity) {
		$this->capacity = $capacity;
	}
    /**
     * @param int|null $capacity Capacity
     * @return LevelSync
     */
	public function withCapacity(?int $capacity): LevelSync {
		$this->capacity = $capacity;
		return $this;
	}
    /** @return int|null Sync Rank */
	public function getSyncRankValue(): ?int {
		return $this->syncRankValue;
	}
    /** @param int|null $syncRankValue Sync Rank */
	public function setSyncRankValue(?int $syncRankValue) {
		$this->syncRankValue = $syncRankValue;
	}
    /**
     * @param int|null $syncRankValue Sync Rank
     * @return LevelSync
     */
	public function withSyncRankValue(?int $syncRankValue): LevelSync {
		$this->syncRankValue = $syncRankValue;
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
     * @return LevelSync
     */
	public function withCreatedAt(?int $createdAt): LevelSync {
		$this->createdAt = $createdAt;
		return $this;
	}
    /** @return int|null Last Updated Timestamp */
	public function getUpdatedAt(): ?int {
		return $this->updatedAt;
	}
    /** @param int|null $updatedAt Last Updated Timestamp */
	public function setUpdatedAt(?int $updatedAt) {
		$this->updatedAt = $updatedAt;
	}
    /**
     * @param int|null $updatedAt Last Updated Timestamp
     * @return LevelSync
     */
	public function withUpdatedAt(?int $updatedAt): LevelSync {
		$this->updatedAt = $updatedAt;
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
     * @return LevelSync
     */
	public function withRevision(?int $revision): LevelSync {
		$this->revision = $revision;
		return $this;
	}

    public static function fromJson(?array $data): ?LevelSync {
        if ($data === null) {
            return null;
        }
        return (new LevelSync())
            ->withLevelSyncId(array_key_exists('levelSyncId', $data) && $data['levelSyncId'] !== null ? $data['levelSyncId'] : null)
            ->withExperienceName(array_key_exists('experienceName', $data) && $data['experienceName'] !== null ? $data['experienceName'] : null)
            ->withUserId(array_key_exists('userId', $data) && $data['userId'] !== null ? $data['userId'] : null)
            ->withPropertyIds(!array_key_exists('propertyIds', $data) || $data['propertyIds'] === null ? null : array_map(
                function ($item) {
                    return $item;
                },
                $data['propertyIds']
            ))
            ->withCapacity(array_key_exists('capacity', $data) && $data['capacity'] !== null ? $data['capacity'] : null)
            ->withSyncRankValue(array_key_exists('syncRankValue', $data) && $data['syncRankValue'] !== null ? $data['syncRankValue'] : null)
            ->withCreatedAt(array_key_exists('createdAt', $data) && $data['createdAt'] !== null ? $data['createdAt'] : null)
            ->withUpdatedAt(array_key_exists('updatedAt', $data) && $data['updatedAt'] !== null ? $data['updatedAt'] : null)
            ->withRevision(array_key_exists('revision', $data) && $data['revision'] !== null ? $data['revision'] : null);
    }

    public function toJson(): array {
        return array(
            "levelSyncId" => $this->getLevelSyncId(),
            "experienceName" => $this->getExperienceName(),
            "userId" => $this->getUserId(),
            "propertyIds" => $this->getPropertyIds() === null ? null : array_map(
                function ($item) {
                    return $item;
                },
                $this->getPropertyIds()
            ),
            "capacity" => $this->getCapacity(),
            "syncRankValue" => $this->getSyncRankValue(),
            "createdAt" => $this->getCreatedAt(),
            "updatedAt" => $this->getUpdatedAt(),
            "revision" => $this->getRevision(),
        );
    }
}