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

namespace Gs2\SeasonRating\Model;

use Gs2\Core\Model\IModel;


/**
 * Received Season Reward
 *
 * @see https://docs.gs2.io/api_reference/season_rating/sdk/#receivedseasonreward
 */
class ReceivedSeasonReward implements IModel {
	/**
     * @var string Received Season Reward GRN
	 */
	private $receivedSeasonRewardId;
	/**
     * @var string Season Name
	 */
	private $seasonName;
	/**
     * @var string User ID
	 */
	private $userId;
	/**
     * @var int Creation Timestamp
	 */
	private $receivedAt;
	/**
     * @var int Revision
	 */
	private $revision;
    /** @return string|null Received Season Reward GRN */
	public function getReceivedSeasonRewardId(): ?string {
		return $this->receivedSeasonRewardId;
	}
    /** @param string|null $receivedSeasonRewardId Received Season Reward GRN */
	public function setReceivedSeasonRewardId(?string $receivedSeasonRewardId) {
		$this->receivedSeasonRewardId = $receivedSeasonRewardId;
	}
    /**
     * @param string|null $receivedSeasonRewardId Received Season Reward GRN
     * @return ReceivedSeasonReward
     */
	public function withReceivedSeasonRewardId(?string $receivedSeasonRewardId): ReceivedSeasonReward {
		$this->receivedSeasonRewardId = $receivedSeasonRewardId;
		return $this;
	}
    /** @return string|null Season Name */
	public function getSeasonName(): ?string {
		return $this->seasonName;
	}
    /** @param string|null $seasonName Season Name */
	public function setSeasonName(?string $seasonName) {
		$this->seasonName = $seasonName;
	}
    /**
     * @param string|null $seasonName Season Name
     * @return ReceivedSeasonReward
     */
	public function withSeasonName(?string $seasonName): ReceivedSeasonReward {
		$this->seasonName = $seasonName;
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
     * @return ReceivedSeasonReward
     */
	public function withUserId(?string $userId): ReceivedSeasonReward {
		$this->userId = $userId;
		return $this;
	}
    /** @return int|null Creation Timestamp */
	public function getReceivedAt(): ?int {
		return $this->receivedAt;
	}
    /** @param int|null $receivedAt Creation Timestamp */
	public function setReceivedAt(?int $receivedAt) {
		$this->receivedAt = $receivedAt;
	}
    /**
     * @param int|null $receivedAt Creation Timestamp
     * @return ReceivedSeasonReward
     */
	public function withReceivedAt(?int $receivedAt): ReceivedSeasonReward {
		$this->receivedAt = $receivedAt;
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
     * @return ReceivedSeasonReward
     */
	public function withRevision(?int $revision): ReceivedSeasonReward {
		$this->revision = $revision;
		return $this;
	}

    public static function fromJson(?array $data): ?ReceivedSeasonReward {
        if ($data === null) {
            return null;
        }
        return (new ReceivedSeasonReward())
            ->withReceivedSeasonRewardId(array_key_exists('receivedSeasonRewardId', $data) && $data['receivedSeasonRewardId'] !== null ? $data['receivedSeasonRewardId'] : null)
            ->withSeasonName(array_key_exists('seasonName', $data) && $data['seasonName'] !== null ? $data['seasonName'] : null)
            ->withUserId(array_key_exists('userId', $data) && $data['userId'] !== null ? $data['userId'] : null)
            ->withReceivedAt(array_key_exists('receivedAt', $data) && $data['receivedAt'] !== null ? $data['receivedAt'] : null)
            ->withRevision(array_key_exists('revision', $data) && $data['revision'] !== null ? $data['revision'] : null);
    }

    public function toJson(): array {
        return array(
            "receivedSeasonRewardId" => $this->getReceivedSeasonRewardId(),
            "seasonName" => $this->getSeasonName(),
            "userId" => $this->getUserId(),
            "receivedAt" => $this->getReceivedAt(),
            "revision" => $this->getRevision(),
        );
    }
}