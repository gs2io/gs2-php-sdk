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
use Gs2\Ranking2\Model\GlobalRankingReceivedReward;

/**
 * Result of deleteGlobalRankingReceivedRewardByStampSheet: Delete global ranking reward receipt history as an acquire action
 *
 * @see https://docs.gs2.io/api_reference/ranking2/stamp_sheet/#gs2ranking2deleteglobalrankingreceivedrewardbyuserid
 */
class DeleteGlobalRankingReceivedRewardByStampSheetResult implements IResult {
    /** @var GlobalRankingReceivedReward Deleted Global Ranking Reward Received History */
    private $item;

    /** @return GlobalRankingReceivedReward|null Deleted Global Ranking Reward Received History */
	public function getItem(): ?GlobalRankingReceivedReward {
		return $this->item;
	}

    /** @param GlobalRankingReceivedReward|null $item Deleted Global Ranking Reward Received History */
	public function setItem(?GlobalRankingReceivedReward $item) {
		$this->item = $item;
	}

    /**
     * @param GlobalRankingReceivedReward|null $item Deleted Global Ranking Reward Received History
     * @return DeleteGlobalRankingReceivedRewardByStampSheetResult
     */
	public function withItem(?GlobalRankingReceivedReward $item): DeleteGlobalRankingReceivedRewardByStampSheetResult {
		$this->item = $item;
		return $this;
	}

    public static function fromJson(?array $data): ?DeleteGlobalRankingReceivedRewardByStampSheetResult {
        if ($data === null) {
            return null;
        }
        return (new DeleteGlobalRankingReceivedRewardByStampSheetResult())
            ->withItem(array_key_exists('item', $data) && $data['item'] !== null ? GlobalRankingReceivedReward::fromJson($data['item']) : null);
    }

    public function toJson(): array {
        return array(
            "item" => $this->getItem() !== null ? $this->getItem()->toJson() : null,
        );
    }
}