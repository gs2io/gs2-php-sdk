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

namespace Gs2\Mission\Result;

use Gs2\Core\Model\IResult;
use Gs2\Mission\Model\ScopedValue;
use Gs2\Mission\Model\Counter;
use Gs2\Mission\Model\AcquireAction;

/**
 * Result of resetCounterByUserId: Reset counter by User ID
 *
 * @see https://docs.gs2.io/api_reference/mission/sdk/#resetcounterbyuserid
 */
class ResetCounterByUserIdResult implements IResult {
    /** @var Counter Counter deleted */
    private $item;
    /** @var array Acquire actions that revert this reset (sets every scope of the counter back to its value before the reset; additions made after the reset are overwritten). Set only when the user ID is specified */
    private $revertAcquireActions;

    /** @return Counter|null Counter deleted */
	public function getItem(): ?Counter {
		return $this->item;
	}

    /** @param Counter|null $item Counter deleted */
	public function setItem(?Counter $item) {
		$this->item = $item;
	}

    /**
     * @param Counter|null $item Counter deleted
     * @return ResetCounterByUserIdResult
     */
	public function withItem(?Counter $item): ResetCounterByUserIdResult {
		$this->item = $item;
		return $this;
	}

    /** @return array|null Acquire actions that revert this reset (sets every scope of the counter back to its value before the reset; additions made after the reset are overwritten). Set only when the user ID is specified */
	public function getRevertAcquireActions(): ?array {
		return $this->revertAcquireActions;
	}

    /** @param array|null $revertAcquireActions Acquire actions that revert this reset (sets every scope of the counter back to its value before the reset; additions made after the reset are overwritten). Set only when the user ID is specified */
	public function setRevertAcquireActions(?array $revertAcquireActions) {
		$this->revertAcquireActions = $revertAcquireActions;
	}

    /**
     * @param array|null $revertAcquireActions Acquire actions that revert this reset (sets every scope of the counter back to its value before the reset; additions made after the reset are overwritten). Set only when the user ID is specified
     * @return ResetCounterByUserIdResult
     */
	public function withRevertAcquireActions(?array $revertAcquireActions): ResetCounterByUserIdResult {
		$this->revertAcquireActions = $revertAcquireActions;
		return $this;
	}

    public static function fromJson(?array $data): ?ResetCounterByUserIdResult {
        if ($data === null) {
            return null;
        }
        return (new ResetCounterByUserIdResult())
            ->withItem(array_key_exists('item', $data) && $data['item'] !== null ? Counter::fromJson($data['item']) : null)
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