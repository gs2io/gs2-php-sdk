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
 * Result of verifyCounterValueByStampTask: Execute verification of the total of a Global Counter as a verify action
 *
 * @see https://docs.gs2.io/api_reference/global_counter/stamp_sheet/#gs2globalcounterverifycountervaluebyuserid
 */
class VerifyCounterValueByStampTaskResult implements IResult {
    /** @var Counter Global Counter */
    private $item;
    /** @var string Context recording the execution results of verification actions */
    private $newContextStack;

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
     * @return VerifyCounterValueByStampTaskResult
     */
	public function withItem(?Counter $item): VerifyCounterValueByStampTaskResult {
		$this->item = $item;
		return $this;
	}

    /** @return string|null Context recording the execution results of verification actions */
	public function getNewContextStack(): ?string {
		return $this->newContextStack;
	}

    /** @param string|null $newContextStack Context recording the execution results of verification actions */
	public function setNewContextStack(?string $newContextStack) {
		$this->newContextStack = $newContextStack;
	}

    /**
     * @param string|null $newContextStack Context recording the execution results of verification actions
     * @return VerifyCounterValueByStampTaskResult
     */
	public function withNewContextStack(?string $newContextStack): VerifyCounterValueByStampTaskResult {
		$this->newContextStack = $newContextStack;
		return $this;
	}

    public static function fromJson(?array $data): ?VerifyCounterValueByStampTaskResult {
        if ($data === null) {
            return null;
        }
        return (new VerifyCounterValueByStampTaskResult())
            ->withItem(array_key_exists('item', $data) && $data['item'] !== null ? Counter::fromJson($data['item']) : null)
            ->withNewContextStack(array_key_exists('newContextStack', $data) && $data['newContextStack'] !== null ? $data['newContextStack'] : null);
    }

    public function toJson(): array {
        return array(
            "item" => $this->getItem() !== null ? $this->getItem()->toJson() : null,
            "newContextStack" => $this->getNewContextStack(),
        );
    }
}