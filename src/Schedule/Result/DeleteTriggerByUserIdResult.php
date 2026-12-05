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

namespace Gs2\Schedule\Result;

use Gs2\Core\Model\IResult;
use Gs2\Schedule\Model\Trigger;
use Gs2\Schedule\Model\AcquireAction;

/**
 * Result of deleteTriggerByUserId: Delete Trigger by User ID
 *
 * @see https://docs.gs2.io/api_reference/schedule/sdk/#deletetriggerbyuserid
 */
class DeleteTriggerByUserIdResult implements IResult {
    /** @var Trigger Trigger deleted */
    private $item;
    /** @var array Acquire actions that revert this deletion (pulls the trigger again with its original triggered time and expiration time). Set only when the user ID is specified */
    private $revertAcquireActions;

    /** @return Trigger|null Trigger deleted */
	public function getItem(): ?Trigger {
		return $this->item;
	}

    /** @param Trigger|null $item Trigger deleted */
	public function setItem(?Trigger $item) {
		$this->item = $item;
	}

    /**
     * @param Trigger|null $item Trigger deleted
     * @return DeleteTriggerByUserIdResult
     */
	public function withItem(?Trigger $item): DeleteTriggerByUserIdResult {
		$this->item = $item;
		return $this;
	}

    /** @return array|null Acquire actions that revert this deletion (pulls the trigger again with its original triggered time and expiration time). Set only when the user ID is specified */
	public function getRevertAcquireActions(): ?array {
		return $this->revertAcquireActions;
	}

    /** @param array|null $revertAcquireActions Acquire actions that revert this deletion (pulls the trigger again with its original triggered time and expiration time). Set only when the user ID is specified */
	public function setRevertAcquireActions(?array $revertAcquireActions) {
		$this->revertAcquireActions = $revertAcquireActions;
	}

    /**
     * @param array|null $revertAcquireActions Acquire actions that revert this deletion (pulls the trigger again with its original triggered time and expiration time). Set only when the user ID is specified
     * @return DeleteTriggerByUserIdResult
     */
	public function withRevertAcquireActions(?array $revertAcquireActions): DeleteTriggerByUserIdResult {
		$this->revertAcquireActions = $revertAcquireActions;
		return $this;
	}

    public static function fromJson(?array $data): ?DeleteTriggerByUserIdResult {
        if ($data === null) {
            return null;
        }
        return (new DeleteTriggerByUserIdResult())
            ->withItem(array_key_exists('item', $data) && $data['item'] !== null ? Trigger::fromJson($data['item']) : null)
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