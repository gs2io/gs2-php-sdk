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

namespace Gs2\Inventory\Result;

use Gs2\Core\Model\IResult;
use Gs2\Inventory\Model\BigItem;
use Gs2\Inventory\Model\AcquireAction;

/**
 * Result of consumeBigItem: Consume Big Items
 *
 * @see https://docs.gs2.io/api_reference/inventory/sdk/#consumebigitem
 */
class ConsumeBigItemResult implements IResult {
    /** @var BigItem Big Item per post-consumption */
    private $item;
    /** @var array Acquire actions that revert this consumption. Returns the quantity actually consumed after scripts and buffs are applied. Set only when the user ID is specified */
    private $revertAcquireActions;

    /** @return BigItem|null Big Item per post-consumption */
	public function getItem(): ?BigItem {
		return $this->item;
	}

    /** @param BigItem|null $item Big Item per post-consumption */
	public function setItem(?BigItem $item) {
		$this->item = $item;
	}

    /**
     * @param BigItem|null $item Big Item per post-consumption
     * @return ConsumeBigItemResult
     */
	public function withItem(?BigItem $item): ConsumeBigItemResult {
		$this->item = $item;
		return $this;
	}

    /** @return array|null Acquire actions that revert this consumption. Returns the quantity actually consumed after scripts and buffs are applied. Set only when the user ID is specified */
	public function getRevertAcquireActions(): ?array {
		return $this->revertAcquireActions;
	}

    /** @param array|null $revertAcquireActions Acquire actions that revert this consumption. Returns the quantity actually consumed after scripts and buffs are applied. Set only when the user ID is specified */
	public function setRevertAcquireActions(?array $revertAcquireActions) {
		$this->revertAcquireActions = $revertAcquireActions;
	}

    /**
     * @param array|null $revertAcquireActions Acquire actions that revert this consumption. Returns the quantity actually consumed after scripts and buffs are applied. Set only when the user ID is specified
     * @return ConsumeBigItemResult
     */
	public function withRevertAcquireActions(?array $revertAcquireActions): ConsumeBigItemResult {
		$this->revertAcquireActions = $revertAcquireActions;
		return $this;
	}

    public static function fromJson(?array $data): ?ConsumeBigItemResult {
        if ($data === null) {
            return null;
        }
        return (new ConsumeBigItemResult())
            ->withItem(array_key_exists('item', $data) && $data['item'] !== null ? BigItem::fromJson($data['item']) : null)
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