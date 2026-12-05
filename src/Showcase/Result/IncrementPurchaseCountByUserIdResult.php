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

namespace Gs2\Showcase\Result;

use Gs2\Core\Model\IResult;
use Gs2\Showcase\Model\VerifyAction;
use Gs2\Showcase\Model\ConsumeAction;
use Gs2\Showcase\Model\AcquireAction;
use Gs2\Showcase\Model\RandomDisplayItem;

/**
 * Result of incrementPurchaseCountByUserId: Increment the number of times a Random Displayed Item has been purchased by specifying the user ID
 *
 * @see https://docs.gs2.io/api_reference/showcase/sdk/#incrementpurchasecountbyuserid
 */
class IncrementPurchaseCountByUserIdResult implements IResult {
    /** @var RandomDisplayItem Randomly displayed items after purchase counts are added */
    private $item;
    /** @var array Acquire actions that revert this increment (subtracts the added purchase count). Set only when the user ID is specified */
    private $revertAcquireActions;

    /** @return RandomDisplayItem|null Randomly displayed items after purchase counts are added */
	public function getItem(): ?RandomDisplayItem {
		return $this->item;
	}

    /** @param RandomDisplayItem|null $item Randomly displayed items after purchase counts are added */
	public function setItem(?RandomDisplayItem $item) {
		$this->item = $item;
	}

    /**
     * @param RandomDisplayItem|null $item Randomly displayed items after purchase counts are added
     * @return IncrementPurchaseCountByUserIdResult
     */
	public function withItem(?RandomDisplayItem $item): IncrementPurchaseCountByUserIdResult {
		$this->item = $item;
		return $this;
	}

    /** @return array|null Acquire actions that revert this increment (subtracts the added purchase count). Set only when the user ID is specified */
	public function getRevertAcquireActions(): ?array {
		return $this->revertAcquireActions;
	}

    /** @param array|null $revertAcquireActions Acquire actions that revert this increment (subtracts the added purchase count). Set only when the user ID is specified */
	public function setRevertAcquireActions(?array $revertAcquireActions) {
		$this->revertAcquireActions = $revertAcquireActions;
	}

    /**
     * @param array|null $revertAcquireActions Acquire actions that revert this increment (subtracts the added purchase count). Set only when the user ID is specified
     * @return IncrementPurchaseCountByUserIdResult
     */
	public function withRevertAcquireActions(?array $revertAcquireActions): IncrementPurchaseCountByUserIdResult {
		$this->revertAcquireActions = $revertAcquireActions;
		return $this;
	}

    public static function fromJson(?array $data): ?IncrementPurchaseCountByUserIdResult {
        if ($data === null) {
            return null;
        }
        return (new IncrementPurchaseCountByUserIdResult())
            ->withItem(array_key_exists('item', $data) && $data['item'] !== null ? RandomDisplayItem::fromJson($data['item']) : null)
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