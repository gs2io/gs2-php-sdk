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

namespace Gs2\Stamina\Result;

use Gs2\Core\Model\IResult;
use Gs2\Stamina\Model\Stamina;
use Gs2\Stamina\Model\MaxStaminaTable;
use Gs2\Stamina\Model\RecoverIntervalTable;
use Gs2\Stamina\Model\RecoverValueTable;
use Gs2\Stamina\Model\StaminaModel;
use Gs2\Stamina\Model\AcquireAction;

/**
 * Result of decreaseMaxValueByUserId: Subtract the maximum value of stamina by specifying the user ID
 *
 * @see https://docs.gs2.io/api_reference/stamina/sdk/#decreasemaxvaluebyuserid
 */
class DecreaseMaxValueByUserIdResult implements IResult {
    /** @var Stamina Stamina */
    private $item;
    /** @var StaminaModel Stamina Model */
    private $staminaModel;
    /** @var array Acquire actions that revert this decrease (raises the maximum value by the amount actually decreased). Set only when the user ID is specified */
    private $revertAcquireActions;

    /** @return Stamina|null Stamina */
	public function getItem(): ?Stamina {
		return $this->item;
	}

    /** @param Stamina|null $item Stamina */
	public function setItem(?Stamina $item) {
		$this->item = $item;
	}

    /**
     * @param Stamina|null $item Stamina
     * @return DecreaseMaxValueByUserIdResult
     */
	public function withItem(?Stamina $item): DecreaseMaxValueByUserIdResult {
		$this->item = $item;
		return $this;
	}

    /** @return StaminaModel|null Stamina Model */
	public function getStaminaModel(): ?StaminaModel {
		return $this->staminaModel;
	}

    /** @param StaminaModel|null $staminaModel Stamina Model */
	public function setStaminaModel(?StaminaModel $staminaModel) {
		$this->staminaModel = $staminaModel;
	}

    /**
     * @param StaminaModel|null $staminaModel Stamina Model
     * @return DecreaseMaxValueByUserIdResult
     */
	public function withStaminaModel(?StaminaModel $staminaModel): DecreaseMaxValueByUserIdResult {
		$this->staminaModel = $staminaModel;
		return $this;
	}

    /** @return array|null Acquire actions that revert this decrease (raises the maximum value by the amount actually decreased). Set only when the user ID is specified */
	public function getRevertAcquireActions(): ?array {
		return $this->revertAcquireActions;
	}

    /** @param array|null $revertAcquireActions Acquire actions that revert this decrease (raises the maximum value by the amount actually decreased). Set only when the user ID is specified */
	public function setRevertAcquireActions(?array $revertAcquireActions) {
		$this->revertAcquireActions = $revertAcquireActions;
	}

    /**
     * @param array|null $revertAcquireActions Acquire actions that revert this decrease (raises the maximum value by the amount actually decreased). Set only when the user ID is specified
     * @return DecreaseMaxValueByUserIdResult
     */
	public function withRevertAcquireActions(?array $revertAcquireActions): DecreaseMaxValueByUserIdResult {
		$this->revertAcquireActions = $revertAcquireActions;
		return $this;
	}

    public static function fromJson(?array $data): ?DecreaseMaxValueByUserIdResult {
        if ($data === null) {
            return null;
        }
        return (new DecreaseMaxValueByUserIdResult())
            ->withItem(array_key_exists('item', $data) && $data['item'] !== null ? Stamina::fromJson($data['item']) : null)
            ->withStaminaModel(array_key_exists('staminaModel', $data) && $data['staminaModel'] !== null ? StaminaModel::fromJson($data['staminaModel']) : null)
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
            "staminaModel" => $this->getStaminaModel() !== null ? $this->getStaminaModel()->toJson() : null,
            "revertAcquireActions" => $this->getRevertAcquireActions() === null ? null : array_map(
                function ($item) {
                    return $item->toJson();
                },
                $this->getRevertAcquireActions()
            ),
        );
    }
}