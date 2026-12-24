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

namespace Gs2\Ranking2\Request;

use Gs2\Core\Control\Gs2BasicRequest;

/**
 * Request for resetRanking: Reset Ranking
 *
 * @see https://docs.gs2.io/api_reference/ranking2/sdk/#resetranking
 */
class ResetRankingRequest extends Gs2BasicRequest {
    /** @var string Namespace name */
    private $namespaceName;
    /** @var string Type of ranking */
    private $rankingType;
    /** @var string Ranking Model name */
    private $rankingName;
    /** @var int Season */
    private $season;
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
     * @return ResetRankingRequest
     */
	public function withNamespaceName(?string $namespaceName): ResetRankingRequest {
		$this->namespaceName = $namespaceName;
		return $this;
	}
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
     * @return ResetRankingRequest
     */
	public function withRankingType(?string $rankingType): ResetRankingRequest {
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
     * @return ResetRankingRequest
     */
	public function withRankingName(?string $rankingName): ResetRankingRequest {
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
     * @return ResetRankingRequest
     */
	public function withSeason(?int $season): ResetRankingRequest {
		$this->season = $season;
		return $this;
	}

    public static function fromJson(?array $data): ?ResetRankingRequest {
        if ($data === null) {
            return null;
        }
        return (new ResetRankingRequest())
            ->withNamespaceName(array_key_exists('namespaceName', $data) && $data['namespaceName'] !== null ? $data['namespaceName'] : null)
            ->withRankingType(array_key_exists('rankingType', $data) && $data['rankingType'] !== null ? $data['rankingType'] : null)
            ->withRankingName(array_key_exists('rankingName', $data) && $data['rankingName'] !== null ? $data['rankingName'] : null)
            ->withSeason(array_key_exists('season', $data) && $data['season'] !== null ? $data['season'] : null);
    }

    public function toJson(): array {
        return array(
            "namespaceName" => $this->getNamespaceName(),
            "rankingType" => $this->getRankingType(),
            "rankingName" => $this->getRankingName(),
            "season" => $this->getSeason(),
        );
    }
}