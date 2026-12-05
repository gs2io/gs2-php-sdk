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

namespace Gs2\Money\Result;

use Gs2\Core\Model\IResult;
use Gs2\Money\Model\Receipt;
use Gs2\Money\Model\AcquireAction;

/**
 * Result of recordReceipt: Record receipt
 *
 * @see https://docs.gs2.io/api_reference/money/sdk/#recordreceipt
 */
class RecordReceiptResult implements IResult {
    /** @var Receipt Recorded Receipt */
    private $item;
    /** @var array Acquire actions that revert this record (deletes the recorded receipt). Set only when the user ID is specified */
    private $revertAcquireActions;

    /** @return Receipt|null Recorded Receipt */
	public function getItem(): ?Receipt {
		return $this->item;
	}

    /** @param Receipt|null $item Recorded Receipt */
	public function setItem(?Receipt $item) {
		$this->item = $item;
	}

    /**
     * @param Receipt|null $item Recorded Receipt
     * @return RecordReceiptResult
     */
	public function withItem(?Receipt $item): RecordReceiptResult {
		$this->item = $item;
		return $this;
	}

    /** @return array|null Acquire actions that revert this record (deletes the recorded receipt). Set only when the user ID is specified */
	public function getRevertAcquireActions(): ?array {
		return $this->revertAcquireActions;
	}

    /** @param array|null $revertAcquireActions Acquire actions that revert this record (deletes the recorded receipt). Set only when the user ID is specified */
	public function setRevertAcquireActions(?array $revertAcquireActions) {
		$this->revertAcquireActions = $revertAcquireActions;
	}

    /**
     * @param array|null $revertAcquireActions Acquire actions that revert this record (deletes the recorded receipt). Set only when the user ID is specified
     * @return RecordReceiptResult
     */
	public function withRevertAcquireActions(?array $revertAcquireActions): RecordReceiptResult {
		$this->revertAcquireActions = $revertAcquireActions;
		return $this;
	}

    public static function fromJson(?array $data): ?RecordReceiptResult {
        if ($data === null) {
            return null;
        }
        return (new RecordReceiptResult())
            ->withItem(array_key_exists('item', $data) && $data['item'] !== null ? Receipt::fromJson($data['item']) : null)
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