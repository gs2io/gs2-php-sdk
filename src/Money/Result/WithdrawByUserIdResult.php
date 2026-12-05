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
use Gs2\Money\Model\WalletDetail;
use Gs2\Money\Model\Wallet;
use Gs2\Money\Model\AcquireAction;

/**
 * Result of withdrawByUserId: Consume balance from Wallet by User ID
 *
 * @see https://docs.gs2.io/api_reference/money/sdk/#withdrawbyuserid
 */
class WithdrawByUserIdResult implements IResult {
    /** @var Wallet Post-withdraw Wallet */
    private $item;
    /** @var float Price of currency consumed */
    private $price;
    /** @var array Acquire actions that revert this withdrawal. Deposits the withdrawn currency back for each price, as paid currency at the same price (free currency at price 0). Set only when the user ID is specified */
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

    /** @return float|null Price of currency consumed */
	public function getPrice(): ?float {
		return $this->price;
	}

    /** @param float|null $price Price of currency consumed */
	public function setPrice(?float $price) {
		$this->price = $price;
	}

    /**
     * @param float|null $price Price of currency consumed
     * @return WithdrawByUserIdResult
     */
	public function withPrice(?float $price): WithdrawByUserIdResult {
		$this->price = $price;
		return $this;
	}

    /** @return array|null Acquire actions that revert this withdrawal. Deposits the withdrawn currency back for each price, as paid currency at the same price (free currency at price 0). Set only when the user ID is specified */
	public function getRevertAcquireActions(): ?array {
		return $this->revertAcquireActions;
	}

    /** @param array|null $revertAcquireActions Acquire actions that revert this withdrawal. Deposits the withdrawn currency back for each price, as paid currency at the same price (free currency at price 0). Set only when the user ID is specified */
	public function setRevertAcquireActions(?array $revertAcquireActions) {
		$this->revertAcquireActions = $revertAcquireActions;
	}

    /**
     * @param array|null $revertAcquireActions Acquire actions that revert this withdrawal. Deposits the withdrawn currency back for each price, as paid currency at the same price (free currency at price 0). Set only when the user ID is specified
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
            ->withPrice(array_key_exists('price', $data) && $data['price'] !== null ? $data['price'] : null)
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
            "price" => $this->getPrice(),
            "revertAcquireActions" => $this->getRevertAcquireActions() === null ? null : array_map(
                function ($item) {
                    return $item->toJson();
                },
                $this->getRevertAcquireActions()
            ),
        );
    }
}