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
 * Contribution
 *
 * @see https://docs.gs2.io/api_reference/global_counter/sdk/#contribution
 */
class Contribution implements IModel {
	/**
     * @var string Contribution GRN
	 */
	private $contributionId;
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
     * @var int Contribution
	 */
	private $value;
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
    /** @return string|null Contribution GRN */
	public function getContributionId(): ?string {
		return $this->contributionId;
	}
    /** @param string|null $contributionId Contribution GRN */
	public function setContributionId(?string $contributionId) {
		$this->contributionId = $contributionId;
	}
    /**
     * @param string|null $contributionId Contribution GRN
     * @return Contribution
     */
	public function withContributionId(?string $contributionId): Contribution {
		$this->contributionId = $contributionId;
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
     * @return Contribution
     */
	public function withCounterName(?string $counterName): Contribution {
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
     * @return Contribution
     */
	public function withUserId(?string $userId): Contribution {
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
     * @return Contribution
     */
	public function withTargetId(?string $targetId): Contribution {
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
     * @return Contribution
     */
	public function withSeason(?int $season): Contribution {
		$this->season = $season;
		return $this;
	}
    /** @return int|null Contribution */
	public function getValue(): ?int {
		return $this->value;
	}
    /** @param int|null $value Contribution */
	public function setValue(?int $value) {
		$this->value = $value;
	}
    /**
     * @param int|null $value Contribution
     * @return Contribution
     */
	public function withValue(?int $value): Contribution {
		$this->value = $value;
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
     * @return Contribution
     */
	public function withCreatedAt(?int $createdAt): Contribution {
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
     * @return Contribution
     */
	public function withUpdatedAt(?int $updatedAt): Contribution {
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
     * @return Contribution
     */
	public function withRevision(?int $revision): Contribution {
		$this->revision = $revision;
		return $this;
	}

    public static function fromJson(?array $data): ?Contribution {
        if ($data === null) {
            return null;
        }
        return (new Contribution())
            ->withContributionId(array_key_exists('contributionId', $data) && $data['contributionId'] !== null ? $data['contributionId'] : null)
            ->withCounterName(array_key_exists('counterName', $data) && $data['counterName'] !== null ? $data['counterName'] : null)
            ->withUserId(array_key_exists('userId', $data) && $data['userId'] !== null ? $data['userId'] : null)
            ->withTargetId(array_key_exists('targetId', $data) && $data['targetId'] !== null ? $data['targetId'] : null)
            ->withSeason(array_key_exists('season', $data) && $data['season'] !== null ? $data['season'] : null)
            ->withValue(array_key_exists('value', $data) && $data['value'] !== null ? $data['value'] : null)
            ->withCreatedAt(array_key_exists('createdAt', $data) && $data['createdAt'] !== null ? $data['createdAt'] : null)
            ->withUpdatedAt(array_key_exists('updatedAt', $data) && $data['updatedAt'] !== null ? $data['updatedAt'] : null)
            ->withRevision(array_key_exists('revision', $data) && $data['revision'] !== null ? $data['revision'] : null);
    }

    public function toJson(): array {
        return array(
            "contributionId" => $this->getContributionId(),
            "counterName" => $this->getCounterName(),
            "userId" => $this->getUserId(),
            "targetId" => $this->getTargetId(),
            "season" => $this->getSeason(),
            "value" => $this->getValue(),
            "createdAt" => $this->getCreatedAt(),
            "updatedAt" => $this->getUpdatedAt(),
            "revision" => $this->getRevision(),
        );
    }
}