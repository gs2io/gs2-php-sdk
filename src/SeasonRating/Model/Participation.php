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
 * Participation
 *
 * @see https://docs.gs2.io/api_reference/season_rating/sdk/#participation
 */
class Participation implements IModel {
	/**
     * @var string Participation GRN
	 */
	private $participationId;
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
	private $createdAt;
	/**
     * @var int Revision
	 */
	private $revision;
    /** @return string|null Participation GRN */
	public function getParticipationId(): ?string {
		return $this->participationId;
	}
    /** @param string|null $participationId Participation GRN */
	public function setParticipationId(?string $participationId) {
		$this->participationId = $participationId;
	}
    /**
     * @param string|null $participationId Participation GRN
     * @return Participation
     */
	public function withParticipationId(?string $participationId): Participation {
		$this->participationId = $participationId;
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
     * @return Participation
     */
	public function withSeasonName(?string $seasonName): Participation {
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
     * @return Participation
     */
	public function withUserId(?string $userId): Participation {
		$this->userId = $userId;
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
     * @return Participation
     */
	public function withCreatedAt(?int $createdAt): Participation {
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
     * @return Participation
     */
	public function withRevision(?int $revision): Participation {
		$this->revision = $revision;
		return $this;
	}

    public static function fromJson(?array $data): ?Participation {
        if ($data === null) {
            return null;
        }
        return (new Participation())
            ->withParticipationId(array_key_exists('participationId', $data) && $data['participationId'] !== null ? $data['participationId'] : null)
            ->withSeasonName(array_key_exists('seasonName', $data) && $data['seasonName'] !== null ? $data['seasonName'] : null)
            ->withUserId(array_key_exists('userId', $data) && $data['userId'] !== null ? $data['userId'] : null)
            ->withCreatedAt(array_key_exists('createdAt', $data) && $data['createdAt'] !== null ? $data['createdAt'] : null)
            ->withRevision(array_key_exists('revision', $data) && $data['revision'] !== null ? $data['revision'] : null);
    }

    public function toJson(): array {
        return array(
            "participationId" => $this->getParticipationId(),
            "seasonName" => $this->getSeasonName(),
            "userId" => $this->getUserId(),
            "createdAt" => $this->getCreatedAt(),
            "revision" => $this->getRevision(),
        );
    }
}