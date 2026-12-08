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

namespace Gs2\Friend\Result;

use Gs2\Core\Model\IResult;
use Gs2\Friend\Model\BlackList;

/**
 * Result of registerBlackListByUserId: Add to blacklist by User ID
 *
 * @see https://docs.gs2.io/api_reference/friend/sdk/#registerblacklistbyuserid
 */
class RegisterBlackListByUserIdResult implements IResult {
    /** @var BlackList blacklist */
    private $item;
    /** @var string Context stack that records the updated blacklist */
    private $newContextStack;

    /** @return BlackList|null blacklist */
	public function getItem(): ?BlackList {
		return $this->item;
	}

    /** @param BlackList|null $item blacklist */
	public function setItem(?BlackList $item) {
		$this->item = $item;
	}

    /**
     * @param BlackList|null $item blacklist
     * @return RegisterBlackListByUserIdResult
     */
	public function withItem(?BlackList $item): RegisterBlackListByUserIdResult {
		$this->item = $item;
		return $this;
	}

    /** @return string|null Context stack that records the updated blacklist */
	public function getNewContextStack(): ?string {
		return $this->newContextStack;
	}

    /** @param string|null $newContextStack Context stack that records the updated blacklist */
	public function setNewContextStack(?string $newContextStack) {
		$this->newContextStack = $newContextStack;
	}

    /**
     * @param string|null $newContextStack Context stack that records the updated blacklist
     * @return RegisterBlackListByUserIdResult
     */
	public function withNewContextStack(?string $newContextStack): RegisterBlackListByUserIdResult {
		$this->newContextStack = $newContextStack;
		return $this;
	}

    public static function fromJson(?array $data): ?RegisterBlackListByUserIdResult {
        if ($data === null) {
            return null;
        }
        return (new RegisterBlackListByUserIdResult())
            ->withItem(array_key_exists('item', $data) && $data['item'] !== null ? BlackList::fromJson($data['item']) : null)
            ->withNewContextStack(array_key_exists('newContextStack', $data) && $data['newContextStack'] !== null ? $data['newContextStack'] : null);
    }

    public function toJson(): array {
        return array(
            "item" => $this->getItem() !== null ? $this->getItem()->toJson() : null,
            "newContextStack" => $this->getNewContextStack(),
        );
    }
}