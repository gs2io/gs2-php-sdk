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

namespace Gs2\Ranking2\Result;

use Gs2\Core\Model\IResult;
use Gs2\Ranking2\Model\RankingReset;

/**
 * Result of resetRanking: Reset Ranking
 *
 * @see https://docs.gs2.io/api_reference/ranking2/sdk/#resetranking
 */
class ResetRankingResult implements IResult {
    /** @var RankingReset Scheduled Ranking Reset */
    private $item;

    /** @return RankingReset|null Scheduled Ranking Reset */
	public function getItem(): ?RankingReset {
		return $this->item;
	}

    /** @param RankingReset|null $item Scheduled Ranking Reset */
	public function setItem(?RankingReset $item) {
		$this->item = $item;
	}

    /**
     * @param RankingReset|null $item Scheduled Ranking Reset
     * @return ResetRankingResult
     */
	public function withItem(?RankingReset $item): ResetRankingResult {
		$this->item = $item;
		return $this;
	}

    public static function fromJson(?array $data): ?ResetRankingResult {
        if ($data === null) {
            return null;
        }
        return (new ResetRankingResult())
            ->withItem(array_key_exists('item', $data) && $data['item'] !== null ? RankingReset::fromJson($data['item']) : null);
    }

    public function toJson(): array {
        return array(
            "item" => $this->getItem() !== null ? $this->getItem()->toJson() : null,
        );
    }
}