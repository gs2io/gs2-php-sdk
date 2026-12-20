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

namespace Gs2\GlobalCounter\Result;

use Gs2\Core\Model\IResult;
use Gs2\GlobalCounter\Model\Contribution;

/**
 * Result of decreaseByUserId: Subtract from a Global Counter by User ID
 *
 * @see https://docs.gs2.io/api_reference/global_counter/sdk/#decreasebyuserid
 */
class DecreaseByUserIdResult implements IResult {
    /** @var Contribution Contribution after the subtraction */
    private $item;

    /** @return Contribution|null Contribution after the subtraction */
	public function getItem(): ?Contribution {
		return $this->item;
	}

    /** @param Contribution|null $item Contribution after the subtraction */
	public function setItem(?Contribution $item) {
		$this->item = $item;
	}

    /**
     * @param Contribution|null $item Contribution after the subtraction
     * @return DecreaseByUserIdResult
     */
	public function withItem(?Contribution $item): DecreaseByUserIdResult {
		$this->item = $item;
		return $this;
	}

    public static function fromJson(?array $data): ?DecreaseByUserIdResult {
        if ($data === null) {
            return null;
        }
        return (new DecreaseByUserIdResult())
            ->withItem(array_key_exists('item', $data) && $data['item'] !== null ? Contribution::fromJson($data['item']) : null);
    }

    public function toJson(): array {
        return array(
            "item" => $this->getItem() !== null ? $this->getItem()->toJson() : null,
        );
    }
}