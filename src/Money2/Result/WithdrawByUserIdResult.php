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

namespace Gs2\Money2\Result;

use Gs2\Core\Model\IResult;
use Gs2\Money2\Model\WalletSummary;
use Gs2\Money2\Model\DepositTransaction;
use Gs2\Money2\Model\Wallet;
use Gs2\Money2\Model\AcquireAction;

/**
 * Result of withdrawByUserId: Withdraw balance from Wallet by User ID
 *
 * @see https://docs.gs2.io/api_reference/money2/sdk/#withdrawbyuserid
 */
class WithdrawByUserIdResult implements IResult {
    /** @var Wallet Post-withdraw Wallet */
    private $item;
    /** @var array List of consumed deposit transactions */
    private $withdrawTransactions;
    /** @var array Acquire actions that revert this withdrawal. Deposits the withdrawn transactions back at the same prices (paid currency returns as paid currency). Set only when the user ID is specified */
    private $revertAcquireActions;

    /** @return Wallet|null Post-withdraw Wallet */
	public function getItem(): ?Wallet {
		return $this->item;
	}

    /** @param Wallet|null $item Post-withdraw Wallet */
	public function setItem(?Wallet $item) {
		$this->item = $item;
	}

    /**
     * @param Wallet|null $item Post-withdraw Wallet
     * @return WithdrawByUserIdResult
     */
	public function withItem(?Wallet $item): WithdrawByUserIdResult {
		$this->item = $item;
		return $this;
	}

    /** @return array|null List of consumed deposit transactions */
	public function getWithdrawTransactions(): ?array {
		return $this->withdrawTransactions;
	}

    /** @param array|null $withdrawTransactions List of consumed deposit transactions */
	public function setWithdrawTransactions(?array $withdrawTransactions) {
		$this->withdrawTransactions = $withdrawTransactions;
	}

    /**
     * @param array|null $withdrawTransactions List of consumed deposit transactions
     * @return WithdrawByUserIdResult
     */
	public function withWithdrawTransactions(?array $withdrawTransactions): WithdrawByUserIdResult {
		$this->withdrawTransactions = $withdrawTransactions;
		return $this;
	}

    /** @return array|null Acquire actions that revert this withdrawal. Deposits the withdrawn transactions back at the same prices (paid currency returns as paid currency). Set only when the user ID is specified */
	public function getRevertAcquireActions(): ?array {
		return $this->revertAcquireActions;
	}

    /** @param array|null $revertAcquireActions Acquire actions that revert this withdrawal. Deposits the withdrawn transactions back at the same prices (paid currency returns as paid currency). Set only when the user ID is specified */
	public function setRevertAcquireActions(?array $revertAcquireActions) {
		$this->revertAcquireActions = $revertAcquireActions;
	}

    /**
     * @param array|null $revertAcquireActions Acquire actions that revert this withdrawal. Deposits the withdrawn transactions back at the same prices (paid currency returns as paid currency). Set only when the user ID is specified
     * @return WithdrawByUserIdResult
     */
	public function withRevertAcquireActions(?array $revertAcquireActions): WithdrawByUserIdResult {
		$this->revertAcquireActions = $revertAcquireActions;
		return $this;
	}

    public static function fromJson(?array $data): ?WithdrawByUserIdResult {
        if ($data === null) {
            return null;
        }
        return (new WithdrawByUserIdResult())
            ->withItem(array_key_exists('item', $data) && $data['item'] !== null ? Wallet::fromJson($data['item']) : null)
            ->withWithdrawTransactions(!array_key_exists('withdrawTransactions', $data) || $data['withdrawTransactions'] === null ? null : array_map(
                function ($item) {
                    return DepositTransaction::fromJson($item);
                },
                $data['withdrawTransactions']
            ))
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
            "withdrawTransactions" => $this->getWithdrawTransactions() === null ? null : array_map(
                function ($item) {
                    return $item->toJson();
                },
                $this->getWithdrawTransactions()
            ),
            "revertAcquireActions" => $this->getRevertAcquireActions() === null ? null : array_map(
                function ($item) {
                    return $item->toJson();
                },
                $this->getRevertAcquireActions()
            ),
        );
    }
}