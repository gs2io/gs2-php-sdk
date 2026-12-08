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

namespace Gs2\Chat\Result;

use Gs2\Core\Model\IResult;
use Gs2\Chat\Model\PostBan;

/**
 * Result of addPostBanByUserId: Add a Post Ban by User ID
 *
 * @see https://docs.gs2.io/api_reference/chat/sdk/#addpostbanbyuserid
 */
class AddPostBanByUserIdResult implements IResult {
    /** @var PostBan Post Ban added */
    private $item;

    /** @return PostBan|null Post Ban added */
	public function getItem(): ?PostBan {
		return $this->item;
	}

    /** @param PostBan|null $item Post Ban added */
	public function setItem(?PostBan $item) {
		$this->item = $item;
	}

    /**
     * @param PostBan|null $item Post Ban added
     * @return AddPostBanByUserIdResult
     */
	public function withItem(?PostBan $item): AddPostBanByUserIdResult {
		$this->item = $item;
		return $this;
	}

    public static function fromJson(?array $data): ?AddPostBanByUserIdResult {
        if ($data === null) {
            return null;
        }
        return (new AddPostBanByUserIdResult())
            ->withItem(array_key_exists('item', $data) && $data['item'] !== null ? PostBan::fromJson($data['item']) : null);
    }

    public function toJson(): array {
        return array(
            "item" => $this->getItem() !== null ? $this->getItem()->toJson() : null,
        );
    }
}