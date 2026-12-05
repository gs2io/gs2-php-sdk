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

namespace Gs2\LoginReward\Result;

use Gs2\Core\Model\IResult;
use Gs2\LoginReward\Model\ReceiveStatus;
use Gs2\LoginReward\Model\AcquireAction;
use Gs2\LoginReward\Model\Reward;
use Gs2\LoginReward\Model\VerifyAction;
use Gs2\LoginReward\Model\ConsumeAction;
use Gs2\LoginReward\Model\BonusModel;

/**
 * Result of markReceivedByUserId: Mark as received by User ID
 *
 * @see https://docs.gs2.io/api_reference/login_reward/sdk/#markreceivedbyuserid
 */
class MarkReceivedByUserIdResult implements IResult {
    /** @var ReceiveStatus ReceiveStatus */
    private $item;
    /** @var BonusModel Login Bonus Model */
    private $bonusModel;
    /** @var array Acquire actions that revert this mark (unmarks the received step). Set only when the user ID is specified */
    private $revertAcquireActions;

    /** @return ReceiveStatus|null ReceiveStatus */
	public function getItem(): ?ReceiveStatus {
		return $this->item;
	}

    /** @param ReceiveStatus|null $item ReceiveStatus */
	public function setItem(?ReceiveStatus $item) {
		$this->item = $item;
	}

    /**
     * @param ReceiveStatus|null $item ReceiveStatus
     * @return MarkReceivedByUserIdResult
     */
	public function withItem(?ReceiveStatus $item): MarkReceivedByUserIdResult {
		$this->item = $item;
		return $this;
	}

    /** @return BonusModel|null Login Bonus Model */
	public function getBonusModel(): ?BonusModel {
		return $this->bonusModel;
	}

    /** @param BonusModel|null $bonusModel Login Bonus Model */
	public function setBonusModel(?BonusModel $bonusModel) {
		$this->bonusModel = $bonusModel;
	}

    /**
     * @param BonusModel|null $bonusModel Login Bonus Model
     * @return MarkReceivedByUserIdResult
     */
	public function withBonusModel(?BonusModel $bonusModel): MarkReceivedByUserIdResult {
		$this->bonusModel = $bonusModel;
		return $this;
	}

    /** @return array|null Acquire actions that revert this mark (unmarks the received step). Set only when the user ID is specified */
	public function getRevertAcquireActions(): ?array {
		return $this->revertAcquireActions;
	}

    /** @param array|null $revertAcquireActions Acquire actions that revert this mark (unmarks the received step). Set only when the user ID is specified */
	public function setRevertAcquireActions(?array $revertAcquireActions) {
		$this->revertAcquireActions = $revertAcquireActions;
	}

    /**
     * @param array|null $revertAcquireActions Acquire actions that revert this mark (unmarks the received step). Set only when the user ID is specified
     * @return MarkReceivedByUserIdResult
     */
	public function withRevertAcquireActions(?array $revertAcquireActions): MarkReceivedByUserIdResult {
		$this->revertAcquireActions = $revertAcquireActions;
		return $this;
	}

    public static function fromJson(?array $data): ?MarkReceivedByUserIdResult {
        if ($data === null) {
            return null;
        }
        return (new MarkReceivedByUserIdResult())
            ->withItem(array_key_exists('item', $data) && $data['item'] !== null ? ReceiveStatus::fromJson($data['item']) : null)
            ->withBonusModel(array_key_exists('bonusModel', $data) && $data['bonusModel'] !== null ? BonusModel::fromJson($data['bonusModel']) : null)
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
            "bonusModel" => $this->getBonusModel() !== null ? $this->getBonusModel()->toJson() : null,
            "revertAcquireActions" => $this->getRevertAcquireActions() === null ? null : array_map(
                function ($item) {
                    return $item->toJson();
                },
                $this->getRevertAcquireActions()
            ),
        );
    }
}