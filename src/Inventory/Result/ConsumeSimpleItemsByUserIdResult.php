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
use Gs2\Inventory\Model\SimpleItem;
use Gs2\Inventory\Model\AcquireAction;

/**
 * Result of consumeSimpleItemsByUserId: Consume Simple Items by User ID
 *
 * @see https://docs.gs2.io/api_reference/inventory/sdk/#consumesimpleitemsbyuserid
 */
class ConsumeSimpleItemsByUserIdResult implements IResult {
    /** @var array List of Simple Items per post-consumption */
    private $items;
    /** @var array Acquire actions that revert this consumption. Returns the quantities actually consumed after scripts and buffs are applied. Set only when the user ID is specified */
    private $revertAcquireActions;

    /** @return array|null List of Simple Items per post-consumption */
	public function getItems(): ?array {
		return $this->items;
	}

    /** @param array|null $items List of Simple Items per post-consumption */
	public function setItems(?array $items) {
		$this->items = $items;
	}

    /**
     * @param array|null $items List of Simple Items per post-consumption
     * @return ConsumeSimpleItemsByUserIdResult
     */
	public function withItems(?array $items): ConsumeSimpleItemsByUserIdResult {
		$this->items = $items;
		return $this;
	}

    /** @return array|null Acquire actions that revert this consumption. Returns the quantities actually consumed after scripts and buffs are applied. Set only when the user ID is specified */
	public function getRevertAcquireActions(): ?array {
		return $this->revertAcquireActions;
	}

    /** @param array|null $revertAcquireActions Acquire actions that revert this consumption. Returns the quantities actually consumed after scripts and buffs are applied. Set only when the user ID is specified */
	public function setRevertAcquireActions(?array $revertAcquireActions) {
		$this->revertAcquireActions = $revertAcquireActions;
	}

    /**
     * @param array|null $revertAcquireActions Acquire actions that revert this consumption. Returns the quantities actually consumed after scripts and buffs are applied. Set only when the user ID is specified
     * @return ConsumeSimpleItemsByUserIdResult
     */
	public function withRevertAcquireActions(?array $revertAcquireActions): ConsumeSimpleItemsByUserIdResult {
		$this->revertAcquireActions = $revertAcquireActions;
		return $this;
	}

    public static function fromJson(?array $data): ?ConsumeSimpleItemsByUserIdResult {
        if ($data === null) {
            return null;
        }
        return (new ConsumeSimpleItemsByUserIdResult())
            ->withItems(!array_key_exists('items', $data) || $data['items'] === null ? null : array_map(
                function ($item) {
                    return SimpleItem::fromJson($item);
                },
                $data['items']
            ))
            ->withRevertAcquireActions(!array_key_exists('revertAcquireActions', $data) || $data['revertAcquireActions'] === null ? null : array_map(
                function ($item) {
                    return AcquireAction::fromJson($item);
                },
                $data['revertAcquireActions']
            ));
    }

    public function toJson(): array {
        return array(
            "items" => $this->getItems() === null ? null : array_map(
                function ($item) {
                    return $item->toJson();
                },
                $this->getItems()
            ),
            "revertAcquireActions" => $this->getRevertAcquireActions() === null ? null : array_map(
                function ($item) {
                    return $item->toJson();
                },
                $this->getRevertAcquireActions()
            ),
        );
    }
}