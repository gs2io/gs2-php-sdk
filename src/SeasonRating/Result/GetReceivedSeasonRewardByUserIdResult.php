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

namespace Gs2\SeasonRating\Result;

use Gs2\Core\Model\IResult;
use Gs2\SeasonRating\Model\ReceivedSeasonReward;

/**
 * Result of getReceivedSeasonRewardByUserId: Get a Received Season Reward by User ID
 *
 * @see https://docs.gs2.io/api_reference/season_rating/sdk/#getreceivedseasonrewardbyuserid
 */
class GetReceivedSeasonRewardByUserIdResult implements IResult {
    /** @var ReceivedSeasonReward Received Season Reward */
    private $item;

    /** @return ReceivedSeasonReward|null Received Season Reward */
	public function getItem(): ?ReceivedSeasonReward {
		return $this->item;
	}

    /** @param ReceivedSeasonReward|null $item Received Season Reward */
	public function setItem(?ReceivedSeasonReward $item) {
		$this->item = $item;
	}

    /**
     * @param ReceivedSeasonReward|null $item Received Season Reward
     * @return GetReceivedSeasonRewardByUserIdResult
     */
	public function withItem(?ReceivedSeasonReward $item): GetReceivedSeasonRewardByUserIdResult {
		$this->item = $item;
		return $this;
	}

    public static function fromJson(?array $data): ?GetReceivedSeasonRewardByUserIdResult {
        if ($data === null) {
            return null;
        }
        return (new GetReceivedSeasonRewardByUserIdResult())
            ->withItem(array_key_exists('item', $data) && $data['item'] !== null ? ReceivedSeasonReward::fromJson($data['item']) : null);
    }

    public function toJson(): array {
        return array(
            "item" => $this->getItem() !== null ? $this->getItem()->toJson() : null,
        );
    }
}