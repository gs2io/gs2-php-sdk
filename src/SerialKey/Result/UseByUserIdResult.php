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

namespace Gs2\SerialKey\Result;

use Gs2\Core\Model\IResult;
use Gs2\SerialKey\Model\SerialKey;
use Gs2\SerialKey\Model\CampaignModel;
use Gs2\SerialKey\Model\AcquireAction;

/**
 * Result of useByUserId: Use Serial Code by User ID
 *
 * @see https://docs.gs2.io/api_reference/serial_key/sdk/#usebyuserid
 */
class UseByUserIdResult implements IResult {
    /** @var SerialKey Serial Code */
    private $item;
    /** @var CampaignModel Campaign Model */
    private $campaignModel;
    /** @var array Acquire actions that revert this use (returns the serial code to the unused state). Empty when a campaign code is used, since nothing is consumed. Set only when the user ID is specified */
    private $revertAcquireActions;

    /** @return SerialKey|null Serial Code */
	public function getItem(): ?SerialKey {
		return $this->item;
	}

    /** @param SerialKey|null $item Serial Code */
	public function setItem(?SerialKey $item) {
		$this->item = $item;
	}

    /**
     * @param SerialKey|null $item Serial Code
     * @return UseByUserIdResult
     */
	public function withItem(?SerialKey $item): UseByUserIdResult {
		$this->item = $item;
		return $this;
	}

    /** @return CampaignModel|null Campaign Model */
	public function getCampaignModel(): ?CampaignModel {
		return $this->campaignModel;
	}

    /** @param CampaignModel|null $campaignModel Campaign Model */
	public function setCampaignModel(?CampaignModel $campaignModel) {
		$this->campaignModel = $campaignModel;
	}

    /**
     * @param CampaignModel|null $campaignModel Campaign Model
     * @return UseByUserIdResult
     */
	public function withCampaignModel(?CampaignModel $campaignModel): UseByUserIdResult {
		$this->campaignModel = $campaignModel;
		return $this;
	}

    /** @return array|null Acquire actions that revert this use (returns the serial code to the unused state). Empty when a campaign code is used, since nothing is consumed. Set only when the user ID is specified */
	public function getRevertAcquireActions(): ?array {
		return $this->revertAcquireActions;
	}

    /** @param array|null $revertAcquireActions Acquire actions that revert this use (returns the serial code to the unused state). Empty when a campaign code is used, since nothing is consumed. Set only when the user ID is specified */
	public function setRevertAcquireActions(?array $revertAcquireActions) {
		$this->revertAcquireActions = $revertAcquireActions;
	}

    /**
     * @param array|null $revertAcquireActions Acquire actions that revert this use (returns the serial code to the unused state). Empty when a campaign code is used, since nothing is consumed. Set only when the user ID is specified
     * @return UseByUserIdResult
     */
	public function withRevertAcquireActions(?array $revertAcquireActions): UseByUserIdResult {
		$this->revertAcquireActions = $revertAcquireActions;
		return $this;
	}

    public static function fromJson(?array $data): ?UseByUserIdResult {
        if ($data === null) {
            return null;
        }
        return (new UseByUserIdResult())
            ->withItem(array_key_exists('item', $data) && $data['item'] !== null ? SerialKey::fromJson($data['item']) : null)
            ->withCampaignModel(array_key_exists('campaignModel', $data) && $data['campaignModel'] !== null ? CampaignModel::fromJson($data['campaignModel']) : null)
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
            "campaignModel" => $this->getCampaignModel() !== null ? $this->getCampaignModel()->toJson() : null,
            "revertAcquireActions" => $this->getRevertAcquireActions() === null ? null : array_map(
                function ($item) {
                    return $item->toJson();
                },
                $this->getRevertAcquireActions()
            ),
        );
    }
}