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
use Gs2\GlobalCounter\Model\AcquireAction;
use Gs2\GlobalCounter\Model\CounterReward;

/**
 * Request for createCounterModelMaster: Create Global Counter Model Master
 *
 * @see https://docs.gs2.io/api_reference/global_counter/sdk/#createcountermodelmaster
 */
class CreateCounterModelMasterRequest extends Gs2BasicRequest {
    /** @var string Namespace name */
    private $namespaceName;
    /** @var string Global Counter Model name */
    private $name;
    /** @var string Description */
    private $description;
    /** @var string Metadata */
    private $metadata;
    /** @var int Per-user Limit */
    private $perUserLimit;
    /** @var string Counting Period Event GRN */
    private $scheduleEventId;
    /** @var int Minimum Number of Shards */
    private $minimumShardCount;
    /** @var array Rewards */
    private $rewards;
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
     * @return CreateCounterModelMasterRequest
     */
	public function withNamespaceName(?string $namespaceName): CreateCounterModelMasterRequest {
		$this->namespaceName = $namespaceName;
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
     * @return CreateCounterModelMasterRequest
     */
	public function withName(?string $name): CreateCounterModelMasterRequest {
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
     * @return CreateCounterModelMasterRequest
     */
	public function withDescription(?string $description): CreateCounterModelMasterRequest {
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
     * @return CreateCounterModelMasterRequest
     */
	public function withMetadata(?string $metadata): CreateCounterModelMasterRequest {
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
     * @return CreateCounterModelMasterRequest
     */
	public function withPerUserLimit(?int $perUserLimit): CreateCounterModelMasterRequest {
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
     * @return CreateCounterModelMasterRequest
     */
	public function withScheduleEventId(?string $scheduleEventId): CreateCounterModelMasterRequest {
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
     * @return CreateCounterModelMasterRequest
     */
	public function withMinimumShardCount(?int $minimumShardCount): CreateCounterModelMasterRequest {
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
     * @return CreateCounterModelMasterRequest
     */
	public function withRewards(?array $rewards): CreateCounterModelMasterRequest {
		$this->rewards = $rewards;
		return $this;
	}

    public static function fromJson(?array $data): ?CreateCounterModelMasterRequest {
        if ($data === null) {
            return null;
        }
        return (new CreateCounterModelMasterRequest())
            ->withNamespaceName(array_key_exists('namespaceName', $data) && $data['namespaceName'] !== null ? $data['namespaceName'] : null)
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
            ));
    }

    public function toJson(): array {
        return array(
            "namespaceName" => $this->getNamespaceName(),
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
        );
    }
}