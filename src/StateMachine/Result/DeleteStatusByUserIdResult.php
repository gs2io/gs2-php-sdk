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

namespace Gs2\StateMachine\Result;

use Gs2\Core\Model\IResult;
use Gs2\StateMachine\Model\RandomUsed;
use Gs2\StateMachine\Model\RandomStatus;
use Gs2\StateMachine\Model\StackEntry;
use Gs2\StateMachine\Model\Variable;
use Gs2\StateMachine\Model\Status;
use Gs2\StateMachine\Model\AcquireAction;

/**
 * Result of deleteStatusByUserId: Delete state machine by User ID
 *
 * @see https://docs.gs2.io/api_reference/state_machine/sdk/#deletestatusbyuserid
 */
class DeleteStatusByUserIdResult implements IResult {
    /** @var Status Stopped state machine */
    private $item;
    /** @var array Acquire actions that revert this deletion (recreates the status as it was. When speculative execution is disabled, the random number state is not carried over and is generated anew) */
    private $revertAcquireActions;

    /** @return Status|null Stopped state machine */
	public function getItem(): ?Status {
		return $this->item;
	}

    /** @param Status|null $item Stopped state machine */
	public function setItem(?Status $item) {
		$this->item = $item;
	}

    /**
     * @param Status|null $item Stopped state machine
     * @return DeleteStatusByUserIdResult
     */
	public function withItem(?Status $item): DeleteStatusByUserIdResult {
		$this->item = $item;
		return $this;
	}

    /** @return array|null Acquire actions that revert this deletion (recreates the status as it was. When speculative execution is disabled, the random number state is not carried over and is generated anew) */
	public function getRevertAcquireActions(): ?array {
		return $this->revertAcquireActions;
	}

    /** @param array|null $revertAcquireActions Acquire actions that revert this deletion (recreates the status as it was. When speculative execution is disabled, the random number state is not carried over and is generated anew) */
	public function setRevertAcquireActions(?array $revertAcquireActions) {
		$this->revertAcquireActions = $revertAcquireActions;
	}

    /**
     * @param array|null $revertAcquireActions Acquire actions that revert this deletion (recreates the status as it was. When speculative execution is disabled, the random number state is not carried over and is generated anew)
     * @return DeleteStatusByUserIdResult
     */
	public function withRevertAcquireActions(?array $revertAcquireActions): DeleteStatusByUserIdResult {
		$this->revertAcquireActions = $revertAcquireActions;
		return $this;
	}

    public static function fromJson(?array $data): ?DeleteStatusByUserIdResult {
        if ($data === null) {
            return null;
        }
        return (new DeleteStatusByUserIdResult())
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