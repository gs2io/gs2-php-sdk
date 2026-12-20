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
use Gs2\GlobalCounter\Model\Counter;

/**
 * Result of verifyCounterValueByUserId: Verify the total of a Global Counter by User ID
 *
 * @see https://docs.gs2.io/api_reference/global_counter/sdk/#verifycountervaluebyuserid
 */
class VerifyCounterValueByUserIdResult implements IResult {
    /** @var Counter Global Counter */
    private $item;

    /** @return Counter|null Global Counter */
	public function getItem(): ?Counter {
		return $this->item;
	}

    /** @param Counter|null $item Global Counter */
	public function setItem(?Counter $item) {
		$this->item = $item;
	}

    /**
     * @param Counter|null $item Global Counter
     * @return VerifyCounterValueByUserIdResult
     */
	public function withItem(?Counter $item): VerifyCounterValueByUserIdResult {
		$this->item = $item;
		return $this;
	}

    public static function fromJson(?array $data): ?VerifyCounterValueByUserIdResult {
        if ($data === null) {
            return null;
        }
        return (new VerifyCounterValueByUserIdResult())
            ->withItem(array_key_exists('item', $data) && $data['item'] !== null ? Counter::fromJson($data['item']) : null);
    }

    public function toJson(): array {
        return array(
            "item" => $this->getItem() !== null ? $this->getItem()->toJson() : null,
        );
    }
}