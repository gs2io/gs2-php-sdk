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
use Gs2\Inventory\Model\ItemSet;
use Gs2\Inventory\Model\ItemModel;
use Gs2\Inventory\Model\Inventory;
use Gs2\Inventory\Model\AcquireAction;

/**
 * Result of consumeItemSetByUserId: Consume Item Sets by specifying the user ID
 *
 * @see https://docs.gs2.io/api_reference/inventory/sdk/#consumeitemsetbyuserid
 */
class ConsumeItemSetByUserIdResult implements IResult {
    /** @var array List of Item Sets per post-consumption */
    private $items;
    /** @var ItemModel Item Model */
    private $itemModel;
    /** @var Inventory Inventory */
    private $inventory;
    /** @var array Acquire actions that revert this consumption. Returns the quantity actually consumed after scripts and buffs are applied, grouped by the expiration date of the consumed item sets. Set only when the user ID is specified */
    private $revertAcquireActions;

    /** @return array|null List of Item Sets per post-consumption */
	public function getItems(): ?array {
		return $this->items;
	}

    /** @param array|null $items List of Item Sets per post-consumption */
	public function setItems(?array $items) {
		$this->items = $items;
	}

    /**
     * @param array|null $items List of Item Sets per post-consumption
     * @return ConsumeItemSetByUserIdResult
     */
	public function withItems(?array $items): ConsumeItemSetByUserIdResult {
		$this->items = $items;
		return $this;
	}

    /** @return ItemModel|null Item Model */
	public function getItemModel(): ?ItemModel {
		return $this->itemModel;
	}

    /** @param ItemModel|null $itemModel Item Model */
	public function setItemModel(?ItemModel $itemModel) {
		$this->itemModel = $itemModel;
	}

    /**
     * @param ItemModel|null $itemModel Item Model
     * @return ConsumeItemSetByUserIdResult
     */
	public function withItemModel(?ItemModel $itemModel): ConsumeItemSetByUserIdResult {
		$this->itemModel = $itemModel;
		return $this;
	}

    /** @return Inventory|null Inventory */
	public function getInventory(): ?Inventory {
		return $this->inventory;
	}

    /** @param Inventory|null $inventory Inventory */
	public function setInventory(?Inventory $inventory) {
		$this->inventory = $inventory;
	}

    /**
     * @param Inventory|null $inventory Inventory
     * @return ConsumeItemSetByUserIdResult
     */
	public function withInventory(?Inventory $inventory): ConsumeItemSetByUserIdResult {
		$this->inventory = $inventory;
		return $this;
	}

    /** @return array|null Acquire actions that revert this consumption. Returns the quantity actually consumed after scripts and buffs are applied, grouped by the expiration date of the consumed item sets. Set only when the user ID is specified */
	public function getRevertAcquireActions(): ?array {
		return $this->revertAcquireActions;
	}

    /** @param array|null $revertAcquireActions Acquire actions that revert this consumption. Returns the quantity actually consumed after scripts and buffs are applied, grouped by the expiration date of the consumed item sets. Set only when the user ID is specified */
	public function setRevertAcquireActions(?array $revertAcquireActions) {
		$this->revertAcquireActions = $revertAcquireActions;
	}

    /**
     * @param array|null $revertAcquireActions Acquire actions that revert this consumption. Returns the quantity actually consumed after scripts and buffs are applied, grouped by the expiration date of the consumed item sets. Set only when the user ID is specified
     * @return ConsumeItemSetByUserIdResult
     */
	public function withRevertAcquireActions(?array $revertAcquireActions): ConsumeItemSetByUserIdResult {
		$this->revertAcquireActions = $revertAcquireActions;
		return $this;
	}

    public static function fromJson(?array $data): ?ConsumeItemSetByUserIdResult {
        if ($data === null) {
            return null;
        }
        return (new ConsumeItemSetByUserIdResult())
            ->withItems(!array_key_exists('items', $data) || $data['items'] === null ? null : array_map(
                function ($item) {
                    return ItemSet::fromJson($item);
                },
                $data['items']
            ))
            ->withItemModel(array_key_exists('itemModel', $data) && $data['itemModel'] !== null ? ItemModel::fromJson($data['itemModel']) : null)
            ->withInventory(array_key_exists('inventory', $data) && $data['inventory'] !== null ? Inventory::fromJson($data['inventory']) : null)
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
            "itemModel" => $this->getItemModel() !== null ? $this->getItemModel()->toJson() : null,
            "inventory" => $this->getInventory() !== null ? $this->getInventory()->toJson() : null,
            "revertAcquireActions" => $this->getRevertAcquireActions() === null ? null : array_map(
                function ($item) {
                    return $item->toJson();
                },
                $this->getRevertAcquireActions()
            ),
        );
    }
}