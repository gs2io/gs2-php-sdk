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
use Gs2\Ranking2\Model\AcquireAction;

/**
 * Result of createGlobalRankingReceivedRewardByUserId: Record global ranking reward receipt history specifying User ID
 *
 * @see https://docs.gs2.io/api_reference/ranking2/sdk/#createglobalrankingreceivedrewardbyuserid
 */
class CreateGlobalRankingReceivedRewardByUserIdResult implements IResult {
    /** @var GlobalRankingReceivedReward Global Ranking Reward Received History */
    private $item;
    /** @var array Acquire actions that revert this record (deletes the receipt history, so that the reward can be received again). Set only when the user ID is specified */
    private $revertAcquireActions;

    /** @return GlobalRankingReceivedReward|null Global Ranking Reward Received History */
	public function getItem(): ?GlobalRankingReceivedReward {
		return $this->item;
	}

    /** @param GlobalRankingReceivedReward|null $item Global Ranking Reward Received History */
	public function setItem(?GlobalRankingReceivedReward $item) {
		$this->item = $item;
	}

    /**
     * @param GlobalRankingReceivedReward|null $item Global Ranking Reward Received History
     * @return CreateGlobalRankingReceivedRewardByUserIdResult
     */
	public function withItem(?GlobalRankingReceivedReward $item): CreateGlobalRankingReceivedRewardByUserIdResult {
		$this->item = $item;
		return $this;
	}

    /** @return array|null Acquire actions that revert this record (deletes the receipt history, so that the reward can be received again). Set only when the user ID is specified */
	public function getRevertAcquireActions(): ?array {
		return $this->revertAcquireActions;
	}

    /** @param array|null $revertAcquireActions Acquire actions that revert this record (deletes the receipt history, so that the reward can be received again). Set only when the user ID is specified */
	public function setRevertAcquireActions(?array $revertAcquireActions) {
		$this->revertAcquireActions = $revertAcquireActions;
	}

    /**
     * @param array|null $revertAcquireActions Acquire actions that revert this record (deletes the receipt history, so that the reward can be received again). Set only when the user ID is specified
     * @return CreateGlobalRankingReceivedRewardByUserIdResult
     */
	public function withRevertAcquireActions(?array $revertAcquireActions): CreateGlobalRankingReceivedRewardByUserIdResult {
		$this->revertAcquireActions = $revertAcquireActions;
		return $this;
	}

    public static function fromJson(?array $data): ?CreateGlobalRankingReceivedRewardByUserIdResult {
        if ($data === null) {
            return null;
        }
        return (new CreateGlobalRankingReceivedRewardByUserIdResult())
            ->withItem(array_key_exists('item', $data) && $data['item'] !== null ? GlobalRankingReceivedReward::fromJson($data['item']) : null)
            ->withRevertAcquireActions(!array_key_exists('revertAcquireActions', $data) || $data['revertAcquireActions'] === null ? null : array_map(
                function ($item) {
                    return AcquireAction::fromJson($item);
                },
                $data['revertAcquireActions']
            ));
    }

    public function toJson(): array {
        return array(
            "item" => $this->getItem() !== null ? $this->getItem()->toJson() : null,
            "revertAcquireActions" => $this->getRevertAcquireActions() === null ? null : array_map(
                function ($item) {
                    return $item->toJson();
                },
                $this->getRevertAcquireActions()
            ),
        );
    }
}