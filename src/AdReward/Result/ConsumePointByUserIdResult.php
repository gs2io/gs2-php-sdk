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

namespace Gs2\AdReward\Result;

use Gs2\Core\Model\IResult;
use Gs2\AdReward\Model\Point;
use Gs2\AdReward\Model\AcquireAction;

/**
 * Result of consumePointByUserId: Consume Point by User ID
 *
 * @see https://docs.gs2.io/api_reference/ad_reward/sdk/#consumepointbyuserid
 */
class ConsumePointByUserIdResult implements IResult {
    /** @var Point Point */
    private $item;
    /** @var array Acquire actions that revert this consumption. Returns the points actually consumed after scripts are applied. Set only when the user ID is specified */
    private $revertAcquireActions;

    /** @return Point|null Point */
	public function getItem(): ?Point {
		return $this->item;
	}

    /** @param Point|null $item Point */
	public function setItem(?Point $item) {
		$this->item = $item;
	}

    /**
     * @param Point|null $item Point
     * @return ConsumePointByUserIdResult
     */
	public function withItem(?Point $item): ConsumePointByUserIdResult {
		$this->item = $item;
		return $this;
	}

    /** @return array|null Acquire actions that revert this consumption. Returns the points actually consumed after scripts are applied. Set only when the user ID is specified */
	public function getRevertAcquireActions(): ?array {
		return $this->revertAcquireActions;
	}

    /** @param array|null $revertAcquireActions Acquire actions that revert this consumption. Returns the points actually consumed after scripts are applied. Set only when the user ID is specified */
	public function setRevertAcquireActions(?array $revertAcquireActions) {
		$this->revertAcquireActions = $revertAcquireActions;
	}

    /**
     * @param array|null $revertAcquireActions Acquire actions that revert this consumption. Returns the points actually consumed after scripts are applied. Set only when the user ID is specified
     * @return ConsumePointByUserIdResult
     */
	public function withRevertAcquireActions(?array $revertAcquireActions): ConsumePointByUserIdResult {
		$this->revertAcquireActions = $revertAcquireActions;
		return $this;
	}

    public static function fromJson(?array $data): ?ConsumePointByUserIdResult {
        if ($data === null) {
            return null;
        }
        return (new ConsumePointByUserIdResult())
            ->withItem(array_key_exists('item', $data) && $data['item'] !== null ? Point::fromJson($data['item']) : null)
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