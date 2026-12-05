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

namespace Gs2\Enhance\Result;

use Gs2\Core\Model\IResult;
use Gs2\Enhance\Model\Progress;
use Gs2\Enhance\Model\AcquireAction;

/**
 * Result of deleteProgressByUserId: Delete running enhancement by User ID
 *
 * @see https://docs.gs2.io/api_reference/enhance/sdk/#deleteprogressbyuserid
 */
class DeleteProgressByUserIdResult implements IResult {
    /** @var Progress Progress information for enhancement */
    private $item;
    /** @var array Acquire actions that revert this deletion (restores the progress as it was, without calculating it again). Set only when the user ID is specified */
    private $revertAcquireActions;

    /** @return Progress|null Progress information for enhancement */
	public function getItem(): ?Progress {
		return $this->item;
	}

    /** @param Progress|null $item Progress information for enhancement */
	public function setItem(?Progress $item) {
		$this->item = $item;
	}

    /**
     * @param Progress|null $item Progress information for enhancement
     * @return DeleteProgressByUserIdResult
     */
	public function withItem(?Progress $item): DeleteProgressByUserIdResult {
		$this->item = $item;
		return $this;
	}

    /** @return array|null Acquire actions that revert this deletion (restores the progress as it was, without calculating it again). Set only when the user ID is specified */
	public function getRevertAcquireActions(): ?array {
		return $this->revertAcquireActions;
	}

    /** @param array|null $revertAcquireActions Acquire actions that revert this deletion (restores the progress as it was, without calculating it again). Set only when the user ID is specified */
	public function setRevertAcquireActions(?array $revertAcquireActions) {
		$this->revertAcquireActions = $revertAcquireActions;
	}

    /**
     * @param array|null $revertAcquireActions Acquire actions that revert this deletion (restores the progress as it was, without calculating it again). Set only when the user ID is specified
     * @return DeleteProgressByUserIdResult
     */
	public function withRevertAcquireActions(?array $revertAcquireActions): DeleteProgressByUserIdResult {
		$this->revertAcquireActions = $revertAcquireActions;
		return $this;
	}

    public static function fromJson(?array $data): ?DeleteProgressByUserIdResult {
        if ($data === null) {
            return null;
        }
        return (new DeleteProgressByUserIdResult())
            ->withItem(array_key_exists('item', $data) && $data['item'] !== null ? Progress::fromJson($data['item']) : null)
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