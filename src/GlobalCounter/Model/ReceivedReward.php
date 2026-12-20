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
 * Received Reward
 *
 * @see https://docs.gs2.io/api_reference/global_counter/sdk/#receivedreward
 */
class ReceivedReward implements IModel {
	/**
     * @var string Received Reward GRN
	 */
	private $receivedRewardId;
	/**
     * @var string Global Counter Model Name
	 */
	private $counterName;
	/**
     * @var string User ID
	 */
	private $userId;
	/**
     * @var string Target ID
	 */
	private $targetId;
	/**
     * @var int Season
	 */
	private $season;
	/**
     * @var array Received Thresholds
	 */
	private $receivedThresholds;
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
    /** @return string|null Received Reward GRN */
	public function getReceivedRewardId(): ?string {
		return $this->receivedRewardId;
	}
    /** @param string|null $receivedRewardId Received Reward GRN */
	public function setReceivedRewardId(?string $receivedRewardId) {
		$this->receivedRewardId = $receivedRewardId;
	}
    /**
     * @param string|null $receivedRewardId Received Reward GRN
     * @return ReceivedReward
     */
	public function withReceivedRewardId(?string $receivedRewardId): ReceivedReward {
		$this->receivedRewardId = $receivedRewardId;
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
     * @return ReceivedReward
     */
	public function withCounterName(?string $counterName): ReceivedReward {
		$this->counterName = $counterName;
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
     * @return ReceivedReward
     */
	public function withUserId(?string $userId): ReceivedReward {
		$this->userId = $userId;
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
     * @return ReceivedReward
     */
	public function withTargetId(?string $targetId): ReceivedReward {
		$this->targetId = $targetId;
		return $this;
	}
    /** @return int|null Season */
	public function getSeason(): ?int {
		return $this->season;
	}
    /** @param int|null $season Season */
	public function setSeason(?int $season) {
		$this->season = $season;
	}
    /**
     * @param int|null $season Season
     * @return ReceivedReward
     */
	public function withSeason(?int $season): ReceivedReward {
		$this->season = $season;
		return $this;
	}
    /** @return array|null Received Thresholds */
	public function getReceivedThresholds(): ?array {
		return $this->receivedThresholds;
	}
    /** @param array|null $receivedThresholds Received Thresholds */
	public function setReceivedThresholds(?array $receivedThresholds) {
		$this->receivedThresholds = $receivedThresholds;
	}
    /**
     * @param array|null $receivedThresholds Received Thresholds
     * @return ReceivedReward
     */
	public function withReceivedThresholds(?array $receivedThresholds): ReceivedReward {
		$this->receivedThresholds = $receivedThresholds;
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
     * @return ReceivedReward
     */
	public function withCreatedAt(?int $createdAt): ReceivedReward {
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
     * @return ReceivedReward
     */
	public function withUpdatedAt(?int $updatedAt): ReceivedReward {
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
     * @return ReceivedReward
     */
	public function withRevision(?int $revision): ReceivedReward {
		$this->revision = $revision;
		return $this;
	}

    public static function fromJson(?array $data): ?ReceivedReward {
        if ($data === null) {
            return null;
        }
        return (new ReceivedReward())
            ->withReceivedRewardId(array_key_exists('receivedRewardId', $data) && $data['receivedRewardId'] !== null ? $data['receivedRewardId'] : null)
            ->withCounterName(array_key_exists('counterName', $data) && $data['counterName'] !== null ? $data['counterName'] : null)
            ->withUserId(array_key_exists('userId', $data) && $data['userId'] !== null ? $data['userId'] : null)
            ->withTargetId(array_key_exists('targetId', $data) && $data['targetId'] !== null ? $data['targetId'] : null)
            ->withSeason(array_key_exists('season', $data) && $data['season'] !== null ? $data['season'] : null)
            ->withReceivedThresholds(!array_key_exists('receivedThresholds', $data) || $data['receivedThresholds'] === null ? null : array_map(
                function ($item) {
                    return $item;
                },
                $data['receivedThresholds']
            ))
            ->withCreatedAt(array_key_exists('createdAt', $data) && $data['createdAt'] !== null ? $data['createdAt'] : null)
            ->withUpdatedAt(array_key_exists('updatedAt', $data) && $data['updatedAt'] !== null ? $data['updatedAt'] : null)
            ->withRevision(array_key_exists('revision', $data) && $data['revision'] !== null ? $data['revision'] : null);
    }

    public function toJson(): array {
        return array(
            "receivedRewardId" => $this->getReceivedRewardId(),
            "counterName" => $this->getCounterName(),
            "userId" => $this->getUserId(),
            "targetId" => $this->getTargetId(),
            "season" => $this->getSeason(),
            "receivedThresholds" => $this->getReceivedThresholds() === null ? null : array_map(
                function ($item) {
                    return $item;
                },
                $this->getReceivedThresholds()
            ),
            "createdAt" => $this->getCreatedAt(),
            "updatedAt" => $this->getUpdatedAt(),
            "revision" => $this->getRevision(),
        );
    }
}