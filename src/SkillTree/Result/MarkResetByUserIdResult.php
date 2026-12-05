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

namespace Gs2\SkillTree\Result;

use Gs2\Core\Model\IResult;
use Gs2\SkillTree\Model\AcquireAction;
use Gs2\SkillTree\Model\Status;

/**
 * Result of markResetByUserId: Mark all nodes as unreleased by User ID
 *
 * @see https://docs.gs2.io/api_reference/skill_tree/sdk/#markresetbyuserid
 */
class MarkResetByUserIdResult implements IResult {
    /** @var Status Status */
    private $item;
    /** @var array Acquire actions that revert this reset (restores the status as it was). Set only when the user ID is specified */
    private $revertAcquireActions;

    /** @return Status|null Status */
	public function getItem(): ?Status {
		return $this->item;
	}

    /** @param Status|null $item Status */
	public function setItem(?Status $item) {
		$this->item = $item;
	}

    /**
     * @param Status|null $item Status
     * @return MarkResetByUserIdResult
     */
	public function withItem(?Status $item): MarkResetByUserIdResult {
		$this->item = $item;
		return $this;
	}

    /** @return array|null Acquire actions that revert this reset (restores the status as it was). Set only when the user ID is specified */
	public function getRevertAcquireActions(): ?array {
		return $this->revertAcquireActions;
	}

    /** @param array|null $revertAcquireActions Acquire actions that revert this reset (restores the status as it was). Set only when the user ID is specified */
	public function setRevertAcquireActions(?array $revertAcquireActions) {
		$this->revertAcquireActions = $revertAcquireActions;
	}

    /**
     * @param array|null $revertAcquireActions Acquire actions that revert this reset (restores the status as it was). Set only when the user ID is specified
     * @return MarkResetByUserIdResult
     */
	public function withRevertAcquireActions(?array $revertAcquireActions): MarkResetByUserIdResult {
		$this->revertAcquireActions = $revertAcquireActions;
		return $this;
	}

    public static function fromJson(?array $data): ?MarkResetByUserIdResult {
        if ($data === null) {
            return null;
        }
        return (new MarkResetByUserIdResult())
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