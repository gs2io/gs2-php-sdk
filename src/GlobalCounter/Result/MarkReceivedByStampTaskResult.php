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
 * Result of markReceivedByStampTask: Execute recording a Global Counter Reward as received as a consume action
 *
 * @see https://docs.gs2.io/api_reference/global_counter/stamp_sheet/#gs2globalcountermarkreceivedbyuserid
 */
class MarkReceivedByStampTaskResult implements IResult {
    /** @var ReceivedReward Received Reward after recording the receipt */
    private $item;
    /** @var string Context recording the execution results of Consume Actions */
    private $newContextStack;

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
     * @return MarkReceivedByStampTaskResult
     */
	public function withItem(?ReceivedReward $item): MarkReceivedByStampTaskResult {
		$this->item = $item;
		return $this;
	}

    /** @return string|null Context recording the execution results of Consume Actions */
	public function getNewContextStack(): ?string {
		return $this->newContextStack;
	}

    /** @param string|null $newContextStack Context recording the execution results of Consume Actions */
	public function setNewContextStack(?string $newContextStack) {
		$this->newContextStack = $newContextStack;
	}

    /**
     * @param string|null $newContextStack Context recording the execution results of Consume Actions
     * @return MarkReceivedByStampTaskResult
     */
	public function withNewContextStack(?string $newContextStack): MarkReceivedByStampTaskResult {
		$this->newContextStack = $newContextStack;
		return $this;
	}

    public static function fromJson(?array $data): ?MarkReceivedByStampTaskResult {
        if ($data === null) {
            return null;
        }
        return (new MarkReceivedByStampTaskResult())
            ->withItem(array_key_exists('item', $data) && $data['item'] !== null ? ReceivedReward::fromJson($data['item']) : null)
            ->withNewContextStack(array_key_exists('newContextStack', $data) && $data['newContextStack'] !== null ? $data['newContextStack'] : null);
    }

    public function toJson(): array {
        return array(
            "item" => $this->getItem() !== null ? $this->getItem()->toJson() : null,
            "newContextStack" => $this->getNewContextStack(),
        );
    }
}