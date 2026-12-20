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

namespace Gs2\GlobalCounter\Result;

use Gs2\Core\Model\IResult;
use Gs2\GlobalCounter\Model\ReceivedReward;

/**
 * Result of markReceivedByUserId: Record a Global Counter Reward as received by User ID
 *
 * @see https://docs.gs2.io/api_reference/global_counter/sdk/#markreceivedbyuserid
 */
class MarkReceivedByUserIdResult implements IResult {
    /** @var ReceivedReward Received Reward after recording the receipt */
    private $item;

    /** @return ReceivedReward|null Received Reward after recording the receipt */
	public function getItem(): ?ReceivedReward {
		return $this->item;
	}

    /** @param ReceivedReward|null $item Received Reward after recording the receipt */
	public function setItem(?ReceivedReward $item) {
		$this->item = $item;
	}

    /**
     * @param ReceivedReward|null $item Received Reward after recording the receipt
     * @return MarkReceivedByUserIdResult
     */
	public function withItem(?ReceivedReward $item): MarkReceivedByUserIdResult {
		$this->item = $item;
		return $this;
	}

    public static function fromJson(?array $data): ?MarkReceivedByUserIdResult {
        if ($data === null) {
            return null;
        }
        return (new MarkReceivedByUserIdResult())
            ->withItem(array_key_exists('item', $data) && $data['item'] !== null ? ReceivedReward::fromJson($data['item']) : null);
    }

    public function toJson(): array {
        return array(
            "item" => $this->getItem() !== null ? $this->getItem()->toJson() : null,
        );
    }
}