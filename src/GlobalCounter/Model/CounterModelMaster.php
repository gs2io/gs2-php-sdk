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

namespace Gs2\GlobalCounter\Model;

use Gs2\Core\Model\IModel;


/**
 * Global Counter Model Master
 *
 * @see https://docs.gs2.io/api_reference/global_counter/sdk/#countermodelmaster
 */
class CounterModelMaster implements IModel {
	/**
     * @var string Global Counter Model Master GRN
	 */
	private $counterModelId;
	/**
     * @var string Global Counter Model name
	 */
	private $name;
	/**
     * @var string Description
	 */
	private $description;
	/**
     * @var string Metadata
	 */
	private $metadata;
	/**
     * @var int Per-user Limit
	 */
	private $perUserLimit;
	/**
     * @var string Counting Period Event GRN
	 */
	private $scheduleEventId;
	/**
     * @var int Minimum Number of Shards
	 */
	private $minimumShardCount;
	/**
     * @var array Rewards
	 */
	private $rewards;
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
    /** @return string|null Global Counter Model Master GRN */
	public function getCounterModelId(): ?string {
		return $this->counterModelId;
	}
    /** @param string|null $counterModelId Global Counter Model Master GRN */
	public function setCounterModelId(?string $counterModelId) {
		$this->counterModelId = $counterModelId;
	}
    /**
     * @param string|null $counterModelId Global Counter Model Master GRN
     * @return CounterModelMaster
     */
	public function withCounterModelId(?string $counterModelId): CounterModelMaster {
		$this->counterModelId = $counterModelId;
		return $this;
	}
    /** @return string|null Global Counter Model name */
	public function getName(): ?string {
		return $this->name;
	}
    /** @param string|null $name Global Counter Model name */
	public function setName(?string $name) {
		$this->name = $name;
	}
    /**
     * @param string|null $name Global Counter Model name
     * @return CounterModelMaster
     */
	public function withName(?string $name): CounterModelMaster {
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
     * @return CounterModelMaster
     */
	public function withDescription(?string $description): CounterModelMaster {
		$this->description = $description;
		return $this;
	}
    /** @return string|null Metadata */
	public function getMetadata(): ?string {
		return $this->metadata;
	}
    /** @param string|null $metadata Metadata */
	public function setMetadata(?string $metadata) {
		$this->metadata = $metadata;
	}
    /**
     * @param string|null $metadata Metadata
     * @return CounterModelMaster
     */
	public function withMetadata(?string $metadata): CounterModelMaster {
		$this->metadata = $metadata;
		return $this;
	}
    /** @return int|null Per-user Limit */
	public function getPerUserLimit(): ?int {
		return $this->perUserLimit;
	}
    /** @param int|null $perUserLimit Per-user Limit */
	public function setPerUserLimit(?int $perUserLimit) {
		$this->perUserLimit = $perUserLimit;
	}
    /**
     * @param int|null $perUserLimit Per-user Limit
     * @return CounterModelMaster
     */
	public function withPerUserLimit(?int $perUserLimit): CounterModelMaster {
		$this->perUserLimit = $perUserLimit;
		return $this;
	}
    /** @return string|null Counting Period Event GRN */
	public function getScheduleEventId(): ?string {
		return $this->scheduleEventId;
	}
    /** @param string|null $scheduleEventId Counting Period Event GRN */
	public function setScheduleEventId(?string $scheduleEventId) {
		$this->scheduleEventId = $scheduleEventId;
	}
    /**
     * @param string|null $scheduleEventId Counting Period Event GRN
     * @return CounterModelMaster
     */
	public function withScheduleEventId(?string $scheduleEventId): CounterModelMaster {
		$this->scheduleEventId = $scheduleEventId;
		return $this;
	}
    /** @return int|null Minimum Number of Shards */
	public function getMinimumShardCount(): ?int {
		return $this->minimumShardCount;
	}
    /** @param int|null $minimumShardCount Minimum Number of Shards */
	public function setMinimumShardCount(?int $minimumShardCount) {
		$this->minimumShardCount = $minimumShardCount;
	}
    /**
     * @param int|null $minimumShardCount Minimum Number of Shards
     * @return CounterModelMaster
     */
	public function withMinimumShardCount(?int $minimumShardCount): CounterModelMaster {
		$this->minimumShardCount = $minimumShardCount;
		return $this;
	}
    /** @return array|null Rewards */
	public function getRewards(): ?array {
		return $this->rewards;
	}
    /** @param array|null $rewards Rewards */
	public function setRewards(?array $rewards) {
		$this->rewards = $rewards;
	}
    /**
     * @param array|null $rewards Rewards
     * @return CounterModelMaster
     */
	public function withRewards(?array $rewards): CounterModelMaster {
		$this->rewards = $rewards;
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
     * @return CounterModelMaster
     */
	public function withCreatedAt(?int $createdAt): CounterModelMaster {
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
     * @return CounterModelMaster
     */
	public function withUpdatedAt(?int $updatedAt): CounterModelMaster {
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
     * @return CounterModelMaster
     */
	public function withRevision(?int $revision): CounterModelMaster {
		$this->revision = $revision;
		return $this;
	}

    public static function fromJson(?array $data): ?CounterModelMaster {
        if ($data === null) {
            return null;
        }
        return (new CounterModelMaster())
            ->withCounterModelId(array_key_exists('counterModelId', $data) && $data['counterModelId'] !== null ? $data['counterModelId'] : null)
            ->withName(array_key_exists('name', $data) && $data['name'] !== null ? $data['name'] : null)
            ->withDescription(array_key_exists('description', $data) && $data['description'] !== null ? $data['description'] : null)
            ->withMetadata(array_key_exists('metadata', $data) && $data['metadata'] !== null ? $data['metadata'] : null)
            ->withPerUserLimit(array_key_exists('perUserLimit', $data) && $data['perUserLimit'] !== null ? $data['perUserLimit'] : null)
            ->withScheduleEventId(array_key_exists('scheduleEventId', $data) && $data['scheduleEventId'] !== null ? $data['scheduleEventId'] : null)
            ->withMinimumShardCount(array_key_exists('minimumShardCount', $data) && $data['minimumShardCount'] !== null ? $data['minimumShardCount'] : null)
            ->withRewards(!array_key_exists('rewards', $data) || $data['rewards'] === null ? null : array_map(
                function ($item) {
                    return CounterReward::fromJson($item);
                },
                $data['rewards']
            ))
            ->withCreatedAt(array_key_exists('createdAt', $data) && $data['createdAt'] !== null ? $data['createdAt'] : null)
            ->withUpdatedAt(array_key_exists('updatedAt', $data) && $data['updatedAt'] !== null ? $data['updatedAt'] : null)
            ->withRevision(array_key_exists('revision', $data) && $data['revision'] !== null ? $data['revision'] : null);
    }

    public function toJson(): array {
        return array(
            "counterModelId" => $this->getCounterModelId(),
            "name" => $this->getName(),
            "description" => $this->getDescription(),
            "metadata" => $this->getMetadata(),
            "perUserLimit" => $this->getPerUserLimit(),
            "scheduleEventId" => $this->getScheduleEventId(),
            "minimumShardCount" => $this->getMinimumShardCount(),
            "rewards" => $this->getRewards() === null ? null : array_map(
                function ($item) {
                    return $item->toJson();
                },
                $this->getRewards()
            ),
            "createdAt" => $this->getCreatedAt(),
            "updatedAt" => $this->getUpdatedAt(),
            "revision" => $this->getRevision(),
        );
    }
}