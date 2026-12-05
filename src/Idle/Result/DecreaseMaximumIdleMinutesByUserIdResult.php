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

namespace Gs2\Idle\Result;

use Gs2\Core\Model\IResult;
use Gs2\Idle\Model\Status;
use Gs2\Idle\Model\AcquireAction;

/**
 * Result of decreaseMaximumIdleMinutesByUserId: Decrease the maximum idle time by User ID
 *
 * @see https://docs.gs2.io/api_reference/idle/sdk/#decreasemaximumidleminutesbyuserid
 */
class DecreaseMaximumIdleMinutesByUserIdResult implements IResult {
    /** @var Status Status updated */
    private $item;
    /** @var array Acquire actions that revert this decrease (increases the maximum idle minutes by the same value). Set only when the user ID is specified */
    private $revertAcquireActions;

    /** @return Status|null Status updated */
	public function getItem(): ?Status {
		return $this->item;
	}

    /** @param Status|null $item Status updated */
	public function setItem(?Status $item) {
		$this->item = $item;
	}

    /**
     * @param Status|null $item Status updated
     * @return DecreaseMaximumIdleMinutesByUserIdResult
     */
	public function withItem(?Status $item): DecreaseMaximumIdleMinutesByUserIdResult {
		$this->item = $item;
		return $this;
	}

    /** @return array|null Acquire actions that revert this decrease (increases the maximum idle minutes by the same value). Set only when the user ID is specified */
	public function getRevertAcquireActions(): ?array {
		return $this->revertAcquireActions;
	}

    /** @param array|null $revertAcquireActions Acquire actions that revert this decrease (increases the maximum idle minutes by the same value). Set only when the user ID is specified */
	public function setRevertAcquireActions(?array $revertAcquireActions) {
		$this->revertAcquireActions = $revertAcquireActions;
	}

    /**
     * @param array|null $revertAcquireActions Acquire actions that revert this decrease (increases the maximum idle minutes by the same value). Set only when the user ID is specified
     * @return DecreaseMaximumIdleMinutesByUserIdResult
     */
	public function withRevertAcquireActions(?array $revertAcquireActions): DecreaseMaximumIdleMinutesByUserIdResult {
		$this->revertAcquireActions = $revertAcquireActions;
		return $this;
	}

    public static function fromJson(?array $data): ?DecreaseMaximumIdleMinutesByUserIdResult {
        if ($data === null) {
            return null;
        }
        return (new DecreaseMaximumIdleMinutesByUserIdResult())
            ->withItem(array_key_exists('item', $data) && $data['item'] !== null ? Status::fromJson($data['item']) : null)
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