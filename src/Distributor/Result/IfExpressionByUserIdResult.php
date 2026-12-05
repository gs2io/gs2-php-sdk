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

namespace Gs2\Distributor\Result;

use Gs2\Core\Model\IResult;
use Gs2\Distributor\Model\VerifyActionResult;
use Gs2\Distributor\Model\ConsumeActionResult;
use Gs2\Distributor\Model\AcquireActionResult;
use Gs2\Distributor\Model\TransactionResult;
use Gs2\Distributor\Model\AcquireAction;

/**
 * Result of ifExpressionByUserId: Validate the condition and switch the contents of the Consume Action
 *
 * @see https://docs.gs2.io/api_reference/distributor/sdk/#ifexpressionbyuserid
 */
class IfExpressionByUserIdResult implements IResult {
    /** @var TransactionResult Transaction Execution Result */
    private $item;
    /** @var bool Result of condition evaluation */
    private $expressionResult;
    /** @var array Acquire actions that revert the consume actions executed in the chosen branch, in the order they were executed. Null if any of them cannot be reverted */
    private $revertAcquireActions;

    /** @return TransactionResult|null Transaction Execution Result */
	public function getItem(): ?TransactionResult {
		return $this->item;
	}

    /** @param TransactionResult|null $item Transaction Execution Result */
	public function setItem(?TransactionResult $item) {
		$this->item = $item;
	}

    /**
     * @param TransactionResult|null $item Transaction Execution Result
     * @return IfExpressionByUserIdResult
     */
	public function withItem(?TransactionResult $item): IfExpressionByUserIdResult {
		$this->item = $item;
		return $this;
	}

    /** @return bool|null Result of condition evaluation */
	public function getExpressionResult(): ?bool {
		return $this->expressionResult;
	}

    /** @param bool|null $expressionResult Result of condition evaluation */
	public function setExpressionResult(?bool $expressionResult) {
		$this->expressionResult = $expressionResult;
	}

    /**
     * @param bool|null $expressionResult Result of condition evaluation
     * @return IfExpressionByUserIdResult
     */
	public function withExpressionResult(?bool $expressionResult): IfExpressionByUserIdResult {
		$this->expressionResult = $expressionResult;
		return $this;
	}

    /** @return array|null Acquire actions that revert the consume actions executed in the chosen branch, in the order they were executed. Null if any of them cannot be reverted */
	public function getRevertAcquireActions(): ?array {
		return $this->revertAcquireActions;
	}

    /** @param array|null $revertAcquireActions Acquire actions that revert the consume actions executed in the chosen branch, in the order they were executed. Null if any of them cannot be reverted */
	public function setRevertAcquireActions(?array $revertAcquireActions) {
		$this->revertAcquireActions = $revertAcquireActions;
	}

    /**
     * @param array|null $revertAcquireActions Acquire actions that revert the consume actions executed in the chosen branch, in the order they were executed. Null if any of them cannot be reverted
     * @return IfExpressionByUserIdResult
     */
	public function withRevertAcquireActions(?array $revertAcquireActions): IfExpressionByUserIdResult {
		$this->revertAcquireActions = $revertAcquireActions;
		return $this;
	}

    public static function fromJson(?array $data): ?IfExpressionByUserIdResult {
        if ($data === null) {
            return null;
        }
        return (new IfExpressionByUserIdResult())
            ->withItem(array_key_exists('item', $data) && $data['item'] !== null ? TransactionResult::fromJson($data['item']) : null)
            ->withExpressionResult(array_key_exists('expressionResult', $data) ? $data['expressionResult'] : null)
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
            "expressionResult" => $this->getExpressionResult(),
            "revertAcquireActions" => $this->getRevertAcquireActions() === null ? null : array_map(
                function ($item) {
                    return $item->toJson();
                },
                $this->getRevertAcquireActions()
            ),
        );
    }
}