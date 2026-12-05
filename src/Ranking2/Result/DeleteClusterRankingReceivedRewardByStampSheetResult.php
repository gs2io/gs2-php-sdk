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
use Gs2\Ranking2\Model\ClusterRankingReceivedReward;

/**
 * Result of deleteClusterRankingReceivedRewardByStampSheet: Delete cluster ranking reward receipt history as an acquire action
 *
 * @see https://docs.gs2.io/api_reference/ranking2/stamp_sheet/#gs2ranking2deleteclusterrankingreceivedrewardbyuserid
 */
class DeleteClusterRankingReceivedRewardByStampSheetResult implements IResult {
    /** @var ClusterRankingReceivedReward Deleted Cluster Ranking Reward Received History */
    private $item;

    /** @return ClusterRankingReceivedReward|null Deleted Cluster Ranking Reward Received History */
	public function getItem(): ?ClusterRankingReceivedReward {
		return $this->item;
	}

    /** @param ClusterRankingReceivedReward|null $item Deleted Cluster Ranking Reward Received History */
	public function setItem(?ClusterRankingReceivedReward $item) {
		$this->item = $item;
	}

    /**
     * @param ClusterRankingReceivedReward|null $item Deleted Cluster Ranking Reward Received History
     * @return DeleteClusterRankingReceivedRewardByStampSheetResult
     */
	public function withItem(?ClusterRankingReceivedReward $item): DeleteClusterRankingReceivedRewardByStampSheetResult {
		$this->item = $item;
		return $this;
	}

    public static function fromJson(?array $data): ?DeleteClusterRankingReceivedRewardByStampSheetResult {
        if ($data === null) {
            return null;
        }
        return (new DeleteClusterRankingReceivedRewardByStampSheetResult())
            ->withItem(array_key_exists('item', $data) && $data['item'] !== null ? ClusterRankingReceivedReward::fromJson($data['item']) : null);
    }

    public function toJson(): array {
        return array(
            "item" => $this->getItem() !== null ? $this->getItem()->toJson() : null,
        );
    }
}