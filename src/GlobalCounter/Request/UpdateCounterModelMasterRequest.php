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
 * Request for updateCounterModelMaster: Update Global Counter Model Master
 *
 * @see https://docs.gs2.io/api_reference/global_counter/sdk/#updatecountermodelmaster
 */
class UpdateCounterModelMasterRequest extends Gs2BasicRequest {
    /** @var string Namespace name */
    private $namespaceName;
    /** @var string Global Counter Model name */
    private $counterName;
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
     * @return UpdateCounterModelMasterRequest
     */
	public function withNamespaceName(?string $namespaceName): UpdateCounterModelMasterRequest {
		$this->namespaceName = $namespaceName;
		return $this;
	}
    /** @return string|null Global Counter Model name */
	public function getCounterName(): ?string {
		return $this->counterName;
	}
    /** @param string|null $counterName Global Counter Model name */
	public function setCounterName(?string $counterName) {
		$this->counterName = $counterName;
	}
    /**
     * @param string|null $counterName Global Counter Model name
     * @return UpdateCounterModelMasterRequest
     */
	public function withCounterName(?string $counterName): UpdateCounterModelMasterRequest {
		$this->counterName = $counterName;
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
     * @return UpdateCounterModelMasterRequest
     */
	public function withDescription(?string $description): UpdateCounterModelMasterRequest {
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
     * @return UpdateCounterModelMasterRequest
     */
	public function withMetadata(?string $metadata): UpdateCounterModelMasterRequest {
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
     * @return UpdateCounterModelMasterRequest
     */
	public function withPerUserLimit(?int $perUserLimit): UpdateCounterModelMasterRequest {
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
     * @return UpdateCounterModelMasterRequest
     */
	public function withScheduleEventId(?string $scheduleEventId): UpdateCounterModelMasterRequest {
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
     * @return UpdateCounterModelMasterRequest
     */
	public function withMinimumShardCount(?int $minimumShardCount): UpdateCounterModelMasterRequest {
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
     * @return UpdateCounterModelMasterRequest
     */
	public function withRewards(?array $rewards): UpdateCounterModelMasterRequest {
		$this->rewards = $rewards;
		return $this;
	}

    public static function fromJson(?array $data): ?UpdateCounterModelMasterRequest {
        if ($data === null) {
            return null;
        }
        return (new UpdateCounterModelMasterRequest())
            ->withNamespaceName(array_key_exists('namespaceName', $data) && $data['namespaceName'] !== null ? $data['namespaceName'] : null)
            ->withCounterName(array_key_exists('counterName', $data) && $data['counterName'] !== null ? $data['counterName'] : null)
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
            "counterName" => $this->getCounterName(),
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