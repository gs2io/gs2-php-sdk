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

namespace Gs2\Ranking2\Model;

use Gs2\Core\Model\IModel;


/**
 * Ranking Reset
 *
 * @see https://docs.gs2.io/api_reference/ranking2/sdk/#rankingreset
 */
class RankingReset implements IModel {
	/**
     * @var string Type of ranking
	 */
	private $rankingType;
	/**
     * @var string Ranking Model name
	 */
	private $rankingName;
	/**
     * @var int Season
	 */
	private $season;
	/**
     * @var int Date and time of the switch
	 */
	private $resetAt;
    /** @return string|null Type of ranking */
	public function getRankingType(): ?string {
		return $this->rankingType;
	}
    /** @param string|null $rankingType Type of ranking */
	public function setRankingType(?string $rankingType) {
		$this->rankingType = $rankingType;
	}
    /**
     * @param string|null $rankingType Type of ranking
     * @return RankingReset
     */
	public function withRankingType(?string $rankingType): RankingReset {
		$this->rankingType = $rankingType;
		return $this;
	}
    /** @return string|null Ranking Model name */
	public function getRankingName(): ?string {
		return $this->rankingName;
	}
    /** @param string|null $rankingName Ranking Model name */
	public function setRankingName(?string $rankingName) {
		$this->rankingName = $rankingName;
	}
    /**
     * @param string|null $rankingName Ranking Model name
     * @return RankingReset
     */
	public function withRankingName(?string $rankingName): RankingReset {
		$this->rankingName = $rankingName;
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
     * @return RankingReset
     */
	public function withSeason(?int $season): RankingReset {
		$this->season = $season;
		return $this;
	}
    /** @return int|null Date and time of the switch */
	public function getResetAt(): ?int {
		return $this->resetAt;
	}
    /** @param int|null $resetAt Date and time of the switch */
	public function setResetAt(?int $resetAt) {
		$this->resetAt = $resetAt;
	}
    /**
     * @param int|null $resetAt Date and time of the switch
     * @return RankingReset
     */
	public function withResetAt(?int $resetAt): RankingReset {
		$this->resetAt = $resetAt;
		return $this;
	}

    public static function fromJson(?array $data): ?RankingReset {
        if ($data === null) {
            return null;
        }
        return (new RankingReset())
            ->withRankingType(array_key_exists('rankingType', $data) && $data['rankingType'] !== null ? $data['rankingType'] : null)
            ->withRankingName(array_key_exists('rankingName', $data) && $data['rankingName'] !== null ? $data['rankingName'] : null)
            ->withSeason(array_key_exists('season', $data) && $data['season'] !== null ? $data['season'] : null)
            ->withResetAt(array_key_exists('resetAt', $data) && $data['resetAt'] !== null ? $data['resetAt'] : null);
    }

    public function toJson(): array {
        return array(
            "rankingType" => $this->getRankingType(),
            "rankingName" => $this->getRankingName(),
            "season" => $this->getSeason(),
            "resetAt" => $this->getResetAt(),
        );
    }
}