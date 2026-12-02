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

namespace Gs2\Experience\Result;

use Gs2\Core\Model\IResult;
use Gs2\Experience\Model\LevelSync;

/**
 * Result of deleteLevelSyncByUserId: Delete Level Sync by User ID
 *
 * @see https://docs.gs2.io/api_reference/experience/sdk/#deletelevelsyncbyuserid
 */
class DeleteLevelSyncByUserIdResult implements IResult {
    /** @var LevelSync Deleted Level Sync */
    private $item;

    /** @return LevelSync|null Deleted Level Sync */
	public function getItem(): ?LevelSync {
		return $this->item;
	}

    /** @param LevelSync|null $item Deleted Level Sync */
	public function setItem(?LevelSync $item) {
		$this->item = $item;
	}

    /**
     * @param LevelSync|null $item Deleted Level Sync
     * @return DeleteLevelSyncByUserIdResult
     */
	public function withItem(?LevelSync $item): DeleteLevelSyncByUserIdResult {
		$this->item = $item;
		return $this;
	}

    public static function fromJson(?array $data): ?DeleteLevelSyncByUserIdResult {
        if ($data === null) {
            return null;
        }
        return (new DeleteLevelSyncByUserIdResult())
            ->withItem(array_key_exists('item', $data) && $data['item'] !== null ? LevelSync::fromJson($data['item']) : null);
    }

    public function toJson(): array {
        return array(
            "item" => $this->getItem() !== null ? $this->getItem()->toJson() : null,
        );
    }
}